<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isStaff     = ($portalUser['user_type'] === 'caregiver');
$curPolVer   = portal_current_policy_version();
$policyAcc   = $isStaff ? portal_get_policy_acceptance($dbConnection, $portalUser['user_id'], $curPolVer) : ['accepted_at' => 'client'];
$isLocked    = ($isStaff && !$policyAcc);
$staffFormCnt = count(portal_staff_forms_catalog());

$pageMeta = [
    'dashboard'            => ['title' => $isStaff ? 'Staff Portal Dashboard' : 'Client Portal Dashboard', 'sub' => 'Care That Feels Like Home — Secure Role-Based Workspace'],
    'policies'             => ['title' => 'Policies & Procedures Manual', 'sub' => 'Mandatory Staff Review & Acceptance (Version ' . $curPolVer . ' • 51 Agency Policies • 188 pp.)'],
    'compliance-agreement' => ['title' => 'Policy Acknowledgement & Compliance Agreement', 'sub' => 'CTFH-HR-FORM-001 • Employee Sections 1–6 & Management Sections 7–8'],
    'client-forms'         => ['title' => $isStaff ? 'Participant / Client File Forms (29 Forms)' : 'Client File Forms', 'sub' => $isStaff ? 'Complete digital participant forms, print official PDFs, or upload signed copies' : 'Complete admission, rights, consent, feedback, or incident forms securely'],
    'staff-forms'          => ['title' => 'Staff Individual Personnel Forms (' . $staffFormCnt . ' Forms)', 'sub' => 'Complete employee personnel & EVV forms online, print official PDFs, or upload signed copies'],
    'mar'                  => ['title' => 'Daily Medication Charting (MAR) & Competency', 'sub' => 'CTFLH-MAR-01 • Scheduled Meds, PRN, Refusals/Exceptions & Audit-Trail Corrections'],
    'training'             => ['title' => 'Medication Training & Shared Resources Hub', 'sub' => 'NDCPD MOD-06 Study Guide, Full PDF & Staff Resource Sharing'],
];
$activeMeta = $pageMeta[$currentPage] ?? ['title' => 'Care Portal', 'sub' => 'Care That Feels Like Home'];
?>
<div class="sidebar-backdrop" id="portalBackdrop"></div>

<aside class="portal-sidebar" id="portalSidebar">
    <a href="<?= PROOT; ?>portal/dashboard" class="sidebar-brand">
        <img src="<?= PROOT; ?>assets/media/logo/logo.jpg" alt="Logo">
        <div>
            <div class="fw-bold" style="font-size: 0.96rem; line-height: 1.2;">Care Portal</div>
            <div style="font-size: 0.7rem; color: #99f6e4; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">
                <?= e($portalUser['role_label']); ?>
            </div>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Workspace</div>
        <a href="<?= PROOT; ?>portal/dashboard" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
            <span class="sidebar-link-left"><i class="fas fa-house-medical"></i><span>Dashboard</span></span>
        </a>

        <?php if ($isStaff): ?>
            <div class="sidebar-section-label mt-2">Compliance &amp; Policies</div>
            <a href="<?= PROOT; ?>portal/policies" class="sidebar-link <?= $currentPage === 'policies' ? 'active' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-book-medical"></i><span>Policies &amp; Procedures</span></span>
                <?php if ($policyAcc): ?>
                    <span class="badge bg-success rounded-pill" style="font-size: 0.65rem;"><i class="fas fa-check"></i></span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.65rem;">Required</span>
                <?php endif; ?>
            </a>

            <a href="<?= PROOT; ?>portal/compliance-agreement" class="sidebar-link <?= $currentPage === 'compliance-agreement' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-file-signature"></i><span>Compliance Agreement</span></span>
            </a>

            <div class="sidebar-section-label mt-2">Forms &amp; Charting</div>
            <a href="<?= PROOT; ?>portal/staff-forms" class="sidebar-link <?= $currentPage === 'staff-forms' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-id-card-clip"></i><span>Staff File Forms</span></span>
                <span class="badge bg-white bg-opacity-10 rounded-pill" style="font-size: 0.65rem;"><?= $staffFormCnt; ?></span>
            </a>

            <a href="<?= PROOT; ?>portal/client-forms" class="sidebar-link <?= $currentPage === 'client-forms' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-folder-open"></i><span>Client File Forms</span></span>
                <span class="badge bg-white bg-opacity-10 rounded-pill" style="font-size: 0.65rem;">29</span>
            </a>

            <a href="<?= PROOT; ?>portal/mar" class="sidebar-link <?= $currentPage === 'mar' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-pills"></i><span>Medication Charting (MAR)</span></span>
            </a>

            <div class="sidebar-section-label mt-2">Learning &amp; Sharing</div>
            <a href="<?= PROOT; ?>portal/training" class="sidebar-link <?= $currentPage === 'training' ? 'active' : ''; ?> <?= $isLocked ? 'locked' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-graduation-cap"></i><span>Training &amp; Resources</span></span>
            </a>
        <?php else: ?>
            <div class="sidebar-section-label mt-2">Participant Documents</div>
            <a href="<?= PROOT; ?>portal/client-forms" class="sidebar-link <?= $currentPage === 'client-forms' ? 'active' : ''; ?>">
                <span class="sidebar-link-left"><i class="fas fa-file-pen"></i><span>Client File Forms</span></span>
                <span class="badge bg-white bg-opacity-10 rounded-pill" style="font-size: 0.65rem;">5</span>
            </a>
        <?php endif; ?>

        <div class="sidebar-section-label mt-2">Links</div>
        <a href="<?= PROOT; ?>" target="_blank" class="sidebar-link">
            <span class="sidebar-link-left"><i class="fas fa-globe"></i><span>Public Website</span></span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="overflow-hidden">
                <div class="fw-semibold text-white text-truncate" style="font-size: 0.85rem;">
                    <?= e($portalUser['user_fullname']); ?>
                </div>
                <div class="text-truncate" style="font-size: 0.72rem; color: #99f6e4;">
                    <?= e($portalUser['user_email']); ?>
                </div>
            </div>
            <a href="<?= PROOT; ?>portal/logout" class="btn btn-sm btn-outline-light border-opacity-25" title="Sign Out">
                <i class="fas fa-power-off"></i>
            </a>
        </div>
    </div>
</aside>

<div class="portal-main">
    <header class="portal-topbar">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-light border d-lg-none" id="portalToggleBtn" aria-label="Toggle Menu">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark"><?= e($activeMeta['title']); ?></h1>
                <p class="text-muted mb-0 d-none d-md-block" style="font-size: 0.78rem;"><?= e($activeMeta['sub']); ?></p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge-soft badge-soft-primary d-none d-sm-inline-flex">
                <i class="fas fa-shield-halved"></i> Encrypted Portal
            </span>
            <a href="<?= PROOT; ?>portal/logout" class="btn btn-sm btn-outline-secondary rounded-3">
                <i class="fas fa-sign-out-alt me-1"></i>Sign Out
            </a>
        </div>
    </header>

    <main class="portal-content">
        <?= $flash_user; ?>
