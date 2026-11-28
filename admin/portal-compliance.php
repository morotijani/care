<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
if (!admin_is_logged_in()) {
    admin_login_redirect();
}
care_send_private_headers();
ensure_portal_schema($dbConnection);

$pageTitle = 'Compliance Agreements (CTFH-HR-FORM-001)';
$cat       = portal_compliance_agreement_catalog();

// Handle Management Completion (Sections 7 & 8)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mgmt_action'] ?? '') === 'complete_agreement') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_error'] = 'Security token expired.';
        redirect(PROOT . 'admin/portal-compliance');
    }

    $agId = trim((string)($_POST['agreement_id'] ?? ''));
    $rawAgStatus = (string)($_POST['agreement_status'] ?? 'completed_by_management');
    $newStatus   = in_array($rawAgStatus, ['completed_by_management', 'needs_revision'], true)
                   ? $rawAgStatus : 'completed_by_management';

    $checks = [];
    foreach ($cat['compliance_checks'] as $ckKey => $ckLabel) {
        $val = (string)($_POST['chk'][$ckKey] ?? 'Yes');
        $checks[$ckKey] = in_array($val, ['Yes', 'No', 'N/A'], true) ? $val : 'Yes';
    }

    $mgmtPayload = [
        'supervisor_name'      => trim((string)($_POST['supervisor_name'] ?? ($admin_data['user_fullname'] ?? 'Administrator'))),
        'supervisor_position'  => trim((string)($_POST['supervisor_position'] ?? 'Administrator / Supervisor')),
        'date_provided'        => trim((string)($_POST['date_provided'] ?? date('Y-m-d'))),
        'date_reviewed'        => trim((string)($_POST['date_reviewed'] ?? date('Y-m-d'))),
        'training_provided'    => trim((string)($_POST['training_provided'] ?? '')),
        'outstanding_needs'    => trim((string)($_POST['outstanding_needs'] ?? 'None')),
        'supervisor_signature' => trim((string)($_POST['supervisor_signature'] ?? ($admin_data['user_fullname'] ?? ''))),
        'supervisor_date'      => trim((string)($_POST['supervisor_date'] ?? date('Y-m-d'))),
        'checks'               => $checks,
        'reviewed_by'          => trim((string)($_POST['reviewed_by'] ?? ($admin_data['user_fullname'] ?? ''))),
        'reviewer_position'    => trim((string)($_POST['reviewer_position'] ?? 'Compliance Department')),
        'reviewer_signature'   => trim((string)($_POST['reviewer_signature'] ?? ($admin_data['user_fullname'] ?? ''))),
        'reviewer_date'        => trim((string)($_POST['reviewer_date'] ?? date('Y-m-d'))),
    ];

    $up = $dbConnection->prepare("
        UPDATE care_policy_agreements
        SET management_data_json = ?, status = ?, mgmt_completed_by = ?, mgmt_completed_at = NOW()
        WHERE agreement_id = ?
    ");
    $up->execute([
        json_encode($mgmtPayload, JSON_UNESCAPED_UNICODE),
        $newStatus,
        $mgmtPayload['reviewed_by'] ?: ($admin_data['user_fullname'] ?? 'Admin'),
        $agId,
    ]);

    portal_log_event($dbConnection, 'admin_complete_agreement', $_SESSION['CTFLHADMIN'] ?? 'admin', 'Completed Sections 7-8 for ' . $agId);
    $_SESSION['flash_success'] = 'Management Sections 7 & 8 saved! The finalized two-party Official PDF is now ready to print or download.';
    redirect(PROOT . 'admin/portal-compliance?view=' . urlencode($agId));
}

$viewId = trim((string)($_GET['view'] ?? ''));
$activeAgreement = null;
if ($viewId !== '') {
    $st = $dbConnection->prepare("SELECT * FROM care_policy_agreements WHERE agreement_id = ? LIMIT 1");
    $st->execute([$viewId]);
    $activeAgreement = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

$agreements = $dbConnection->query("
    SELECT * FROM care_policy_agreements
    ORDER BY FIELD(status, 'submitted_by_staff', 'needs_revision', 'completed_by_management'), created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?= $flash_user; ?>

<?php if ($activeAgreement):
    $sData = json_decode((string)$activeAgreement['staff_data_json'], true) ?: [];
    $mData = json_decode((string)$activeAgreement['management_data_json'], true) ?: [];
    $empIdPlain = care_decrypt_pii($activeAgreement['employee_id_enc'] ?? '');
?>
    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= PROOT; ?>admin/portal-compliance" class="btn btn-light border btn-sm rounded-3">
            <i class="fas fa-arrow-left me-1"></i>Back to All Agreements
        </a>
        <div class="d-flex gap-2">
            <a href="<?= PROOT; ?>portal/print-form?type=agreement&id=<?= urlencode($activeAgreement['agreement_id']); ?>" target="_blank" class="btn btn-teal btn-sm rounded-3">
                <i class="fas fa-file-pdf me-1"></i>Download / Print Official PDF
            </a>
            <?php if (!empty($activeAgreement['uploaded_vault_file'])): ?>
                <a href="<?= PROOT; ?>portal/document?vault_type=agreement&id=<?= urlencode($activeAgreement['agreement_id']); ?>&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="fas fa-paperclip me-1"></i>Download Uploaded Copy
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Staff Submitted Summary (Sections 1-6) -->
    <div class="card-modern p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0"><?= e($activeAgreement['employee_name']); ?> — CTFH-HR-FORM-001</h2>
                <div class="small text-muted">Submitted <?= date('F j, Y \a\t g:i A', strtotime($activeAgreement['created_at'])); ?> • Mode: <?= e($activeAgreement['submission_mode']); ?></div>
            </div>
            <?= portal_status_badge($activeAgreement['status']); ?>
        </div>

        <div class="row g-3 small bg-light rounded-3 p-3 mx-0">
            <div class="col-md-3"><strong>Job Title:</strong><br><?= e($activeAgreement['job_title'] ?: '—'); ?></div>
            <div class="col-md-3"><strong>Department:</strong><br><?= e($activeAgreement['department'] ?: '—'); ?></div>
            <div class="col-md-3"><strong>Employee ID (Decrypted):</strong><br><?= e($empIdPlain ?: '—'); ?></div>
            <div class="col-md-3"><strong>Policy Areas Checked:</strong><br><?= count((array)($sData['policy_areas'] ?? [])); ?> / 26</div>
            <div class="col-md-3"><strong>12 Declarations:</strong><br><?= !empty($sData['declarations_agreed']) ? '<span class="text-success fw-bold">Agreed</span>' : '—'; ?></div>
            <div class="col-md-3"><strong>WPC Med Initials:</strong><br><strong class="text-dark"><?= e($sData['wpc_initials'] ?? '—'); ?></strong></div>
            <div class="col-md-3"><strong>Employee Signature:</strong><br><em><?= e($sData['emp_signature_name'] ?? $activeAgreement['employee_name']); ?></em></div>
            <div class="col-md-3"><strong>Date Signed:</strong><br><?= e($sData['emp_signature_date'] ?? '—'); ?></div>
        </div>
    </div>

    <!-- Management Sections 7 & 8 Form -->
    <form method="POST" class="card-modern p-4 mb-4">
        <?= csrf_field(); ?>
        <input type="hidden" name="mgmt_action" value="complete_agreement">
        <input type="hidden" name="agreement_id" value="<?= e($activeAgreement['agreement_id']); ?>">

        <h3 class="h6 fw-bold text-uppercase mb-3" style="color: #0d9488;">Section 7 — Supervisor / Trainer Confirmation (Management)</h3>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Supervisor / Trainer Name *</label>
                <input type="text" name="supervisor_name" class="form-control form-control-sm" required value="<?= e($mData['supervisor_name'] ?? ($admin_data['user_fullname'] ?? 'Abdul Rahman Dauda')); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Position *</label>
                <input type="text" name="supervisor_position" class="form-control form-control-sm" required value="<?= e($mData['supervisor_position'] ?? 'Administrator / Supervisor'); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Policies Provided</label>
                <input type="date" name="date_provided" class="form-control form-control-sm" value="<?= e($mData['date_provided'] ?? date('Y-m-d', strtotime($activeAgreement['created_at']))); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date Reviewed</label>
                <input type="date" name="date_reviewed" class="form-control form-control-sm" value="<?= e($mData['date_reviewed'] ?? date('Y-m-d')); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Training or Explanation Provided</label>
                <textarea name="training_provided" rows="2" class="form-control form-control-sm"><?= e($mData['training_provided'] ?? 'Reviewed agency Policies & Procedures Manual v1.0, WPC medication boundaries, EVV, and mandatory reporting.'); ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Outstanding Questions / Training Needs</label>
                <textarea name="outstanding_needs" rows="2" class="form-control form-control-sm"><?= e($mData['outstanding_needs'] ?? 'None'); ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Supervisor / Trainer Electronic Signature *</label>
                <input type="text" name="supervisor_signature" class="form-control form-control-sm" required value="<?= e($mData['supervisor_signature'] ?? ($admin_data['user_fullname'] ?? '')); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Signature Date</label>
                <input type="date" name="supervisor_date" class="form-control form-control-sm" value="<?= e($mData['supervisor_date'] ?? date('Y-m-d')); ?>">
            </div>
        </div>

        <h3 class="h6 fw-bold text-uppercase mb-3" style="color: #0d9488;">Section 8 — Compliance Department Record (7 Verification Items)</h3>
        <div class="table-responsive border rounded-3 mb-4">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr class="small">
                        <th>Verification Requirement</th>
                        <th style="width: 180px;">Determination</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $savedChecks = (array)($mData['checks'] ?? []);
                    foreach ($cat['compliance_checks'] as $ckKey => $ckLabel):
                        $curVal = $savedChecks[$ckKey] ?? 'Yes';
                    ?>
                        <tr>
                            <td class="small fw-medium ps-3"><?= e($ckLabel); ?></td>
                            <td class="pe-3">
                                <select name="chk[<?= e($ckKey); ?>]" class="form-select form-select-sm">
                                    <option value="Yes" <?= $curVal === 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                    <option value="No" <?= $curVal === 'No' ? 'selected' : ''; ?>>No</option>
                                    <option value="N/A" <?= $curVal === 'N/A' ? 'selected' : ''; ?>>N/A</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Reviewed By *</label>
                <input type="text" name="reviewed_by" class="form-control form-control-sm" required value="<?= e($mData['reviewed_by'] ?? ($admin_data['user_fullname'] ?? 'Dr Adeyinka Adejugbe')); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Position</label>
                <input type="text" name="reviewer_position" class="form-control form-control-sm" value="<?= e($mData['reviewer_position'] ?? 'Compliance Department'); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Compliance Signature *</label>
                <input type="text" name="reviewer_signature" class="form-control form-control-sm" required value="<?= e($mData['reviewer_signature'] ?? ($admin_data['user_fullname'] ?? '')); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Date</label>
                <input type="date" name="reviewer_date" class="form-control form-control-sm" value="<?= e($mData['reviewer_date'] ?? date('Y-m-d')); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Completion Status</label>
                <select name="agreement_status" class="form-select form-select-sm">
                    <option value="completed_by_management" <?= $activeAgreement['status'] !== 'needs_revision' ? 'selected' : ''; ?>>Completed by Management (Finalize)</option>
                    <option value="needs_revision" <?= $activeAgreement['status'] === 'needs_revision' ? 'selected' : ''; ?>>Return for Staff Revision</option>
                </select>
            </div>
            <div class="col-md-8 text-md-end">
                <button type="submit" class="btn btn-teal rounded-3 px-4">
                    <i class="fas fa-check-double me-2"></i>Save Management Sections 7 &amp; 8 &amp; Finalize
                </button>
            </div>
        </div>
    </form>

<?php else: ?>
    <!-- List of All Submitted Compliance Agreements -->
    <div class="card-modern overflow-hidden">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold mb-0">Employee Policy Acknowledgements &amp; Compliance Agreements (CTFH-HR-FORM-001)</h2>
                <div class="small text-muted">Review staff-signed agreements, complete Management Sections 7 &amp; 8, and download finalized Official PDFs.</div>
            </div>
            <span class="badge-soft badge-soft-primary"><?= count($agreements); ?> total</span>
        </div>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Position / Dept</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Management Sign-Off</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($agreements)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted small">No staff Compliance Agreements submitted yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($agreements as $ag): ?>
                            <tr>
                                <td class="fw-bold"><?= e($ag['employee_name']); ?></td>
                                <td>
                                    <div><?= e($ag['job_title'] ?: 'Uploaded PDF'); ?></div>
                                    <div class="small text-muted"><?= e($ag['department'] ?: '—'); ?></div>
                                </td>
                                <td class="small text-muted"><?= date('M j, Y g:i A', strtotime($ag['created_at'])); ?></td>
                                <td><?= portal_status_badge($ag['status']); ?></td>
                                <td class="small text-muted"><?= !empty($ag['mgmt_completed_by']) ? e($ag['mgmt_completed_by']) : 'Pending Sections 7 & 8'; ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= PROOT; ?>admin/portal-compliance?view=<?= urlencode($ag['agreement_id']); ?>" class="btn btn-sm btn-teal rounded-3">
                                        <i class="fas fa-pen-to-square me-1"></i><?= $ag['status'] === 'completed_by_management' ? 'View / Edit' : 'Complete Sec. 7–8'; ?>
                                    </a>
                                    <a href="<?= PROOT; ?>portal/print-form?type=agreement&id=<?= urlencode($ag['agreement_id']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 ms-1" title="Official PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
