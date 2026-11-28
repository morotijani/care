<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();

$portalUser = portal_require_auth($dbConnection, ['caregiver']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$pageTitle = 'Employee Policy Acknowledgement & Compliance Agreement';
$catalog   = portal_compliance_agreement_catalog();
$errorMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit_agreement') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and try again.';
    } else {
        $rawMode      = (string)($_POST['submission_mode'] ?? 'digital');
        $mode         = in_array($rawMode, ['digital', 'uploaded_pdf', 'both'], true) ? $rawMode : 'digital';
        $empName      = trim((string)($_POST['employee_name'] ?? $portalUser['user_fullname']));
        $jobTitle     = trim((string)($_POST['job_title'] ?? ''));
        $department   = trim((string)($_POST['department'] ?? ''));
        $employeeId   = trim((string)($_POST['employee_id'] ?? ''));
        $dateEmployed = trim((string)($_POST['date_of_employment'] ?? ''));
        $effDate      = trim((string)($_POST['effective_date'] ?? date('Y-m-d')));

        $checkedAreas = array_map('intval', (array)($_POST['policy_areas'] ?? []));
        $declAgreed   = isset($_POST['declarations_agreed']) && $_POST['declarations_agreed'] === '1';
        $wpcAgreed    = isset($_POST['wpc_agreed']) && $_POST['wpc_agreed'] === '1';
        $wpcInitials  = strtoupper(trim((string)($_POST['wpc_initials'] ?? '')));

        $supContact   = trim((string)($_POST['designated_supervisor'] ?? ''));
        $compContact  = trim((string)($_POST['compliance_contact'] ?? 'Dr Adeyinka Adejugbe (Compliance Director)'));
        $repPhoneMail = trim((string)($_POST['reporting_contact_info'] ?? ''));

        $empSigName   = trim((string)($_POST['emp_signature_name'] ?? ''));
        $empSigDate   = trim((string)($_POST['emp_signature_date'] ?? date('Y-m-d')));

        // Handle optional uploaded signed PDF into AES-256-GCM encrypted vault
        $vaultRef = care_store_portal_upload('signed_pdf_upload');
        if ($vaultRef === false) {
            $errorMsg = 'Invalid file upload. Please upload a valid PDF, JPG, PNG, or DOC/DOCX file under 15 MB.';
        } elseif (($mode === 'uploaded_pdf' || $mode === 'both') && $vaultRef === null) {
            $errorMsg = 'Please attach your completed signed PDF file when using the Upload option.';
        } elseif ($empName === '') {
            $errorMsg = 'Employee Full Name is required.';
        } elseif ($mode !== 'uploaded_pdf') {
            if ($jobTitle === '' || $department === '') {
                $errorMsg = 'Please complete Section 1 (Job Title/Position and Department/Service Area).';
            } elseif (count($checkedAreas) < 26) {
                $errorMsg = 'Please review and check all 26 Policy Areas in Section 2 before signing.';
            } elseif (!$declAgreed) {
                $errorMsg = 'Please confirm the 12-item Employee Compliance Declaration in Section 3.';
            } elseif (!$wpcAgreed || strlen($wpcInitials) < 2) {
                $errorMsg = 'Please acknowledge Section 4 (WPC Medication Assistance) and enter your initials.';
            } elseif (strlen($empSigName) < 3) {
                $errorMsg = 'Please type your full legal name as your electronic signature in Section 6.';
            }
        }

        if ($errorMsg === '') {
            $staffData = [
                'employee_name'         => $empName,
                'job_title'             => $jobTitle,
                'department'            => $department,
                'date_of_employment'    => $dateEmployed,
                'effective_date'        => $effDate,
                'policy_areas'          => $checkedAreas,
                'declarations_agreed'   => $declAgreed,
                'wpc_agreed'            => $wpcAgreed,
                'wpc_initials'          => $wpcInitials,
                'designated_supervisor' => $supContact,
                'compliance_contact'    => $compContact,
                'reporting_contact_info'=> $repPhoneMail,
                'emp_signature_name'    => $empSigName !== '' ? $empSigName : $empName,
                'emp_signature_date'    => $empSigDate !== '' ? $empSigDate : date('Y-m-d'),
                'signed_ip'             => care_client_ip(),
            ];

            $agreementUuid = guidv4();
            $stmt = $dbConnection->prepare("
                INSERT INTO care_policy_agreements (
                    agreement_id, user_id, employee_name, employee_id_enc, job_title, department,
                    status, submission_mode, staff_data_json, uploaded_vault_file, staff_signed_at
                ) VALUES (?, ?, ?, ?, ?, ?, 'submitted_by_staff', ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $agreementUuid,
                $portalUser['user_id'],
                $empName,
                care_encrypt_pii($employeeId),
                $jobTitle,
                $department,
                $mode,
                json_encode($staffData, JSON_UNESCAPED_UNICODE),
                $vaultRef,
            ]);

            portal_log_event($dbConnection, 'agreement_submitted', $portalUser['user_id'], 'CTFH-HR-FORM-001 (' . $mode . ')');
            $_SESSION['flash_success'] = 'Your Employee Policy Acknowledgement & Compliance Agreement (CTFH-HR-FORM-001) has been submitted to Management for Sections 7 & 8 completion!';
            redirect(PROOT . 'portal/compliance-agreement');
        }
    }
}

// Fetch user's submitted agreements
$stmt = $dbConnection->prepare("SELECT * FROM care_policy_agreements WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$portalUser['user_id']]);
$myAgreements = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<!-- Dual-Mode Banner & Blank PDF Download -->
<div class="card-modern p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge-soft badge-soft-primary mb-2"><?= e($catalog['ref_code']); ?> • <?= e($catalog['version']); ?></span>
            <h2 class="h5 fw-bold mb-1">Employee Policy Acknowledgement &amp; Compliance Agreement</h2>
            <p class="small text-muted mb-0">
                Complete <strong>Sections 1–6</strong> below and submit. Once received, Care That Feels Like Home Management will complete <strong>Sections 7 &amp; 8</strong> (Supervisor Confirmation &amp; Compliance Verification), and you will be able to download the finalized two-party official PDF.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="<?= PROOT; ?>portal/document?doc=compliance_agreement&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="fas fa-download me-1"></i>Download Blank Original PDF
            </a>
        </div>
    </div>
</div>

<!-- Submitted Agreements History -->
<?php if (!empty($myAgreements)): ?>
    <div class="card-modern overflow-hidden mb-4">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h3 class="h6 fw-bold mb-0"><i class="fas fa-list-check text-teal me-2"></i>Your Submitted Agreements</h3>
            <span class="small text-muted"><?= count($myAgreements); ?> record(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Submitted</th>
                        <th>Position / Dept</th>
                        <th>Mode</th>
                        <th>Two-Party Status</th>
                        <th>Management Sign-Off</th>
                        <th class="text-end">Official PDF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myAgreements as $ag): ?>
                        <tr>
                            <td class="small"><?= date('M j, Y g:i A', strtotime($ag['created_at'])); ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($ag['job_title'] ?: 'Uploaded PDF'); ?></div>
                                <div class="small text-muted"><?= e($ag['department'] ?: '—'); ?></div>
                            </td>
                            <td class="small text-capitalize"><?= e(str_replace('_', ' ', $ag['submission_mode'])); ?></td>
                            <td><?= portal_status_badge($ag['status']); ?></td>
                            <td class="small text-muted">
                                <?php if (!empty($ag['mgmt_completed_at'])): ?>
                                    <span class="text-success fw-semibold"><?= e($ag['mgmt_completed_by']); ?></span><br>
                                    <?= date('M j, Y', strtotime($ag['mgmt_completed_at'])); ?>
                                <?php else: ?>
                                    Pending Sections 7 &amp; 8
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= PROOT; ?>portal/print-form?type=agreement&id=<?= urlencode($ag['agreement_id']); ?>" target="_blank" class="btn btn-sm btn-teal rounded-3">
                                    <i class="fas fa-file-pdf me-1"></i>Official PDF
                                </a>
                                <?php if (!empty($ag['uploaded_vault_file'])): ?>
                                    <a href="<?= PROOT; ?>portal/document?vault_type=agreement&id=<?= urlencode($ag['agreement_id']); ?>&download=1" class="btn btn-sm btn-outline-secondary rounded-3" title="Download Uploaded Copy">
                                        <i class="fas fa-paperclip"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($errorMsg !== ''): ?>
    <div class="alert alert-danger border-0 rounded-3 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($errorMsg); ?></div>
<?php endif; ?>

<!-- Main Interactive Form (Sections 1-6 + Optional Upload) -->
<form method="POST" enctype="multipart/form-data" id="agreementForm">
    <?= csrf_field(); ?>
    <input type="hidden" name="action" value="submit_agreement">

    <!-- Submission Mode Selector -->
    <div class="card-modern p-4 mb-4">
        <label class="form-label fw-bold text-dark mb-2"><i class="fas fa-sliders text-teal me-2"></i>How would you like to submit CTFH-HR-FORM-001?</label>
        <div class="row g-2">
            <div class="col-md-4">
                <label class="border rounded-3 p-3 d-block h-100 cursor-pointer bg-light">
                    <input type="radio" name="submission_mode" value="digital" class="form-check-input me-2" checked onchange="toggleAgreementMode()">
                    <strong>Fill Digitally Online</strong>
                    <div class="small text-muted mt-1">Complete Sections 1–6 online; generates exact-layout Official PDF.</div>
                </label>
            </div>
            <div class="col-md-4">
                <label class="border rounded-3 p-3 d-block h-100 cursor-pointer bg-light">
                    <input type="radio" name="submission_mode" value="both" class="form-check-input me-2" onchange="toggleAgreementMode()">
                    <strong>Digital + Attach Signed PDF</strong>
                    <div class="small text-muted mt-1">Fill online AND attach a scanned/signed PDF copy to the vault.</div>
                </label>
            </div>
            <div class="col-md-4">
                <label class="border rounded-3 p-3 d-block h-100 cursor-pointer bg-light">
                    <input type="radio" name="submission_mode" value="uploaded_pdf" class="form-check-input me-2" onchange="toggleAgreementMode()">
                    <strong>Upload Signed Blank PDF Only</strong>
                    <div class="small text-muted mt-1">Download blank PDF above, sign offline, and upload encrypted copy.</div>
                </label>
            </div>
        </div>

        <div id="uploadPdfSection" class="mt-3 p-3 rounded-3 border bg-white d-none">
            <label class="form-label small fw-bold text-dark"><i class="fas fa-lock text-teal me-1"></i>Attach Signed CTFH-HR-FORM-001 Document (AES-256-GCM Encrypted Upload)</label>
            <input type="file" name="signed_pdf_upload" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <div class="form-text">Accepted formats: PDF, JPG, PNG, DOC, DOCX (Max 15 MB). Stored encrypted in the non-public portal vault.</div>
        </div>
    </div>

    <!-- Section 1: Employee Information -->
    <div class="card-modern p-4 mb-4">
        <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Section 1 — Employee Information</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Employee Full Name *</label>
                <input type="text" name="employee_name" class="form-control" required value="<?= e($_POST['employee_name'] ?? $portalUser['user_fullname']); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Job Title / Position *</label>
                <input type="text" name="job_title" class="form-control digital-req" value="<?= e($_POST['job_title'] ?? ''); ?>" placeholder="e.g., Direct Support Professional / QSP / CNA">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Department / Service Area *</label>
                <input type="text" name="department" class="form-control digital-req" value="<?= e($_POST['department'] ?? 'Home Care Services'); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Employee ID <span class="text-muted">(Encrypted)</span></label>
                <input type="text" name="employee_id" class="form-control" value="<?= e($_POST['employee_id'] ?? ''); ?>" placeholder="Optional ID #">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date of Employment</label>
                <input type="date" name="date_of_employment" class="form-control" value="<?= e($_POST['date_of_employment'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Effective Date</label>
                <input type="date" name="effective_date" class="form-control" value="<?= e($_POST['effective_date'] ?? date('Y-m-d')); ?>">
            </div>
        </div>
    </div>

    <!-- Digital Sections 2-6 Wrapper -->
    <div id="digitalSectionsWrapper">
        <!-- Section 2: 26 Policy Areas -->
        <div class="card-modern p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h3 class="h6 fw-bold text-teal text-uppercase mb-0">Section 2 — Core Policy Areas Reviewed (All 26 Required)</h3>
                    <div class="small text-muted">Check each policy area confirming receipt, review, and understanding.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-3" onclick="checkAllPolicyAreas()">
                    <i class="fas fa-check-double me-1"></i>Mark All 26 Reviewed
                </button>
            </div>
            <div class="row g-2">
                <?php
                $postedAreas = array_map('intval', (array)($_POST['policy_areas'] ?? []));
                foreach ($catalog['policy_areas'] as $num => $label):
                ?>
                    <div class="col-md-6">
                        <label class="d-flex align-items-start gap-2 p-2 px-3 rounded-3 border bg-light bg-opacity-50 small h-100">
                            <input type="checkbox" name="policy_areas[]" value="<?= $num; ?>" class="form-check-input mt-1 policy-area-chk" <?= in_array($num, $postedAreas, true) ? 'checked' : ''; ?>>
                            <span><strong><?= $num; ?>.</strong> <?= e($label); ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section 3: 12-Item Employee Compliance Declaration -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Section 3 — Employee Compliance Declaration (12 Statements)</h3>
            <ol class="small text-secondary mb-3" style="line-height: 1.65;">
                <?php foreach ($catalog['declarations'] as $declText): ?>
                    <li class="mb-2"><?= e($declText); ?></li>
                <?php endforeach; ?>
            </ol>
            <div class="form-check bg-light rounded-3 p-3 ps-5">
                <input class="form-check-input" type="checkbox" name="declarations_agreed" value="1" id="declAgreedChk" <?= !empty($_POST['declarations_agreed']) ? 'checked' : ''; ?>>
                <label class="form-check-label small fw-bold text-dark" for="declAgreedChk">
                    I affirm and agree to all twelve (12) Compliance Declaration statements above. *
                </label>
            </div>
        </div>

        <!-- Section 4: Special Acknowledgement — WPC Medication Assistance -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-2">Section 4 — Special Acknowledgement: WPC Medication Assistance &amp; Self-Administration</h3>
            <div class="alert alert-info border-0 rounded-3 small mb-3">
                <div class="fw-bold mb-1">Four (4) Permitted WPC Medication Assistance Activities ONLY:</div>
                <ul class="mb-0 ps-3">
                    <?php foreach ($catalog['wpc_permitted'] as $perm): ?>
                        <li><?= e($perm); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <ul class="small text-secondary mb-3" style="line-height: 1.6;">
                <?php foreach ($catalog['wpc_acknowledgements'] as $ack): ?>
                    <li class="mb-1"><?= e($ack); ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="row g-3 align-items-center bg-light rounded-3 p-3 mx-0">
                <div class="col-md-8">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="wpc_agreed" value="1" id="wpcAgreedChk" <?= !empty($_POST['wpc_agreed']) ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-bold text-dark" for="wpcAgreedChk">
                            I understand and agree to stay strictly within WPC Medication Assistance boundaries unless formally delegated by an RN. *
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Employee Initials *</label>
                    <input type="text" name="wpc_initials" class="form-control text-uppercase fw-bold" maxlength="8" placeholder="e.g., JD" value="<?= e($_POST['wpc_initials'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <!-- Section 5: Reporting & Non-Retaliation -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-2">Section 5 — Reporting Channels &amp; Non-Retaliation</h3>
            <p class="small text-muted mb-3">
                Care That Feels Like Home strictly prohibits retaliation against any employee who reports suspected FWA, abuse/neglect, medication concerns, or compliance issues in good faith.
            </p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Designated Supervisor</label>
                    <input type="text" name="designated_supervisor" class="form-control" value="<?= e($_POST['designated_supervisor'] ?? 'Abdul Rahman Dauda (Administrator)'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Compliance Contact</label>
                    <input type="text" name="compliance_contact" class="form-control" value="<?= e($_POST['compliance_contact'] ?? 'Dr Adeyinka Adejugbe (Compliance Director)'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Reporting Telephone / Email</label>
                    <input type="text" name="reporting_contact_info" class="form-control" value="<?= e($_POST['reporting_contact_info'] ?? 'info@carethatfeelslikehome.com'); ?>">
                </div>
            </div>
        </div>

        <!-- Section 6: Employee Declaration & Signature -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Section 6 — Employee Signature &amp; Declaration</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Employee Electronic Signature (Type Full Legal Name) *</label>
                    <input type="text" name="emp_signature_name" class="form-control" value="<?= e($_POST['emp_signature_name'] ?? $portalUser['user_fullname']); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Signature Date *</label>
                    <input type="date" name="emp_signature_date" class="form-control" value="<?= e($_POST['emp_signature_date'] ?? date('Y-m-d')); ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="small text-muted bg-light rounded-3 p-2 w-100 text-center">
                        <i class="fas fa-user-shield text-teal me-1"></i>Sections 7 &amp; 8 completed by Management upon receipt.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="<?= PROOT; ?>portal/dashboard" class="btn btn-light border rounded-3 px-4">Cancel</a>
        <button type="submit" class="btn btn-teal rounded-3 px-4 py-2">
            <i class="fas fa-paper-plane me-2"></i>Submit Compliance Agreement to Management
        </button>
    </div>
</form>

<script>
    function checkAllPolicyAreas() {
        document.querySelectorAll('.policy-area-chk').forEach(function (cb) { cb.checked = true; });
    }
    function toggleAgreementMode() {
        var selected = document.querySelector('input[name="submission_mode"]:checked');
        var mode = selected ? selected.value : 'digital';
        var uploadBox = document.getElementById('uploadPdfSection');
        var digitalWrap = document.getElementById('digitalSectionsWrapper');

        uploadBox.classList.toggle('d-none', mode === 'digital');
        digitalWrap.classList.toggle('d-none', mode === 'uploaded_pdf');
    }
    toggleAgreementMode();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
