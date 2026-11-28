<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();
header('X-Frame-Options: SAMEORIGIN');

$portalUser = portal_require_auth($dbConnection, ['caregiver']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$pageTitle = 'Medication Training & Shared Resources Hub';
$medCat    = portal_med_training_catalog();
$errorMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and try again.';
    } else {
        $tAction = $_POST['training_action'] ?? '';

        if ($tAction === 'attest_mod06') {
            $sig   = trim((string)($_POST['attest_signature'] ?? ''));
            $notes = trim((string)($_POST['attest_notes'] ?? ''));
            if (strlen($sig) < 3) {
                $errorMsg = 'Please type your full legal name to attest completion of NDCPD MOD-06 Medication Training.';
            } else {
                $stmt = $dbConnection->prepare("
                    INSERT INTO care_training_completions (user_id, full_name, resource_key, signature_name, notes)
                    VALUES (?, ?, 'mod06_medication_training', ?, ?)
                    ON DUPLICATE KEY UPDATE signature_name = VALUES(signature_name), notes = VALUES(notes), completed_at = CURRENT_TIMESTAMP
                ");
                $stmt->execute([$portalUser['user_id'], $portalUser['user_fullname'], $sig, $notes]);
                portal_log_event($dbConnection, 'training_attested', $portalUser['user_id'], 'Attested NDCPD MOD-06 Medication Training');
                $_SESSION['flash_success'] = 'Your NDCPD MOD-06 Medication Training review attestation has been recorded!';
                redirect(PROOT . 'portal/training');
            }
        } elseif ($tAction === 'share_resource') {
            $title    = trim((string)($_POST['res_title'] ?? ''));
            $category = trim((string)($_POST['res_category'] ?? 'Medication Training'));
            $desc     = trim((string)($_POST['res_description'] ?? ''));
            $rawResType = (string)($_POST['res_type'] ?? 'file');
            $resType    = in_array($rawResType, ['file', 'link', 'note'], true) ? $rawResType : 'file';
            $extUrl   = trim((string)($_POST['res_url'] ?? ''));

            $vaultRef = null;
            if ($resType === 'file') {
                $vaultRef = care_store_portal_upload('res_file');
                if ($vaultRef === false) {
                    $errorMsg = 'Invalid file. Allowed formats: PDF, DOC, DOCX, PPT, PPTX, JPG, PNG (max 15 MB).';
                } elseif ($vaultRef === null) {
                    $errorMsg = 'Please choose a training document to upload.';
                }
            } elseif ($resType === 'link') {
                if (!filter_var($extUrl, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $extUrl)) {
                    $errorMsg = 'Please enter a valid http:// or https:// training resource URL.';
                }
            }

            if ($errorMsg === '' && $title === '') {
                $errorMsg = 'Please provide a clear title for the training resource.';
            }

            if ($errorMsg === '') {
                $resUuid = guidv4();
                $ins = $dbConnection->prepare("
                    INSERT INTO care_training_resources (
                        resource_id, title, category, description, resource_type,
                        vault_file, external_url, uploaded_by_user_id, uploaded_by_name,
                        uploaded_by_role, status, is_official
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'caregiver', 'pending', 0)
                ");
                $ins->execute([
                    $resUuid, $title, $category, $desc, $resType,
                    $vaultRef, ($resType === 'link' ? $extUrl : null),
                    $portalUser['user_id'], $portalUser['user_fullname'],
                ]);
                portal_log_event($dbConnection, 'resource_shared', $portalUser['user_id'], 'Shared resource: ' . $title);
                $_SESSION['flash_success'] = 'Thank you for sharing "' . e($title) . '"! It has been submitted for quick Admin approval so the whole team can access it.';
                redirect(PROOT . 'portal/training#sharedResources');
            }
        }
    }
}

// Check user's MOD-06 attestation
$attStmt = $dbConnection->prepare("SELECT * FROM care_training_completions WHERE user_id = ? AND resource_key = 'mod06_medication_training' LIMIT 1");
$attStmt->execute([$portalUser['user_id']]);
$myAttestation = $attStmt->fetch(PDO::FETCH_ASSOC) ?: null;

// Fetch approved shared resources + current user's own pending submissions
$resStmt = $dbConnection->prepare("
    SELECT * FROM care_training_resources
    WHERE status = 'approved' OR uploaded_by_user_id = ?
    ORDER BY is_official DESC, created_at DESC
");
$resStmt->execute([$portalUser['user_id']]);
$sharedResources = $resStmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($errorMsg !== ''): ?>
    <div class="alert alert-danger border-0 rounded-3 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($errorMsg); ?></div>
<?php endif; ?>

<!-- Official NDCPD MOD-06 Training Banner -->
<div class="card-modern p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge-soft badge-soft-primary mb-2">Official Core Training • 96 Pages</span>
            <h2 class="h5 fw-bold mb-1"><?= e($medCat['title']); ?></h2>
            <p class="small text-muted mb-0"><?= e($medCat['source']); ?> — Required reference manual for safe medication assistance, the Six Rights, infection control, route procedures, and handling refusals/errors.</p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="<?= PROOT; ?>portal/document?doc=med_training&download=1" class="btn btn-teal btn-sm rounded-3">
                <i class="fas fa-download me-1"></i>Download MOD-06 PDF
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" data-bs-toggle="collapse" data-bs-target="#mod06PdfReader">
                <i class="fas fa-eye me-1"></i>Toggle PDF Reader
            </button>
        </div>
    </div>

    <div class="collapse mt-3" id="mod06PdfReader">
        <div class="border rounded-3 overflow-hidden bg-light">
            <iframe src="<?= PROOT; ?>portal/document?doc=med_training" style="width: 100%; height: 620px; border: 0;" title="NDCPD MOD-06 Medication Training Manual PDF"></iframe>
        </div>
    </div>
</div>

<!-- Interactive Study Guide (Units I - X + Appendices) -->
<div class="card-modern p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="h6 fw-bold text-teal text-uppercase mb-0"><i class="fas fa-book-open-reader me-2"></i>NDCPD MOD-06 Interactive Study Guide (Units I–X &amp; Appendices)</h3>
        </div>
        <input type="text" id="unitSearch" class="form-control form-control-sm" style="max-width: 280px;" placeholder="Filter units (e.g., Six Rights, PRN, Eye)...">
    </div>

    <div class="row g-3">
        <?php foreach ($medCat['units'] as $u): ?>
            <div class="col-md-6 col-xl-4 unit-card" data-search="<?= e(strtolower($u['unit'] . ' ' . $u['title'] . ' ' . $u['summary'])); ?>">
                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-dark"><?= e($u['unit']); ?></span>
                        <span class="small text-muted">Page <?= (int)$u['page']; ?></span>
                    </div>
                    <div class="fw-bold text-dark small mb-1"><?= e($u['title']); ?></div>
                    <p class="text-secondary mb-0" style="font-size: 0.79rem; line-height: 1.5;"><?= e($u['summary']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- MOD-06 Completion Attestation -->
<div class="card-modern p-4 mb-4">
    <?php if ($myAttestation): ?>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <div class="fw-bold text-success">MOD-06 Medication Training Study Attested</div>
                    <div class="small text-muted">Signed by <strong><?= e($myAttestation['signature_name']); ?></strong> on <?= date('F j, Y \a\t g:i A', strtotime($myAttestation['completed_at'])); ?>.</div>
                </div>
            </div>
            <a href="<?= PROOT; ?>portal/mar?tab=guide" class="btn btn-outline-success btn-sm rounded-3">
                Complete MAR Competency Form <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    <?php else: ?>
        <h3 class="h6 fw-bold text-teal text-uppercase mb-2"><i class="fas fa-check-double me-2"></i>Attest Completion of MOD-06 Medication Training Study</h3>
        <p class="small text-muted mb-3">Once you have reviewed Units I–X and Appendix I of the NDCPD Medication Training Manual, record your training study attestation below.</p>
        <form method="POST" class="row g-2 align-items-end">
            <?= csrf_field(); ?>
            <input type="hidden" name="training_action" value="attest_mod06">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Full Name (Electronic Signature) *</label>
                <input type="text" name="attest_signature" class="form-control form-control-sm" required value="<?= e($portalUser['user_fullname']); ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Study Notes / Questions for RN (Optional)</label>
                <input type="text" name="attest_notes" class="form-control form-control-sm" placeholder="Optional notes or questions for practical check">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-teal btn-sm w-100 py-2 rounded-3">
                    <i class="fas fa-award me-1"></i>Record Training Study
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<!-- Staff Shared Training Resources Hub -->
<div class="row g-4" id="sharedResources">
    <div class="col-lg-5">
        <form method="POST" enctype="multipart/form-data" class="card-modern p-4 h-100">
            <?= csrf_field(); ?>
            <input type="hidden" name="training_action" value="share_resource">

            <h3 class="h6 fw-bold text-teal text-uppercase mb-1"><i class="fas fa-share-nodes me-2"></i>Share a Training Resource with Staff</h3>
            <p class="small text-muted mb-3">Upload a helpful study guide, checklist, PDF handout, or share a verified external training link. Management reviews staff uploads before publishing team-wide.</p>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Resource Title *</label>
                <input type="text" name="res_title" class="form-control form-control-sm" required placeholder="e.g., Diabetes Blood Sugar Quick Reference Guide">
            </div>

            <div class="row g-2 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Category</label>
                    <select name="res_category" class="form-select form-select-sm">
                        <option value="Medication Training">Medication Training</option>
                        <option value="HIPAA & Compliance">HIPAA &amp; Compliance</option>
                        <option value="EVV & Documentation">EVV &amp; Documentation</option>
                        <option value="Personal Care & Mobility">Personal Care &amp; Mobility</option>
                        <option value="Dementia & Behavioral Care">Dementia &amp; Behavioral Care</option>
                        <option value="Safety & Infection Control">Safety &amp; Infection Control</option>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Resource Format</label>
                    <select name="res_type" id="resTypeSelect" class="form-select form-select-sm" onchange="toggleResFields()">
                        <option value="file">Upload File (PDF/DOC/PPT/Img)</option>
                        <option value="link">External Training URL</option>
                        <option value="note">Text Study Tip / Note</option>
                    </select>
                </div>
            </div>

            <div class="mb-3" id="resFileGroup">
                <label class="form-label small fw-semibold"><i class="fas fa-lock text-teal me-1"></i>Upload File (Encrypted Vault, max 15 MB)</label>
                <input type="file" name="res_file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
            </div>

            <div class="mb-3 d-none" id="resUrlGroup">
                <label class="form-label small fw-semibold">Training Resource URL (https://...)</label>
                <input type="url" name="res_url" class="form-control form-control-sm" placeholder="https://...">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Description / Key Takeaways</label>
                <textarea name="res_description" rows="3" class="form-control form-control-sm" placeholder="Explain how this resource helps caregivers..."></textarea>
            </div>

            <button type="submit" class="btn btn-teal btn-sm w-100 py-2 rounded-3">
                <i class="fas fa-cloud-arrow-up me-1"></i>Share Training Resource
            </button>
        </form>
    </div>

    <div class="col-lg-7">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h3 class="h6 fw-bold mb-0"><i class="fas fa-folder-tree text-teal me-2"></i>Agency &amp; Staff-Shared Training Library</h3>
                <span class="small text-muted"><?= count($sharedResources); ?> shared item(s)</span>
            </div>
            <div class="p-3">
                <!-- Always pinned official manuals -->
                <div class="border rounded-3 p-3 mb-2 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="badge bg-dark me-1">Official</span>
                        <span class="fw-bold small">NDCPD Medication Training Manual (MOD-06, 96 pp.)</span>
                        <div class="text-muted" style="font-size: 0.76rem;">North Dakota Center for Persons with Disabilities • Core Curriculum</div>
                    </div>
                    <a href="<?= PROOT; ?>portal/document?doc=med_training&download=1" class="btn btn-sm btn-teal rounded-3"><i class="fas fa-download me-1"></i>PDF</a>
                </div>
                <div class="border rounded-3 p-3 mb-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="badge bg-dark me-1">Official</span>
                        <span class="fw-bold small">CTFLH Daily MAR &amp; Caregiver Training Packet (CTFLH-MAR-01)</span>
                        <div class="text-muted" style="font-size: 0.76rem;">WPC vs. EPCS rules, Task/Outcome Codes &amp; Competency Form</div>
                    </div>
                    <a href="<?= PROOT; ?>portal/document?doc=mar_training&download=1" class="btn btn-sm btn-teal rounded-3"><i class="fas fa-download me-1"></i>PDF</a>
                </div>

                <?php if (empty($sharedResources)): ?>
                    <div class="text-center py-4 text-muted small">
                        No additional team resources shared yet. Use the form on the left to share a training PDF, link, or study tip!
                    </div>
                <?php else: ?>
                    <?php foreach ($sharedResources as $sr): ?>
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                <div>
                                    <?php if ($sr['is_official']): ?>
                                        <span class="badge bg-primary me-1">Management</span>
                                    <?php endif; ?>
                                    <span class="badge bg-light text-secondary border me-1"><?= e($sr['category']); ?></span>
                                    <strong class="small text-dark"><?= e($sr['title']); ?></strong>
                                </div>
                                <?= portal_status_badge($sr['status']); ?>
                            </div>
                            <?php if (!empty($sr['description'])): ?>
                                <p class="small text-secondary mb-2"><?= nl2br(e($sr['description'])); ?></p>
                            <?php endif; ?>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                                <span>Shared by <strong><?= e($sr['uploaded_by_name']); ?></strong> • <?= date('M j, Y', strtotime($sr['created_at'])); ?></span>
                                <div>
                                    <?php if ($sr['resource_type'] === 'file' && !empty($sr['vault_file'])): ?>
                                        <a href="<?= PROOT; ?>portal/document?vault_type=resource&id=<?= urlencode($sr['resource_id']); ?>&download=1" class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="fas fa-download me-1"></i>Download File
                                        </a>
                                    <?php elseif ($sr['resource_type'] === 'link' && !empty($sr['external_url'])): ?>
                                        <a href="<?= e($sr['external_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="fas fa-arrow-up-right-from-square me-1"></i>Open Resource Link
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleResFields() {
        var val = document.getElementById('resTypeSelect').value;
        document.getElementById('resFileGroup').classList.toggle('d-none', val !== 'file');
        document.getElementById('resUrlGroup').classList.toggle('d-none', val !== 'link');
    }
    var uSearch = document.getElementById('unitSearch');
    if (uSearch) {
        uSearch.addEventListener('input', function () {
            var q = uSearch.value.trim().toLowerCase();
            document.querySelectorAll('.unit-card').forEach(function (el) {
                el.style.display = (q === '' || (el.getAttribute('data-search') || '').indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
