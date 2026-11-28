<?php
/**
 * Official Exact-Layout Care That Feels Like Home Printable / Save-as-PDF Renderer
 * Supports:
 *  - ?type=agreement&id=<agreement_id>  (CTFH-HR-FORM-001 — Sections 1-6 + Management Sections 7-8)
 *  - ?type=form&id=<submission_id>      (All 29 Client File Forms + 35 Staff Individual Forms)
 *  - ?type=mar&id=<mar_id>              (CTFLH-MAR-01 Landscape 2-Page Daily MAR + Policy 45 Amendments OR Competency Form)
 */
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();
ensure_portal_schema($dbConnection);

$isAdmin    = admin_is_logged_in();
$portalUser = portal_current_user($dbConnection);

if (!$isAdmin && !$portalUser) {
    http_response_code(403);
    exit('403 Forbidden — Please sign in to print or download official documents.');
}

$type = trim((string)($_GET['type'] ?? ''));
$id   = trim((string)($_GET['id'] ?? ''));

$isLandscape = false;
$docTitle    = 'Official Document';
$docRef      = 'Care That Feels Like Home • Provider ID 1496785';
$record      = null;

if ($type === 'agreement') {
    $st = $dbConnection->prepare("SELECT * FROM care_policy_agreements WHERE agreement_id = ? LIMIT 1");
    $st->execute([$id]);
    $record = $st->fetch(PDO::FETCH_ASSOC);
    if (!$record || (!$isAdmin && $record['user_id'] !== $portalUser['user_id'])) {
        http_response_code(404);
        exit('Agreement record not found or access denied.');
    }
    $docTitle = 'Employee Policy Acknowledgement and Compliance Agreement';
    $docRef   = 'CTFH-HR-FORM-001 • Version 1.0 • Provider ID 1496785';
} elseif ($type === 'form') {
    $st = $dbConnection->prepare("SELECT * FROM care_portal_form_submissions WHERE submission_id = ? LIMIT 1");
    $st->execute([$id]);
    $record = $st->fetch(PDO::FETCH_ASSOC);
    if (!$record || (!$isAdmin && $record['submitted_by_user_id'] !== $portalUser['user_id'])) {
        http_response_code(404);
        exit('Form submission not found or access denied.');
    }
    $docTitle = 'FORM ' . $record['form_code'] . ' — ' . $record['form_title'];
    $docRef   = ($record['portal_category'] === 'client_file' ? 'CTFLH Client / Participant File Form' : 'CTFLH Staff Individual Personnel Form') . ' • ' . $record['form_code'];
} elseif ($type === 'mar') {
    $st = $dbConnection->prepare("SELECT * FROM care_mar_records WHERE mar_id = ? LIMIT 1");
    $st->execute([$id]);
    $record = $st->fetch(PDO::FETCH_ASSOC);
    if (!$record || (!$isAdmin && $record['staff_user_id'] !== $portalUser['user_id'])) {
        http_response_code(404);
        exit('MAR record not found or access denied.');
    }
    $isLandscape = ($record['record_type'] === 'daily_mar');
    $docTitle    = ($record['record_type'] === 'daily_mar')
        ? 'Daily Medication Administration / Assistance Record (MAR)'
        : 'MAR Caregiver Competency and Training Acknowledgment';
    $docRef      = 'CTFLH-MAR-01 • Care That Feels Like Home • Provider ID 1496785';
} else {
    http_response_code(400);
    exit('Invalid document type.');
}

portal_log_event($dbConnection, 'official_pdf_render', $isAdmin ? 'admin' : $portalUser['user_id'], $type . ':' . $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($docTitle); ?> — Care That Feels Like Home</title>
    <style>
        @page {
            size: <?= $isLandscape ? 'letter landscape' : 'letter portrait'; ?>;
            margin: 0.45in;
        }
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #111827;
            background: #e2e8f0;
            margin: 0;
            padding: 0;
        }
        .print-toolbar {
            background: #0f172a;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .print-btn {
            background: #0d9488;
            color: #fff;
            border: 0;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
        }
        .print-btn:hover { background: #0f766e; }
        .sheet {
            background: #ffffff;
            width: <?= $isLandscape ? '10.6in' : '8.2in'; ?>;
            margin: 22px auto;
            padding: 0.45in;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
        }
        .doc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #0f766e;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .doc-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .doc-brand img {
            width: 52px;
            height: 52px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
        }
        .doc-agency {
            font-size: 15pt;
            font-weight: 800;
            color: #0f4c45;
            letter-spacing: -0.01em;
        }
        .doc-sub {
            font-size: 8.5pt;
            color: #475569;
        }
        .doc-title-bar {
            background: #0f4c45;
            color: #ffffff;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 11.5pt;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 12px;
        }
        .section-bar {
            background: #e6f4f1;
            border-left: 4px solid #0f766e;
            color: #0f4c45;
            font-weight: 700;
            font-size: 9.8pt;
            text-transform: uppercase;
            padding: 5px 10px;
            margin: 14px 0 8px;
        }
        table.official-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9.2pt;
        }
        table.official-grid th,
        table.official-grid td {
            border: 1px solid #94a3b8;
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
        }
        table.official-grid th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
        }
        .field-label {
            font-size: 7.8pt;
            text-transform: uppercase;
            color: #475569;
            font-weight: 700;
            display: block;
            margin-bottom: 2px;
        }
        .field-val {
            font-size: 9.6pt;
            color: #0f172a;
            white-space: pre-wrap;
        }
        .sig-script {
            font-family: "Georgia", "Times New Roman", serif;
            font-style: italic;
            font-size: 12pt;
            color: #0f4c45;
            font-weight: 700;
        }
        .check-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 16px;
            font-size: 9pt;
            margin-bottom: 8px;
        }
        .page-break {
            page-break-before: always;
            break-before: page;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 2px dashed #cbd5e1;
        }
        .doc-footer {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            font-size: 8pt;
            color: #64748b;
        }
        @media print {
            body { background: #fff; }
            .print-toolbar { display: none !important; }
            .sheet { width: auto; margin: 0; padding: 0; box-shadow: none; }
            .page-break { border-top: 0; margin-top: 0; padding-top: 0; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <div>
            <strong><?= e($docTitle); ?></strong>
            <span style="opacity: 0.7; font-size: 12px; margin-left: 10px;">Use "Save as PDF" in your browser print dialog for an exact official PDF copy.</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="button" class="print-btn" onclick="window.print()">Print / Save Official PDF</button>
            <button type="button" class="print-btn" style="background: #334155;" onclick="window.close()">Close</button>
        </div>
    </div>

    <div class="sheet">
        <div class="doc-header">
            <div class="doc-brand">
                <img src="<?= PROOT; ?>assets/media/logo/logo.jpg" alt="CTFLH Logo">
                <div>
                    <div class="doc-agency">CARE THAT FEELS LIKE HOME</div>
                    <div class="doc-sub">North Dakota Qualified Service Provider (QSP) • Provider ID 1496785 • Confidential Record</div>
                </div>
            </div>
            <div style="text-align: right; font-size: 8.5pt; color: #334155;">
                <div><strong><?= e($docRef); ?></strong></div>
                <div>Generated: <?= date('M j, Y g:i A'); ?></div>
            </div>
        </div>

        <div class="doc-title-bar"><?= e($docTitle); ?></div>

        <?php if ($type === 'agreement'):
            $cat   = portal_compliance_agreement_catalog();
            $sData = json_decode((string)$record['staff_data_json'], true) ?: [];
            $mData = json_decode((string)$record['management_data_json'], true) ?: [];
            $checkedAreas = array_map('intval', (array)($sData['policy_areas'] ?? []));
            $empIdPlain   = care_decrypt_pii($record['employee_id_enc'] ?? '');
        ?>
            <div class="section-bar">Section 1 — Employee Information</div>
            <table class="official-grid">
                <tr>
                    <td style="width: 34%;"><span class="field-label">Employee Full Name</span><span class="field-val"><?= e($record['employee_name']); ?></span></td>
                    <td style="width: 33%;"><span class="field-label">Job Title / Position</span><span class="field-val"><?= e($record['job_title'] ?: '—'); ?></span></td>
                    <td style="width: 33%;"><span class="field-label">Department / Service Area</span><span class="field-val"><?= e($record['department'] ?: '—'); ?></span></td>
                </tr>
                <tr>
                    <td><span class="field-label">Employee ID</span><span class="field-val"><?= e($empIdPlain ?: '—'); ?></span></td>
                    <td><span class="field-label">Date of Employment</span><span class="field-val"><?= e($sData['date_of_employment'] ?? '—'); ?></span></td>
                    <td><span class="field-label">Effective Date</span><span class="field-val"><?= e($sData['effective_date'] ?? '—'); ?></span></td>
                </tr>
            </table>

            <div class="section-bar">Section 2 — Core Policy Areas Reviewed (26 Policy Areas)</div>
            <div class="check-grid">
                <?php foreach ($cat['policy_areas'] as $num => $pLabel):
                    $isChk = in_array((int)$num, $checkedAreas, true);
                ?>
                    <div><?= $isChk ? '&#9745;' : '&#9744;'; ?> <strong><?= $num; ?>.</strong> <?= e($pLabel); ?></div>
                <?php endforeach; ?>
            </div>

            <div class="section-bar">Section 3 — Employee Compliance Declaration</div>
            <ol style="margin: 4px 0 8px 18px; padding: 0; font-size: 8.6pt;">
                <?php foreach ($cat['declarations'] as $dText): ?>
                    <li style="margin-bottom: 2px;"><?= e($dText); ?></li>
                <?php endforeach; ?>
            </ol>
            <div style="font-size: 9pt; font-weight: 700; margin-bottom: 6px;">
                <?= !empty($sData['declarations_agreed']) ? '&#9745;' : '&#9744;'; ?> Employee affirmed all 12 Compliance Declaration statements.
            </div>

            <div class="section-bar">Section 4 — Special Acknowledgement: WPC Medication Assistance</div>
            <div style="font-size: 8.6pt; margin-bottom: 6px;">
                <strong>Four (4) Permitted WPC Activities ONLY:</strong> Open/remove container; assist positioning; assist with water/fluid; recap/return container.
                No measuring, pouring, crushing, pillbox setup, or administration without written RN delegation.
            </div>
            <table class="official-grid">
                <tr>
                    <td style="width: 75%;"><?= !empty($sData['wpc_agreed']) ? '&#9745;' : '&#9744;'; ?> Employee acknowledged all 7 WPC Medication Assistance boundaries &amp; reporting duties.</td>
                    <td style="width: 25%;"><span class="field-label">Employee Initials</span><strong style="font-size: 11pt;"><?= e($sData['wpc_initials'] ?? '—'); ?></strong></td>
                </tr>
            </table>

            <div class="section-bar">Section 5 — Reporting Channels &amp; Non-Retaliation</div>
            <table class="official-grid">
                <tr>
                    <td><span class="field-label">Designated Supervisor</span><span class="field-val"><?= e($sData['designated_supervisor'] ?? '—'); ?></span></td>
                    <td><span class="field-label">Compliance Contact</span><span class="field-val"><?= e($sData['compliance_contact'] ?? '—'); ?></span></td>
                    <td><span class="field-label">Reporting Telephone / Email</span><span class="field-val"><?= e($sData['reporting_contact_info'] ?? '—'); ?></span></td>
                </tr>
            </table>

            <div class="section-bar">Section 6 — Employee Declaration &amp; Signature</div>
            <table class="official-grid">
                <tr>
                    <td style="width: 38%;"><span class="field-label">Employee Full Name</span><span class="field-val"><?= e($record['employee_name']); ?></span></td>
                    <td style="width: 40%;"><span class="field-label">Employee Electronic Signature</span><span class="sig-script"><?= e($sData['emp_signature_name'] ?? $record['employee_name']); ?></span></td>
                    <td style="width: 22%;"><span class="field-label">Date Signed</span><span class="field-val"><?= e($sData['emp_signature_date'] ?? date('Y-m-d', strtotime($record['created_at']))); ?></span></td>
                </tr>
            </table>

            <div class="section-bar">Section 7 — Supervisor / Trainer Confirmation (Management Section)</div>
            <table class="official-grid">
                <tr>
                    <td style="width: 35%;"><span class="field-label">Supervisor / Trainer Name</span><span class="field-val"><?= e($mData['supervisor_name'] ?? 'Pending Management'); ?></span></td>
                    <td style="width: 25%;"><span class="field-label">Position</span><span class="field-val"><?= e($mData['supervisor_position'] ?? '—'); ?></span></td>
                    <td style="width: 20%;"><span class="field-label">Date Policies Provided</span><span class="field-val"><?= e($mData['date_provided'] ?? '—'); ?></span></td>
                    <td style="width: 20%;"><span class="field-label">Date Reviewed</span><span class="field-val"><?= e($mData['date_reviewed'] ?? '—'); ?></span></td>
                </tr>
                <tr>
                    <td colspan="2"><span class="field-label">Training or Explanation Provided</span><span class="field-val"><?= e($mData['training_provided'] ?? '—'); ?></span></td>
                    <td colspan="2"><span class="field-label">Outstanding Questions / Training Needs</span><span class="field-val"><?= e($mData['outstanding_needs'] ?? '—'); ?></span></td>
                </tr>
                <tr>
                    <td colspan="3"><span class="field-label">Supervisor / Trainer Signature</span><span class="sig-script"><?= e($mData['supervisor_signature'] ?? '—'); ?></span></td>
                    <td><span class="field-label">Date</span><span class="field-val"><?= e($mData['supervisor_date'] ?? '—'); ?></span></td>
                </tr>
            </table>

            <div class="section-bar">Section 8 — Compliance Department Verification Record (Management Section)</div>
            <table class="official-grid">
                <thead>
                    <tr>
                        <th style="width: 70%;">Compliance Verification Item</th>
                        <th style="width: 30%;">Determination (Yes / No / N/A)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $mChecks = (array)($mData['checks'] ?? []);
                    foreach ($cat['compliance_checks'] as $ckKey => $ckLabel):
                    ?>
                        <tr>
                            <td><?= e($ckLabel); ?></td>
                            <td><strong><?= e($mChecks[$ckKey] ?? 'Pending'); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <table class="official-grid">
                <tr>
                    <td style="width: 30%;"><span class="field-label">Reviewed By</span><span class="field-val"><?= e($mData['reviewed_by'] ?? 'Pending'); ?></span></td>
                    <td style="width: 24%;"><span class="field-label">Position</span><span class="field-val"><?= e($mData['reviewer_position'] ?? '—'); ?></span></td>
                    <td style="width: 28%;"><span class="field-label">Compliance Signature</span><span class="sig-script"><?= e($mData['reviewer_signature'] ?? '—'); ?></span></td>
                    <td style="width: 18%;"><span class="field-label">Date</span><span class="field-val"><?= e($mData['reviewer_date'] ?? '—'); ?></span></td>
                </tr>
            </table>

        <?php elseif ($type === 'form'):
            $allCat = ($record['portal_category'] === 'client_file') ? portal_client_forms_catalog() : portal_staff_forms_catalog();
            $fDef   = $allCat[$record['form_code']] ?? null;
            $fData  = json_decode((string)$record['form_data_json'], true) ?: [];
            $subIdPlain = care_decrypt_pii($record['subject_identifier_enc'] ?? '');
        ?>
            <table class="official-grid">
                <tr>
                    <td style="width: 32%;"><span class="field-label"><?= $record['portal_category'] === 'client_file' ? 'Participant Name' : 'Employee Name'; ?></span><span class="field-val"><strong><?= e($record['subject_name']); ?></strong></span></td>
                    <td style="width: 22%;"><span class="field-label"><?= $record['portal_category'] === 'client_file' ? 'ND Medicaid ID' : 'Employee ID'; ?></span><span class="field-val"><?= e($subIdPlain ?: '—'); ?></span></td>
                    <td style="width: 20%;"><span class="field-label">Date / Review Period</span><span class="field-val"><?= e($record['period_date'] ?: '—'); ?></span></td>
                    <td style="width: 26%;"><span class="field-label"><?= $record['portal_category'] === 'client_file' ? 'File Folder' : 'Department'; ?></span><span class="field-val"><?= e($record['department_or_folder'] ?: '—'); ?></span></td>
                </tr>
            </table>

            <?php if (!empty($fDef['fields']) && !empty($fData['fields'])): ?>
                <div class="section-bar">Form Details &amp; Responses</div>
                <table class="official-grid">
                    <?php foreach ($fDef['fields'] as $fld): ?>
                        <tr>
                            <th style="width: 34%;"><?= e($fld['label']); ?></th>
                            <td class="field-val"><?= e($fData['fields'][$fld['key']] ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

            <?php if (!empty($fData['checklist'])): ?>
                <div class="section-bar">Checklist Audit Items (P = Present • M = Missing • N/A)</div>
                <table class="official-grid">
                    <thead>
                        <tr>
                            <th style="width: 52%;">Item / Required Document</th>
                            <th style="width: 12%;">Status</th>
                            <th>Location / Action / Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fData['checklist'] as $idx => $ci): ?>
                            <tr>
                                <td><?= ($idx + 1) . '. ' . e($ci['item'] ?? ''); ?></td>
                                <td style="text-align: center;"><strong><?= e($ci['status'] ?? 'N/A'); ?></strong></td>
                                <td><?= e($ci['action'] ?? '—'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if (!empty($fDef['table_columns']) && !empty($fData['table_rows'])): ?>
                <div class="section-bar">Recorded Entries</div>
                <table class="official-grid">
                    <thead>
                        <tr>
                            <?php foreach ($fDef['table_columns'] as $col): ?>
                                <th><?= e($col); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fData['table_rows'] as $rowCells): ?>
                            <tr>
                                <?php foreach ($rowCells as $cellVal): ?>
                                    <td><?= e($cellVal); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if (!empty($fData['notes'])): ?>
                <div class="section-bar">Additional Notes / Comments</div>
                <table class="official-grid"><tr><td class="field-val"><?= e($fData['notes']); ?></td></tr></table>
            <?php endif; ?>

            <?php if ($record['submission_mode'] === 'uploaded_pdf'): ?>
                <div class="section-bar">Uploaded Signed PDF Attachment</div>
                <table class="official-grid">
                    <tr><td>This form was submitted via encrypted PDF attachment in the Care Portal Vault (Submission ID: <?= e($record['submission_id']); ?>).</td></tr>
                </table>
            <?php endif; ?>

            <div class="section-bar">Signatures &amp; Supervisory Review</div>
            <table class="official-grid">
                <tr>
                    <td style="width: 34%;"><span class="field-label">Completed By</span><span class="field-val"><?= e($fData['completed_by_name'] ?? $record['submitted_by_name']); ?></span></td>
                    <td style="width: 44%;"><span class="field-label">Electronic Signature</span><span class="sig-script"><?= e($fData['completed_by_signature'] ?? $record['submitted_by_name']); ?></span></td>
                    <td style="width: 22%;"><span class="field-label">Date</span><span class="field-val"><?= e($fData['completed_by_date'] ?? date('Y-m-d', strtotime($record['created_at']))); ?></span></td>
                </tr>
                <tr>
                    <td><span class="field-label">Reviewer / Management</span><span class="field-val"><?= e($record['reviewer_name'] ?: 'Pending Review'); ?></span></td>
                    <td><span class="field-label">Reviewer Authorized Signature</span><span class="sig-script"><?= e($record['reviewer_signature'] ?: '—'); ?></span></td>
                    <td><span class="field-label">Review Date &amp; Status</span><span class="field-val"><?= !empty($record['reviewed_at']) ? date('Y-m-d', strtotime($record['reviewed_at'])) . ' (' . ucfirst($record['status']) . ')' : ucfirst($record['status']); ?></span></td>
                </tr>
                <?php if (!empty($record['reviewer_notes'])): ?>
                    <tr><td colspan="3"><span class="field-label">Reviewer Notes</span><span class="field-val"><?= e($record['reviewer_notes']); ?></span></td></tr>
                <?php endif; ?>
            </table>

        <?php elseif ($type === 'mar' && $record['record_type'] === 'daily_mar'):
            $medIdPlain = care_decrypt_pii($record['nd_medicaid_id_enc'] ?? '');
            $schedRows  = json_decode((string)$record['scheduled_rows_json'], true) ?: [];
            $prnRows    = json_decode((string)$record['prn_rows_json'], true) ?: [];
            $excRows    = json_decode((string)$record['exception_rows_json'], true) ?: [];
            $amends     = json_decode((string)$record['audit_amendments_json'], true) ?: [];
        ?>
            <!-- PAGE 1: SCHEDULED MEDICATIONS -->
            <table class="official-grid">
                <tr>
                    <td style="width: 26%;"><span class="field-label">Participant Name</span><strong><?= e($record['participant_name']); ?></strong></td>
                    <td style="width: 14%;"><span class="field-label">DOB</span><?= e($record['participant_dob'] ?: '—'); ?></td>
                    <td style="width: 18%;"><span class="field-label">ND Medicaid ID</span><?= e($medIdPlain ?: '—'); ?></td>
                    <td style="width: 14%;"><span class="field-label">MAR Date</span><strong><?= e($record['mar_date']); ?></strong></td>
                    <td style="width: 28%;"><span class="field-label" style="color: #b91c1c;">Allergies / Adverse Reactions</span><strong style="color: #b91c1c;"><?= e($record['allergies'] ?: 'NKDA'); ?></strong></td>
                </tr>
                <tr>
                    <td colspan="2"><span class="field-label">Pharmacy &amp; Phone</span><?= e($record['pharmacy_phone'] ?: '—'); ?></td>
                    <td><span class="field-label">Service Auth / Plan Ref</span><?= e($record['service_auth_ref'] ?: '—'); ?></td>
                    <td colspan="2"><span class="field-label">Authorized Medication Task Scope</span><?= e($record['authorized_task'] ?: '—'); ?></td>
                </tr>
            </table>

            <div style="font-size: 8.2pt; background: #f8fafc; border: 1px solid #cbd5e1; padding: 5px 8px; margin-bottom: 8px;">
                <strong>Task Codes:</strong> S = Assistance w/ Self-Admin (WPC) | A = Administration (Authorized/RN Only) &nbsp;&bull;&nbsp;
                <strong>Outcome Codes:</strong> C = Completed | R = Refused | M = Missed | H = Held | U = Unavailable | N = Not Observed
            </div>

            <div class="section-bar">Page 1 — Scheduled Medications</div>
            <table class="official-grid">
                <thead>
                    <tr>
                        <th>Medication &amp; Strength</th>
                        <th>Ordered Dose / Route</th>
                        <th style="width: 9%;">Sched. Time</th>
                        <th style="width: 9%;">Actual Time</th>
                        <th style="width: 6%;">Task</th>
                        <th style="width: 8%;">Outcome</th>
                        <th style="width: 7%;">Initials</th>
                        <th>Notes / Exception ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedRows)): ?>
                        <tr><td colspan="8" style="text-align: center; color: #64748b;">No scheduled medications recorded on this date.</td></tr>
                    <?php else: ?>
                        <?php foreach ($schedRows as $sr): ?>
                            <tr>
                                <td><strong><?= e($sr['med'] ?? ''); ?></strong></td>
                                <td><?= e($sr['dose'] ?? ''); ?></td>
                                <td><?= e($sr['sched_t'] ?? ''); ?></td>
                                <td><?= e($sr['actual_t'] ?? ''); ?></td>
                                <td style="text-align: center;"><strong><?= e($sr['task'] ?? ''); ?></strong></td>
                                <td style="text-align: center;"><strong><?= e($sr['outcome'] ?? ''); ?></strong></td>
                                <td style="text-align: center;"><?= e($sr['initials'] ?? ''); ?></td>
                                <td><?= e($sr['notes'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- PAGE 2: PRN, EXCEPTIONS & AUDIT TRAIL -->
            <div class="page-break">
                <div class="section-bar">Page 2 — PRN ("As Needed") Medications</div>
                <table class="official-grid">
                    <thead>
                        <tr>
                            <th>Medication / Strength / Dose / Route</th>
                            <th>Reason / Symptoms</th>
                            <th style="width: 10%;">Actual Time</th>
                            <th style="width: 11%;">Task / Outcome</th>
                            <th>Follow-Up Time &amp; Response</th>
                            <th style="width: 8%;">Initials</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($prnRows)): ?>
                            <tr><td colspan="6" style="text-align: center; color: #64748b;">No PRN medications administered/assisted on this date.</td></tr>
                        <?php else: ?>
                            <?php foreach ($prnRows as $pr): ?>
                                <tr>
                                    <td><strong><?= e($pr['med'] ?? ''); ?></strong></td>
                                    <td><?= e($pr['reason'] ?? ''); ?></td>
                                    <td><?= e($pr['actual_t'] ?? ''); ?></td>
                                    <td><?= e($pr['code'] ?? ''); ?></td>
                                    <td><?= e($pr['followup'] ?? ''); ?></td>
                                    <td style="text-align: center;"><?= e($pr['initials'] ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="section-bar">Page 2 — Exceptions, Refusals, Missed Doses &amp; Discrepancies</div>
                <table class="official-grid">
                    <thead>
                        <tr>
                            <th style="width: 12%;">Exception ID / Time</th>
                            <th>Medication / Issue</th>
                            <th>Person Notified &amp; Time</th>
                            <th>Instructions Received / Action</th>
                            <th>Follow-Up / Outcome</th>
                            <th style="width: 8%;">Initials</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($excRows)): ?>
                            <tr><td colspan="6" style="text-align: center; color: #64748b;">No refusals, missed doses, or discrepancies recorded.</td></tr>
                        <?php else: ?>
                            <?php foreach ($excRows as $ex): ?>
                                <tr>
                                    <td><strong><?= e($ex['exc_id'] ?? ''); ?></strong></td>
                                    <td><?= e($ex['issue'] ?? ''); ?></td>
                                    <td><?= e($ex['notified'] ?? ''); ?></td>
                                    <td><?= e($ex['action'] ?? ''); ?></td>
                                    <td><?= e($ex['outcome'] ?? ''); ?></td>
                                    <td style="text-align: center;"><?= e($ex['initials'] ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if (!empty($amends)): ?>
                    <div class="section-bar">Policy 45 — Immutable Audit-Trail Amendments &amp; Late Entries</div>
                    <table class="official-grid">
                        <thead>
                            <tr>
                                <th style="width: 17%;">Timestamp</th>
                                <th style="width: 18%;">Type</th>
                                <th>Details / Correction</th>
                                <th style="width: 16%;">Author &amp; Initials</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($amends as $am): ?>
                                <tr>
                                    <td><?= e($am['timestamp'] ?? ''); ?></td>
                                    <td><strong><?= e($am['type'] ?? ''); ?></strong></td>
                                    <td><?= e($am['details'] ?? ''); ?></td>
                                    <td><?= e(($am['author'] ?? '') . ' (' . ($am['initials'] ?? '') . ')'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <div class="section-bar">Cross-References &amp; Signatures</div>
                <table class="official-grid">
                    <tr>
                        <td style="width: 25%;"><span class="field-label">Primary Staff Signature</span><span class="sig-script"><?= e($record['staff_signature']); ?></span></td>
                        <td style="width: 15%;"><span class="field-label">Shift</span><?= e($record['staff_shift'] ?: '—'); ?></td>
                        <td style="width: 25%;"><span class="field-label">Additional Staff Signature</span><span class="sig-script"><?= e($record['additional_staff_sig'] ?: '—'); ?></span></td>
                        <td style="width: 15%;"><span class="field-label">Shift</span><?= e($record['additional_staff_shift'] ?: '—'); ?></td>
                        <td style="width: 20%;"><span class="field-label">Incident / Controlled Ref</span><?= e(trim(($record['incident_ref'] ?: '—') . ' / ' . ($record['controlled_count_ref'] ?: '—'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="2"><span class="field-label">Supervisor / RN Review Signature</span><span class="sig-script"><?= e($record['supervisor_review_sig'] ?: 'Pending Review'); ?></span></td>
                        <td><span class="field-label">Reviewed By &amp; Date</span><?= !empty($record['supervisor_reviewed_at']) ? e($record['supervisor_review_name']) . ' • ' . date('Y-m-d', strtotime($record['supervisor_reviewed_at'])) : 'Pending'; ?></td>
                        <td colspan="2"><span class="field-label">Supervisor / RN Notes</span><?= e($record['supervisor_notes'] ?: '—'); ?></td>
                    </tr>
                </table>
            </div>

        <?php elseif ($type === 'mar' && $record['record_type'] === 'competency'):
            $cData = json_decode((string)$record['competency_data_json'], true) ?: [];
        ?>
            <table class="official-grid">
                <tr>
                    <td><span class="field-label">Employee Name</span><strong><?= e($record['staff_name']); ?></strong></td>
                    <td><span class="field-label">Role / Credential</span><?= e($cData['employee_role'] ?? '—'); ?></td>
                    <td><span class="field-label">Training Date</span><?= e($cData['training_date'] ?? $record['mar_date']); ?></td>
                    <td><span class="field-label">Overall Result</span><strong><?= e($cData['result'] ?? '—'); ?></strong></td>
                </tr>
            </table>
            <div class="section-bar">MAR Caregiver Competency Assessment (P = Pass • R = Retrain • N/A)</div>
            <table class="official-grid">
                <thead><tr><th style="width: 85%;">Competency Item</th><th style="width: 15%; text-align: center;">Rating</th></tr></thead>
                <tbody>
                    <?php foreach ((array)($cData['items'] ?? []) as $num => $it): ?>
                        <tr>
                            <td><?= $num . '. ' . e($it['item'] ?? ''); ?></td>
                            <td style="text-align: center;"><strong><?= e($it['rating'] ?? 'P'); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <table class="official-grid">
                <tr><td colspan="3"><span class="field-label">Scope Restrictions</span><?= e($cData['restrictions'] ?? '—'); ?></td></tr>
                <tr>
                    <td><span class="field-label">Employee Signature</span><span class="sig-script"><?= e($cData['employee_sig'] ?? $record['staff_signature']); ?></span></td>
                    <td><span class="field-label">Instructor / RN</span><?= e($cData['instructor_name'] ?: ($record['supervisor_review_name'] ?: 'Pending')); ?></td>
                    <td><span class="field-label">Supervisor / RN Sign-Off</span><span class="sig-script"><?= e($record['supervisor_review_sig'] ?: 'Pending'); ?></span></td>
                </tr>
            </table>
        <?php endif; ?>

        <div class="doc-footer">
            <span>Care That Feels Like Home — Official Electronic Record (7-Year Retention per Policy 44)</span>
            <span>HIPAA Confidential • Audit Logged</span>
        </div>
    </div>
</body>
</html>
