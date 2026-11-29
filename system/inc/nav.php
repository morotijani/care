<?php
$curPublicPage = basename($_SERVER['PHP_SELF'], '.php');
?>
    <!-- Page wrapper -->
    <main class="page-wrapper">

        <!-- Modern Glassmorphic Sticky Navbar -->
        <header class="navbar navbar-expand-lg fixed-top ct-navbar">
            <div class="container">

                <!-- Brand -->
                <a class="navbar-brand" href="<?= PROOT; ?>">
                    <img src="<?= PROOT; ?>assets/media/logo/logo.jpg" class="ct-brand-logo" alt="Care That Feels Like Home Logo">
                    <span class="d-none d-sm-inline-block">
                        <span class="ct-brand-name d-block">Care That Feels Like Home</span>
                        <span class="ct-brand-tag">Bismarck • Mandan, ND</span>
                    </span>
                </a>

                <!-- Right Controls (Theme Switcher + Portal + CTA) -->
                <div class="d-flex align-items-center gap-2 order-lg-3 ms-auto ms-lg-3">
                    <!-- Theme switcher -->
                    <div class="form-check form-switch mode-switch me-1 mb-0" data-bs-toggle="mode" title="Switch Light / Dark Mode">
                        <input class="form-check-input" type="checkbox" id="theme-mode">
                        <label class="form-check-label" for="theme-mode"><i class="ai-sun fs-base"></i></label>
                        <label class="form-check-label" for="theme-mode"><i class="ai-moon fs-base"></i></label>
                    </div>

                    <a class="ct-nav-portal-btn d-none d-xl-inline-flex" href="<?= PROOT; ?>portal/">
                        <i class="fas fa-lock"></i> Portal
                    </a>

                    <a class="btn btn-primary btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1" href="<?= PROOT; ?>request">
                        <i class="fas fa-heart-pulse"></i> Request Care
                    </a>

                    <!-- Mobile menu toggler -->
                    <button class="navbar-toggler ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <!-- Main Navigation -->
                <nav class="collapse navbar-collapse order-lg-2" id="navbarNav">
                    <ul class="navbar-nav mx-auto my-2 my-lg-0 gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'index' ? 'active' : ''; ?>" href="<?= PROOT; ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'about' ? 'active' : ''; ?>" href="<?= PROOT; ?>about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'services' ? 'active' : ''; ?>" href="<?= PROOT; ?>services">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'policies' ? 'active' : ''; ?>" href="<?= PROOT; ?>policies">Policies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'apply' ? 'active' : ''; ?>" href="<?= PROOT; ?>apply">Careers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $curPublicPage === 'contact' ? 'active' : ''; ?>" href="<?= PROOT; ?>contact">Contact</a>
                        </li>
                    </ul>
                    <div class="d-xl-none d-flex flex-column flex-sm-row gap-2 pb-3 pt-2 border-top mt-2">
                        <a class="ct-nav-portal-btn justify-content-center" href="<?= PROOT; ?>portal/">
                            <i class="fas fa-lock"></i> Staff &amp; Client Portal
                        </a>
                        <a class="btn btn-primary btn-sm d-sm-none" href="<?= PROOT; ?>request">
                            <i class="fas fa-heart-pulse me-1"></i> Request Care
                        </a>
                    </div>
                </nav>
            </div>
        </header>
