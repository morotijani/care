<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();
header('X-Frame-Options: SAMEORIGIN');

$portalUser = portal_require_auth($dbConnection, ['caregiver']);
$pageTitle  = 'Policies & Procedures Manual';
$catalog    = portal_policies_manual_catalog();
$totalPolicies = 0;
foreach ($catalog['parts'] as $pt) {
    $totalPolicies += count($pt['policies']);
}
$totalPages = (int)($catalog['pages'] ?? 188);
$acceptance = portal_get_policy_acceptance($dbConnection, $portalUser['user_id'], $catalog['version']);
$errorMsg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$acceptance) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and submit again.';
    } else {
        $agreed   = isset($_POST['agree_policies']) && $_POST['agree_policies'] === '1';
        $sigName  = trim((string)($_POST['signature_name'] ?? ''));

        if (!$agreed) {
            $errorMsg = 'You must check the acknowledgment box confirming you accept the Policies & Procedures Manual.';
        } elseif (strlen($sigName) < 3) {
            $errorMsg = 'Please type your full legal name as your electronic signature.';
        } else {
            $stmt = $dbConnection->prepare("
                INSERT INTO care_portal_policy_acceptances (user_id, policy_version, full_name, signature_name, ip_address)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE signature_name = VALUES(signature_name), ip_address = VALUES(ip_address), accepted_at = CURRENT_TIMESTAMP
            ");
            $stmt->execute([
                $portalUser['user_id'],
                $catalog['version'],
                $portalUser['user_fullname'],
                $sigName,
                care_client_ip(),
            ]);
            portal_log_event($dbConnection, 'policy_accepted', $portalUser['user_id'], 'Accepted Policies v' . $catalog['version']);
            $_SESSION['flash_success'] = 'Thank you! Your Policies & Procedures (v' . $catalog['version'] . ') acceptance has been recorded. Your Staff Portal is now fully unlocked.';
            redirect(PROOT . 'portal/dashboard');
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($acceptance): ?>
    <div class="alert alert-success border-0 rounded-4 p-3 px-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; flex-shrink: 0;">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <div class="fw-bold text-success">Policies &amp; Procedures Accepted (Version <?= e($acceptance['policy_version']); ?>)</div>
                <div class="small text-dark">
                    Signed by <strong><?= e($acceptance['signature_name']); ?></strong> on <?= date('F j, Y \a\t g:i A', strtotime($acceptance['accepted_at'])); ?>.
                    You can read all <?= $totalPolicies; ?> policies below or download the full <?= $totalPages; ?>-page PDF anytime.
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= PROOT; ?>portal/document?doc=policies&download=1" class="btn btn-success btn-sm rounded-3 fw-semibold">
                <i class="fas fa-download me-1"></i>Download Original PDF (<?= $totalPages; ?> pp.)
            </a>
            <a href="<?= PROOT; ?>portal/compliance-agreement" class="btn btn-outline-success btn-sm rounded-3 fw-semibold">
                Next: Compliance Agreement <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning border-0 rounded-4 p-3 px-4 mb-4 shadow-sm">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold text-dark"><i class="fas fa-lock me-2 text-warning"></i>Mandatory Step 1: Review &amp; Accept Updated Policies and Procedures (v<?= e($catalog['version']); ?>)</div>
                <div class="small text-secondary mt-1">
                    Before accessing forms, MAR charting, or training modules, please review the <?= $totalPolicies; ?> Care That Feels Like Home Policies below (including updated HCBS rules and new <strong>Policy 51: EVV Policy &amp; Procedure</strong>) and download the original <?= $totalPages; ?>-page PDF for your device, then sign your acceptance at the bottom.
                </div>
            </div>
            <a href="<?= PROOT; ?>portal/document?doc=policies&download=1" class="btn btn-dark btn-sm rounded-3 fw-semibold">
                <i class="fas fa-file-pdf me-1"></i>Download Full PDF (<?= $totalPages; ?> pp.)
            </a>
        </div>
    </div>
<?php endif; ?>

<?php if ($errorMsg !== ''): ?>
    <div class="alert alert-danger border-0 rounded-3 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($errorMsg); ?></div>
<?php endif; ?>

<!-- Manual Metadata Header -->
<div class="card-modern p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge-soft badge-soft-primary mb-2"><?= e($catalog['version_label']); ?> • Provider ID <?= e($catalog['provider_id']); ?></span>
            <h2 class="h5 fw-bold mb-1">Care That Feels Like Home — Policies and Procedures Manual</h2>
            <p class="small text-muted mb-1">
                Effective: <strong><?= e($catalog['effective_date']); ?></strong> &nbsp;|&nbsp;
                Signed &amp; Approved: <strong><?= e($catalog['approved_date']); ?></strong> &nbsp;|&nbsp;
                Scheduled Review: <strong><?= e($catalog['review_date']); ?></strong> &nbsp;|&nbsp;
                <?= $totalPolicies; ?> Policies (<?= $totalPages; ?> Pages)
            </p>
            <p class="small text-muted mb-1">
                <i class="fas fa-signature text-teal me-1"></i>Approved by Administrator <strong><?= e($catalog['administrator']); ?></strong> &amp; Compliance <strong><?= e($catalog['compliance_lead']); ?></strong> (p. 188)
            </p>
            <p class="small text-muted mb-0">
                <i class="fas fa-location-dot text-teal me-1"></i><?= e($catalog['address']); ?> &nbsp;&bull;&nbsp;
                <i class="fas fa-phone text-teal me-1"></i><?= e($catalog['phone']); ?> &nbsp;&bull;&nbsp;
                <i class="fas fa-envelope text-teal me-1"></i><?= e($catalog['email']); ?>
            </p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="<?= PROOT; ?>portal/document?doc=policies&download=1" class="btn btn-teal btn-sm rounded-3">
                <i class="fas fa-download me-1"></i>Download Original PDF
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" data-bs-toggle="collapse" data-bs-target="#fullPdfViewer">
                <i class="fas fa-eye me-1"></i>Toggle Built-In PDF Reader
            </button>
        </div>
    </div>

    <!-- What's New in Updated Manual -->
    <div class="mt-3 p-3 rounded-3 border bg-light small d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-primary me-1">UPDATED EDITION</span>
            <strong>New Policy 51 (CTFH-COM-EVV-001):</strong> Electronic Visit Verification (EVV) Policy &amp; Procedure (pp. 161–187), HCBS scope refinements (Policies 26–35), and EVV Appendices A–C.
        </div>
        <?php if ($acceptance): ?>
            <div class="d-flex flex-wrap gap-1">
                <a href="<?= PROOT; ?>portal/staff-forms?form=EVV-A" class="btn btn-outline-primary btn-sm rounded-3 py-0 px-2" style="font-size: 0.76rem;">EVV-A Checklist</a>
                <a href="<?= PROOT; ?>portal/staff-forms?form=EVV-B" class="btn btn-outline-primary btn-sm rounded-3 py-0 px-2" style="font-size: 0.76rem;">EVV-B Exception</a>
                <a href="<?= PROOT; ?>portal/staff-forms?form=EVV-C" class="btn btn-outline-primary btn-sm rounded-3 py-0 px-2" style="font-size: 0.76rem;">EVV-C Monthly Audit</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="collapse mt-3" id="fullPdfViewer">
        <div class="border rounded-3 overflow-hidden bg-light">
            <iframe src="<?= PROOT; ?>portal/document?doc=policies" style="width: 100%; height: 640px; border: 0;" title="CTFLH Policies and Procedures Manual PDF"></iframe>
        </div>
    </div>
</div>

<!-- Search & Filter Bar for All 51 Policies -->
<div class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="policySearchInput" class="form-control border-start-0" placeholder="Search all <?= $totalPolicies; ?> policies (e.g., EVV, Therap, HCBS, WPC, HIPAA, gifts, incident, 7-year)...">
            </div>
        </div>
        <div class="col-md-5 text-md-end small text-muted">
            Showing <strong id="policyMatchCount"><?= $totalPolicies; ?></strong> of <?= $totalPolicies; ?> official agency policies (Parts 1–5)
        </div>
    </div>
</div>

<!-- Parts 1 to 5 Policy Accordion -->
<div class="accordion mb-4" id="policiesAccordion">
    <?php foreach ($catalog['parts'] as $idx => $part): ?>
        <div class="card-modern mb-3 overflow-hidden policy-part-card">
            <h2 class="accordion-header">
                <button class="accordion-button <?= $idx > 0 ? 'collapsed' : ''; ?> fw-bold bg-white text-dark py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#partCollapse<?= $idx; ?>">
                    <span class="badge-soft badge-soft-primary me-3"><i class="fas <?= e($part['icon']); ?>"></i> <?= e($part['part']); ?></span>
                    <span class="me-auto"><?= e($part['title']); ?></span>
                    <span class="small text-muted fw-normal me-3 d-none d-sm-inline"><?= e($part['pages']); ?></span>
                </button>
            </h2>
            <div id="partCollapse<?= $idx; ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : ''; ?>">
                <div class="accordion-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($part['policies'] as $pol): ?>
                            <div class="list-group-item px-4 py-3 policy-item" data-search="<?= e(strtolower('policy ' . $pol['num'] . ' ' . ($pol['code'] ?? '') . ' ' . $pol['title'] . ' ' . $pol['summary'])); ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div class="fw-bold text-dark">
                                        <span class="text-teal me-1">Policy <?= (int)$pol['num']; ?>:</span>
                                        <?= e($pol['title']); ?>
                                        <?php if (!empty($pol['is_new'])): ?>
                                            <span class="badge bg-primary ms-1" style="font-size: 0.66rem;">NEW</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                        <?php if (!empty($pol['code']) && strpos($pol['code'], 'CTFH-') === 0): ?>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.68rem;"><?= e($pol['code']); ?></span>
                                        <?php endif; ?>
                                        <span class="badge bg-light text-secondary border">Page <?= (int)$pol['page']; ?></span>
                                    </div>
                                </div>
                                <p class="small text-secondary mb-0" style="line-height: 1.55;"><?= e($pol['summary']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Acceptance & Electronic Signature Gate -->
<?php if (!$acceptance): ?>
    <div class="card-modern p-4 border-2" style="border-color: #0d9488 !important;">
        <h3 class="h5 fw-bold text-dark mb-2"><i class="fas fa-signature text-teal me-2"></i>Accept &amp; Agree to Policies and Procedures</h3>
        <p class="small text-muted mb-3">
            By signing below, I confirm that I have reviewed the Care That Feels Like Home Policies and Procedures Manual (<?= e($catalog['version_label']); ?>), understand that I may download the full <?= $totalPages; ?>-page PDF for ongoing reference, and agree to follow all <?= $totalPolicies; ?> agency policies, North Dakota Medicaid/QSP/EVV rules, and HIPAA confidentiality standards.
        </p>

        <form method="POST">
            <?= csrf_field(); ?>
            <div class="form-check bg-light rounded-3 p-3 ps-5 mb-3">
                <input class="form-check-input" type="checkbox" name="agree_policies" value="1" id="agreePoliciesChk" required>
                <label class="form-check-label small fw-semibold text-dark" for="agreePoliciesChk">
                    I have read, understood, and agree to abide by the Care That Feels Like Home Policies &amp; Procedures Manual (Version <?= e($catalog['version']); ?>).
                </label>
            </div>

            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Type Full Legal Name (Binding E-Signature) *</label>
                    <input type="text" name="signature_name" class="form-control" required value="<?= e($_POST['signature_name'] ?? $portalUser['user_fullname']); ?>" placeholder="Type your full legal name">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Date</label>
                    <input type="text" class="form-control bg-light" value="<?= date('Y-m-d'); ?>" readonly>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-teal w-100 py-2 rounded-3">
                        <i class="fas fa-check-circle me-1"></i>Accept &amp; Unlock Portal
                    </button>
                </div>
            </div>
        </form>
    </div>
<?php endif; ?>

<script>
    (function () {
        var input = document.getElementById('policySearchInput');
        var countEl = document.getElementById('policyMatchCount');
        if (!input) return;

        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var items = document.querySelectorAll('.policy-item');
            var parts = document.querySelectorAll('.policy-part-card');
            var matched = 0;

            items.forEach(function (el) {
                var hay = el.getAttribute('data-search') || '';
                var ok = (q === '' || hay.indexOf(q) !== -1);
                el.style.display = ok ? '' : 'none';
                if (ok) matched++;
            });

            parts.forEach(function (part) {
                var visibleInPart = part.querySelectorAll('.policy-item:not([style*="display: none"])').length;
                part.style.display = (visibleInPart > 0) ? '' : 'none';
                var collapseEl = part.querySelector('.accordion-collapse');
                if (q !== '' && visibleInPart > 0 && collapseEl && !collapseEl.classList.contains('show')) {
                    collapseEl.classList.add('show');
                }
            });

            if (countEl) countEl.textContent = matched;
        });
    })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
