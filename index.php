<?php
require_once "system/DatabaseConnector.php";
$title      = "Compassionate Home Care in Bismarck & Mandan";
$body_class = '';
include "system/inc/head.php";
include "system/inc/nav.php";
?>

    <!-- Modern Full-Bleed Hero with Emerald-Slate Gradient Scrim -->
    <section class="ct-hero">
        <!-- Background Swiper Slider -->
        <div class="swiper swiper-scale-effect position-absolute top-0 start-0 w-100 h-100" data-swiper-options='{
            "effect": "fade",
            "speed": 900,
            "autoplay": { "delay": 6500, "disableOnInteraction": false },
            "pagination": { "el": ".hero-pagination", "clickable": true }
        }'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="swiper-slide-cover" style="background-image: url(<?= PROOT; ?>assets/media/nurse-education.jpg);"></div>
                </div>
                <div class="swiper-slide">
                    <div class="swiper-slide-cover" style="background-image: url(<?= PROOT; ?>assets/media/companionship.jpg);"></div>
                </div>
                <div class="swiper-slide">
                    <div class="swiper-slide-cover" style="background-image: url(<?= PROOT; ?>assets/media/home-service.jpg);"></div>
                </div>
            </div>
        </div>
        <div class="ct-hero-scrim"></div>

        <!-- Hero Foreground Content -->
        <div class="container position-relative z-2 py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="ct-hero-badge mb-4">
                        <i class="fas fa-award"></i> North Dakota QSP • Provider ID 1496785
                    </span>
                    <h1 class="display-2 fw-bold text-white mb-4" style="line-height: 1.06;">
                        Home Care That Truly Feels Like Home.
                    </h1>
                    <p class="fs-lg mb-4 pb-2" style="color: rgba(255,255,255,0.85); max-width: 580px; line-height: 1.65;">
                        Compassionate, dependable personal care, companionship, skilled nursing education, and non-medical transportation for seniors, individuals with disabilities, and families across Bismarck–Mandan.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= PROOT; ?>request" class="btn btn-primary btn-lg">
                            <i class="fas fa-heart-pulse me-2"></i>Request Home Care
                        </a>
                        <a href="<?= PROOT; ?>apply" class="btn btn-ct-glass btn-lg">
                            <i class="fas fa-user-nurse me-2"></i>Join as Caregiver
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <div class="ct-hero-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge rounded-pill px-3 py-2" style="background: rgba(94,234,212,0.2); color: #5eead4;">
                                <i class="fas fa-shield-heart me-1"></i>Our Care Promise
                            </span>
                            <span class="small" style="color: #cbd5e1;">Bismarck–Mandan, ND</span>
                        </div>
                        <h3 class="h5 fw-bold text-white mb-3">Trusted, Compliant &amp; Person-Centered</h3>
                        <ul class="list-unstyled small mb-4" style="color: #e2e8f0;">
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="fas fa-check-circle mt-1" style="color: #5eead4;"></i>
                                <span><strong>Background-Screened Caregivers</strong> verified through ND QSP &amp; SFN 749 standards.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="fas fa-check-circle mt-1" style="color: #5eead4;"></i>
                                <span><strong>7-Day Service Continuity</strong> &amp; transparent Electronic Visit Verification (EVV).</span>
                            </li>
                            <li class="d-flex align-items-start gap-2 mb-0">
                                <i class="fas fa-check-circle mt-1" style="color: #5eead4;"></i>
                                <span><strong>Full Policy Transparency</strong> with 51 published QSP, HCBS &amp; HIPAA standards.</span>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top border-white border-opacity-10">
                            <a href="tel:+17019344903" class="text-white fw-bold text-decoration-none">
                                <i class="fas fa-phone-volume me-2" style="color: #5eead4;"></i>(701) 934-4903
                            </a>
                            <a href="<?= PROOT; ?>policies" class="small fw-semibold text-decoration-none" style="color: #5eead4;">
                                View Policies &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Stats Ribbon -->
    <section class="ct-stats-strip">
        <div class="container">
            <div class="ct-stats-card">
                <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
                    <div class="col">
                        <div class="ct-stat-num">540+</div>
                        <div class="small fw-semibold text-muted mt-1">Happy Clients Served</div>
                    </div>
                    <div class="col">
                        <div class="ct-stat-num">18+</div>
                        <div class="small fw-semibold text-muted mt-1">Specialized Services</div>
                    </div>
                    <div class="col">
                        <div class="ct-stat-num">51</div>
                        <div class="small fw-semibold text-muted mt-1">QSP Compliance Policies</div>
                    </div>
                    <div class="col">
                        <div class="ct-stat-num">100%</div>
                        <div class="small fw-semibold text-muted mt-1">Heartfelt Dedication</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Bento Showcase -->
    <section class="container py-5 my-md-4">
        <div class="row align-items-center g-5 py-3">
            <div class="col-lg-5">
                <span class="ct-eyebrow"><i class="fas fa-hand-holding-heart"></i> What We Do</span>
                <h2 class="display-5 fw-bold mb-3">Tailored Home Care Designed Around Real Life</h2>
                <p class="text-muted fs-base mb-4" style="line-height: 1.7;">
                    Every individual deserves dignity, comfort, and independence at home. Our trained caregivers and nurses partner with families and North Dakota case managers to deliver reliable daily support.
                </p>
                <ul class="list-unstyled mb-4">
                    <li class="d-flex align-items-center gap-2 mb-2 fw-medium">
                        <i class="fas fa-check-circle" style="color: var(--ct-teal);"></i>
                        ND Medicaid Waiver (HCBS / SPED) &amp; Private Care
                    </li>
                    <li class="d-flex align-items-center gap-2 mb-2 fw-medium">
                        <i class="fas fa-check-circle" style="color: var(--ct-teal);"></i>
                        Flexible hourly, daily, respite &amp; transition support
                    </li>
                    <li class="d-flex align-items-center gap-2 mb-0 fw-medium">
                        <i class="fas fa-check-circle" style="color: var(--ct-teal);"></i>
                        Wheelchair-accessible &amp; escort transportation
                    </li>
                </ul>
                <a class="btn btn-primary" href="<?= PROOT; ?>services">
                    Explore All 18 Services <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="col-lg-7">
                <div class="row row-cols-1 row-cols-sm-2 g-4">
                    <div class="col">
                        <div class="ct-card">
                            <div class="ct-icon-box"><i class="fas fa-car-side"></i></div>
                            <h3 class="h5 fw-bold mb-2">Non-Medical &amp; Medical Transport</h3>
                            <p class="small text-muted mb-3">Safe, punctual local &amp; out-of-town rides, trained escorts, and wheelchair-accessible van transport.</p>
                            <a href="<?= PROOT; ?>services" class="small fw-bold text-decoration-none" style="color: var(--ct-teal);">Learn more &rarr;</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ct-card">
                            <div class="ct-icon-box"><i class="fas fa-house-heart"></i></div>
                            <h3 class="h5 fw-bold mb-2">Home &amp; Personal Care</h3>
                            <p class="small text-muted mb-3">Respectful daily living support, bathing, grooming, meal prep, housekeeping, and seasonal chores.</p>
                            <a href="<?= PROOT; ?>services" class="small fw-bold text-decoration-none" style="color: var(--ct-teal);">Learn more &rarr;</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ct-card">
                            <div class="ct-icon-box"><i class="fas fa-hands-holding-child"></i></div>
                            <h3 class="h5 fw-bold mb-2">Companionship &amp; Respite</h3>
                            <p class="small text-muted mb-3">Warm social engagement that nurtures emotional well-being while giving family caregivers peace of mind.</p>
                            <a href="<?= PROOT; ?>services" class="small fw-bold text-decoration-none" style="color: var(--ct-teal);">Learn more &rarr;</a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ct-card">
                            <div class="ct-icon-box"><i class="fas fa-user-doctor"></i></div>
                            <h3 class="h5 fw-bold mb-2">Nurse Education &amp; Oversight</h3>
                            <p class="small text-muted mb-3">Nurse-led guidance helping clients and families navigate care plans, medications, and chronic conditions.</p>
                            <a href="<?= PROOT; ?>services" class="small fw-bold text-decoration-none" style="color: var(--ct-teal);">Learn more &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works (4-Step Modern Journey) -->
    <section class="ct-warm-section py-5">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;">
                <span class="ct-eyebrow"><i class="fas fa-route"></i> Simple Onboarding</span>
                <h2 class="display-5 fw-bold mb-2">How Care Gets Started</h2>
                <p class="text-muted mb-0">Starting dependable in-home care for yourself or a loved one takes four clear, supportive steps.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
                <div class="col" data-aos="fade-up" data-aos-duration="450">
                    <div class="ct-card text-center">
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ct-teal-soft); color: var(--ct-teal-dark);">Step 01</span>
                        <img src="<?= PROOT; ?>assets/media/request.png" alt="Request Service" class="img-fluid mx-auto d-block mb-3" style="height: 140px; object-fit: contain;">
                        <h3 class="h5 fw-bold mb-2">Request Care</h3>
                        <p class="small text-muted mb-0">Submit our quick online request form or call (701) 934-4903 with your care preferences.</p>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="550">
                    <div class="ct-card text-center">
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ct-teal-soft); color: var(--ct-teal-dark);">Step 02</span>
                        <img src="<?= PROOT; ?>assets/media/consultation.png" alt="Free Consultation" class="img-fluid mx-auto d-block mb-3" style="height: 140px; object-fit: contain;">
                        <h3 class="h5 fw-bold mb-2">Free Consultation</h3>
                        <p class="small text-muted mb-0">We discuss your goals, verify service authorizations, and build a personalized care plan.</p>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="650">
                    <div class="ct-card text-center">
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ct-teal-soft); color: var(--ct-teal-dark);">Step 03</span>
                        <img src="<?= PROOT; ?>assets/media/matching.png" alt="Caregiver Matching" class="img-fluid mx-auto d-block mb-3" style="height: 140px; object-fit: contain;">
                        <h3 class="h5 fw-bold mb-2">Caregiver Match</h3>
                        <p class="small text-muted mb-0">We match you with a vetted, compassionate caregiver trained specifically for your needs.</p>
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-duration="750">
                    <div class="ct-card text-center">
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ct-teal-soft); color: var(--ct-teal-dark);">Step 04</span>
                        <img src="<?= PROOT; ?>assets/media/care.png" alt="Begin Care" class="img-fluid mx-auto d-block mb-3" style="height: 140px; object-fit: contain;">
                        <h3 class="h5 fw-bold mb-2">Begin Home Care</h3>
                        <p class="small text-muted mb-0">Consistent care begins at home with ongoing supervisory check-ins and family peace of mind.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Compliance & Policy Transparency Spotlight -->
    <section class="container py-5 my-md-3">
        <div class="rounded-5 p-4 p-md-5 text-white position-relative overflow-hidden" style="background: linear-gradient(125deg, #0f172a 0%, #115e59 68%, #0d9488 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="ct-hero-badge mb-3"><i class="fas fa-book-medical"></i> Updated November 2026</span>
                    <h2 class="h1 text-white mb-2">Open Standards. Clear Policies. Total Accountability.</h2>
                    <p class="mb-0" style="color: #cbd5e1; max-width: 650px;">
                        Read our newly updated 188-page Policies &amp; Procedures Manual covering all 51 North Dakota QSP, HCBS, HIPAA confidentiality, Participant Rights, and Electronic Visit Verification (EVV) standards.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="<?= PROOT; ?>policies" class="btn btn-light fw-bold rounded-pill px-4 py-2 text-dark">
                        <i class="fas fa-book-open me-2" style="color: var(--ct-teal-dark);"></i>Read Policies
                    </a>
                    <a href="<?= PROOT; ?>policy-download" class="btn btn-ct-glass">
                        <i class="fas fa-file-pdf me-2"></i>Download PDF
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="ct-sand-section py-5">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 600px;">
                <span class="ct-eyebrow"><i class="fas fa-star"></i> Family Voices</span>
                <h2 class="display-5 fw-bold mb-2">Trusted by North Dakota Families</h2>
                <p class="text-muted mb-0">Hear directly from families who count on Care That Feels Like Home every day.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6">
                    <div class="ct-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-3" style="color: #f59e0b;">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="fs-lg mb-4" style="line-height: 1.7;">
                                "The caregiver assigned to my mother was exceptional. She was professional, compassionate, and truly cared about my mother's well-being. I highly recommend this service to anyone looking for quality home care."
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top">
                            <img src="<?= PROOT; ?>assets/media/default-profile.png" alt="Sarah Johnson" width="48" height="48" class="rounded-circle object-fit-cover">
                            <div>
                                <div class="fw-bold">Sarah Johnson</div>
                                <div class="small text-muted">Elderly Care Client Family</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ct-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-3" style="color: #f59e0b;">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="fs-lg mb-4" style="line-height: 1.7;">
                                "Finding reliable care was a challenge until we discovered Care That Feels Like Home. Our caregiver is wonderful, punctual, and warm—we feel completely at ease knowing our loved ones are in good hands."
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top">
                            <img src="<?= PROOT; ?>assets/media/default-profile.png" alt="Michael & Lisa Thompson" width="48" height="48" class="rounded-circle object-fit-cover">
                            <div>
                                <div class="fw-bold">Michael &amp; Lisa Thompson</div>
                                <div class="small text-muted">Home Care Clients</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bismarck-Mandan Community & Final CTA -->
    <section class="container py-5 my-md-4">
        <div class="row align-items-center g-5 mb-5 pb-lg-4">
            <div class="col-lg-6">
                <div class="rounded-5 overflow-hidden shadow-lg position-relative" style="border: 4px solid var(--ct-surface);">
                    <img src="<?= PROOT; ?>assets/media/community.jpeg" alt="Serving Bismarck and Mandan Communities" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ct-eyebrow"><i class="fas fa-map-location-dot"></i> Area of Operations</span>
                <h2 class="display-5 fw-bold mb-3">Proudly Serving Bismarck, Mandan &amp; Surrounding Communities</h2>
                <p class="text-muted fs-base mb-4" style="line-height: 1.7;">
                    Locally headquartered at 311 E Thayer #122 in Bismarck, North Dakota, our team understands our neighbors, North Dakota winters, and the personal connection that turns home assistance into true peace of mind.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= PROOT; ?>request" class="btn btn-primary">Request Service Today</a>
                    <a href="<?= PROOT; ?>contact" class="btn btn-outline-primary">Contact Our Office</a>
                </div>
            </div>
        </div>

        <!-- Ready to Get Started Split Card -->
        <div class="ct-card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm" style="background: url(<?= PROOT; ?>assets/media/started.jpg) center/cover no-repeat;"></div>
                </div>
                <div class="col-lg-6 ps-lg-4">
                    <span class="ct-eyebrow"><i class="fas fa-sparkles"></i> Get Started</span>
                    <h2 class="h1 fw-bold mb-3">Ready for Care That Feels Like Home?</h2>
                    <p class="text-muted mb-4">Whether you are arranging care for a loved one or looking for a meaningful career as a caregiver, our team is ready to connect with you.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= PROOT; ?>request" class="btn btn-primary">Request Home Care</a>
                        <a href="<?= PROOT; ?>apply" class="btn btn-outline-primary">Apply as Caregiver</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include "system/inc/footer.php"; ?>
