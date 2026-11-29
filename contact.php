<?php
include_once "system/DatabaseConnector.php";

// Process contact form submission BEFORE any HTML output
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["contact_submit"])) {
    $name    = sanitize($_POST["name"] ?? '');
    $email   = sanitize($_POST["email"] ?? '');
    $phone   = sanitize($_POST["phone"] ?? '');
    $message = sanitize($_POST["message"] ?? '');
    $subject = sanitize($_POST["subject"] ?? 'General Inquiry');

    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION["flash_error"] = "Please fill in all required fields.";
        redirect(PROOT . "contact");
    } else {
        $classification = classify_contact_message($name, $email, $phone, $subject, $message);

        $sql = "
            INSERT INTO `care_contact_messages`(
                `message_id`, `message_name`, `message_email`, `message_phone`,
                `message_subject`, `message_message`, `is_important`, `is_spam`, `spam_reason`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $statement = $dbConnection->prepare($sql);
        $result = $statement->execute([
            guidv4(),
            $name,
            $email,
            $phone,
            $subject,
            $message,
            $classification['is_important'],
            $classification['is_spam'],
            $classification['spam_reason']
        ]);
        if ($result) {
            $_SESSION["flash_success"] = "Thank you for your message! We will get back to you soon.";
            redirect(PROOT . "contact");
        } else {
            $_SESSION["flash_error"] = "Something went wrong... please try again!";
            redirect(PROOT . "contact");
        }
    }
}

$title      = "Contact Us";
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
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            <span class="ct-hero-badge mb-3"><i class="fas fa-comments"></i> We're Here to Help</span>
            <h1 class="display-3 fw-bold text-white mb-3">Contact Our Bismarck Office</h1>
            <p class="lead mb-0" style="color: rgba(255,255,255,0.82); max-width: 650px;">
                Have questions about home care services, Medicaid QSP authorizations, caregiver careers, or agency policies? Reach out anytime—our team responds promptly.
            </p>
        </div>
    </section>

    <!-- Contact Form + Info Cards -->
    <section class="ct-warm-section py-5">
        <div class="container py-3">
            <div class="row g-4 align-items-start">
                <!-- Form -->
                <div class="col-lg-7">
                    <div class="ct-form-card p-4 p-md-5">
                        <span class="ct-eyebrow"><i class="fas fa-paper-plane"></i> Send a Message</span>
                        <h2 class="h2 fw-bold mb-2">Get in Touch</h2>
                        <p class="text-muted small mb-4">Fill out the form below for general questions, service inquiries, caregiver applications, or participant feedback.</p>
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
                                    <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="(701) 555-0199">
                                </div>
                                <div class="col-sm-6">
                                    <label for="subject" class="form-label small fw-semibold">Subject</label>
                                    <select id="subject" name="subject" class="form-select">
                                        <option value="General Inquiry">General Inquiry</option>
                                        <option value="Service Request">Service Request</option>
                                        <option value="Employment">Employment</option>
                                        <option value="Feedback">Feedback / Grievance</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label small fw-semibold">Message <span class="text-danger">*</span></label>
                                    <textarea id="message" name="message" class="form-control" rows="5" required placeholder="How can we support you or your loved one?"></textarea>
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" name="contact_submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Direct Contact Sidebar -->
                <div class="col-lg-5">
                    <div class="ct-card mb-4">
                        <h3 class="h5 fw-bold mb-4">Direct Contact Details</h3>
                        <ul class="list-unstyled mb-4">
                            <li class="d-flex align-items-start gap-3 mb-3">
                                <div class="ct-icon-box mb-0" style="width: 44px; height: 44px; font-size: 1rem;"><i class="fas fa-phone"></i></div>
                                <div>
                                    <div class="small text-muted">Telephone</div>
                                    <a href="tel:+17019344903" class="fw-bold text-decoration-none">+1 (701) 934-4903</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3 mb-3">
                                <div class="ct-icon-box mb-0" style="width: 44px; height: 44px; font-size: 1rem;"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <div class="small text-muted">Email</div>
                                    <a href="mailto:info@carethatfeelslikehome.com" class="fw-bold text-decoration-none">info@carethatfeelslikehome.com</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3 mb-0">
                                <div class="ct-icon-box mb-0" style="width: 44px; height: 44px; font-size: 1rem;"><i class="fas fa-location-dot"></i></div>
                                <div>
                                    <div class="small text-muted">Office Address</div>
                                    <div class="fw-semibold">311 E Thayer #122,<br>Bismarck, ND, United States, 58501</div>
                                </div>
                            </li>
                        </ul>

                        <h4 class="h6 fw-bold text-uppercase text-muted mb-3" style="letter-spacing: 0.06em;">Hours of Operation</h4>
                        <ul class="list-unstyled small mb-0">
                            <li class="d-flex justify-content-between py-2 border-bottom"><span>Monday – Friday</span><strong>8:00 AM – 8:00 PM</strong></li>
                            <li class="d-flex justify-content-between py-2 border-bottom"><span>Saturday</span><strong>9:00 AM – 5:00 PM</strong></li>
                            <li class="d-flex justify-content-between py-2"><span>Sunday</span><strong>On-Call / Urgent Support</strong></li>
                        </ul>
                    </div>

                    <div class="ct-card" style="background: linear-gradient(135deg, #0f172a 0%, #115e59 100%); color: #fff; border: 0;">
                        <h3 class="h6 fw-bold text-white mb-2"><i class="fas fa-file-pdf me-2" style="color: #5eead4;"></i>Policies &amp; Participant Rights</h3>
                        <p class="small mb-3" style="color: #cbd5e1;">Review our 51 agency policies—including our non-retaliatory Complaint &amp; Grievance Procedure (Policy 14)—or download the manual PDF.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= PROOT; ?>policies" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-dark">View Policies</a>
                            <a href="<?= PROOT; ?>policy-download" class="btn btn-ct-glass btn-sm px-3">Download PDF</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="mt-5 rounded-5 overflow-hidden shadow-sm border">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2730.8467719749106!2d-100.788943387859!3d46.8073241710075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x52d783147687a4a9%3A0xcd918047f425df0f!2s311%20E%20Thayer%20Ave%20%23122%2C%20Bismarck%2C%20ND%2058501%2C%20USA!5e0!3m2!1sen!2sgh!4v1794961605719!5m2!1sen!2sgh"
                    width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" title="Care That Feels Like Home Office Map"></iframe>
            </div>
        </div>
    </section>

<?php include_once "system/inc/footer.php"; ?>
