<?php
include_once "system/DatabaseConnector.php";

// Process application form submission BEFORE HTML output
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["apply_submit"])) {
    $name         = sanitize($_POST["name"] ?? '');
    $email        = sanitize($_POST["email"] ?? '');
    $phone        = sanitize($_POST["phone"] ?? '');
    $experience   = sanitize($_POST["experience"] ?? '');
    $service_type = sanitize($_POST["service_type"] ?? '');
    $availability = sanitize($_POST["availability"] ?? '');
    $address      = sanitize($_POST["address"] ?? "");
    $message      = sanitize($_POST["message"] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($experience)) {
        $_SESSION["flash_error"] = "Please fill in all required fields.";
        redirect(PROOT . "apply");
    } else {
        $sql = "
            INSERT INTO `care_applications`(
                `application_id`, `application_name`, `application_email`, `application_phone`,
                `application_experience`, `application_service_type`, `application_availability`,
                `application_address`, `application_message`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $statement = $dbConnection->prepare($sql);
        $result = $statement->execute([guidv4(), $name, $email, $phone, $experience, $service_type, $availability, $address, $message]);
        if ($result) {
            $to      = $email;
            $subject = "Caregiver Application Received";
            $body    = "
                <p>
                    Thank you for your application. We will review your information and contact you soon.
                    <br><br>
                    Best regards,<br>
                    - Care That Feels Like Home.
                </p>
            ";
            send_email($name, $to, $subject, $body);

            $_SESSION["flash_success"] = "Thank you for your application! We will review your information and contact you soon.";
            redirect(PROOT . "apply");
        } else {
            $_SESSION["flash_error"] = "Something went wrong... please try again!";
            redirect(PROOT . "apply");
        }
    }
}

$title      = "Apply as Caregiver";
$body_class = '';
include_once "system/inc/head.php";
include_once "system/inc/nav.php";
?>

    <!-- Modern Page Hero -->
    <section class="ct-page-hero">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= PROOT; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Apply as Caregiver</li>
                </ol>
            </nav>
            <span class="ct-hero-badge mb-3"><i class="fas fa-user-nurse"></i> Now Hiring in Bismarck–Mandan</span>
            <h1 class="display-3 fw-bold text-white mb-3">Build a Meaningful Caregiving Career</h1>
            <p class="lead mb-0" style="color: rgba(255,255,255,0.82); max-width: 680px;">
                We're looking for compassionate, reliable caregivers, QSPs, CNAs, nurses, and drivers who take pride in bringing warmth and safety to North Dakota homes.
            </p>
        </div>
    </section>

    <!-- Application Form -->
    <section class="ct-warm-section py-5">
        <div class="container py-3">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="ct-form-card p-4 p-md-5 mb-5">
                        <span class="ct-eyebrow"><i class="fas fa-file-pen"></i> Caregiver Application</span>
                        <h2 class="h2 fw-bold mb-2">Join Our Team of Caregivers</h2>
                        <p class="text-muted small mb-4">Complete the form below and our hiring team will follow up regarding screening, ND QSP credentials, and next steps.</p>

                        <form method="post" action="">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control" required placeholder="Your full legal name">
                                </div>
                                <div class="col-sm-6">
                                    <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
                                </div>
                                <div class="col-sm-6">
                                    <label for="phone" class="form-label small fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" id="phone" name="phone" class="form-control" required placeholder="(701) 555-0199">
                                </div>
                                <div class="col-sm-6">
                                    <label for="experience" class="form-label small fw-semibold">Years of Experience <span class="text-danger">*</span></label>
                                    <select id="experience" name="experience" class="form-select" required>
                                        <option value="">Select experience</option>
                                        <option value="Less than 1 year">Less than 1 year</option>
                                        <option value="1-2 years">1–2 years</option>
                                        <option value="3-5 years">3–5 years</option>
                                        <option value="5+ years">5+ years</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="service_type" class="form-label small fw-semibold">Preferred Service Type <span class="text-danger">*</span></label>
                                    <select id="service_type" name="service_type" class="form-select" required>
                                        <option value="">Select service type</option>
                                        <option value="Non-Medical Transportation (Local-OOT Driver)">Non-Medical Transportation (Local-OOT Driver)</option>
                                        <option value="Chore - Lawn Care">Chore - Lawn Care</option>
                                        <option value="Home Service">Home Service</option>
                                        <option value="Non-Medical Transportation (Escort)">Non-Medical Transportation (Escort)</option>
                                        <option value="Companionship Services">Companionship Services</option>
                                        <option value="Transition Coordination">Transition Coordination</option>
                                        <option value="Extended Personal Care - Nurse">Extended Personal Care - Nurse</option>
                                        <option value="Nurse Education">Nurse Education</option>
                                        <option value="Extended Personal Care - Non-Nurse">Extended Personal Care - Non-Nurse</option>
                                        <option value="Personal Care Service/Waiver - Unit Rate">Personal Care Service/Waiver - Unit Rate</option>
                                        <option value="Respite Care">Respite Care</option>
                                        <option value="Supervision">Supervision</option>
                                        <option value="Personal Care Service - Unit Rate">Personal Care Service - Unit Rate</option>
                                        <option value="Chore - Snow Removal">Chore - Snow Removal</option>
                                        <option value="One Time Transition Costs">One Time Transition Costs</option>
                                        <option value="Chore - Labor">Chore - Labor</option>
                                        <option value="Non-Emergency Medical Transport">Non-Emergency Medical Transport</option>
                                        <option value="Non-Emergency Medical Transport - Wheel Chair Accessible Van">Non-Emergency Medical Transport - Wheel Chair Accessible Van</option>
                                        <option value="Any">Any / All Services</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="availability" class="form-label small fw-semibold">Availability <span class="text-danger">*</span></label>
                                    <select id="availability" name="availability" class="form-select" required>
                                        <option value="">Select availability</option>
                                        <option value="Full-time">Full-time</option>
                                        <option value="Part-time">Part-time</option>
                                        <option value="Weekends only">Weekends only</option>
                                        <option value="Evenings only">Evenings only</option>
                                        <option value="Flexible">Flexible</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label small fw-semibold">Residential Address (City, State)</label>
                                    <input type="text" id="address" name="address" class="form-control" placeholder="e.g., Bismarck, ND">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label small fw-semibold">Tell Us About Yourself &amp; Your Caregiving Experience</label>
                                    <textarea id="message" name="message" class="form-control" rows="4" placeholder="Share certifications (SFN 749, CNA, RN/LPN, CPR), background, or passion for caregiving..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                                        <label for="terms" class="form-check-label small">
                                            I have reviewed and agree to abide by Care That Feels Like Home's <a href="<?= PROOT; ?>policies" target="_blank" class="fw-semibold">Policies &amp; Procedures</a> <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" name="apply_submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Why Join Us Cards -->
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <div class="col">
                            <div class="ct-card">
                                <div class="ct-icon-box"><i class="fas fa-hand-holding-dollar"></i></div>
                                <h3 class="h5 fw-bold mb-2">Competitive Pay</h3>
                                <p class="small text-muted mb-0">Fair, transparent compensation that values your caregiving skills, reliability, and compassion.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="ct-card">
                                <div class="ct-icon-box"><i class="fas fa-calendar-check"></i></div>
                                <h3 class="h5 fw-bold mb-2">Flexible Scheduling</h3>
                                <p class="small text-muted mb-0">Full-time, part-time, evening, and weekend shifts tailored around your life and family.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="ct-card">
                                <div class="ct-icon-box"><i class="fas fa-graduation-cap"></i></div>
                                <h3 class="h5 fw-bold mb-2">Training &amp; Growth</h3>
                                <p class="small text-muted mb-0">Structured NDCPD medication &amp; QSP training, nurse mentorship, and digital staff portal tools.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include_once "system/inc/footer.php"; ?>
