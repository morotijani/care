<?php
/**
 * Shared Hybrid Digital + Uploadable PDF Form Engine
 * Powers all 29 Client File Forms (portal/client-forms.php) & 35 Staff Individual Forms (portal/staff-forms.php)
 * Expected variables before include:
 *   $portalCategory   ('client_file' | 'staff_file')
 *   $availableForms   (array of form definitions visible to current user)
 *   $blankDocKey      ('client_forms' | 'staff_forms')
 *   $pageRoute        ('portal/client-forms' | 'portal/staff-forms')
 *   $subjectLabel     ('Participant Name' | 'Employee Name')
 *   $idFieldLabel     ('ND Medicaid ID' | 'Employee ID')
 *   $portalUser       (current user array)
 *   $dbConnection     (PDO)
 */

$selectedCode = trim((string)($_GET['form'] ?? $_POST['form_code'] ?? ''));
$selectedForm = ($selectedCode !== '' && isset($availableForms[$selectedCode])) ? $availableForms[$selectedCode] : null;
$errorMsg     = '';

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['portal_form_action'] ?? '') === 'submit_portal_form') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security token expired. Please refresh and submit again.';
    } elseif (!$selectedForm) {
        $errorMsg = 'Invalid or unauthorized form code selected.';
    } else {
        $rawMode     = (string)($_POST['submission_mode'] ?? 'digital');
        $mode        = in_array($rawMode, ['digital', 'uploaded_pdf', 'both'], true) ? $rawMode : 'digital';
        $subjectName = trim((string)($_POST['subject_name'] ?? ''));
        $subjectId   = trim((string)($_POST['subject_identifier'] ?? ''));
        $periodDate  = trim((string)($_POST['period_date'] ?? date('Y-m-d')));
        $deptOrFold  = trim((string)($_POST['department_or_folder'] ?? $selectedForm['folder']));
        $sigName     = trim((string)($_POST['completed_by_signature'] ?? $portalUser['user_fullname']));
        $sigDate     = trim((string)($_POST['completed_by_date'] ?? date('Y-m-d')));

        $vaultRef = care_store_portal_upload('signed_form_upload');
        if ($vaultRef === false) {
            $errorMsg = 'Invalid uploaded file. Accepted formats: PDF, JPG, PNG, DOC, DOCX (max 15 MB).';
        } elseif (($mode === 'uploaded_pdf' || $mode === 'both') && $vaultRef === null) {
            $errorMsg = 'Please attach your completed signed PDF when using the Upload option.';
        } elseif ($subjectName === '') {
            $errorMsg = $subjectLabel . ' is required.';
        }

        if ($errorMsg === '') {
            $payload = [
                'form_type'              => $selectedForm['type'],
                'completed_by_name'      => $portalUser['user_fullname'],
                'completed_by_signature' => $sigName !== '' ? $sigName : $portalUser['user_fullname'],
                'completed_by_date'      => $sigDate !== '' ? $sigDate : date('Y-m-d'),
                'fields'                 => [],
                'checklist'              => [],
                'table_rows'             => [],
                'notes'                  => trim((string)($_POST['form_notes'] ?? '')),
            ];

            if ($mode !== 'uploaded_pdf') {
                // Collect standard fields
                if (!empty($selectedForm['fields'])) {
                    $postedFields = (array)($_POST['f'] ?? []);
                    foreach ($selectedForm['fields'] as $fld) {
                        $k = $fld['key'];
                        $payload['fields'][$k] = trim((string)($postedFields[$k] ?? ''));
                    }
                }

                // Collect checklist rows (P / M / N/A + action/due date)
                if ($selectedForm['type'] === 'checklist' && !empty($selectedForm['checklist_items'])) {
                    $statuses = (array)($_POST['chk_status'] ?? []);
                    $actions  = (array)($_POST['chk_action'] ?? []);
                    foreach ($selectedForm['checklist_items'] as $idx => $itemLabel) {
                        $rawChkSt = (string)($statuses[$idx] ?? 'N/A');
                        $stVal    = in_array($rawChkSt, ['P', 'M', 'N/A'], true) ? $rawChkSt : 'N/A';
                        $payload['checklist'][] = [
                            'item'   => $itemLabel,
                            'status' => $stVal,
                            'action' => trim((string)($actions[$idx] ?? '')),
                        ];
                    }
                }

                // Collect multi-row dynamic table rows
                if ($selectedForm['type'] === 'table' && !empty($selectedForm['table_columns'])) {
                    $rawRows = (array)($_POST['tbl_row'] ?? []);
                    $colCount = count($selectedForm['table_columns']);
                    foreach ($rawRows as $rCells) {
                        if (!is_array($rCells)) continue;
                        $cleanCells = [];
                        $hasValue   = false;
                        for ($c = 0; $c < $colCount; $c++) {
                            $val = trim((string)($rCells[$c] ?? ''));
                            if ($val !== '') $hasValue = true;
                            $cleanCells[] = $val;
                        }
                        if ($hasValue) {
                            $payload['table_rows'][] = $cleanCells;
                        }
                    }
                }
            }

            $subUuid = guidv4();
            $ins = $dbConnection->prepare("
                INSERT INTO care_portal_form_submissions (
                    submission_id, portal_category, form_code, form_title,
                    submitted_by_user_id, submitted_by_name, submitted_by_role,
                    subject_name, subject_identifier_enc, period_date, department_or_folder,
                    submission_mode, form_data_json, uploaded_vault_file, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted')
            ");
            $ins->execute([
                $subUuid,
                $portalCategory,
                $selectedForm['code'],
                $selectedForm['title'],
                $portalUser['user_id'],
                $portalUser['user_fullname'],
                $portalUser['user_type'],
                $subjectName,
                care_encrypt_pii($subjectId),
                $periodDate,
                $deptOrFold,
                $mode,
                json_encode($payload, JSON_UNESCAPED_UNICODE),
                $vaultRef,
            ]);

            portal_log_event($dbConnection, 'form_submitted', $portalUser['user_id'], $portalCategory . ':' . $selectedForm['code']);
            $_SESSION['flash_success'] = 'Form ' . $selectedForm['code'] . ' (' . $selectedForm['title'] . ') submitted successfully! You can print or download the Official PDF anytime below.';
            redirect(PROOT . $pageRoute);
        }
    }
}

// Group available forms by folder
$groupedForms = [];
foreach ($availableForms as $code => $fDef) {
    $groupedForms[$fDef['folder']][$code] = $fDef;
}

// Fetch user's submission history in this category
$histStmt = $dbConnection->prepare("
    SELECT * FROM care_portal_form_submissions
    WHERE submitted_by_user_id = ? AND portal_category = ?
    ORDER BY created_at DESC
    LIMIT 40
");
$histStmt->execute([$portalUser['user_id'], $portalCategory]);
$myHistory = $histStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if ($errorMsg !== ''): ?>
    <div class="alert alert-danger border-0 rounded-3 small mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($errorMsg); ?></div>
<?php endif; ?>

<?php if ($selectedForm): ?>
    <!-- ACTIVE FORM FILLING VIEW -->
    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= PROOT . $pageRoute; ?>" class="btn btn-light border btn-sm rounded-3">
            <i class="fas fa-arrow-left me-1"></i>Back to All Forms
        </a>
        <a href="<?= PROOT; ?>portal/document?doc=<?= urlencode($blankDocKey); ?>&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
            <i class="fas fa-download me-1"></i>Download Blank Original Packet PDF
        </a>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <input type="hidden" name="portal_form_action" value="submit_portal_form">
        <input type="hidden" name="form_code" value="<?= e($selectedForm['code']); ?>">

        <div class="card-modern p-4 mb-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge-soft badge-soft-primary">FORM <?= e($selectedForm['code']); ?></span>
                <span class="badge bg-light text-secondary border"><?= e($selectedForm['folder']); ?></span>
            </div>
            <h2 class="h5 fw-bold text-dark mb-1"><?= e($selectedForm['title']); ?></h2>
            <?php if (!empty($selectedForm['description'])): ?>
                <p class="small text-muted mb-3"><?= e($selectedForm['description']); ?></p>
            <?php endif; ?>

            <!-- Hybrid Mode Toggle -->
            <div class="border-top pt-3 mt-2">
                <div class="small fw-bold text-secondary mb-2">Submission Mode:</div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="border rounded-3 p-2 px-3 d-block bg-light small">
                            <input type="radio" name="submission_mode" value="digital" class="form-check-input me-1" checked onchange="togglePortalFormMode()">
                            <strong>Fill Online</strong> (Generates Official PDF)
                        </label>
                    </div>
                    <div class="col-md-4">
                        <label class="border rounded-3 p-2 px-3 d-block bg-light small">
                            <input type="radio" name="submission_mode" value="both" class="form-check-input me-1" onchange="togglePortalFormMode()">
                            <strong>Fill Online + Attach Signed PDF</strong>
                        </label>
                    </div>
                    <div class="col-md-4">
                        <label class="border rounded-3 p-2 px-3 d-block bg-light small">
                            <input type="radio" name="submission_mode" value="uploaded_pdf" class="form-check-input me-1" onchange="togglePortalFormMode()">
                            <strong>Upload Signed PDF Only</strong>
                        </label>
                    </div>
                </div>
                <div id="pfUploadBox" class="mt-3 p-3 rounded-3 border bg-white d-none">
                    <label class="form-label small fw-bold"><i class="fas fa-lock text-teal me-1"></i>Upload Completed / Signed Document (AES-256-GCM Encrypted)</label>
                    <input type="file" name="signed_form_upload" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <div class="form-text">PDF, JPG, PNG, DOC, DOCX up to 15 MB.</div>
                </div>
            </div>
        </div>

        <!-- Standard CTFLH Form Header Block -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Record Identification Header</h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold"><?= e($subjectLabel); ?> *</label>
                    <input type="text" name="subject_name" class="form-control" required
                           value="<?= e($_POST['subject_name'] ?? (($portalCategory === 'staff_file' || $portalUser['user_type'] === 'client') ? $portalUser['user_fullname'] : '')); ?>"
                           placeholder="Full legal name">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold"><?= e($idFieldLabel); ?> <span class="text-muted">(Encrypted)</span></label>
                    <input type="text" name="subject_identifier" class="form-control" value="<?= e($_POST['subject_identifier'] ?? ''); ?>" placeholder="Optional ID">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Date / Period</label>
                    <input type="date" name="period_date" class="form-control" value="<?= e($_POST['period_date'] ?? date('Y-m-d')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold"><?= $portalCategory === 'staff_file' ? 'Department' : 'File Folder'; ?></label>
                    <input type="text" name="department_or_folder" class="form-control" value="<?= e($_POST['department_or_folder'] ?? ($portalCategory === 'staff_file' ? 'Home Care Services' : $selectedForm['folder'])); ?>">
                </div>
            </div>
        </div>

        <!-- Digital Body -->
        <div id="pfDigitalBody">
            <?php if (!empty($selectedForm['fields'])): ?>
                <div class="card-modern p-4 mb-4">
                    <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Form Details</h3>
                    <div class="row g-3">
                        <?php foreach ($selectedForm['fields'] as $fld):
                            $fKey = $fld['key'];
                            $fVal = (string)($_POST['f'][$fKey] ?? '');
                            $colClass = ($fld['type'] === 'textarea') ? 'col-12' : 'col-md-6';
                        ?>
                            <div class="<?= $colClass; ?>">
                                <label class="form-label small fw-semibold"><?= e($fld['label']); ?></label>
                                <?php if ($fld['type'] === 'textarea'): ?>
                                    <textarea name="f[<?= e($fKey); ?>]" rows="3" class="form-control"><?= e($fVal); ?></textarea>
                                <?php elseif ($fld['type'] === 'select'): ?>
                                    <select name="f[<?= e($fKey); ?>]" class="form-select">
                                        <option value="">— Select —</option>
                                        <?php foreach ($fld['options'] as $opt): ?>
                                            <option value="<?= e($opt); ?>" <?= $fVal === $opt ? 'selected' : ''; ?>><?= e($opt); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <input type="<?= e($fld['type']); ?>" name="f[<?= e($fKey); ?>]" class="form-control" value="<?= e($fVal); ?>">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($selectedForm['type'] === 'checklist' && !empty($selectedForm['checklist_items'])): ?>
                <div class="card-modern overflow-hidden mb-4">
                    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 fw-bold text-teal text-uppercase mb-0">Compliance Audit Checklist (P = Present • M = Missing • N/A)</h3>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-3" onclick="document.querySelectorAll('.chk-status-sel').forEach(s => s.value = 'P')">
                            Mark All Present (P)
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th style="width: 48%;">Required Document / Standard</th>
                                    <th style="width: 17%;">Status</th>
                                    <th>Location / Action / Due Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($selectedForm['checklist_items'] as $idx => $itemLabel): ?>
                                    <tr>
                                        <td class="small fw-medium"><?= ($idx + 1) . '. ' . e($itemLabel); ?></td>
                                        <td>
                                            <select name="chk_status[<?= $idx; ?>]" class="form-select form-select-sm chk-status-sel">
                                                <option value="P">P — Present</option>
                                                <option value="M">M — Missing</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="chk_action[<?= $idx; ?>]" class="form-control form-control-sm" placeholder="File location, corrective action, or due date">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($selectedForm['type'] === 'table' && !empty($selectedForm['table_columns'])): ?>
                <div class="card-modern overflow-hidden mb-4">
                    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <h3 class="h6 fw-bold text-teal text-uppercase mb-0">Form Entries Table</h3>
                        <button type="button" class="btn btn-sm btn-teal rounded-3" onclick="addDynamicTableRow()">
                            <i class="fas fa-plus me-1"></i>Add Row
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern" id="dynamicFormTable">
                            <thead>
                                <tr>
                                    <?php foreach ($selectedForm['table_columns'] as $col): ?>
                                        <th><?= e($col); ?></th>
                                    <?php endforeach; ?>
                                    <th style="width: 44px;"></th>
                                </tr>
                            </thead>
                            <tbody id="dynamicTableBody">
                                <?php
                                $seedRows = !empty($selectedForm['default_rows']) ? $selectedForm['default_rows'] : array_fill(0, 4, array_fill(0, count($selectedForm['table_columns']), ''));
                                foreach ($seedRows as $rIdx => $rVals):
                                ?>
                                    <tr>
                                        <?php foreach ($selectedForm['table_columns'] as $cIdx => $col): ?>
                                            <td>
                                                <input type="text" name="tbl_row[<?= $rIdx; ?>][<?= $cIdx; ?>]" class="form-control form-control-sm" value="<?= e($rVals[$cIdx] ?? ''); ?>">
                                            </td>
                                        <?php endforeach; ?>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest('tr').remove()" title="Remove row"><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <script>
                    var dynRowIdx = <?= count($seedRows); ?>;
                    var dynColCount = <?= count($selectedForm['table_columns']); ?>;
                    function addDynamicTableRow() {
                        var tbody = document.getElementById('dynamicTableBody');
                        var tr = document.createElement('tr');
                        for (var c = 0; c < dynColCount; c++) {
                            var td = document.createElement('td');
                            td.innerHTML = '<input type="text" name="tbl_row[' + dynRowIdx + '][' + c + ']" class="form-control form-control-sm">';
                            tr.appendChild(td);
                        }
                        var tdDel = document.createElement('td');
                        tdDel.className = 'text-center';
                        tdDel.innerHTML = '<button type="button" class="btn btn-sm btn-light text-danger border-0" onclick="this.closest(\'tr\').remove()"><i class="fas fa-times"></i></button>';
                        tr.appendChild(tdDel);
                        tbody.appendChild(tr);
                        dynRowIdx++;
                    }
                </script>
            <?php endif; ?>

            <div class="card-modern p-4 mb-4">
                <label class="form-label small fw-semibold"><?= e($selectedForm['notes_label'] ?? 'Additional Comments / Notes'); ?></label>
                <textarea name="form_notes" rows="2" class="form-control" placeholder="Optional notes or clarifications"><?= e($_POST['form_notes'] ?? ''); ?></textarea>
            </div>
        </div>

        <!-- Electronic Signature Footer -->
        <div class="card-modern p-4 mb-4">
            <h3 class="h6 fw-bold text-teal text-uppercase mb-3">Electronic Signature &amp; Submission</h3>
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Completed By (Type Full Name as Signature) *</label>
                    <input type="text" name="completed_by_signature" class="form-control" required value="<?= e($_POST['completed_by_signature'] ?? $portalUser['user_fullname']); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Signature Date *</label>
                    <input type="date" name="completed_by_date" class="form-control" required value="<?= e($_POST['completed_by_date'] ?? date('Y-m-d')); ?>">
                </div>
                <div class="col-md-4 text-md-end">
                    <button type="submit" class="btn btn-teal w-100 py-2 rounded-3">
                        <i class="fas fa-paper-plane me-2"></i>Submit Form <?= e($selectedForm['code']); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function togglePortalFormMode() {
            var r = document.querySelector('input[name="submission_mode"]:checked');
            var m = r ? r.value : 'digital';
            document.getElementById('pfUploadBox').classList.toggle('d-none', m === 'digital');
            document.getElementById('pfDigitalBody').classList.toggle('d-none', m === 'uploaded_pdf');
        }
        togglePortalFormMode();
    </script>

<?php else: ?>
    <!-- CATALOG DIRECTORY + SUBMISSION HISTORY VIEW -->
    <div class="card-modern p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="h5 fw-bold mb-1">
                    <?= $portalCategory === 'client_file' ? 'Client / Participant File Forms' : 'Staff Individual Personnel File Forms'; ?>
                    <span class="badge-soft badge-soft-primary ms-2"><?= count($availableForms); ?> Forms Available</span>
                </h2>
                <p class="small text-muted mb-0">
                    Select any form below to complete it digitally (generates an exact-layout Official CTFLH PDF) or download the blank original PDF packet to fill and upload securely.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= PROOT; ?>portal/document?doc=<?= urlencode($blankDocKey); ?>&download=1" class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="fas fa-download me-1"></i>Download Blank Packet PDF
                </a>
            </div>
        </div>

        <div class="mt-3">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="catalogSearchInput" class="form-control border-start-0" placeholder="Search forms by code or title (e.g., 01-B, Consent, Incident, Timesheet, EVV, Medication)...">
            </div>
        </div>
    </div>

    <!-- Grouped Form Cards -->
    <?php foreach ($groupedForms as $folderName => $formsInFolder): ?>
        <div class="card-modern p-4 mb-4 catalog-folder-group">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h6 fw-bold text-teal text-uppercase mb-0"><i class="fas fa-folder-open me-2"></i><?= e($folderName); ?></h3>
                <span class="small text-muted"><?= count($formsInFolder); ?> form(s)</span>
            </div>
            <div class="row g-3">
                <?php foreach ($formsInFolder as $code => $fDef): ?>
                    <div class="col-md-6 col-xl-4 catalog-form-item" data-search="<?= e(strtolower($code . ' ' . $fDef['title'] . ' ' . $folderName . ' ' . ($fDef['description'] ?? ''))); ?>">
                        <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between bg-light bg-opacity-50">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-dark text-white"><?= e($code); ?></span>
                                    <span class="badge bg-white text-secondary border text-uppercase" style="font-size: 0.65rem;"><?= e($fDef['type']); ?></span>
                                </div>
                                <div class="fw-bold text-dark small mb-1"><?= e($fDef['title']); ?></div>
                                <?php if (!empty($fDef['description'])): ?>
                                    <p class="text-muted mb-3" style="font-size: 0.77rem; line-height: 1.45;"><?= e($fDef['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="<?= PROOT . $pageRoute; ?>?form=<?= urlencode($code); ?>" class="btn btn-teal btn-sm rounded-3 w-100">
                                <i class="fas fa-pen-to-square me-1"></i>Fill / Upload Form <?= e($code); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- User Submission History -->
    <div class="card-modern overflow-hidden">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h3 class="h6 fw-bold mb-0"><i class="fas fa-history text-teal me-2"></i>Your Submitted Forms</h3>
            <span class="small text-muted"><?= count($myHistory); ?> record(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Form</th>
                        <th><?= e($subjectLabel); ?></th>
                        <th>Date / Period</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end">Official PDF / Attachment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($myHistory)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted small">You have not submitted any forms in this section yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($myHistory as $h): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border me-1"><?= e($h['form_code']); ?></span>
                                    <span class="fw-semibold"><?= e($h['form_title']); ?></span>
                                </td>
                                <td><?= e($h['subject_name']); ?></td>
                                <td class="small text-muted"><?= e($h['period_date'] ?: '—'); ?></td>
                                <td><?= portal_status_badge($h['status']); ?></td>
                                <td class="small text-muted"><?= date('M j, Y g:i A', strtotime($h['created_at'])); ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= PROOT; ?>portal/print-form?type=form&id=<?= urlencode($h['submission_id']); ?>" target="_blank" class="btn btn-sm btn-teal rounded-3">
                                        <i class="fas fa-file-pdf me-1"></i>Official PDF
                                    </a>
                                    <?php if (!empty($h['uploaded_vault_file'])): ?>
                                        <a href="<?= PROOT; ?>portal/document?vault_type=form&id=<?= urlencode($h['submission_id']); ?>&download=1" class="btn btn-sm btn-outline-secondary rounded-3" title="Download Uploaded Copy">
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

    <script>
        (function () {
            var qInput = document.getElementById('catalogSearchInput');
            if (!qInput) return;
            qInput.addEventListener('input', function () {
                var q = qInput.value.trim().toLowerCase();
                document.querySelectorAll('.catalog-form-item').forEach(function (card) {
                    var hay = card.getAttribute('data-search') || '';
                    card.style.display = (q === '' || hay.indexOf(q) !== -1) ? '' : 'none';
                });
                document.querySelectorAll('.catalog-folder-group').forEach(function (grp) {
                    var vis = grp.querySelectorAll('.catalog-form-item:not([style*="display: none"])').length;
                    grp.style.display = vis > 0 ? '' : 'none';
                });
            });
        })();
    </script>
<?php endif; ?>
