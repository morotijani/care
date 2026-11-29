<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
if (!admin_is_logged_in()) {
    admin_login_redirect();
}
care_send_private_headers();
ensure_portal_schema($dbConnection);

$pageTitle = 'Portal Users & Access Control';

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_error'] = 'Security token expired. Please try again.';
        redirect(PROOT . 'admin/portal-users');
    }

    $action = $_POST['user_action'] ?? '';

    if ($action === 'create_user') {
        $role  = ($_POST['user_type'] ?? 'caregiver') === 'client' ? 'client' : 'caregiver';
        $name  = trim((string)($_POST['user_fullname'] ?? ''));
        $email = strtolower(trim((string)($_POST['user_email'] ?? '')));
        $phone = trim((string)($_POST['user_phone'] ?? ''));
        $pass  = (string)($_POST['user_password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            $_SESSION['flash_error'] = 'Please enter a valid name, email, and password (at least 8 characters).';
        } else {
            $chk = $dbConnection->prepare("SELECT id FROM care_users WHERE LOWER(user_email) = LOWER(?) LIMIT 1");
            $chk->execute([$email]);
            if ($chk->fetch()) {
                $_SESSION['flash_error'] = 'An account with that email already exists.';
            } else {
                $uuid = guidv4();
                $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
                $ins = $dbConnection->prepare("
                    INSERT INTO care_users (user_id, user_fullname, user_email, user_phone, user_password, user_type, user_status)
                    VALUES (?, ?, ?, ?, ?, ?, 'active')
                ");
                $ins->execute([$uuid, $name, $email, $phone, $hash, $role]);
                portal_log_event($dbConnection, 'admin_create_user', $uuid, 'Created active ' . $role . ': ' . $email);
                $_SESSION['flash_success'] = ucfirst($role === 'caregiver' ? 'Staff' : 'Client') . ' portal account created and activated for ' . e($name) . '.';
            }
        }
        redirect(PROOT . 'admin/portal-users');
    } elseif ($action === 'update_status') {
        $uid    = trim((string)($_POST['target_user_id'] ?? ''));
        $rawStatus = (string)($_POST['new_status'] ?? '');
        $status    = in_array($rawStatus, ['active', 'inactive', 'pending'], true) ? $rawStatus : '';
        if ($uid !== '' && $status !== '') {
            $up = $dbConnection->prepare("UPDATE care_users SET user_status = ? WHERE user_id = ? AND user_type IN ('caregiver','client')");
            $up->execute([$status, $uid]);
            portal_log_event($dbConnection, 'admin_user_status', $uid, 'Status set to ' . $status);
            $_SESSION['flash_success'] = 'Portal account status updated to "' . ucfirst($status) . '".';
        }
        redirect(PROOT . 'admin/portal-users');
    } elseif ($action === 'reset_password') {
        $uid  = trim((string)($_POST['target_user_id'] ?? ''));
        $pass = (string)($_POST['new_password'] ?? '');
        if ($uid !== '' && strlen($pass) >= 8) {
            $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
            $up = $dbConnection->prepare("UPDATE care_users SET user_password = ? WHERE user_id = ? AND user_type IN ('caregiver','client')");
            $up->execute([$hash, $uid]);
            portal_log_event($dbConnection, 'admin_password_reset', $uid, 'Password reset by admin');
            $_SESSION['flash_success'] = 'Portal password updated successfully.';
        } else {
            $_SESSION['flash_error'] = 'New password must be at least 8 characters.';
        }
        redirect(PROOT . 'admin/portal-users');
    }
}

$rawRole      = (string)($_GET['role'] ?? 'all');
$rawStatus    = (string)($_GET['status'] ?? 'all');
$roleFilter   = in_array($rawRole, ['all', 'caregiver', 'client'], true) ? $rawRole : 'all';
$statusFilter = in_array($rawStatus, ['all', 'pending', 'active', 'inactive'], true) ? $rawStatus : 'all';
$search       = trim((string)($_GET['q'] ?? ''));

$where  = ["u.user_type IN ('caregiver', 'client')"];
$params = [];
if ($roleFilter !== 'all') {
    $where[]  = "u.user_type = ?";
    $params[] = $roleFilter;
}
if ($statusFilter !== 'all') {
    $where[]  = "u.user_status = ?";
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where[]  = "(u.user_fullname LIKE ? OR u.user_email LIKE ? OR u.user_phone LIKE ?)";
    $like     = '%' . $search . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}

$activePolicyVer = portal_current_policy_version();
$sql = "
    SELECT u.*,
           pa.accepted_at AS policy_accepted_at,
           pa.policy_version AS policy_version
    FROM care_users u
    LEFT JOIN care_portal_policy_acceptances pa ON pa.user_id = u.user_id AND pa.policy_version = ?
    WHERE " . implode(' AND ', $where) . "
    ORDER BY FIELD(u.user_status, 'pending', 'active', 'inactive'), u.created_at DESC
";
$st = $dbConnection->prepare($sql);
$st->execute(array_merge([$activePolicyVer], $params));
$users = $st->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?= $flash_user; ?>

<!-- Header Bar -->
<div class="card-modern p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <h2 class="h5 fw-bold mb-1">Staff &amp; Client Portal Accounts</h2>
            <p class="small text-muted mb-0">
                Approve self-registered Staff/Client accounts, create active logins directly, reset passwords, track Policies &amp; Procedures v<?= e($activePolicyVer); ?> acceptance, or revoke access immediately per Policy 13.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="<?= PROOT; ?>portal/" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fas fa-arrow-up-right-from-square me-1"></i>Open Portal Login
            </a>
            <button type="button" class="btn btn-teal btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="fas fa-user-plus me-1"></i>Create Portal Account
            </button>
        </div>
    </div>

    <form method="GET" class="row g-2 mt-3 align-items-center">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search name, email, or phone..." value="<?= e($search); ?>">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select form-select-sm">
                <option value="all" <?= $roleFilter === 'all' ? 'selected' : ''; ?>>All Roles (Staff &amp; Clients)</option>
                <option value="caregiver" <?= $roleFilter === 'caregiver' ? 'selected' : ''; ?>>Staff Members Only</option>
                <option value="client" <?= $roleFilter === 'client' ? 'selected' : ''; ?>>Clients / Participants Only</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="all" <?= $statusFilter === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending Approval</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : ''; ?>>Revoked / Inactive</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark btn-sm w-100 rounded-3">Filter</button>
        </div>
    </form>
</div>

<!-- Accounts Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Account Holder</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Policies v<?= e($activePolicyVer); ?></th>
                    <th>Created</th>
                    <th class="text-end">Access Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted small">No portal accounts match your filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($u['user_fullname']); ?></div>
                                <div class="small text-muted"><?= e($u['user_email']); ?> <?= !empty($u['user_phone']) ? ' • ' . e($u['user_phone']) : ''; ?></div>
                            </td>
                            <td>
                                <?php if ($u['user_type'] === 'caregiver'): ?>
                                    <span class="badge-soft badge-soft-primary"><i class="fas fa-user-nurse"></i> Staff</span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-indigo"><i class="fas fa-user"></i> Client</span>
                                <?php endif; ?>
                            </td>
                            <td><?= portal_status_badge($u['user_status']); ?></td>
                            <td class="small">
                                <?php if ($u['user_type'] === 'client'): ?>
                                    <span class="text-muted">N/A (Client)</span>
                                <?php elseif (!empty($u['policy_accepted_at'])): ?>
                                    <span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i>Accepted</span><br>
                                    <span class="text-muted" style="font-size: 0.74rem;"><?= date('M j, Y', strtotime($u['policy_accepted_at'])); ?></span>
                                <?php else: ?>
                                    <span class="text-warning fw-semibold"><i class="fas fa-clock me-1"></i>Not Yet Accepted</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?= date('M j, Y', strtotime($u['created_at'])); ?></td>
                            <td class="text-end text-nowrap">
                                <form method="POST" class="d-inline">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="user_action" value="update_status">
                                    <input type="hidden" name="target_user_id" value="<?= e($u['user_id']); ?>">
                                    <?php if ($u['user_status'] !== 'active'): ?>
                                        <input type="hidden" name="new_status" value="active">
                                        <button type="submit" class="btn btn-sm btn-success rounded-3">
                                            <i class="fas fa-check me-1"></i><?= $u['user_status'] === 'pending' ? 'Approve' : 'Reactivate'; ?>
                                        </button>
                                    <?php else: ?>
                                        <input type="hidden" name="new_status" value="inactive">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Revoke portal access for <?= e($u['user_fullname']); ?>?');">
                                            <i class="fas fa-ban me-1"></i>Revoke
                                        </button>
                                    <?php endif; ?>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 ms-1" data-bs-toggle="modal" data-bs-target="#resetPwModal"
                                        onclick="document.getElementById('resetUid').value='<?= e($u['user_id']); ?>'; document.getElementById('resetName').textContent='<?= e($u['user_fullname']); ?>';">
                                    <i class="fas fa-key"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create Account Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content rounded-4 border-0 shadow">
            <?= csrf_field(); ?>
            <input type="hidden" name="user_action" value="create_user">
            <div class="modal-header border-bottom">
                <h5 class="modal-title h6 fw-bold"><i class="fas fa-user-plus text-teal me-2"></i>Create Active Portal Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Account Role *</label>
                    <select name="user_type" class="form-select">
                        <option value="caregiver">Staff Member / Caregiver</option>
                        <option value="client">Client / Participant</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Full Legal Name *</label>
                    <input type="text" name="user_fullname" class="form-control" required placeholder="Full Name">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Address *</label>
                    <input type="email" name="user_email" class="form-control" required placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" name="user_phone" class="form-control" placeholder="(701) 555-0199">
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Temporary Password (min 8 chars) *</label>
                    <input type="text" name="user_password" class="form-control" required minlength="8" placeholder="Create strong password">
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light btn-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-teal btn-sm rounded-3">Create &amp; Activate Account</button>
            </div>
        </form>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPwModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content rounded-4 border-0 shadow">
            <?= csrf_field(); ?>
            <input type="hidden" name="user_action" value="reset_password">
            <input type="hidden" name="target_user_id" id="resetUid" value="">
            <div class="modal-header border-bottom">
                <h5 class="modal-title h6 fw-bold"><i class="fas fa-key text-teal me-2"></i>Reset Portal Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">Set a new login password for <strong id="resetName"></strong>:</p>
                <input type="text" name="new_password" class="form-control" required minlength="8" placeholder="New password (min 8 characters)">
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light btn-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-teal btn-sm rounded-3">Update Password</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
