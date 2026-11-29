<?php
require_once "system/DatabaseConnector.php";
$title      = "About Us";
$body_class = '';
include "system/inc/head.php";
include "system/inc/nav.php";
?>

    <!-- Modern Hero -->
    <section class="ct-page-hero">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= PROOT; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
            <div class="row align-items-center g-4">
                <div class="col-lg-9">
                    <span class="ct-hero-badge mb-3"><i class="fas fa-heart"></i> Bismarck • Mandan, North Dakota</span>
                    <h1 class="display-3 fw-bold text-white mb-3">About Care That Feels Like Home</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.84); max-width: 720px; line-height: 1.7;">
                        We are a North Dakota Qualified Service Provider (Provider ID 1496785) dedicated to delivering compassionate, high-quality in-home care that supports independence, dignity, and well-being right where our clients feel safest—at home.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story & Mission -->
    <section class="container py-5 my-md-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="rounded-5 overflow-hidden shadow-lg position-relative">
                    <img src="<?= PROOT; ?>assets/media/mission.jpg" alt="Our Mission" class="img-fluid w-100" style="height: 410px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ct-eyebrow"><i class="fas fa-compass"></i> Our Mission</span>
                <h2 class="display-5 fw-bold mb-3">Comfort, Trust &amp; Dignity in Every Visit</h2>
                <p class="text-muted fs-base mb-3" style="line-height: 1.75;">
                    At Care That Feels Like Home, we offer a comprehensive spectrum of home support—including personal care, homemaker services, companionship, respite care, nurse-led education, and safe medical/non-medical transportation.
                </p>
                <p class="text-muted fs-base mb-4" style="line-height: 1.75;">
                    Whether recovering from surgery, navigating daily living support under North Dakota HCBS/Medicaid waivers, or looking for dependable companionship for a loved one, our vetted team brings warmth and clinical accountability into every home.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= PROOT; ?>services" class="btn btn-primary">Explore Our Services</a>
                    <a href="<?= PROOT; ?>policies" class="btn btn-outline-primary">Read Our Policies (51)</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Core Values -->
    <section class="ct-warm-section py-5">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;">
                <span class="ct-eyebrow"><i class="fas fa-gem"></i> Our Core Values</span>
                <h2 class="display-5 fw-bold mb-2">Principles That Guide Every Caregiver</h2>
                <p class="text-muted mb-0">These four commitments define how we care for clients, communicate with families, and uphold North Dakota QSP standards.</p>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <div class="col">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-hand-holding-heart"></i></div>
                        <h3 class="h5 fw-bold mb-2">Compassion</h3>
                        <p class="small text-muted mb-0" style="line-height: 1.65;">We treat every client with heartfelt empathy and respect—bringing warm companionship as well as dependable practical support.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-clock"></i></div>
                        <h3 class="h5 fw-bold mb-2">Reliability</h3>
                        <p class="small text-muted mb-0" style="line-height: 1.65;">Families count on us, and we honor that trust with 7-day coverage planning, qualified backup staff, and punctual visits.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-award"></i></div>
                        <h3 class="h5 fw-bold mb-2">Excellence</h3>
                        <p class="small text-muted mb-0" style="line-height: 1.65;">Continuous caregiver training, practical competency checks, and quarterly quality audits keep our care standards high.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="ct-card">
                        <div class="ct-icon-box"><i class="fas fa-shield-halved"></i></div>
                        <h3 class="h5 fw-bold mb-2">Integrity</h3>
                        <p class="small text-muted mb-0" style="line-height: 1.65;">We act with honesty, HIPAA confidentiality, truthful EVV documentation, and ethical accountability in every interaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership & Clinical Team -->
    <section class="container py-5 my-md-4">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="ct-eyebrow"><i class="fas fa-user-group"></i> Leadership &amp; Nursing</span>
            <h2 class="display-5 fw-bold mb-2">Team of Professionals</h2>
            <p class="text-muted mb-0">Dedicated leadership and nursing professionals committed to safe, compassionate care across North Dakota.</p>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            <div class="col">
                <div class="ct-team-card">
                    <img src="<?= PROOT; ?>assets/media/team/team-2.JPG" alt="Dr. Abdul Rahman Dauda" class="ct-team-img">
                    <div class="p-4 text-center">
                        <h3 class="h5 fw-bold mb-1">Dr. Abdul Rahman Dauda</h3>
                        <div class="small fw-semibold mb-3" style="color: var(--ct-teal);">Chief Executive Officer &amp; Administrator</div>
                        <div class="d-flex justify-content-center gap-2">
                            <a class="btn btn-icon btn-sm btn-outline-secondary rounded-circle" href="https://www.instagram.com/alfaishappy?igsh=MXdxbm1kZTUxd3h2aQ==" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="ai-instagram"></i></a>
                            <a class="btn btn-icon btn-sm btn-outline-secondary rounded-circle" href="https://www.facebook.com/share/1CChPBoFZo/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="ai-facebook"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="ct-team-card">
                    <img src="<?= PROOT; ?>assets/media/team/Kristen.jpg" alt="Kristen Johnson" class="ct-team-img">
                    <div class="p-4 text-center">
                        <h3 class="h5 fw-bold mb-1">Kristen Johnson</h3>
                        <div class="small fw-semibold mb-3" style="color: var(--ct-teal);">Registered Nurse (RN)</div>
                        <p class="small text-muted mb-0">Clinical guidance, nurse education, and caregiver competency support.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="ct-team-card">
                    <img src="<?= PROOT; ?>assets/media/team/Kristin-Olson.jpg" alt="Kristin Olson" class="ct-team-img">
                    <div class="p-4 text-center">
                        <h3 class="h5 fw-bold mb-1">Kristin Olson</h3>
                        <div class="small fw-semibold mb-3" style="color: var(--ct-teal);">Bachelor of Science in Nursing (BSN)</div>
                        <p class="small text-muted mb-0">Quality care coordination and family health education.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Our Team CTA -->
    <section class="container pb-5 mb-md-4">
        <div class="ct-card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="ct-eyebrow"><i class="fas fa-briefcase-medical"></i> Careers</span>
                    <h2 class="h1 fw-bold mb-3">Join Our Team of Caregivers</h2>
                    <p class="text-muted mb-4">Are you passionate about making a real difference in people's lives? Enjoy flexible scheduling, structured training, and supportive leadership.</p>
                    <a href="<?= PROOT; ?>apply" class="btn btn-primary">Apply Now <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
                <div class="col-lg-6">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm" style="background: url(<?= PROOT; ?>assets/media/cover-5.jpg) center/cover no-repeat;"></div>
                </div>
            </div>
        </div>
    </section>

<?php include "system/inc/footer.php"; ?>
