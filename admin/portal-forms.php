<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
if (!admin_is_logged_in()) {
    admin_login_redirect();
}
care_send_private_headers();
ensure_portal_schema($dbConnection);

$pageTitle = 'Client & Staff Portal Forms';

// Handle Admin Counter-Sign / Review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['review_action'] ?? '') === 'review_form') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_error'] = 'Security token expired.';
        redirect(PROOT . 'admin/portal-forms');
    }
    $subId  = trim((string)($_POST['submission_id'] ?? ''));
    $rawRevStatus = (string)($_POST['review_status'] ?? 'approved');
    $status       = in_array($rawRevStatus, ['reviewed', 'approved', 'needs_revision'], true) ? $rawRevStatus : 'approved';
    $revSig = trim((string)($_POST['reviewer_signature'] ?? ($admin_data['user_fullname'] ?? 'Administrator')));
    $notes  = trim((string)($_POST['reviewer_notes'] ?? ''));

    $up = $dbConnection->prepare("
        UPDATE care_portal_form_submissions
        SET status = ?, reviewer_name = ?, reviewer_signature = ?, reviewer_notes = ?, reviewed_at = NOW()
        WHERE submission_id = ?
    ");
    $up->execute([$status, $admin_data['user_fullname'] ?? 'Administrator', $revSig, $notes, $subId]);
    portal_log_event($dbConnection, 'admin_review_form', $_SESSION['CTFLHADMIN'] ?? 'admin', 'Form ' . $subId . ' => ' . $status);
    $_SESSION['flash_success'] = 'Form review and counter-signature saved!';
    redirect(PROOT . 'admin/portal-forms?view=' . urlencode($subId));
}

$viewId = trim((string)($_GET['view'] ?? ''));
$activeForm = null;
if ($viewId !== '') {
    $st = $dbConnection->prepare("SELECT * FROM care_portal_form_submissions WHERE submission_id = ? LIMIT 1");
    $st->execute([$viewId]);
    $activeForm = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

$rawCat       = (string)($_GET['cat'] ?? 'all');
$rawSt        = (string)($_GET['status'] ?? 'all');
$catFilter    = in_array($rawCat, ['all', 'client_file', 'staff_file'], true) ? $rawCat : 'all';
$statusFilter = in_array($rawSt, ['all', 'submitted', 'reviewed', 'approved', 'needs_revision'], true) ? $rawSt : 'all';
$search       = trim((string)($_GET['q'] ?? ''));

$where = ['1=1'];
$params = [];
if ($catFilter !== 'all') {
    $where[]  = 'portal_category = ?';
    $params[] = $catFilter;
}
if ($statusFilter !== 'all') {
    $where[]  = 'status = ?';
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where[] = '(form_code LIKE ? OR form_title LIKE ? OR subject_name LIKE ? OR submitted_by_name LIKE ?)';
    $like = '%' . $search . '%';
    $params = array_merge($params, [$like, $like, $like, $like]);
}

$st = $dbConnection->prepare("SELECT * FROM care_portal_form_submissions WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT 120");
$st->execute($params);
$submissions = $st->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?= $flash_user; ?>

<?php if ($activeForm):
    $allCat = ($activeForm['portal_category'] === 'client_file') ? portal_client_forms_catalog() : portal_staff_forms_catalog();
    $fDef   = $allCat[$activeForm['form_code']] ?? null;
    $fData  = json_decode((string)$activeForm['form_data_json'], true) ?: [];
    $subIdPlain = care_decrypt_pii($activeForm['subject_identifier_enc'] ?? '');
?>
    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= PROOT; ?>admin/portal-forms" class="btn btn-light border btn-sm rounded-3">
            <i class="fas fa-arrow-left me-1"></i>Back to All Portal Forms
        </a>
        <div class="d-flex gap-2">
            <a href="<?= PROOT; ?>portal/print-form?type=form&id=<?= urlencode($activeForm['submission_id']); ?>" target="_blank" class="btn btn-teal btn-sm rounded-3">
                <i class="fas fa-file-pdf me-1"></i>Download / Print Official PDF
            </a>
            <?php if (!empty($activeForm['uploaded_vault_file'])): ?>
                <a href="<?= PROOT; ?>portal/document?vault_type=form&id=<?= urlencode($activeForm['submission_id']); ?>&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="fas fa-paperclip me-1"></i>Download Uploaded Copy
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-modern p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <span class="badge bg-dark me-1"><?= e($activeForm['form_code']); ?></span>
                <span class="badge-soft badge-soft-primary"><?= $activeForm['portal_category'] === 'client_file' ? 'Client / Participant File' : 'Staff Individual File'; ?></span>
                <h2 class="h5 fw-bold mt-2 mb-0"><?= e($activeForm['form_title']); ?></h2>
                <div class="small text-muted">Submitted by <strong><?= e($activeForm['submitted_by_name']); ?></strong> (<?= e($activeForm['submitted_by_role']); ?>) on <?= date('M j, Y g:i A', strtotime($activeForm['created_at'])); ?></div>
            </div>
            <?= portal_status_badge($activeForm['status']); ?>
        </div>

        <div class="row g-3 small bg-light rounded-3 p-3 mx-0 mb-3">
            <div class="col-md-3"><strong>Subject Name:</strong><br><?= e($activeForm['subject_name']); ?></div>
            <div class="col-md-3"><strong>ID (Decrypted):</strong><br><?= e($subIdPlain ?: '—'); ?></div>
            <div class="col-md-3"><strong>Date / Period:</strong><br><?= e($activeForm['period_date'] ?: '—'); ?></div>
            <div class="col-md-3"><strong>Folder / Dept:</strong><br><?= e($activeForm['department_or_folder'] ?: '—'); ?></div>
        </div>

        <?php if (!empty($fDef['fields']) && !empty($fData['fields'])): ?>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <tbody>
                        <?php foreach ($fDef['fields'] as $fld): ?>
                            <tr>
                                <th class="bg-light small" style="width: 34%;"><?= e($fld['label']); ?></th>
                                <td class="small"><?= nl2br(e($fData['fields'][$fld['key']] ?? '—')); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (!empty($fData['checklist'])): ?>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr class="small"><th>Checklist Item</th><th style="width: 80px;">Status</th><th>Location / Action / Due Date</th></tr></thead>
                    <tbody>
                        <?php foreach ($fData['checklist'] as $idx => $ci): ?>
                            <tr class="small">
                                <td><?= ($idx + 1) . '. ' . e($ci['item'] ?? ''); ?></td>
                                <td class="text-center fw-bold"><?= e($ci['status'] ?? 'N/A'); ?></td>
                                <td><?= e($ci['action'] ?? '—'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (!empty($fDef['table_columns']) && !empty($fData['table_rows'])): ?>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr class="small"><?php foreach ($fDef['table_columns'] as $c): ?><th><?= e($c); ?></th><?php endforeach; ?></tr></thead>
                    <tbody>
                        <?php foreach ($fData['table_rows'] as $rowCells): ?>
                            <tr class="small"><?php foreach ($rowCells as $cv): ?><td><?= e($cv); ?></td><?php endforeach; ?></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (!empty($fData['notes'])): ?>
            <div class="bg-light rounded-3 p-3 small mb-0"><strong>Notes:</strong> <?= nl2br(e($fData['notes'])); ?></div>
        <?php endif; ?>
    </div>

    <!-- Admin Counter-Sign Form -->
    <form method="POST" class="card-modern p-4">
        <?= csrf_field(); ?>
        <input type="hidden" name="review_action" value="review_form">
        <input type="hidden" name="submission_id" value="<?= e($activeForm['submission_id']); ?>">

        <h3 class="h6 fw-bold text-uppercase mb-3" style="color: #0d9488;">Management Review &amp; Counter-Signature</h3>
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Review Status</label>
                <select name="review_status" class="form-select form-select-sm">
                    <option value="approved" <?= $activeForm['status'] === 'approved' ? 'selected' : ''; ?>>Approved &amp; Filed</option>
                    <option value="reviewed" <?= $activeForm['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                    <option value="needs_revision" <?= $activeForm['status'] === 'needs_revision' ? 'selected' : ''; ?>>Needs Revision</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Reviewer Authorized Signature *</label>
                <input type="text" name="reviewer_signature" class="form-control form-control-sm" required value="<?= e($activeForm['reviewer_signature'] ?: ($admin_data['user_fullname'] ?? '')); ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-teal btn-sm w-100 py-2 rounded-3">
                    <i class="fas fa-signature me-1"></i>Save Review &amp; Counter-Sign
                </button>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Reviewer / Supervisor Notes</label>
                <textarea name="reviewer_notes" rows="2" class="form-control form-control-sm"><?= e($activeForm['reviewer_notes'] ?? ''); ?></textarea>
            </div>
        </div>
    </form>

<?php else: ?>
    <div class="card-modern p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Client &amp; Staff Portal Form Submissions</h2>
                <p class="small text-muted mb-0">Review all submitted Participant/Client File Forms (29 forms) and Staff Individual File Forms (35 forms), counter-sign, and export Official PDFs.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= PROOT; ?>portal/document?doc=client_forms&download=1" class="btn btn-outline-secondary btn-sm rounded-3"><i class="fas fa-download me-1"></i>Blank Client PDF</a>
                <a href="<?= PROOT; ?>portal/document?doc=staff_forms&download=1" class="btn btn-outline-secondary btn-sm rounded-3"><i class="fas fa-download me-1"></i>Blank Staff PDF</a>
            </div>
        </div>

        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Search form code, title, subject, or submitter..." value="<?= e($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="cat" class="form-select form-select-sm">
                    <option value="all" <?= $catFilter === 'all' ? 'selected' : ''; ?>>All Categories (Client &amp; Staff)</option>
                    <option value="client_file" <?= $catFilter === 'client_file' ? 'selected' : ''; ?>>Client / Participant Forms</option>
                    <option value="staff_file" <?= $catFilter === 'staff_file' ? 'selected' : ''; ?>>Staff Personnel Forms</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="all" <?= $statusFilter === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                    <option value="submitted" <?= $statusFilter === 'submitted' ? 'selected' : ''; ?>>Submitted (Unreviewed)</option>
                    <option value="reviewed" <?= $statusFilter === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                    <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="needs_revision" <?= $statusFilter === 'needs_revision' ? 'selected' : ''; ?>>Needs Revision</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark btn-sm w-100 rounded-3">Filter</button>
            </div>
        </form>
    </div>

    <div class="card-modern overflow-hidden">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Form</th>
                        <th>Category</th>
                        <th>Subject / Submitted By</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($submissions)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted small">No portal form submissions match your filter.</td></tr>
                    <?php else: ?>
                        <?php foreach ($submissions as $s): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-dark me-1"><?= e($s['form_code']); ?></span>
                                    <span class="fw-semibold"><?= e($s['form_title']); ?></span>
                                </td>
                                <td>
                                    <?= $s['portal_category'] === 'client_file'
                                        ? '<span class="badge-soft badge-soft-indigo">Client File</span>'
                                        : '<span class="badge-soft badge-soft-primary">Staff File</span>'; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= e($s['subject_name']); ?></div>
                                    <div class="small text-muted">By <?= e($s['submitted_by_name']); ?> (<?= e($s['submitted_by_role']); ?>)</div>
                                </td>
                                <td><?= portal_status_badge($s['status']); ?></td>
                                <td class="small text-muted"><?= date('M j, Y', strtotime($s['created_at'])); ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= PROOT; ?>admin/portal-forms?view=<?= urlencode($s['submission_id']); ?>" class="btn btn-sm btn-teal rounded-3">
                                        <i class="fas fa-eye me-1"></i>Review
                                    </a>
                                    <a href="<?= PROOT; ?>portal/print-form?type=form&id=<?= urlencode($s['submission_id']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 ms-1" title="Official PDF">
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
