<?php
require_once "system/DatabaseConnector.php";
$title      = "Our Services";
$body_class = '';

$servicesList = [
    ['cat' => 'transport', 'icon' => 'fa-car-side',           'title' => 'Non-Medical Transportation (Local-OOT Driver)', 'desc' => 'Safe and reliable non-medical transportation for local and out-of-town appointments so clients arrive comfortably and on time.'],
    ['cat' => 'transport', 'icon' => 'fa-person-walking-with-cane', 'title' => 'Non-Medical Transportation (Escort)', 'desc' => 'Trained escorts accompany and support clients throughout their journey—providing hands-on assistance, comfort, and peace of mind.'],
    ['cat' => 'transport', 'icon' => 'fa-truck-medical',      'title' => 'Non-Emergency Medical Transport', 'desc' => 'Dependable door-to-door transportation for medical visits, clinics, dialysis, and follow-up appointments.'],
    ['cat' => 'transport', 'icon' => 'fa-wheelchair',         'title' => 'Non-Emergency Medical Transport - Wheel Chair Accessible Van', 'desc' => 'Safe, comfortable, ADA-accessible wheelchair van transportation for medical appointments and essential community trips.'],
    ['cat' => 'personal',  'icon' => 'fa-hand-holding-heart', 'title' => 'Personal Care Service - Unit Rate', 'desc' => 'Customized daily assistance with hygiene, dressing, grooming, meal prep, and mobility tailored per authorized service unit.'],
    ['cat' => 'personal',  'icon' => 'fa-file-medical',       'title' => 'Personal Care Service/Waiver - Unit Rate', 'desc' => 'Accessible, person-centered personal care delivered under North Dakota Medicaid HCBS / Waiver authorizations.'],
    ['cat' => 'personal',  'icon' => 'fa-user-nurse',         'title' => 'Extended Personal Care - Nurse', 'desc' => 'Skilled nursing care for clients with advanced health needs, including clinical monitoring, wound care, and complex care routines.'],
    ['cat' => 'personal',  'icon' => 'fa-hands-holding-circle','title' => 'Extended Personal Care - Non-Nurse', 'desc' => 'Trained caregivers supporting personal hygiene, grooming, feeding assistance, and safe mobility to preserve comfort and dignity.'],
    ['cat' => 'personal',  'icon' => 'fa-chalkboard-user',    'title' => 'Nurse Education', 'desc' => 'Nurse-led education helping participants and families understand health conditions, medications, and safe home care routines.'],
    ['cat' => 'support',   'icon' => 'fa-people-arrows',      'title' => 'Companionship Services', 'desc' => 'Meaningful companionship, conversation, shared hobbies, and gentle daily routine support to nurture emotional well-being.'],
    ['cat' => 'support',   'icon' => 'fa-mug-hot',            'title' => 'Respite Care', 'desc' => 'Dependable temporary relief for family caregivers—ensuring your loved one receives seamless, attentive care while you recharge.'],
    ['cat' => 'support',   'icon' => 'fa-eye',                'title' => 'Supervision', 'desc' => 'Attentive safety oversight at home or in the community to support daily routines and prevent avoidable risks.'],
    ['cat' => 'support',   'icon' => 'fa-arrows-turn-right',  'title' => 'Transition Coordination', 'desc' => 'Warm coordination between hospital, facility, and home—organizing schedules, transportation, and home readiness smoothly.'],
    ['cat' => 'support',   'icon' => 'fa-box-open',           'title' => 'One Time Transition Costs', 'desc' => 'Support with essential one-time move-in and setup needs when transitioning into a safe independent living environment.'],
    ['cat' => 'home',      'icon' => 'fa-house-chimney',      'title' => 'Home Service', 'desc' => 'Light housekeeping, nutritious meal preparation, laundry, dishes, and daily home upkeep for a clean, comfortable home.'],
    ['cat' => 'home',      'icon' => 'fa-leaf',               'title' => 'Chore - Lawn Care', 'desc' => 'Seasonal mowing, trimming, and outdoor maintenance to keep yards safe, tidy, and accessible.'],
    ['cat' => 'home',      'icon' => 'fa-snowflake',          'title' => 'Chore - Snow Removal', 'desc' => 'Prompt North Dakota winter clearing of driveways, walkways, and entry steps to prevent slips and maintain safe access.'],
    ['cat' => 'home',      'icon' => 'fa-screwdriver-wrench', 'title' => 'Chore - Labor', 'desc' => 'Reliable general labor support including light home maintenance, heavy household tasks, and safe space preparation.'],
];

include "system/inc/head.php";
include "system/inc/nav.php";
?>

    <!-- Modern Hero -->
    <section class="ct-page-hero">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= PROOT; ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Services</li>
                </ol>
            </nav>
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <span class="ct-hero-badge mb-3"><i class="fas fa-grid-2"></i> 18 Authorized Home &amp; Community Services</span>
                    <h1 class="display-3 fw-bold text-white mb-3">Our Care Services</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.82); max-width: 680px;">
                        Comprehensive, compassionate in-home care, skilled support, chores, and accessible transportation designed to protect comfort and independence in Bismarck–Mandan.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= PROOT; ?>request" class="btn btn-primary btn-lg">
                        <i class="fas fa-heart-pulse me-2"></i>Request Care
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Pills + Services Grid -->
    <section class="ct-warm-section py-5">
        <div class="container py-3">
            <!-- Category Filters -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <button type="button" class="ct-filter-pill active" data-cat="all">All Services (<?= count($servicesList); ?>)</button>
                <button type="button" class="ct-filter-pill" data-cat="personal">Personal Care &amp; Nursing</button>
                <button type="button" class="ct-filter-pill" data-cat="transport">Transportation</button>
                <button type="button" class="ct-filter-pill" data-cat="support">Companionship &amp; Support</button>
                <button type="button" class="ct-filter-pill" data-cat="home">Home &amp; Chores</button>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($servicesList as $svc): ?>
                    <div class="col svc-card-col" data-cat="<?= e($svc['cat']); ?>">
                        <div class="ct-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="ct-icon-box"><i class="fas <?= e($svc['icon']); ?>"></i></div>
                                <h3 class="h5 fw-bold mb-2"><?= e($svc['title']); ?></h3>
                                <p class="small text-muted mb-4" style="line-height: 1.65;"><?= e($svc['desc']); ?></p>
                            </div>
                            <div class="pt-3 border-top">
                                <a href="<?= PROOT; ?>request?service=<?= urlencode($svc['title']); ?>" class="small fw-bold text-decoration-none" style="color: var(--ct-teal);">
                                    Request This Service <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA Banner -->
            <div class="mt-5 p-4 p-md-5 rounded-5 text-white text-center" style="background: linear-gradient(135deg, #0f172a 0%, #115e59 100%);">
                <h2 class="h1 text-white mb-2">Not Sure Which Service Fits Best?</h2>
                <p class="mb-4 mx-auto" style="max-width: 600px; color: #cbd5e1;">
                    Tell us about your loved one's daily routine or North Dakota Medicaid waiver authorization—our care coordinators will guide you step by step.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= PROOT; ?>request" class="btn btn-primary btn-lg">Request Service</a>
                    <a href="<?= PROOT; ?>contact" class="btn btn-ct-glass btn-lg">Talk to Our Team</a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('.ct-filter-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.ct-filter-pill').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                var cat = btn.getAttribute('data-cat');
                document.querySelectorAll('.svc-card-col').forEach(function (col) {
                    col.style.display = (cat === 'all' || col.getAttribute('data-cat') === cat) ? '' : 'none';
                });
            });
        });
    </script>

<?php include "system/inc/footer.php"; ?>
