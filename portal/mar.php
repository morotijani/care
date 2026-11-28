<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();

$portalUser = portal_require_auth($dbConnection, ['caregiver']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$pageTitle = 'Daily Medication Charting (MAR) & Competency';
$marCat    = portal_mar_catalog();
$rawTab    = (string)($_GET['tab'] ?? 'chart');
$activeTab = in_array($rawTab, ['chart', 'records', 'guide'], true) ? $rawTab : 'chart';
$errorMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and try again.';
    } else {
        $marAction = $_POST['mar_action'] ?? '';

        if ($marAction === 'submit_daily_mar') {
            $participant = trim((string)($_POST['participant_name'] ?? ''));
            $dob         = trim((string)($_POST['participant_dob'] ?? ''));
            $medicaidId  = trim((string)($_POST['nd_medicaid_id'] ?? ''));
            $marDate     = trim((string)($_POST['mar_date'] ?? date('Y-m-d')));
            $allergies   = trim((string)($_POST['allergies'] ?? 'NKDA'));
            $pharmacy    = trim((string)($_POST['pharmacy_phone'] ?? ''));
            $authRef     = trim((string)($_POST['service_auth_ref'] ?? ''));
            $authTask    = trim((string)($_POST['authorized_task'] ?? 'S — WPC Assistance with Self-Administration'));
            $staffSig    = trim((string)($_POST['staff_signature'] ?? $portalUser['user_fullname']));
            $staffShift  = trim((string)($_POST['staff_shift'] ?? ''));
            $addSig      = trim((string)($_POST['additional_staff_sig'] ?? ''));
            $addShift    = trim((string)($_POST['additional_staff_shift'] ?? ''));
            $incidentRef = trim((string)($_POST['incident_ref'] ?? ''));
            $ctrlRef     = trim((string)($_POST['controlled_count_ref'] ?? ''));

            $vaultRef = care_store_portal_upload('mar_pdf_upload');
            if ($vaultRef === false) {
                $errorMsg = 'Invalid attachment file. Allowed: PDF, JPG, PNG, DOC, DOCX (max 15 MB).';
            } elseif ($participant === '') {
                $errorMsg = 'Participant Name is required.';
            } else {
                // Collect scheduled rows
                $schedRows = [];
                foreach ((array)($_POST['sched'] ?? []) as $r) {
                    if (!is_array($r)) continue;
                    $med = trim((string)($r['med'] ?? ''));
                    if ($med === '' && trim((string)($r['notes'] ?? '')) === '') continue;
                    $rawTask = (string)($r['task'] ?? 'S');
                    $rawOut  = (string)($r['outcome'] ?? 'C');
                    $schedRows[] = [
                        'med'       => $med,
                        'dose'      => trim((string)($r['dose'] ?? '')),
                        'sched_t'   => trim((string)($r['sched_t'] ?? '')),
                        'actual_t'  => trim((string)($r['actual_t'] ?? '')),
                        'task'      => in_array($rawTask, ['S', 'A'], true) ? $rawTask : 'S',
                        'outcome'   => in_array($rawOut, ['C', 'R', 'M', 'H', 'U', 'N'], true) ? $rawOut : 'C',
                        'initials'  => strtoupper(trim((string)($r['initials'] ?? ''))),
                        'notes'     => trim((string)($r['notes'] ?? '')),
                    ];
                }

                // Collect PRN rows
                $prnRows = [];
                foreach ((array)($_POST['prn'] ?? []) as $r) {
                    if (!is_array($r)) continue;
                    $med = trim((string)($r['med'] ?? ''));
                    if ($med === '') continue;
                    $prnRows[] = [
                        'med'      => $med,
                        'reason'   => trim((string)($r['reason'] ?? '')),
                        'actual_t' => trim((string)($r['actual_t'] ?? '')),
                        'code'     => trim((string)($r['code'] ?? 'S / C')),
                        'followup' => trim((string)($r['followup'] ?? '')),
                        'initials' => strtoupper(trim((string)($r['initials'] ?? ''))),
                    ];
                }

                // Collect Exception rows
                $excRows = [];
                foreach ((array)($_POST['exc'] ?? []) as $r) {
                    if (!is_array($r)) continue;
                    $issue = trim((string)($r['issue'] ?? ''));
                    if ($issue === '' && trim((string)($r['exc_id'] ?? '')) === '') continue;
                    $excRows[] = [
                        'exc_id'   => trim((string)($r['exc_id'] ?? '')),
                        'issue'    => $issue,
                        'notified' => trim((string)($r['notified'] ?? '')),
                        'action'   => trim((string)($r['action'] ?? '')),
                        'outcome'  => trim((string)($r['outcome'] ?? '')),
                        'initials' => strtoupper(trim((string)($r['initials'] ?? ''))),
                    ];
                }

                if (empty($schedRows) && empty($prnRows) && empty($excRows) && $vaultRef === null) {
                    $errorMsg = 'Please enter at least one Scheduled, PRN, or Exception MAR row (or upload a signed MAR PDF).';
                } else {
                    $marUuid = guidv4();
                    $ins = $dbConnection->prepare("
                        INSERT INTO care_mar_records (
                            mar_id, record_type, staff_user_id, staff_name,
                            participant_name, participant_dob, nd_medicaid_id_enc, mar_date,
                            allergies, pharmacy_phone, service_auth_ref, authorized_task,
                            scheduled_rows_json, prn_rows_json, exception_rows_json, audit_amendments_json,
                            staff_signature, staff_shift, additional_staff_sig, additional_staff_shift,
                            incident_ref, controlled_count_ref, uploaded_vault_file, status
                        ) VALUES (?, 'daily_mar', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '[]', ?, ?, ?, ?, ?, ?, ?, 'submitted')
                    ");
                    $ins->execute([
                        $marUuid, $portalUser['user_id'], $portalUser['user_fullname'],
                        $participant, $dob, care_encrypt_pii($medicaidId), $marDate,
                        $allergies, $pharmacy, $authRef, $authTask,
                        json_encode($schedRows, JSON_UNESCAPED_UNICODE),
                        json_encode($prnRows, JSON_UNESCAPED_UNICODE),
                        json_encode($excRows, JSON_UNESCAPED_UNICODE),
                        $staffSig !== '' ? $staffSig : $portalUser['user_fullname'],
                        $staffShift, $addSig, $addShift, $incidentRef, $ctrlRef, $vaultRef,
                    ]);

                    portal_log_event($dbConnection, 'mar_submitted', $portalUser['user_id'], 'Daily MAR for ' . $participant . ' (' . $marDate . ')');
                    $_SESSION['flash_success'] = 'Daily MAR (CTFLH-MAR-01) for ' . e($participant) . ' saved and locked with Policy 45 audit-trail protection!';
                    redirect(PROOT . 'portal/mar?tab=records');
                }
            }
        } elseif ($marAction === 'add_amendment') {
            // Policy 45 Immutable Audit-Trail Correction (never alters original entries!)
            $targetMarId = trim((string)($_POST['target_mar_id'] ?? ''));
            $entryType   = trim((string)($_POST['amend_type'] ?? 'Late Entry / Clarification'));
            $amendText   = trim((string)($_POST['amend_text'] ?? ''));
            $amendInit   = strtoupper(trim((string)($_POST['amend_initials'] ?? '')));

            if ($targetMarId === '' || $amendText === '' || $amendInit === '') {
                $errorMsg = 'Please complete all fields to log a Policy 45 audit-trail amendment.';
                $activeTab = 'records';
            } else {
                $st = $dbConnection->prepare("SELECT id, audit_amendments_json FROM care_mar_records WHERE mar_id = ? AND staff_user_id = ? LIMIT 1");
                $st->execute([$targetMarId, $portalUser['user_id']]);
                $rec = $st->fetch(PDO::FETCH_ASSOC);
                if ($rec) {
                    $existing = json_decode((string)$rec['audit_amendments_json'], true);
                    if (!is_array($existing)) $existing = [];
                    $existing[] = [
                        'timestamp' => date('Y-m-d H:i:s'),
                        'author'    => $portalUser['user_fullname'],
                        'initials'  => $amendInit,
                        'type'      => $entryType,
                        'details'   => $amendText,
                    ];
                    $up = $dbConnection->prepare("UPDATE care_mar_records SET audit_amendments_json = ? WHERE id = ?");
                    $up->execute([json_encode($existing, JSON_UNESCAPED_UNICODE), $rec['id']]);
                    portal_log_event($dbConnection, 'mar_amendment', $portalUser['user_id'], 'Audit amendment on MAR ' . $targetMarId);
                    $_SESSION['flash_success'] = 'Audit-trail amendment appended cleanly (original signed entries preserved intact).';
                    redirect(PROOT . 'portal/mar?tab=records');
                }
            }
        } elseif ($marAction === 'submit_competency') {
            $ratings = (array)($_POST['comp_rating'] ?? []);
            $itemsData = [];
            foreach ($marCat['competency_items'] as $idx => $txt) {
                $rawRat = (string)($ratings[$idx] ?? 'P');
                $rVal   = in_array($rawRat, ['P', 'R', 'N/A'], true) ? $rawRat : 'P';
                $itemsData[$idx] = ['item' => $txt, 'rating' => $rVal];
            }
            $compPayload = [
                'employee_role'    => trim((string)($_POST['comp_role'] ?? 'Caregiver / QSP')),
                'training_date'    => trim((string)($_POST['comp_date'] ?? date('Y-m-d'))),
                'items'            => $itemsData,
                'result'           => trim((string)($_POST['comp_result'] ?? 'Satisfactory')),
                'restrictions'     => trim((string)($_POST['comp_restrictions'] ?? 'WPC Assistance with Self-Administration ONLY unless RN delegated')),
                'instructor_name'  => trim((string)($_POST['comp_instructor'] ?? '')),
                'employee_sig'     => trim((string)($_POST['comp_emp_sig'] ?? $portalUser['user_fullname'])),
            ];
            $marUuid = guidv4();
            $ins = $dbConnection->prepare("
                INSERT INTO care_mar_records (
                    mar_id, record_type, staff_user_id, staff_name, mar_date,
                    competency_data_json, staff_signature, status
                ) VALUES (?, 'competency', ?, ?, ?, ?, ?, 'submitted')
            ");
            $ins->execute([
                $marUuid, $portalUser['user_id'], $portalUser['user_fullname'],
                $compPayload['training_date'], json_encode($compPayload, JSON_UNESCAPED_UNICODE),
                $compPayload['employee_sig'],
            ]);
            portal_log_event($dbConnection, 'mar_competency', $portalUser['user_id'], 'Submitted MAR Competency Acknowledgment');
            $_SESSION['flash_success'] = 'MAR Caregiver Competency & Training Acknowledgment submitted for Supervisor/RN review!';
            redirect(PROOT . 'portal/mar?tab=records');
        }
    }
}

// Fetch user's MAR records
$myMarStmt = $dbConnection->prepare("SELECT * FROM care_mar_records WHERE staff_user_id = ? ORDER BY created_at DESC LIMIT 40");
$myMarStmt->execute([$portalUser['user_id']]);
$myMarRecords = $myMarStmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<!-- Top Tabs & Blank PDF Download -->
<div class="card-modern p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <ul class="nav nav-pills gap-2">
        <li class="nav-item">
            <a class="nav-link rounded-3 <?= $activeTab === 'chart' ? 'active bg-dark' : 'text-dark bg-light'; ?>" href="<?= PROOT; ?>portal/mar?tab=chart">
                <i class="fas fa-pills me-1"></i>New Daily MAR (CTFLH-MAR-01)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-3 <?= $activeTab === 'records' ? 'active bg-dark' : 'text-dark bg-light'; ?>" href="<?= PROOT; ?>portal/mar?tab=records">
                <i class="fas fa-clipboard-list me-1"></i>My MAR Records (<?= count($myMarRecords); ?>)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-3 <?= $activeTab === 'guide' ? 'active bg-dark' : 'text-dark bg-light'; ?>" href="<?= PROOT; ?>portal/mar?tab=guide">
                <i class="fas fa-book-medical me-1"></i>MAR Training Guide &amp; Competency
            </a>
        </li>
    </ul>
    <a href="<?= PROOT; ?>portal/document?doc=mar_training&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
        <i class="fas fa-download me-1"></i>Download Blank MAR Packet PDF
    </a>
</div>

<?php if ($errorMsg !== ''): ?>
    <div class="alert alert-danger border-0 rounded-3 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($errorMsg); ?></div>
<?php endif; ?>

<?php if ($activeTab === 'chart'): ?>
    <!-- Quick Codes Legend -->
    <div class="alert alert-info border-0 rounded-4 p-3 px-4 mb-4 small">
        <div class="row g-2">
            <div class="col-md-5">
                <strong>Task Codes:</strong>
                <span class="badge bg-dark me-1">S</span> Assistance w/ Self-Admin (WPC) &nbsp;
                <span class="badge bg-primary me-1">A</span> Admin (Authorized/RN Only)
            </div>
            <div class="col-md-7">
                <strong>Outcome Codes:</strong>
                <span class="badge bg-success">C</span> Completed &nbsp;
                <span class="badge bg-warning text-dark">R</span> Refused &nbsp;
                <span class="badge bg-danger">M</span> Missed &nbsp;
                <span class="badge bg-secondary">H</span> Held &nbsp;
                <span class="badge bg-dark">U</span> Unavailable &nbsp;
                <span class="badge bg-info text-dark">N</span> Not Observed
            </div>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <input type="hidden" name="mar_action" value="submit_daily_mar">

        <!-- MAR Header -->
        <div class="card-modern p-4 mb-4">
            <h2 class="h6 fw-bold text-teal text-uppercase mb-3">CTFLH-MAR-01 — Participant &amp; Authorization Header</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Participant Full Name *</label>
                    <input type="text" name="participant_name" class="form-control" required placeholder="Participant Name">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Date of Birth</label>
                    <input type="date" name="participant_dob" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">ND Medicaid ID <span class="text-muted">(Encrypted)</span></label>
                    <input type="text" name="nd_medicaid_id" class="form-control" placeholder="Medicaid ID #">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">MAR Date *</label>
                    <input type="date" name="mar_date" class="form-control" required value="<?= date('Y-m-d'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-danger">Allergies / Adverse Reactions *</label>
                    <input type="text" name="allergies" class="form-control border-danger-subtle" required value="NKDA" placeholder="List allergies or NKDA">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Pharmacy &amp; Phone</label>
                    <input type="text" name="pharmacy_phone" class="form-control" placeholder="Pharmacy name &amp; phone">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Service Authorization / Plan Ref</label>
                    <input type="text" name="service_auth_ref" class="form-control" placeholder="Auth # / Plan Ref">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Authorized Medication Task Scope *</label>
                    <select name="authorized_task" class="form-select">
                        <option value="S — Assistance with Self-Administration (WPC)">S — Assistance with Self-Administration (WPC: open container, position, fluid, recap ONLY)</option>
                        <option value="A — Medication Administration (EPCS / RN-Delegated Only)">A — Medication Administration (Authorized / RN-Delegated Personnel ONLY)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Page 1: Scheduled Medications -->
        <div class="card-modern overflow-hidden mb-4">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h6 fw-bold text-teal text-uppercase mb-0">Page 1 — Scheduled Medications</h3>
                    <div class="small text-muted">Chart immediately AFTER task completion — never pre-chart.</div>
                </div>
                <button type="button" class="btn btn-sm btn-teal rounded-3" onclick="addSchedRow()">
                    <i class="fas fa-plus me-1"></i>Add Scheduled Med
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Medication &amp; Strength</th>
                            <th>Ordered Dose / Route</th>
                            <th style="width: 110px;">Sched. Time</th>
                            <th style="width: 110px;">Actual Time</th>
                            <th style="width: 85px;">Task</th>
                            <th style="width: 110px;">Outcome</th>
                            <th style="width: 80px;">Initials</th>
                            <th>Notes / Exception ID</th>
                            <th style="width: 36px;"></th>
                        </tr>
                    </thead>
                    <tbody id="schedTbody">
                        <?php for ($i = 0; $i < 3; $i++): ?>
                            <tr>
                                <td><input type="text" name="sched[<?= $i; ?>][med]" class="form-control form-control-sm" placeholder="e.g., Lisinopril 10 mg"></td>
                                <td><input type="text" name="sched[<?= $i; ?>][dose]" class="form-control form-control-sm" placeholder="1 tab PO"></td>
                                <td><input type="text" name="sched[<?= $i; ?>][sched_t]" class="form-control form-control-sm" placeholder="08:00 AM"></td>
                                <td><input type="text" name="sched[<?= $i; ?>][actual_t]" class="form-control form-control-sm" placeholder="08:05 AM"></td>
                                <td>
                                    <select name="sched[<?= $i; ?>][task]" class="form-select form-select-sm">
                                        <option value="S">S</option><option value="A">A</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="sched[<?= $i; ?>][outcome]" class="form-select form-select-sm">
                                        <option value="C">C — Done</option><option value="R">R — Refused</option><option value="M">M — Missed</option>
                                        <option value="H">H — Held</option><option value="U">U — Unavail</option><option value="N">N — Not Obs</option>
                                    </select>
                                </td>
                                <td><input type="text" name="sched[<?= $i; ?>][initials]" class="form-control form-control-sm text-uppercase" maxlength="5" placeholder="JD"></td>
                                <td><input type="text" name="sched[<?= $i; ?>][notes]" class="form-control form-control-sm" placeholder="Notes / Ex-1"></td>
                                <td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Page 2A: PRN Medications -->
        <div class="card-modern overflow-hidden mb-4">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h6 fw-bold text-teal text-uppercase mb-0">Page 2 — PRN ("As Needed") Medications</h3>
                    <div class="small text-muted">Always record reason/symptoms AND post-dose follow-up time &amp; participant response.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-3" onclick="addPrnRow()">
                    <i class="fas fa-plus me-1"></i>Add PRN Row
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Medication / Strength / Dose / Route</th>
                            <th>Reason / Symptoms</th>
                            <th style="width: 110px;">Actual Time</th>
                            <th style="width: 110px;">Task / Outcome</th>
                            <th>Follow-Up Time &amp; Response</th>
                            <th style="width: 80px;">Initials</th>
                            <th style="width: 36px;"></th>
                        </tr>
                    </thead>
                    <tbody id="prnTbody">
                        <tr>
                            <td><input type="text" name="prn[0][med]" class="form-control form-control-sm" placeholder="e.g., Acetaminophen 500mg PO"></td>
                            <td><input type="text" name="prn[0][reason]" class="form-control form-control-sm" placeholder="Mild headache"></td>
                            <td><input type="text" name="prn[0][actual_t]" class="form-control form-control-sm" placeholder="02:15 PM"></td>
                            <td><input type="text" name="prn[0][code]" class="form-control form-control-sm" value="S / C"></td>
                            <td><input type="text" name="prn[0][followup]" class="form-control form-control-sm" placeholder="03:00 PM — Pain relieved"></td>
                            <td><input type="text" name="prn[0][initials]" class="form-control form-control-sm text-uppercase" maxlength="5"></td>
                            <td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Page 2B: Exceptions, Refusals, Missed Doses & Discrepancies -->
        <div class="card-modern overflow-hidden mb-4">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h6 fw-bold text-danger text-uppercase mb-0">Page 2 — Exceptions, Refusals (R), Missed Doses (M) &amp; Discrepancies</h3>
                    <div class="small text-muted">Log every R / M / H / U / N outcome, who was notified, and clinical instructions received.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="addExcRow()">
                    <i class="fas fa-plus me-1"></i>Add Exception
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Exception ID / Time</th>
                            <th>Medication &amp; Issue</th>
                            <th>Person Notified &amp; Time</th>
                            <th>Instructions Received / Action</th>
                            <th>Follow-Up / Outcome</th>
                            <th style="width: 80px;">Initials</th>
                            <th style="width: 36px;"></th>
                        </tr>
                    </thead>
                    <tbody id="excTbody">
                        <tr>
                            <td><input type="text" name="exc[0][exc_id]" class="form-control form-control-sm" placeholder="EX-1 08:15"></td>
                            <td><input type="text" name="exc[0][issue]" class="form-control form-control-sm" placeholder="Med &amp; reason for refusal/omission"></td>
                            <td><input type="text" name="exc[0][notified]" class="form-control form-control-sm" placeholder="Supervisor / RN &amp; time"></td>
                            <td><input type="text" name="exc[0][action]" class="form-control form-control-sm" placeholder="Instructions received"></td>
                            <td><input type="text" name="exc[0][outcome]" class="form-control form-control-sm" placeholder="Participant safe / stable"></td>
                            <td><input type="text" name="exc[0][initials]" class="form-control form-control-sm text-uppercase" maxlength="5"></td>
                            <td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sign-off & Optional Paper MAR Attachment -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Shift Sign-Off, Cross-References &amp; Optional Scanned MAR Upload</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Primary Staff Signature *</label>
                    <input type="text" name="staff_signature" class="form-control" required value="<?= e($portalUser['user_fullname']); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Shift (e.g., 7a–3p)</label>
                    <input type="text" name="staff_shift" class="form-control" placeholder="07:00–15:00">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Additional / Relief Staff Signature</label>
                    <input type="text" name="additional_staff_sig" class="form-control" placeholder="Optional 2nd shift staff">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">2nd Shift</label>
                    <input type="text" name="additional_staff_shift" class="form-control" placeholder="15:00–23:00">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Incident Report Ref # (if filed)</label>
                    <input type="text" name="incident_ref" class="form-control" placeholder="Optional 07-B / 04-D Ref">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Controlled Med Count Ref # (04-F / 04-G)</label>
                    <input type="text" name="controlled_count_ref" class="form-control" placeholder="Optional Controlled Count Ref">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold"><i class="fas fa-lock text-teal me-1"></i>Optional Signed Paper MAR Upload</label>
                    <input type="file" name="mar_pdf_upload" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                </div>
            </div>
            <div class="mt-4 d-flex justify-content-end">
                <button type="submit" class="btn btn-teal rounded-3 px-4 py-2">
                    <i class="fas fa-check-circle me-2"></i>Submit &amp; Lock Daily MAR (CTFLH-MAR-01)
                </button>
            </div>
        </div>
    </form>

    <script>
        var sIdx = 3, pIdx = 1, eIdx = 1;
        function addSchedRow() {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" name="sched[' + sIdx + '][med]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="sched[' + sIdx + '][dose]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="sched[' + sIdx + '][sched_t]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="sched[' + sIdx + '][actual_t]" class="form-control form-control-sm"></td>' +
                '<td><select name="sched[' + sIdx + '][task]" class="form-select form-select-sm"><option value="S">S</option><option value="A">A</option></select></td>' +
                '<td><select name="sched[' + sIdx + '][outcome]" class="form-select form-select-sm"><option value="C">C — Done</option><option value="R">R — Refused</option><option value="M">M — Missed</option><option value="H">H — Held</option><option value="U">U — Unavail</option><option value="N">N — Not Obs</option></select></td>' +
                '<td><input type="text" name="sched[' + sIdx + '][initials]" class="form-control form-control-sm text-uppercase" maxlength="5"></td>' +
                '<td><input type="text" name="sched[' + sIdx + '][notes]" class="form-control form-control-sm"></td>' +
                '<td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest(\'tr\').remove()"><i class="fas fa-times"></i></button></td>';
            document.getElementById('schedTbody').appendChild(tr);
            sIdx++;
        }
        function addPrnRow() {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" name="prn[' + pIdx + '][med]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="prn[' + pIdx + '][reason]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="prn[' + pIdx + '][actual_t]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="prn[' + pIdx + '][code]" class="form-control form-control-sm" value="S / C"></td>' +
                '<td><input type="text" name="prn[' + pIdx + '][followup]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="prn[' + pIdx + '][initials]" class="form-control form-control-sm text-uppercase" maxlength="5"></td>' +
                '<td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest(\'tr\').remove()"><i class="fas fa-times"></i></button></td>';
            document.getElementById('prnTbody').appendChild(tr);
            pIdx++;
        }
        function addExcRow() {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" name="exc[' + eIdx + '][exc_id]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="exc[' + eIdx + '][issue]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="exc[' + eIdx + '][notified]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="exc[' + eIdx + '][action]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="exc[' + eIdx + '][outcome]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="exc[' + eIdx + '][initials]" class="form-control form-control-sm text-uppercase" maxlength="5"></td>' +
                '<td><button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest(\'tr\').remove()"><i class="fas fa-times"></i></button></td>';
            document.getElementById('excTbody').appendChild(tr);
            eIdx++;
        }
    </script>

<?php elseif ($activeTab === 'records'): ?>
    <!-- SUBMITTED MAR RECORDS + POLICY 45 AUDIT-TRAIL AMENDMENTS -->
    <div class="card-modern overflow-hidden">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold mb-0"><i class="fas fa-clipboard-list text-teal me-2"></i>Your Submitted MAR &amp; Competency Records</h2>
                <div class="small text-muted">Per Policy 45, original signed MAR entries are immutable. Use "Add Audit Amendment" for late entries or corrections.</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Participant / Details</th>
                        <th>Amendments</th>
                        <th>RN / Supervisor Review</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($myMarRecords)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted small">No MAR records submitted yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($myMarRecords as $mr):
                            $amends = json_decode((string)$mr['audit_amendments_json'], true);
                            $amendCount = is_array($amends) ? count($amends) : 0;
                        ?>
                            <tr>
                                <td class="small fw-semibold"><?= e($mr['mar_date'] ?: date('Y-m-d', strtotime($mr['created_at']))); ?></td>
                                <td>
                                    <?php if ($mr['record_type'] === 'daily_mar'): ?>
                                        <span class="badge bg-dark">Daily MAR</span>
                                    <?php else: ?>
                                        <span class="badge bg-info text-dark">Competency</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= e($mr['record_type'] === 'daily_mar' ? $mr['participant_name'] : 'MAR Caregiver Competency'); ?></div>
                                    <div class="small text-muted"><?= e($mr['authorized_task'] ?: 'Signed by ' . $mr['staff_signature']); ?></div>
                                </td>
                                <td class="small">
                                    <?= $amendCount > 0 ? '<span class="badge-soft badge-soft-warning">' . $amendCount . ' logged</span>' : '<span class="text-muted">None</span>'; ?>
                                </td>
                                <td>
                                    <?= portal_status_badge($mr['status']); ?>
                                    <?php if (!empty($mr['supervisor_review_name'])): ?>
                                        <div class="small text-muted mt-1"><?= e($mr['supervisor_review_name']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= PROOT; ?>portal/print-form?type=mar&id=<?= urlencode($mr['mar_id']); ?>" target="_blank" class="btn btn-sm btn-teal rounded-3">
                                        <i class="fas fa-file-pdf me-1"></i>Official PDF
                                    </a>
                                    <?php if ($mr['record_type'] === 'daily_mar'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-3" data-bs-toggle="modal" data-bs-target="#amendModal"
                                                onclick="document.getElementById('amendMarId').value='<?= e($mr['mar_id']); ?>'; document.getElementById('amendMarLabel').textContent='<?= e($mr['participant_name'] . ' (' . $mr['mar_date'] . ')'); ?>';">
                                            <i class="fas fa-pen-nib me-1"></i>Audit Amendment
                                        </button>
                                    <?php endif; ?>
                                    <?php if (!empty($mr['uploaded_vault_file'])): ?>
                                        <a href="<?= PROOT; ?>portal/document?vault_type=mar&id=<?= urlencode($mr['mar_id']); ?>&download=1" class="btn btn-sm btn-outline-secondary rounded-3">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audit-Trail Amendment Modal -->
    <div class="modal fade" id="amendModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content rounded-4 border-0 shadow">
                <?= csrf_field(); ?>
                <input type="hidden" name="mar_action" value="add_amendment">
                <input type="hidden" name="target_mar_id" id="amendMarId" value="">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title h6 fw-bold"><i class="fas fa-shield-halved text-warning me-2"></i>Policy 45 Audit-Trail Amendment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Appending a transparent timestamped correction to MAR: <strong id="amendMarLabel"></strong>. Original signed entries are never deleted or altered.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Amendment Type</label>
                        <select name="amend_type" class="form-select form-select-sm">
                            <option value="Late Entry">Late Entry</option>
                            <option value="Correction / Clarification">Correction / Clarification</option>
                            <option value="PRN Follow-Up Update">PRN Follow-Up Update</option>
                            <option value="Supervisor / RN Notification Update">Supervisor / RN Notification Update</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Factual Correction / Late Entry Details *</label>
                        <textarea name="amend_text" rows="3" class="form-control" required placeholder="State exact medication, time, reason for correction, and corrected information..."></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Staff Initials *</label>
                        <input type="text" name="amend_initials" class="form-control form-control-sm text-uppercase" maxlength="6" required placeholder="e.g., JD">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light btn-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal btn-sm rounded-3">Append Audit Amendment</button>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- MAR CAREGIVER TRAINING GUIDE & COMPETENCY ACKNOWLEDGMENT -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-modern p-4 h-100">
                <h2 class="h5 fw-bold text-dark mb-1">Daily MAR Caregiver Training Guide</h2>
                <p class="small text-muted mb-3">Summary of Pages 1–3 of <code>CTFLH - MAR and Caregiver Training.pdf</code></p>
                <?php foreach ($marCat['guide_sections'] as $gs): ?>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="fw-bold text-teal small mb-1"><?= e($gs['title']); ?></div>
                        <p class="small text-secondary mb-0" style="line-height: 1.55;"><?= e($gs['body']); ?></p>
                    </div>
                <?php endforeach; ?>
                <a href="<?= PROOT; ?>portal/document?doc=mar_training&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="fas fa-file-pdf me-1"></i>Download Full 6-Page MAR Training Packet
                </a>
            </div>
        </div>

        <div class="col-lg-6">
            <form method="POST" class="card-modern p-4">
                <?= csrf_field(); ?>
                <input type="hidden" name="mar_action" value="submit_competency">

                <h2 class="h5 fw-bold text-dark mb-1">MAR Competency &amp; Training Acknowledgment</h2>
                <p class="small text-muted mb-3">Page 4 of CTFLH-MAR Packet — Complete and submit for RN / Supervisor verification.</p>

                <div class="row g-2 mb-3">
                    <div class="col-sm-7">
                        <label class="form-label small fw-semibold">Role / Credential</label>
                        <input type="text" name="comp_role" class="form-control form-control-sm" value="Caregiver / QSP">
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label small fw-semibold">Training Date</label>
                        <input type="date" name="comp_date" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="table-responsive border rounded-3 mb-3">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small">
                                <th>Competency Standard (P = Pass • R = Retrain • N/A)</th>
                                <th style="width: 90px;">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($marCat['competency_items'] as $idx => $txt): ?>
                                <tr>
                                    <td style="font-size: 0.78rem;"><?= $idx . '. ' . e($txt); ?></td>
                                    <td>
                                        <select name="comp_rating[<?= $idx; ?>]" class="form-select form-select-sm">
                                            <option value="P">P</option><option value="R">R</option><option value="N/A">N/A</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Assessment Result</label>
                        <select name="comp_result" class="form-select form-select-sm">
                            <option value="Satisfactory">Satisfactory</option>
                            <option value="Retraining Required">Retraining Required</option>
                            <option value="Reassessment Pending">Reassessment Pending</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold">Instructor / RN Name</label>
                        <input type="text" name="comp_instructor" class="form-control form-control-sm" placeholder="Supervisor / RN Name">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Scope Restrictions</label>
                        <input type="text" name="comp_restrictions" class="form-control form-control-sm" value="WPC Assistance with Self-Administration (Code S) ONLY unless RN-delegated">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Employee Electronic Signature *</label>
                        <input type="text" name="comp_emp_sig" class="form-control form-control-sm" required value="<?= e($portalUser['user_fullname']); ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-teal btn-sm w-100 py-2 rounded-3">
                    <i class="fas fa-award me-1"></i>Submit MAR Competency Acknowledgment
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
