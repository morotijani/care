<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
if (!admin_is_logged_in()) {
    admin_login_redirect();
}
care_send_private_headers();
ensure_portal_schema($dbConnection);

$pageTitle = 'MAR Charting & Staff Training Hub';
$activeTab = (($_GET['tab'] ?? 'mar') === 'training') ? 'training' : 'mar';

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_error'] = 'Security token expired.';
        redirect(PROOT . 'admin/portal-mar?tab=' . $activeTab);
    }

    $act = $_POST['admin_mar_action'] ?? '';

    if ($act === 'review_mar') {
        $marId  = trim((string)($_POST['mar_id'] ?? ''));
        $rawMarSt = (string)($_POST['mar_status'] ?? 'reviewed');
        $status   = in_array($rawMarSt, ['reviewed', 'needs_attention'], true) ? $rawMarSt : 'reviewed';
        $sig    = trim((string)($_POST['supervisor_review_sig'] ?? ($admin_data['user_fullname'] ?? 'RN / Supervisor')));
        $notes  = trim((string)($_POST['supervisor_notes'] ?? ''));

        $up = $dbConnection->prepare("
            UPDATE care_mar_records
            SET status = ?, supervisor_review_name = ?, supervisor_review_sig = ?, supervisor_notes = ?, supervisor_reviewed_at = NOW()
            WHERE mar_id = ?
        ");
        $up->execute([$status, $admin_data['user_fullname'] ?? 'Supervisor', $sig, $notes, $marId]);
        portal_log_event($dbConnection, 'admin_review_mar', $_SESSION['CTFLHADMIN'] ?? 'admin', 'Reviewed MAR ' . $marId);
        $_SESSION['flash_success'] = 'MAR Supervisor / RN review sign-off recorded!';
        redirect(PROOT . 'admin/portal-mar?tab=mar');
    } elseif ($act === 'moderate_resource') {
        $resId  = trim((string)($_POST['resource_id'] ?? ''));
        $rawModSt = (string)($_POST['new_status'] ?? '');
        $status   = in_array($rawModSt, ['approved', 'archived', 'delete'], true) ? $rawModSt : '';

        if ($status === 'delete') {
            $st = $dbConnection->prepare("SELECT vault_file FROM care_training_resources WHERE resource_id = ? LIMIT 1");
            $st->execute([$resId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['vault_file'])) {
                care_delete_portal_upload($row['vault_file']);
            }
            $del = $dbConnection->prepare("DELETE FROM care_training_resources WHERE resource_id = ?");
            $del->execute([$resId]);
            $_SESSION['flash_success'] = 'Training resource permanently deleted.';
        } elseif ($status !== '') {
            $up = $dbConnection->prepare("UPDATE care_training_resources SET status = ? WHERE resource_id = ?");
            $up->execute([$status, $resId]);
            $_SESSION['flash_success'] = 'Training resource status updated to ' . ucfirst($status) . '.';
        }
        redirect(PROOT . 'admin/portal-mar?tab=training');
    } elseif ($act === 'publish_official_resource') {
        $title    = trim((string)($_POST['res_title'] ?? ''));
        $category = trim((string)($_POST['res_category'] ?? 'Medication Training'));
        $desc     = trim((string)($_POST['res_description'] ?? ''));
        $rawResType = (string)($_POST['res_type'] ?? 'file');
        $resType    = in_array($rawResType, ['file', 'link', 'note'], true) ? $rawResType : 'file';
        $url      = trim((string)($_POST['res_url'] ?? ''));
        $vaultRef = ($resType === 'file') ? care_store_portal_upload('res_file') : null;

        if ($title === '' || ($resType === 'file' && !$vaultRef)) {
            $_SESSION['flash_error'] = 'Please enter a title and attach a valid file (or choose Link/Note format).';
        } else {
            $ins = $dbConnection->prepare("
                INSERT INTO care_training_resources (
                    resource_id, title, category, description, resource_type, vault_file, external_url,
                    uploaded_by_user_id, uploaded_by_name, uploaded_by_role, status, is_official
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'admin', 'approved', 1)
            ");
            $ins->execute([
                guidv4(), $title, $category, $desc, $resType, $vaultRef, ($resType === 'link' ? $url : null),
                $_SESSION['CTFLHADMIN'] ?? 'admin', $admin_data['user_fullname'] ?? 'Administrator',
            ]);
            $_SESSION['flash_success'] = 'Official training resource published to all Staff Portal users!';
        }
        redirect(PROOT . 'admin/portal-mar?tab=training');
    }
}

$marRecords = $dbConnection->query("SELECT * FROM care_mar_records ORDER BY created_at DESC LIMIT 80")->fetchAll(PDO::FETCH_ASSOC);
$resources  = $dbConnection->query("SELECT * FROM care_training_resources ORDER BY FIELD(status, 'pending', 'approved', 'archived'), created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$completions = $dbConnection->query("SELECT * FROM care_training_completions ORDER BY completed_at DESC LIMIT 80")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?= $flash_user; ?>

<div class="card-modern p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="filter-pills">
        <a href="<?= PROOT; ?>admin/portal-mar?tab=mar" class="filter-pill <?= $activeTab === 'mar' ? 'active' : ''; ?>">
            <i class="fas fa-pills"></i> Daily MAR &amp; Competency <span class="pill-count"><?= count($marRecords); ?></span>
        </a>
        <a href="<?= PROOT; ?>admin/portal-mar?tab=training" class="filter-pill <?= $activeTab === 'training' ? 'active' : ''; ?>">
            <i class="fas fa-graduation-cap"></i> Training &amp; Shared Resources <span class="pill-count"><?= count($resources); ?></span>
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= PROOT; ?>portal/document?doc=mar_training&download=1" class="btn btn-outline-secondary btn-sm rounded-3"><i class="fas fa-download me-1"></i>MAR Packet PDF</a>
        <a href="<?= PROOT; ?>portal/document?doc=med_training&download=1" class="btn btn-outline-secondary btn-sm rounded-3"><i class="fas fa-download me-1"></i>MOD-06 Manual</a>
    </div>
</div>

<?php if ($activeTab === 'mar'): ?>
    <div class="card-modern overflow-hidden">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Participant / Staff</th>
                        <th>Amendments</th>
                        <th>Status</th>
                        <th class="text-end">RN / Supervisor Review</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($marRecords)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted small">No MAR charts or competency forms submitted yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($marRecords as $mr):
                            $amends = json_decode((string)$mr['audit_amendments_json'], true);
                            $amCnt  = is_array($amends) ? count($amends) : 0;
                        ?>
                            <tr>
                                <td class="small fw-semibold"><?= e($mr['mar_date'] ?: date('Y-m-d', strtotime($mr['created_at']))); ?></td>
                                <td>
                                    <?= $mr['record_type'] === 'daily_mar'
                                        ? '<span class="badge bg-dark">Daily MAR</span>'
                                        : '<span class="badge bg-info text-dark">Competency</span>'; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= e($mr['record_type'] === 'daily_mar' ? $mr['participant_name'] : 'MAR Caregiver Competency'); ?></div>
                                    <div class="small text-muted">Staff: <?= e($mr['staff_name']); ?></div>
                                </td>
                                <td class="small"><?= $amCnt > 0 ? '<span class="badge-soft badge-soft-warning">' . $amCnt . ' logged</span>' : '<span class="text-muted">None</span>'; ?></td>
                                <td><?= portal_status_badge($mr['status']); ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= PROOT; ?>portal/print-form?type=mar&id=<?= urlencode($mr['mar_id']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="fas fa-file-pdf me-1"></i>Official PDF
                                    </a>
                                    <?php if (!empty($mr['uploaded_vault_file'])): ?>
                                        <a href="<?= PROOT; ?>portal/document?vault_type=mar&id=<?= urlencode($mr['mar_id']); ?>&download=1" class="btn btn-sm btn-outline-secondary rounded-3">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-sm btn-teal rounded-3 ms-1" data-bs-toggle="modal" data-bs-target="#marReviewModal"
                                            onclick="document.getElementById('revMarId').value='<?= e($mr['mar_id']); ?>'; document.getElementById('revMarTitle').textContent='<?= e(($mr['participant_name'] ?: 'Competency') . ' — ' . $mr['staff_name']); ?>';">
                                        <i class="fas fa-user-check me-1"></i>Sign Off
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RN / Supervisor MAR Sign-Off Modal -->
    <div class="modal fade" id="marReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content rounded-4 border-0 shadow">
                <?= csrf_field(); ?>
                <input type="hidden" name="admin_mar_action" value="review_mar">
                <input type="hidden" name="mar_id" id="revMarId" value="">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title h6 fw-bold"><i class="fas fa-stethoscope text-teal me-2"></i>Supervisor / RN MAR Sign-Off</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Recording supervisory review for: <strong id="revMarTitle"></strong></p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Review Outcome</label>
                        <select name="mar_status" class="form-select form-select-sm">
                            <option value="reviewed">Reviewed &amp; Compliant</option>
                            <option value="needs_attention">Flag — Needs Clinical Attention / Remediation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Supervisor / RN Signature *</label>
                        <input type="text" name="supervisor_review_sig" class="form-control form-control-sm" required value="<?= e($admin_data['user_fullname'] ?? ''); ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Review Notes</label>
                        <textarea name="supervisor_notes" rows="2" class="form-control form-control-sm" placeholder="Optional audit comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light btn-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal btn-sm rounded-3">Save RN / Supervisor Review</button>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <div class="row g-4">
        <!-- Publish Official Resource -->
        <div class="col-lg-5">
            <form method="POST" enctype="multipart/form-data" class="card-modern p-4 mb-4">
                <?= csrf_field(); ?>
                <input type="hidden" name="admin_mar_action" value="publish_official_resource">
                <h3 class="h6 fw-bold text-uppercase mb-2" style="color: #0d9488;">Publish Official Training Resource</h3>
                <p class="small text-muted mb-3">Upload PDFs or post official training links directly to the Staff Portal library.</p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Title *</label>
                    <input type="text" name="res_title" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Category</label>
                        <select name="res_category" class="form-select form-select-sm">
                            <option>Medication Training</option><option>HIPAA & Compliance</option><option>EVV & Documentation</option><option>Safety & Infection Control</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Format</label>
                        <select name="res_type" class="form-select form-select-sm">
                            <option value="file">File Upload</option><option value="link">External Link</option><option value="note">Study Note</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">File (if File Upload)</label>
                    <input type="file" name="res_file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">URL (if External Link)</label>
                    <input type="url" name="res_url" class="form-control form-control-sm" placeholder="https://...">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="res_description" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <button type="submit" class="btn btn-teal btn-sm w-100 rounded-3">Publish to Staff Portal</button>
            </form>

            <!-- Staff MOD-06 Attestations -->
            <div class="card-modern overflow-hidden">
                <div class="p-3 px-4 border-bottom"><h3 class="h6 fw-bold mb-0">NDCPD MOD-06 Staff Attestations (<?= count($completions); ?>)</h3></div>
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead><tr><th>Staff Member</th><th>Signed Date</th></tr></thead>
                        <tbody>
                            <?php if (empty($completions)): ?>
                                <tr><td colspan="2" class="text-center py-3 text-muted small">No attestations recorded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($completions as $c): ?>
                                    <tr>
                                        <td class="small fw-semibold"><?= e($c['full_name']); ?></td>
                                        <td class="small text-muted"><?= date('M j, Y', strtotime($c['completed_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Moderate Shared Resources -->
        <div class="col-lg-7">
            <div class="card-modern overflow-hidden">
                <div class="p-3 px-4 border-bottom"><h3 class="h6 fw-bold mb-0">Shared Staff &amp; Management Resources</h3></div>
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead><tr><th>Resource</th><th>Shared By</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            <?php if (empty($resources)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted small">No shared resources uploaded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($resources as $r): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold small"><?= e($r['title']); ?></div>
                                            <div class="text-muted" style="font-size: 0.74rem;"><?= e($r['category']); ?> • <?= e(strtoupper($r['resource_type'])); ?></div>
                                        </td>
                                        <td class="small"><?= e($r['uploaded_by_name']); ?></td>
                                        <td><?= portal_status_badge($r['status']); ?></td>
                                        <td class="text-end text-nowrap">
                                            <?php if ($r['resource_type'] === 'file' && !empty($r['vault_file'])): ?>
                                                <a href="<?= PROOT; ?>portal/document?vault_type=resource&id=<?= urlencode($r['resource_id']); ?>&download=1" class="btn btn-sm btn-outline-primary rounded-3"><i class="fas fa-download"></i></a>
                                            <?php elseif ($r['resource_type'] === 'link' && !empty($r['external_url'])): ?>
                                                <a href="<?= e($r['external_url']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3"><i class="fas fa-external-link-alt"></i></a>
                                            <?php endif; ?>
                                            <form method="POST" class="d-inline">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="admin_mar_action" value="moderate_resource">
                                                <input type="hidden" name="resource_id" value="<?= e($r['resource_id']); ?>">
                                                <?php if ($r['status'] !== 'approved'): ?>
                                                    <button type="submit" name="new_status" value="approved" class="btn btn-sm btn-success rounded-3 ms-1" title="Approve"><i class="fas fa-check"></i></button>
                                                <?php endif; ?>
                                                <button type="submit" name="new_status" value="delete" class="btn btn-sm btn-outline-danger rounded-3 ms-1" onclick="return confirm('Delete this resource?');" title="Delete"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
