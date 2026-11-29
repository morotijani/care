    </main>

    <!-- Modern Executive Footer with Policies & Direct PDF Download -->
    <footer class="footer ct-footer pt-5 pb-4">
        <div class="container pt-3 pt-md-4">
            <div class="row g-4 pb-5">
                <!-- Brand & Mission Column -->
                <div class="col-lg-4 pe-lg-4">
                    <a class="d-inline-flex align-items-center gap-3 text-white mb-3" href="<?= PROOT; ?>">
                        <img src="<?= PROOT; ?>assets/media/logo/logo.jpg" width="46" height="46" alt="Care That Feels Like Home" style="border-radius: 12px; object-fit: cover; border: 2px solid rgba(94,234,212,0.35);">
                        <div>
                            <div class="ct-serif fw-bold fs-5 lh-sm text-white">Care That Feels Like Home</div>
                            <div style="font-size: 0.7rem; color: #5eead4; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 700;">ND QSP Provider ID 1496785</div>
                        </div>
                    </a>
                    <p class="small mb-4" style="color: #94a3b8; line-height: 1.65;">
                        Delivering compassionate, dependable in-home care, personal assistance, skilled nursing education, and non-medical transportation to individuals and families across Bismarck, Mandan, and surrounding North Dakota communities.
                    </p>
                    <div class="d-flex gap-2">
                        <a class="btn btn-icon btn-sm rounded-circle" style="background: rgba(255,255,255,0.08); color: #e2e8f0;" href="https://www.facebook.com/share/1CChPBoFZo/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="ai-facebook"></i>
                        </a>
                        <a class="btn btn-icon btn-sm rounded-circle" style="background: rgba(255,255,255,0.08); color: #e2e8f0;" href="https://www.instagram.com/alfaishappy?igsh=MXdxbm1kZTUxd3h2aQ==" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <i class="ai-instagram"></i>
                        </a>
                        <a class="btn btn-icon btn-sm rounded-circle" style="background: rgba(255,255,255,0.08); color: #e2e8f0;" href="mailto:info@carethatfeelslikehome.com" aria-label="Email">
                            <i class="ai-mail"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="ct-footer-heading">Explore</div>
                    <ul class="ct-footer-links">
                        <li><a href="<?= PROOT; ?>">Home</a></li>
                        <li><a href="<?= PROOT; ?>about">About Us</a></li>
                        <li><a href="<?= PROOT; ?>services">Our Services</a></li>
                        <li><a href="<?= PROOT; ?>request">Request Home Care</a></li>
                        <li><a href="<?= PROOT; ?>apply">Apply as Caregiver</a></li>
                        <li><a href="<?= PROOT; ?>contact">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Portals & Contact -->
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="ct-footer-heading">Contact &amp; Portals</div>
                    <ul class="ct-footer-links">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fas fa-phone mt-1" style="color:#5eead4;"></i>
                            <a href="tel:+17019344903">+1 (701) 934-4903</a>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fas fa-envelope mt-1" style="color:#5eead4;"></i>
                            <a href="mailto:info@carethatfeelslikehome.com">info@carethatfeelslikehome.com</a>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fas fa-location-dot mt-1" style="color:#5eead4;"></i>
                            <span style="color:#94a3b8;">311 E Thayer #122,<br>Bismarck, ND, United States, 58501</span>
                        </li>
                        <li class="pt-2">
                            <a href="<?= PROOT; ?>portal/" class="fw-semibold" style="color:#5eead4;">
                                <i class="fas fa-lock me-1"></i>Staff &amp; Client Portal &rarr;
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Policies & Procedures Highlight Box -->
                <div class="col-md-4 col-lg-3">
                    <div class="ct-footer-policy-box">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill" style="background: rgba(94,234,212,0.18); color: #5eead4; font-size: 0.68rem;">UPDATED NOV 2026</span>
                        </div>
                        <div class="fw-bold text-white mb-1" style="font-size: 0.96rem;">Policies &amp; Procedures Manual</div>
                        <p class="small mb-3" style="color: #cbd5e1; font-size: 0.8rem; line-height: 1.5;">
                            Read all 51 QSP, HCBS, HIPAA &amp; EVV policies online or download the complete 188-page manual PDF.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?= PROOT; ?>policies" class="btn btn-sm rounded-pill fw-semibold" style="background: #14b8a6; color: #042f2e;">
                                <i class="fas fa-book-open me-1"></i>View Policies Online
                            </a>
                            <a href="<?= PROOT; ?>policy-download" class="btn btn-sm btn-outline-light rounded-pill fw-semibold" style="border-color: rgba(255,255,255,0.28); font-size: 0.8rem;">
                                <i class="fas fa-file-pdf me-1"></i>Download PDF (188 pp.)
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom Bar -->
            <div class="ct-footer-bottom pt-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 small">
                <div style="color: #94a3b8;">
                    &copy; <?= date('Y'); ?> Care That Feels Like Home. All rights reserved.
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= PROOT; ?>policies">Policies &amp; Procedures</a>
                    <a href="<?= PROOT; ?>policy-download">Download Policy PDF</a>
                    <a href="<?= PROOT; ?>portal/">Staff &amp; Client Portal</a>
                    <a href="<?= PROOT; ?>contact">Grievance &amp; Feedback</a>
                </div>
            </div>
        </div>
    </footer>

    <?= $flash_user; ?>

    <!-- Back to top button -->
    <a class="btn-scroll-top" href="#top" data-scroll aria-label="Scroll back to top">
        <svg viewBox="0 0 40 40" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <circle cx="20" cy="20" r="19" fill="none" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"></circle>
        </svg>
        <i class="ai-arrow-up"></i>
    </a>

    <script src="<?= PROOT; ?>assets/js/jquery-3.7.1.min.js"></script>
    <script src="<?= PROOT; ?>assets/js/swiper-bundle.min.js"></script>
    <script src="<?= PROOT; ?>assets/js/aos.js"></script>
    <script src="<?= PROOT; ?>assets/js/theme.min.js"></script>
    <script src="<?= PROOT; ?>assets/js/customizer.min.js"></script>

    <script>
        if (window.jQuery) {
            $("#temporary").fadeOut(12000);
        }
    </script>
</body>
</html>
