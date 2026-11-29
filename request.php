<?php
include_once "system/DatabaseConnector.php";

// Process service request form submission BEFORE HTML output
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["request_submit"])) {
    $name         = sanitize($_POST["name"] ?? '');
    $email        = sanitize($_POST["email"] ?? '');
    $phone        = sanitize($_POST["phone"] ?? '');
    $service_type = sanitize($_POST["service_type"] ?? '');
    $care_for     = sanitize($_POST["care_for"] ?? '');
    $start_date   = sanitize($_POST["start_date"] ?? '');
    $frequency    = sanitize($_POST["frequency"] ?? '');
    $hours        = sanitize($_POST["hours"] ?? '');
    $message      = sanitize($_POST["message"] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($service_type)) {
        $_SESSION["flash_error"] = "Please fill in all required fields.";
        redirect(PROOT . "request");
    } else {
        $sql = "
            INSERT INTO `care_service_requests`(
                `request_id`, `request_name`, `request_email`, `request_phone`,
                `request_service_type`, `request_care_for`, `request_start_date`,
                `request_frequency`, `request_hours`, `request_special_requirements`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $statement = $dbConnection->prepare($sql);
        $result = $statement->execute([guidv4(), $name, $email, $phone, $service_type, $care_for, $start_date, $frequency, $hours, $message]);
        if ($result) {
            $to      = $email;
            $subject = "Caregiver Request Received";
            $body    = "
                <p>
                    Thank you for your request. We will review your information and contact you soon.
                    <br><br>
                    Best regards,<br>
                    - Care That Feels Like Home.
                </p>
            ";
            send_email($name, $to, $subject, $body);

            $_SESSION["flash_success"] = "Thank you for your service request! We will contact you shortly to discuss your care needs.";
            redirect(PROOT . "request");
        } else {
            $_SESSION["flash_error"] = "Something went wrong... please try again!";
            redirect(PROOT . "request");
        }
    }
}

$preselectedService = trim((string)($_GET['service'] ?? ''));
$serviceOptions = [
    'Non-Medical Transportation (Local-OOT Driver)',
    'Chore - Lawn Care',
    'Home Service',
    'Non-Medical Transportation (Escort)',
    'Companionship Services',
    'Transition Coordination',
    'Extended Personal Care - Nurse',
    'Nurse Education',
    'Extended Personal Care - Non-Nurse',
    'Personal Care Service/Waiver - Unit Rate',
    'Respite Care',
    'Supervision',
    'Personal Care Service - Unit Rate',
    'Chore - Snow Removal',
    'One Time Transition Costs',
    'Chore - Labor',
    'Non-Emergency Medical Transport',
    'Non-Emergency Medical Transport - Wheel Chair Accessible Van',
    'Multiple Services',
];

$title      = "Request Home Care Services";
$body_class = '';
include_once "system/inc/head.php";
include "system/inc/nav.php";
?>

    <!-- Modern Page Hero -->
    <section class="ct-page-hero">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= PROOT; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Request Care</li>
                </ol>
            </nav>
            <span class="ct-hero-badge mb-3"><i class="fas fa-heart-pulse"></i> Free Care Consultation</span>
            <h1 class="display-3 fw-bold text-white mb-3">Request Home Care Services</h1>
            <p class="lead mb-0" style="color: rgba(255,255,255,0.82); max-width: 680px;">
                Tell us about the support you or your loved one needs. Our Bismarck–Mandan care coordinator will respond promptly to build a safe, personalized plan.
            </p>
        </div>
    </section>

    <!-- Service Request Form -->
    <section class="ct-warm-section py-5">
        <div class="container py-3">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="ct-form-card p-4 p-md-5 mb-5">
                        <span class="ct-eyebrow"><i class="fas fa-clipboard-list"></i> Service Request</span>
                        <h2 class="h2 fw-bold mb-2">Tell Us About Your Care Needs</h2>
                        <p class="text-muted small mb-4">All information submitted is treated confidentially under Care That Feels Like Home's HIPAA &amp; Privacy Policy (Policy 13).</p>

                        <form method="post" action="">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="name" class="form-label small fw-semibold">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control" required placeholder="Full name">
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
                                    <label for="service_type" class="form-label small fw-semibold">Service Type <span class="text-danger">*</span></label>
                                    <select id="service_type" name="service_type" class="form-select" required>
                                        <?php foreach ($serviceOptions as $opt): ?>
                                            <option value="<?= e($opt); ?>" <?= $preselectedService === $opt ? 'selected' : ''; ?>><?= e($opt); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="care_for" class="form-label small fw-semibold">Care Is For <span class="text-danger">*</span></label>
                                    <select id="care_for" name="care_for" class="form-select" required>
                                        <option value="">Select option</option>
                                        <option value="Self">Self</option>
                                        <option value="Parent">Parent</option>
                                        <option value="Spouse">Spouse</option>
                                        <option value="Child">Child</option>
                                        <option value="Other Family Member">Other Family Member</option>
                                        <option value="Friend">Friend</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="start_date" class="form-label small fw-semibold">Preferred Start Date <span class="text-danger">*</span></label>
                                    <input type="date" id="start_date" name="start_date" class="form-control" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="frequency" class="form-label small fw-semibold">Care Frequency <span class="text-danger">*</span></label>
                                    <select id="frequency" name="frequency" class="form-select" required>
                                        <option value="">Select frequency</option>
                                        <option value="One-time">One-time</option>
                                        <option value="Daily">Daily</option>
                                        <option value="Weekly">Weekly</option>
                                        <option value="24/7 Care">24/7 Care</option>
                                        <option value="Other">Other (please specify below)</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="hours" class="form-label small fw-semibold">Hours Needed (Optional)</label>
                                    <input type="text" id="hours" name="hours" class="form-control" placeholder="e.g., 4 hours per day, 9am–1pm">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label small fw-semibold">Additional Details About Care Needs</label>
                                    <textarea id="message" name="message" class="form-control" rows="4" placeholder="Share mobility needs, Medicaid/QSP authorization details, or special preferences..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                                        <label for="terms" class="form-check-label small">
                                            I acknowledge Care That Feels Like Home's <a href="<?= PROOT; ?>policies" target="_blank" class="fw-semibold">Privacy &amp; Policies Manual</a> <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" name="request_submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Care Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- 3-Step Next Steps -->
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <div class="col">
                            <div class="ct-card text-center">
                                <div class="ct-stat-num mb-2">01</div>
                                <h3 class="h5 fw-bold mb-2">Submit Request</h3>
                                <p class="small text-muted mb-0">Share your care needs, timeline, and service preferences online in under 2 minutes.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="ct-card text-center">
                                <div class="ct-stat-num mb-2">02</div>
                                <h3 class="h5 fw-bold mb-2">Free Consultation</h3>
                                <p class="small text-muted mb-0">Our coordinator contacts you to verify eligibility/authorizations and tailor your care plan.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="ct-card text-center">
                                <div class="ct-stat-num mb-2">03</div>
                                <h3 class="h5 fw-bold mb-2">Begin Home Care</h3>
                                <p class="small text-muted mb-0">We match you with a vetted, compassionate caregiver and begin reliable in-home support.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include_once "system/inc/footer.php"; ?>
