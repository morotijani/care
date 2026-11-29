<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();
$portalUser = portal_require_auth($dbConnection, ['caregiver', 'client']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$isStaff   = ($portalUser['user_type'] === 'caregiver');
$pageTitle = $isStaff ? 'Staff Portal Dashboard' : 'Client Portal Dashboard';

// Load user-specific stats
$activePolicyVer = portal_current_policy_version();
$policyAcc       = $isStaff ? portal_get_policy_acceptance($dbConnection, $portalUser['user_id'], $activePolicyVer) : null;

$latestAgreement = null;
$myMarCount      = 0;
$trainingDone    = false;
if ($isStaff) {
    $st = $dbConnection->prepare("SELECT * FROM care_policy_agreements WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $st->execute([$portalUser['user_id']]);
    $latestAgreement = $st->fetch(PDO::FETCH_ASSOC) ?: null;

    $st = $dbConnection->prepare("SELECT COUNT(*) FROM care_mar_records WHERE staff_user_id = ?");
    $st->execute([$portalUser['user_id']]);
    $myMarCount = (int)$st->fetchColumn();

    $st = $dbConnection->prepare("SELECT id FROM care_training_completions WHERE user_id = ? AND resource_key = 'mod06_medication_training' LIMIT 1");
    $st->execute([$portalUser['user_id']]);
    $trainingDone = (bool)$st->fetchColumn();
}

$st = $dbConnection->prepare("SELECT * FROM care_portal_form_submissions WHERE submitted_by_user_id = ? ORDER BY created_at DESC LIMIT 8");
$st->execute([$portalUser['user_id']]);
$recentForms = $st->fetchAll(PDO::FETCH_ASSOC);

$st = $dbConnection->prepare("SELECT COUNT(*) FROM care_portal_form_submissions WHERE submitted_by_user_id = ?");
$st->execute([$portalUser['user_id']]);
$totalMyForms = (int)$st->fetchColumn();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<div class="card-modern p-4 mb-4" style="background: linear-gradient(135deg, #0f172a 0%, #115e59 65%, #0d9488 100%); color: #fff; border: 0;">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 mb-2">
                <i class="fas fa-user-check me-1"></i><?= e($portalUser['role_label']); ?> Account
            </span>
            <h2 class="h4 fw-bold mb-1">Welcome, <?= e($portalUser['user_fullname']); ?></h2>
            <p class="mb-0 small opacity-75">
                <?php if ($isStaff): ?>
                    Your Policies &amp; Procedures (v<?= e($activePolicyVer); ?> • 51 Policies) acceptance is on file. You have full access to Compliance Agreements, Staff &amp; Participant File Forms, Daily MAR Charting, and the Medication Training Hub.
                <?php else: ?>
                    Welcome to your secure Care That Feels Like Home Client Portal. Complete and sign your admission, rights, consent, feedback, or incident forms digitally or upload signed PDFs.
                <?php endif; ?>
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <?php if ($isStaff): ?>
                <a href="<?= PROOT; ?>portal/mar" class="btn btn-light fw-semibold rounded-3 me-2">
                    <i class="fas fa-pills text-teal me-1"></i>Chart Daily MAR
                </a>
                <a href="<?= PROOT; ?>portal/compliance-agreement" class="btn btn-outline-light rounded-3">
                    <i class="fas fa-file-signature me-1"></i>Agreement
                </a>
            <?php else: ?>
                <a href="<?= PROOT; ?>portal/client-forms" class="btn btn-light fw-semibold rounded-3">
                    <i class="fas fa-file-pen text-teal me-1"></i>Open Client File Forms
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($isStaff): ?>
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge-soft badge-soft-success"><i class="fas fa-check-circle"></i> Accepted</span>
                    <i class="fas fa-book-medical text-teal fs-4"></i>
                </div>
                <div class="fw-bold text-dark">Policies &amp; Procedures</div>
                <div class="small text-muted mb-2">Signed <?= $policyAcc ? date('M j, Y', strtotime($policyAcc['accepted_at'])) : '—'; ?></div>
                <a href="<?= PROOT; ?>portal/policies" class="small fw-semibold text-teal text-decoration-none">Read or Download PDF <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <?= $latestAgreement ? portal_status_badge($latestAgreement['status']) : '<span class="badge-soft badge-soft-warning"><i class="fas fa-exclamation-circle"></i> Not Submitted</span>'; ?>
                    <i class="fas fa-file-signature text-teal fs-4"></i>
                </div>
                <div class="fw-bold text-dark">Compliance Agreement</div>
                <div class="small text-muted mb-2">CTFH-HR-FORM-001 (Two-Party)</div>
                <a href="<?= PROOT; ?>portal/compliance-agreement" class="small fw-semibold text-teal text-decoration-none">
                    <?= $latestAgreement ? 'View / Print Agreement' : 'Complete Now'; ?> <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge-soft badge-soft-primary"><?= $myMarCount; ?> Record(s)</span>
                    <i class="fas fa-pills text-teal fs-4"></i>
                </div>
                <div class="fw-bold text-dark">Daily MAR Charting</div>
                <div class="small text-muted mb-2">CTFLH-MAR-01 &amp; Competency</div>
                <a href="<?= PROOT; ?>portal/mar" class="small fw-semibold text-teal text-decoration-none">Open MAR Charting <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <?= $trainingDone ? '<span class="badge-soft badge-soft-success"><i class="fas fa-award"></i> Attested</span>' : '<span class="badge-soft badge-soft-info"><i class="fas fa-book-open"></i> Open</span>'; ?>
                    <i class="fas fa-graduation-cap text-teal fs-4"></i>
                </div>
                <div class="fw-bold text-dark">Training &amp; Resources</div>
                <div class="small text-muted mb-2">NDCPD MOD-06 + Staff Sharing</div>
                <a href="<?= PROOT; ?>portal/training" class="small fw-semibold text-teal text-decoration-none">Open Training Hub <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card-modern p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-3 bg-teal-soft p-3"><i class="fas fa-id-card-clip fs-4"></i></div>
                        <div>
                            <h3 class="h6 fw-bold mb-0">Staff Individual Personnel &amp; EVV Forms</h3>
                            <span class="small text-muted">38 Official Agency Forms (FORM 00.01–12.01 &amp; EVV-A/B/C)</span>
                        </div>
                    </div>
                    <p class="small text-muted mb-3">Fill out timesheets, leave requests, EVV daily checklists &amp; manual correction forms, credentials, HIPAA acknowledgments, or incident forms digitally—or upload signed PDF copies.</p>
                </div>
                <div>
                    <a href="<?= PROOT; ?>portal/staff-forms" class="btn btn-teal btn-sm rounded-3">Open Staff Forms (38)</a>
                    <a href="<?= PROOT; ?>portal/document?doc=staff_forms&download=1" class="btn btn-outline-secondary btn-sm rounded-3 ms-1"><i class="fas fa-download me-1"></i>Blank Packet PDF</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-modern p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-3 bg-teal-soft p-3"><i class="fas fa-folder-open fs-4"></i></div>
                        <div>
                            <h3 class="h6 fw-bold mb-0">Participant / Client File Forms</h3>
                            <span class="small text-muted">29 Official Agency Forms (01-A – 10-B &amp; AG-01)</span>
                        </div>
                    </div>
                    <p class="small text-muted mb-3">Complete daily service delivery notes, medication reconciliation, controlled med counts, care plans, incident reports, and file checklists.</p>
                </div>
                <div>
                    <a href="<?= PROOT; ?>portal/client-forms" class="btn btn-teal btn-sm rounded-3">Open Participant Forms (29)</a>
                    <a href="<?= PROOT; ?>portal/document?doc=client_forms&download=1" class="btn btn-outline-secondary btn-sm rounded-3 ms-1"><i class="fas fa-download me-1"></i>Blank Packet PDF</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <div class="card-modern p-4 h-100">
                <h3 class="h6 fw-bold mb-2"><i class="fas fa-file-pen text-teal me-2"></i>Your Client File Forms</h3>
                <p class="small text-muted mb-3">You can complete and electronically sign the following participant forms right here—or download the blank PDF packet, fill it offline, and upload your signed copy securely:</p>
                <ul class="small text-secondary mb-3">
                    <li><strong>01-B</strong> — Admission and Intake Form</li>
                    <li><strong>08-B</strong> — Participant Rights and Service Consent</li>
                    <li><strong>08-C</strong> — Consent to Share Information (Release of Information)</li>
                    <li><strong>07-B</strong> — Incident or Complaint Report</li>
                    <li><strong>10-B</strong> — Participant Review, Monitoring &amp; Satisfaction Feedback</li>
                </ul>
                <a href="<?= PROOT; ?>portal/client-forms" class="btn btn-teal btn-sm rounded-3"><i class="fas fa-arrow-right me-1"></i>Fill Out a Form</a>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card-modern p-4 h-100">
                <h3 class="h6 fw-bold mb-2"><i class="fas fa-shield-heart text-teal me-2"></i>Your Submissions</h3>
                <div class="display-6 fw-bold text-dark mb-1"><?= $totalMyForms; ?></div>
                <p class="small text-muted mb-3">Total forms submitted through your encrypted client portal account.</p>
                <div class="bg-light rounded-3 p-3 small text-muted">
                    <i class="fas fa-lock text-teal me-1"></i>All sensitive identifiers and uploaded documents are encrypted with AES-256-GCM and accessible only to you and authorized Care That Feels Like Home administrators.
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Recent Form Submissions -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h3 class="h6 fw-bold mb-0"><i class="fas fa-clock-rotate-left text-teal me-2"></i>Your Recent Form Submissions</h3>
        <span class="small text-muted"><?= $totalMyForms; ?> total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Form</th>
                    <th>Subject</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($recentForms)): ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted small">No forms submitted yet. Use the sidebar menu to open and submit a form.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($recentForms as $rf): ?>
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border me-1"><?= e($rf['form_code']); ?></span>
                            <span class="fw-semibold"><?= e($rf['form_title']); ?></span>
                        </td>
                        <td><?= e($rf['subject_name']); ?></td>
                        <td><span class="small text-muted text-capitalize"><?= e(str_replace('_', ' ', $rf['submission_mode'])); ?></span></td>
                        <td><?= portal_status_badge($rf['status']); ?></td>
                        <td class="small text-muted"><?= date('M j, Y g:i A', strtotime($rf['created_at'])); ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= PROOT; ?>portal/print-form?type=form&id=<?= urlencode($rf['submission_id']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3" title="View / Print Official PDF">
                                <i class="fas fa-file-pdf me-1"></i>Official PDF
                            </a>
                            <?php if (!empty($rf['uploaded_vault_file'])): ?>
                                <a href="<?= PROOT; ?>portal/document?vault_type=form&id=<?= urlencode($rf['submission_id']); ?>&download=1" class="btn btn-sm btn-outline-secondary rounded-3" title="Download Uploaded File">
                                    <i class="fas fa-paperclip"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
