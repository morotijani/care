<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();
ensure_portal_schema($dbConnection);

// If already authenticated in portal, route directly
$existingUser = portal_current_user($dbConnection);
if ($existingUser) {
    if ($existingUser['user_type'] === 'caregiver' && !portal_get_policy_acceptance($dbConnection, $existingUser['user_id'])) {
        redirect(PROOT . 'portal/policies');
    }
    redirect(PROOT . 'portal/dashboard');
}

$activeTab = (($_GET['tab'] ?? '') === 'register' || ($_POST['portal_action'] ?? '') === 'register') ? 'register' : 'login';
$errorMsg  = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and try again.';
    } else {
        $action = $_POST['portal_action'] ?? 'login';

        if ($action === 'login') {
            $rate = portal_is_rate_limited($dbConnection);
            if ($rate['locked']) {
                $errorMsg = 'Too many failed sign-in attempts. Please wait ' . $rate['remaining_minutes'] . ' minute(s) before trying again.';
            } else {
                $identifier = trim((string)($_POST['identifier'] ?? ''));
                $password   = (string)($_POST['password'] ?? '');

                if ($identifier === '' || $password === '') {
                    $errorMsg = 'Please enter your email or phone number and password.';
                } else {
                    $digitsOnly = preg_replace('/\D/', '', $identifier);
                    $stmt = $dbConnection->prepare("
                        SELECT * FROM care_users
                        WHERE user_type IN ('caregiver', 'client')
                          AND (
                                LOWER(user_email) = LOWER(?)
                             OR user_phone = ?
                             OR ( ? <> '' AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(user_phone, '-', ''), ' ', ''), '(', ''), ')', ''), '+', '') = ? )
                          )
                        LIMIT 1
                    ");
                    $stmt->execute([$identifier, $identifier, $digitsOnly, $digitsOnly]);
                    $account = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$account || !password_verify($password, (string)$account['user_password'])) {
                        portal_log_event($dbConnection, 'login_fail', $account['user_id'] ?? null, 'Failed login for ' . substr($identifier, 0, 80));
                        $errorMsg = 'Invalid email/phone or password. Please check your credentials or contact the agency office.';
                    } elseif ($account['user_status'] === 'pending') {
                        portal_log_event($dbConnection, 'login_pending', $account['user_id'], 'Pending account login attempt');
                        $errorMsg = 'Your portal account is currently awaiting Administrator approval. You will be able to sign in once activated.';
                    } elseif ($account['user_status'] !== 'active') {
                        portal_log_event($dbConnection, 'login_revoked', $account['user_id'], 'Inactive account login attempt');
                        $errorMsg = 'Your portal access is inactive or has been revoked. Please contact Care That Feels Like Home management.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['CTFLH_PORTAL_USER'] = $account['user_id'];
                        portal_log_event($dbConnection, 'login_ok', $account['user_id'], 'Role: ' . $account['user_type']);

                        if ($account['user_type'] === 'caregiver' && !portal_get_policy_acceptance($dbConnection, $account['user_id'])) {
                            $_SESSION['flash_success'] = 'Welcome, ' . e($account['user_fullname']) . '! Please review and accept our updated Policies & Procedures (v' . portal_current_policy_version() . ') first.';
                            redirect(PROOT . 'portal/policies');
                        }

                        $_SESSION['flash_success'] = 'Welcome back, ' . e($account['user_fullname']) . '!';
                        redirect(PROOT . 'portal/dashboard');
                    }
                }
            }
        } elseif ($action === 'register') {
            $regRole  = ($_POST['reg_role'] ?? 'caregiver') === 'client' ? 'client' : 'caregiver';
            $fullName = trim((string)($_POST['reg_fullname'] ?? ''));
            $email    = strtolower(trim((string)($_POST['reg_email'] ?? '')));
            $phone    = trim((string)($_POST['reg_phone'] ?? ''));
            $pass1    = (string)($_POST['reg_password'] ?? '');
            $pass2    = (string)($_POST['reg_password_confirm'] ?? '');

            if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
                $errorMsg = 'Please provide your full name, a valid email address, and phone number.';
            } elseif (strlen($pass1) < 8) {
                $errorMsg = 'Password must be at least 8 characters long.';
            } elseif ($pass1 !== $pass2) {
                $errorMsg = 'Passwords do not match. Please re-enter them.';
            } else {
                $chk = $dbConnection->prepare("SELECT id FROM care_users WHERE LOWER(user_email) = LOWER(?) LIMIT 1");
                $chk->execute([$email]);
                if ($chk->fetch()) {
                    $errorMsg = 'An account with this email address already exists. Please sign in or contact the administrator.';
                } else {
                    $newUuid = guidv4();
                    $hash    = password_hash($pass1, PASSWORD_BCRYPT, ['cost' => 12]);
                    $ins = $dbConnection->prepare("
                        INSERT INTO care_users (user_id, user_fullname, user_email, user_phone, user_password, user_type, user_status)
                        VALUES (?, ?, ?, ?, ?, ?, 'pending')
                    ");
                    $ins->execute([$newUuid, $fullName, $email, $phone, $hash, $regRole]);
                    portal_log_event($dbConnection, 'register_request', $newUuid, 'New ' . $regRole . ' registration: ' . $email);

                    $successMsg = 'Your ' . ($regRole === 'caregiver' ? 'Staff' : 'Client') . ' portal account request has been submitted! An Administrator will verify and activate your access shortly.';
                    $activeTab  = 'login';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Staff &amp; Client Portal — Care That Feels Like Home</title>
    <link rel="icon" type="image/jpg" href="<?= PROOT; ?>assets/media/logo/logo.jpg" sizes="32x32">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 12% 18%, rgba(13, 148, 136, 0.18), transparent 45%),
                        radial-gradient(circle at 88% 82%, rgba(15, 118, 110, 0.15), transparent 45%),
                        #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .portal-auth-shell {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
            display: grid;
            grid-template-columns: 1fr 1.15fr;
        }
        .auth-brand-panel {
            background: linear-gradient(160deg, #0f172a 0%, #115e59 60%, #0d9488 100%);
            color: #f8fafc;
            padding: 2.75rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .auth-form-panel {
            padding: 2.5rem 2.5rem;
        }
        .feature-chip {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            padding: 0.75rem 0.9rem;
            font-size: 0.84rem;
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            margin-bottom: 0.75rem;
        }
        .feature-chip i { color: #5eead4; margin-top: 3px; }
        .auth-tabs {
            background: #f1f5f9;
            padding: 0.3rem;
            border-radius: 12px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.3rem;
            margin-bottom: 1.5rem;
        }
        .auth-tab-btn {
            border: 0;
            background: transparent;
            padding: 0.6rem 0.75rem;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.88rem;
            color: #475569;
            transition: all 0.18s ease;
        }
        .auth-tab-btn.active {
            background: #ffffff;
            color: #0f766e;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }
        .btn-teal {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            border: 0;
            color: #fff;
            font-weight: 600;
            padding: 0.72rem 1.25rem;
            border-radius: 10px;
        }
        .btn-teal:hover { color: #fff; filter: brightness(1.06); }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 0.2rem rgba(13, 148, 136, 0.16);
        }
        @media (max-width: 820px) {
            .portal-auth-shell { grid-template-columns: 1fr; }
            .auth-brand-panel { padding: 2rem 1.5rem; }
            .auth-form-panel { padding: 1.75rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="portal-auth-shell">
        <div class="auth-brand-panel">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="<?= PROOT; ?>assets/media/logo/logo.jpg" alt="CTFLH Logo" style="width: 52px; height: 52px; border-radius: 12px; object-fit: cover; border: 2px solid rgba(255,255,255,0.28);">
                    <div>
                        <div class="fw-bold fs-5 lh-sm">Care That Feels Like Home</div>
                        <div class="small" style="color: #99f6e4; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.72rem; font-weight: 700;">Secure Staff &amp; Client Portal</div>
                    </div>
                </div>

                <h1 class="h4 fw-bold mb-3">Protected Care Operations &amp; Compliance Hub</h1>
                <p class="small mb-4" style="color: #cbd5e1; line-height: 1.6;">
                    Access policies, sign compliance agreements, complete participant &amp; staff forms, chart Daily MAR records, and share caregiver training resources inside an encrypted, role-protected environment.
                </p>

                <div class="feature-chip">
                    <i class="fas fa-lock"></i>
                    <div><strong>HIPAA &amp; Policy 13 Protected</strong><br><span class="opacity-75">Individual accounts, AES-256-GCM document vault &amp; full audit trail.</span></div>
                </div>
                <div class="feature-chip">
                    <i class="fas fa-file-signature"></i>
                    <div><strong>Dual-Mode Digital &amp; PDF Forms</strong><br><span class="opacity-75">Complete forms online with official printable PDF output, or upload signed PDFs.</span></div>
                </div>
                <div class="feature-chip">
                    <i class="fas fa-pills"></i>
                    <div><strong>Daily MAR &amp; Training Hub</strong><br><span class="opacity-75">CTFLH-MAR-01 charting with audit-trail corrections &amp; NDCPD MOD-06 resources.</span></div>
                </div>
            </div>

            <div class="pt-3 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center small">
                <a href="<?= PROOT; ?>" class="text-white text-decoration-none opacity-75"><i class="fas fa-arrow-left me-1"></i> Back to Website</a>
                <a href="<?= PROOT; ?>admin/" class="text-white text-decoration-none opacity-75"><i class="fas fa-user-shield me-1"></i> Admin Console</a>
            </div>
        </div>

        <div class="auth-form-panel">
            <?= $flash_user; ?>

            <div class="auth-tabs" role="tablist">
                <button type="button" class="auth-tab-btn <?= $activeTab === 'login' ? 'active' : ''; ?>" onclick="switchAuthTab('login')" id="tabBtnLogin">
                    <i class="fas fa-right-to-bracket me-1"></i> Sign In
                </button>
                <button type="button" class="auth-tab-btn <?= $activeTab === 'register' ? 'active' : ''; ?>" onclick="switchAuthTab('register')" id="tabBtnRegister">
                    <i class="fas fa-user-plus me-1"></i> Request Account
                </button>
            </div>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 d-flex align-items-start gap-2">
                    <i class="fas fa-circle-exclamation mt-1"></i>
                    <div><?= e($errorMsg); ?></div>
                </div>
            <?php endif; ?>

            <?php if ($successMsg !== ''): ?>
                <div class="alert alert-success border-0 rounded-3 small py-2 px-3 d-flex align-items-start gap-2">
                    <i class="fas fa-circle-check mt-1"></i>
                    <div><?= e($successMsg); ?></div>
                </div>
            <?php endif; ?>

            <!-- LOGIN FORM -->
            <form method="POST" id="loginForm" class="<?= $activeTab === 'login' ? '' : 'd-none'; ?>" autocomplete="on">
                <?= csrf_field(); ?>
                <input type="hidden" name="portal_action" value="login">

                <div class="mb-3">
                    <h2 class="h5 fw-bold text-dark mb-1">Portal Sign In</h2>
                    <p class="text-muted small mb-0">Sign in with your registered email address or phone number.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Email Address or Phone Number</label>
                    <input type="text" name="identifier" class="form-control" required placeholder="name@example.com or (701) 555-0199" value="<?= e($_POST['identifier'] ?? ''); ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-teal w-100 mb-3">
                    <i class="fas fa-shield-halved me-2"></i>Sign In to Portal
                </button>

                <div class="bg-light rounded-3 p-3 small text-muted">
                    <i class="fas fa-info-circle text-teal me-1" style="color:#0d9488;"></i>
                    New staff member or client? Switch to <strong>Request Account</strong> above, or ask Care That Feels Like Home Management to activate your portal login.
                </div>
            </form>

            <!-- REGISTER FORM -->
            <form method="POST" id="registerForm" class="<?= $activeTab === 'register' ? '' : 'd-none'; ?>" autocomplete="off">
                <?= csrf_field(); ?>
                <input type="hidden" name="portal_action" value="register">

                <div class="mb-3">
                    <h2 class="h5 fw-bold text-dark mb-1">Request Portal Account</h2>
                    <p class="text-muted small mb-0">For HIPAA security, new accounts require quick Administrator approval before login.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Account Type</label>
                    <select name="reg_role" class="form-select" required>
                        <option value="caregiver" <?= (($_POST['reg_role'] ?? '') !== 'client') ? 'selected' : ''; ?>>Staff Member / Caregiver</option>
                        <option value="client" <?= (($_POST['reg_role'] ?? '') === 'client') ? 'selected' : ''; ?>>Client / Participant (or Legal Representative)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Full Legal Name</label>
                    <input type="text" name="reg_fullname" class="form-control" required placeholder="Full Name" value="<?= e($_POST['reg_fullname'] ?? ''); ?>">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary">Email Address</label>
                        <input type="email" name="reg_email" class="form-control" required placeholder="you@example.com" value="<?= e($_POST['reg_email'] ?? ''); ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary">Phone Number</label>
                        <input type="text" name="reg_phone" class="form-control" required placeholder="(701) 555-0199" value="<?= e($_POST['reg_phone'] ?? ''); ?>">
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary">Password (min 8 chars)</label>
                        <input type="password" name="reg_password" class="form-control" required minlength="8" placeholder="Create password">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary">Confirm Password</label>
                        <input type="password" name="reg_password_confirm" class="form-control" required minlength="8" placeholder="Repeat password">
                    </div>
                </div>

                <button type="submit" class="btn btn-teal w-100">
                    <i class="fas fa-user-check me-2"></i>Submit Account Request
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchAuthTab(tab) {
            document.getElementById('loginForm').classList.toggle('d-none', tab !== 'login');
            document.getElementById('registerForm').classList.toggle('d-none', tab !== 'register');
            document.getElementById('tabBtnLogin').classList.toggle('active', tab === 'login');
            document.getElementById('tabBtnRegister').classList.toggle('active', tab === 'register');
        }
    </script>
</body>
</html>
