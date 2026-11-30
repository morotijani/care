<?php
require_once "system/DatabaseConnector.php";
$title      = "Policies & Procedures Manual";
$body_class = '';

$catalog = portal_policies_manual_catalog();
$totalPolicies = 0;
foreach ($catalog['parts'] as $pt) {
    $totalPolicies += count($pt['policies']);
}
$totalPages = (int)($catalog['pages'] ?? 188);

include "system/inc/head.php";
include "system/inc/nav.php";
?>

    <!-- Modern Hero -->
    <section class="ct-page-hero">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= PROOT; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Policies &amp; Procedures</li>
                </ol>
            </nav>
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="ct-hero-badge mb-3">
                        <i class="fas fa-shield-halved"></i> Provider ID <?= e($catalog['provider_id']); ?> • <?= e($catalog['version_label']); ?>
                    </span>
                    <h1 class="display-4 fw-bold text-white mb-3">Policies &amp; Procedures Manual</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.82); max-width: 680px;">
                        Transparency, participant dignity, HIPAA privacy, HCBS safety, and North Dakota Medicaid/EVV compliance guide every visit we deliver. Browse all <?= $totalPolicies; ?> official agency policies below or download the complete <?= $totalPages; ?>-page manual PDF.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="ct-hero-card">
                        <div class="small text-uppercase fw-bold mb-2" style="color: #5eead4; letter-spacing: 0.08em;">Officially Approved &amp; Signed</div>
                        <div class="fw-bold fs-5 mb-1">November 2026 Edition</div>
                        <div class="small mb-2" style="color: #cbd5e1;">
                            <?= $totalPolicies; ?> Policies &bull; <?= $totalPages; ?> Pages &bull; Incl. Policy 51 (EVV) &amp; Appendices A–C
                        </div>
                        <div class="small mb-3" style="color: #99f6e4; font-size: 0.78rem;">
                            <i class="fas fa-check-double me-1"></i>Signed <?= e($catalog['approved_date']); ?> by <?= e($catalog['administrator']); ?> &amp; <?= e($catalog['compliance_lead']); ?>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= PROOT; ?>policy-download" class="btn btn-primary">
                                <i class="fas fa-file-arrow-down me-2"></i>Download Full PDF (<?= $totalPages; ?> pp.)
                            </a>
                            <button type="button" class="btn btn-ct-glass btn-sm" data-bs-toggle="collapse" data-bs-target="#publicPdfPreview">
                                <i class="fas fa-eye me-1"></i>Read PDF Inline
                            </button>
                            <a href="<?= PROOT; ?>portal/" class="btn btn-link btn-sm text-white text-decoration-none opacity-75">
                                <i class="fas fa-lock me-1"></i>Staff Member? Sign In to Acknowledge &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Collapsible Inline PDF Reader -->
    <section class="container">
        <div class="collapse pt-4" id="publicPdfPreview">
            <div class="ct-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                    <span class="fw-bold small"><i class="fas fa-file-pdf text-danger me-2"></i>CTFLH Policies and Procedures Manual (<?= $totalPages; ?> Pages)</span>
                    <a href="<?= PROOT; ?>policy-download" class="btn btn-primary btn-sm py-1 px-3">Download PDF</a>
                </div>
                <iframe src="<?= PROOT; ?>policy-download?inline=1" style="width: 100%; height: 680px; border: 1px solid var(--ct-border); border-radius: 12px;" title="CTFLH Policies and Procedures PDF"></iframe>
            </div>
        </div>
    </section>

    <!-- Key Highlights Strip -->
    <section class="ct-warm-section py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-user-shield"></i></div>
                        <h3 class="h5 fw-bold mb-2">Participant Rights &amp; Safety</h3>
                        <p class="small text-muted mb-0">Zero tolerance for abuse, neglect, or exploitation, full HIPAA confidentiality (Policy 13), and protected non-retaliatory complaint &amp; anonymous feedback channels.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-pills"></i></div>
                        <h3 class="h5 fw-bold mb-2">HCBS Medication Boundaries</h3>
                        <p class="small text-muted mb-0">Clear Waiver Personal Care (WPC) rules under Policy 30 defining the 4 permitted self-administration assistance steps and rigorous safety escalation protocols.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-mobile-screen-button"></i></div>
                        <h3 class="h5 fw-bold mb-2">New Policy 51: EVV Standard</h3>
                        <p class="small text-muted mb-0">Comprehensive 21st Century Cures Act &amp; ND Medicaid Electronic Visit Verification (<code>CTFH-COM-EVV-001</code>) with Therap controls, reconciliation, and Appendices A–C.</p>
                    </div>
                </div>
            </div>

            <!-- Interactive Search Bar -->
            <div class="ct-card p-3 p-md-4 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="pubPolicySearch" class="form-control border-start-0" placeholder="Search all <?= $totalPolicies; ?> policies (e.g., EVV, HIPAA, HCBS, rights, complaints, 7-year)...">
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end small text-muted">
                        Showing <strong id="pubPolicyCount" class="text-primary"><?= $totalPolicies; ?></strong> of <?= $totalPolicies; ?> official policies (Parts 1–5)
                    </div>
                </div>
            </div>

            <!-- Accordion of Parts 1–5 -->
            <div class="accordion" id="publicPoliciesAccordion">
                <?php foreach ($catalog['parts'] as $idx => $part): ?>
                    <div class="ct-card p-0 overflow-hidden mb-3 pub-part-card">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : ''; ?> fw-bold py-3 px-4 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#pubPart<?= $idx; ?>">
                                <span class="badge rounded-pill me-3 px-3 py-2" style="background: var(--ct-teal-soft); color: var(--ct-teal-dark);">
                                    <i class="fas <?= e($part['icon']); ?> me-1"></i><?= e($part['part']); ?>
                                </span>
                                <span class="me-auto ct-sans"><?= e($part['title']); ?></span>
                                <span class="small text-muted fw-normal me-3 d-none d-md-inline"><?= e($part['pages']); ?></span>
                            </button>
                        </h2>
                        <div id="pubPart<?= $idx; ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : ''; ?>">
                            <div class="accordion-body p-0 border-top">
                                <div class="list-group list-group-flush">
                                    <?php foreach ($part['policies'] as $pol): ?>
                                        <div class="list-group-item bg-transparent px-4 py-3 pub-pol-item" data-search="<?= e(strtolower('policy ' . $pol['num'] . ' ' . ($pol['code'] ?? '') . ' ' . $pol['title'] . ' ' . $pol['summary'])); ?>">
                                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                                <div class="fw-bold">
                                                    <span style="color: var(--ct-teal);">Policy <?= (int)$pol['num']; ?>:</span>
                                                    <?= e($pol['title']); ?>
                                                    <?php if (!empty($pol['is_new'])): ?>
                                                        <span class="badge bg-primary ms-1 rounded-pill" style="font-size: 0.65rem;">NEW</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="d-flex gap-1">
                                                    <?php if (!empty($pol['code']) && strpos($pol['code'], 'CTFH-') === 0): ?>
                                                        <span class="badge bg-light text-dark border"><?= e($pol['code']); ?></span>
                                                    <?php endif; ?>
                                                    <span class="badge bg-light text-secondary border">Page <?= (int)$pol['page']; ?></span>
                                                </div>
                                            </div>
                                            <p class="small text-muted mb-0" style="line-height: 1.6;"><?= e($pol['summary']); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Bottom Download Banner -->
            <div class="mt-5 p-4 p-md-5 rounded-5 text-white text-center" style="background: linear-gradient(135deg, #0f172a 0%, #115e59 100%);">
                <h2 class="h2 text-white mb-2">Keep a Copy for Your Records</h2>
                <p class="mb-4 mx-auto" style="max-width: 600px; color: #cbd5e1;">
                    Download the complete <?= $totalPages; ?>-page Care That Feels Like Home Policies &amp; Procedures Manual (Effective <?= e($catalog['effective_date']); ?>) or reach out to our Compliance team with any questions.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= PROOT; ?>policy-download" class="btn btn-primary">
                        <i class="fas fa-file-pdf me-2"></i>Download Full Manual PDF
                    </a>
                    <a href="<?= PROOT; ?>contact" class="btn btn-ct-glass">
                        <i class="fas fa-envelope me-2"></i>Contact Compliance Office
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var inp = document.getElementById('pubPolicySearch');
            var cnt = document.getElementById('pubPolicyCount');
            if (!inp) return;
            inp.addEventListener('input', function () {
                var q = inp.value.trim().toLowerCase();
                var matched = 0;
                document.querySelectorAll('.pub-pol-item').forEach(function (el) {
                    var ok = (q === '' || (el.getAttribute('data-search') || '').indexOf(q) !== -1);
                    el.style.display = ok ? '' : 'none';
                    if (ok) matched++;
                });
                document.querySelectorAll('.pub-part-card').forEach(function (card) {
                    var vis = card.querySelectorAll('.pub-pol-item:not([style*="display: none"])').length;
                    card.style.display = vis > 0 ? '' : 'none';
                    var col = card.querySelector('.accordion-collapse');
                    if (q !== '' && vis > 0 && col && !col.classList.contains('show')) {
                        col.classList.add('show');
                    }
                });
                if (cnt) cnt.textContent = matched;
            });
        })();
    </script>

<?php include "system/inc/footer.php"; ?>
