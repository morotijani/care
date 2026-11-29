<?php
/**
 * Care That Feels Like Home — Staff & Client Portal Core Helper
 * Handles Portal DB Schema, Authentication, Policy Acceptance Gate,
 * Encrypted Portal Vault (AES-256-GCM), Rate Limiting, and Audit Logging.
 */

require_once __DIR__ . '/PortalFormsCatalog.php';

/**
 * Return and initialize the locked non-public portal vault directory (system/secure_vault/portal/)
 */
function care_portal_vault_dir(): string
{
    $baseVault   = __DIR__ . DIRECTORY_SEPARATOR . 'secure_vault';
    $portalVault = $baseVault . DIRECTORY_SEPARATOR . 'portal';

    $htaccessContent = "Options -Indexes\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
    $indexContent    = "<?php http_response_code(403); exit('403 Forbidden');\n";

    foreach ([$baseVault, $portalVault] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (!is_file($dir . DIRECTORY_SEPARATOR . '.htaccess')) {
            @file_put_contents($dir . DIRECTORY_SEPARATOR . '.htaccess', $htaccessContent);
        }
        if (!is_file($dir . DIRECTORY_SEPARATOR . 'index.php')) {
            @file_put_contents($dir . DIRECTORY_SEPARATOR . 'index.php', $indexContent);
        }
    }

    return $portalVault;
}

/**
 * Encrypt and store an uploaded portal file into system/secure_vault/portal/ using AES-256-GCM
 * Returns:
 *   null   -> No file uploaded
 *   false  -> Invalid type, magic byte mismatch, or > 15MB
 *   string -> 'pvault:<32-hex>.vault'
 */
function care_store_portal_upload(string $fieldKey, int $maxBytes = 15728640)
{
    if (!isset($_FILES[$fieldKey]) || $_FILES[$fieldKey]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$fieldKey]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $tmpName  = $_FILES[$fieldKey]['tmp_name'] ?? '';
    $origName = $_FILES[$fieldKey]['name'] ?? '';
    $fileSize = (int)($_FILES[$fieldKey]['size'] ?? 0);

    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return false;
    }
    if ($fileSize <= 0 || $fileSize > $maxBytes) {
        return false;
    }

    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    $allowedMimeMap = [
        'application/pdf'                                                         => ['pdf'],
        'image/jpeg'                                                              => ['jpg', 'jpeg'],
        'image/png'                                                               => ['png'],
        'image/webp'                                                              => ['webp'],
        'application/msword'                                                      => ['doc'],
        'application/CDFV2'                                                       => ['doc'],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx'],
        'application/vnd.ms-powerpoint'                                           => ['ppt'],
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => ['pptx'],
    ];

    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'doc', 'docx', 'ppt', 'pptx'];
    if (!in_array($ext, $allowedExts, true)) {
        return false;
    }

    $finfo        = new \finfo(FILEINFO_MIME_TYPE);
    $detectedMime = (string)$finfo->file($tmpName);

    if ($detectedMime === 'application/zip' && in_array($ext, ['docx', 'pptx'], true)) {
        $rawCheck = (string)file_get_contents($tmpName, false, null, 0, 4096);
        if (strpos($rawCheck, '[Content_Types].xml') !== false) {
            $detectedMime = ($ext === 'docx')
                ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                : 'application/vnd.openxmlformats-officedocument.presentationml.presentation';
        }
    }

    if (!isset($allowedMimeMap[$detectedMime]) || !in_array($ext, $allowedMimeMap[$detectedMime], true)) {
        return false;
    }

    $rawBytes = @file_get_contents($tmpName);
    @unlink($tmpName);
    if ($rawBytes === false || $rawBytes === '') {
        return false;
    }

    $vaultDir = care_portal_vault_dir();
    $safeOrig = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($origName));
    if ($safeOrig === '' || $safeOrig[0] === '.') {
        $safeOrig = 'portal_document.' . $ext;
    }

    $metaJson = json_encode([
        'orig_name' => $safeOrig,
        'mime'      => $detectedMime,
        'ext'       => $ext,
        'size'      => strlen($rawBytes),
        'sha256'    => hash('sha256', $rawBytes),
        'uploaded'  => gmdate('c'),
    ], JSON_UNESCAPED_SLASHES);

    $payload    = pack('N', strlen($metaJson)) . $metaJson . $rawBytes;
    $key        = care_get_encryption_key();
    $iv         = random_bytes(12);
    $tag        = '';
    $ciphertext = openssl_encrypt($payload, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, 'care_portal_vault_v1', 16);
    if ($ciphertext === false || strlen($tag) !== 16) {
        return false;
    }

    $vaultFilename = bin2hex(random_bytes(16)) . '.vault';
    $destPath      = $vaultDir . DIRECTORY_SEPARATOR . $vaultFilename;
    $envelope      = 'CVLT1' . $iv . $tag . $ciphertext;

    if (@file_put_contents($destPath, $envelope, LOCK_EX) === false) {
        return false;
    }
    @chmod($destPath, 0640);

    return 'pvault:' . $vaultFilename;
}

/**
 * Decrypt a portal vault file into memory
 */
function care_read_portal_upload(string $storedRef): ?array
{
    $storedRef = trim($storedRef);
    if (strpos($storedRef, 'pvault:') !== 0) {
        return null;
    }

    $vaultFile = basename(substr($storedRef, 7));
    if (!preg_match('/^[a-f0-9]{32}\.vault$/', $vaultFile)) {
        return null;
    }

    $fullPath = care_portal_vault_dir() . DIRECTORY_SEPARATOR . $vaultFile;
    if (!is_file($fullPath) || !is_readable($fullPath)) {
        return null;
    }

    $envelope = @file_get_contents($fullPath);
    if ($envelope === false || strlen($envelope) < 38 || substr($envelope, 0, 5) !== 'CVLT1') {
        return null;
    }

    $iv         = substr($envelope, 5, 12);
    $tag        = substr($envelope, 17, 16);
    $ciphertext = substr($envelope, 33);
    $key        = care_get_encryption_key();

    $decrypted = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, 'care_portal_vault_v1');
    if ($decrypted === false || strlen($decrypted) < 6) {
        return null;
    }

    $unpacked = unpack('Nlen', substr($decrypted, 0, 4));
    $metaLen  = (int)($unpacked['len'] ?? 0);
    if ($metaLen <= 0 || strlen($decrypted) < (4 + $metaLen)) {
        return null;
    }

    $metaJson = substr($decrypted, 4, $metaLen);
    $rawBytes = substr($decrypted, 4 + $metaLen);
    $meta     = json_decode($metaJson, true);
    if (!is_array($meta)) {
        return null;
    }

    if (!empty($meta['sha256']) && !hash_equals($meta['sha256'], hash('sha256', $rawBytes))) {
        return null;
    }

    return [
        'bytes'     => $rawBytes,
        'mime'      => $meta['mime'] ?? 'application/octet-stream',
        'filename'  => $meta['orig_name'] ?? 'portal_document',
        'size'      => strlen($rawBytes),
        'encrypted' => true,
    ];
}

/**
 * Permanently delete a portal vault file
 */
function care_delete_portal_upload(?string $storedRef): void
{
    $storedRef = trim((string)$storedRef);
    if (strpos($storedRef, 'pvault:') !== 0) {
        return;
    }
    $vaultFile = basename(substr($storedRef, 7));
    if (preg_match('/^[a-f0-9]{32}\.vault$/', $vaultFile)) {
        $path = care_portal_vault_dir() . DIRECTORY_SEPARATOR . $vaultFile;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

/**
 * Idempotent initialization of all 7 Staff & Client Portal database tables
 */
function ensure_portal_schema(\PDO $db): void
{
    static $ready = false;
    if ($ready) {
        return;
    }
    $ready = true;

    care_portal_vault_dir();

    // 1. Policies & Procedures acceptance records
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_portal_policy_acceptances` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `user_id` varchar(100) NOT NULL,
            `policy_version` varchar(30) NOT NULL DEFAULT '1.0',
            `full_name` varchar(150) NOT NULL,
            `signature_name` varchar(150) NOT NULL,
            `ip_address` varchar(64) DEFAULT NULL,
            `accepted_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_policy_user_ver` (`user_id`, `policy_version`),
            KEY `idx_policy_accepted_at` (`accepted_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 2. Employee Policy Acknowledgement & Compliance Agreement (CTFH-HR-FORM-001 two-party workflow)
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_policy_agreements` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `agreement_id` varchar(100) NOT NULL,
            `user_id` varchar(100) NOT NULL,
            `employee_name` varchar(150) NOT NULL,
            `employee_id_enc` varchar(512) DEFAULT NULL,
            `job_title` varchar(120) DEFAULT NULL,
            `department` varchar(120) DEFAULT NULL,
            `status` enum('submitted_by_staff','completed_by_management','needs_revision') NOT NULL DEFAULT 'submitted_by_staff',
            `submission_mode` enum('digital','uploaded_pdf','both') NOT NULL DEFAULT 'digital',
            `staff_data_json` longtext DEFAULT NULL,
            `management_data_json` longtext DEFAULT NULL,
            `uploaded_vault_file` varchar(255) DEFAULT NULL,
            `staff_signed_at` datetime DEFAULT NULL,
            `mgmt_completed_by` varchar(150) DEFAULT NULL,
            `mgmt_completed_at` datetime DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_agreement_uuid` (`agreement_id`),
            KEY `idx_agreement_user` (`user_id`),
            KEY `idx_agreement_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 3. Unified Client File Forms (29 forms) + Staff Individual Forms (35 forms)
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_portal_form_submissions` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `submission_id` varchar(100) NOT NULL,
            `portal_category` enum('client_file','staff_file') NOT NULL,
            `form_code` varchar(20) NOT NULL,
            `form_title` varchar(180) NOT NULL,
            `submitted_by_user_id` varchar(100) NOT NULL,
            `submitted_by_name` varchar(150) NOT NULL,
            `submitted_by_role` enum('client','caregiver','admin') NOT NULL DEFAULT 'caregiver',
            `subject_name` varchar(150) NOT NULL,
            `subject_identifier_enc` varchar(512) DEFAULT NULL,
            `period_date` varchar(60) DEFAULT NULL,
            `department_or_folder` varchar(120) DEFAULT NULL,
            `submission_mode` enum('digital','uploaded_pdf','both') NOT NULL DEFAULT 'digital',
            `form_data_json` longtext DEFAULT NULL,
            `uploaded_vault_file` varchar(255) DEFAULT NULL,
            `status` enum('submitted','reviewed','approved','needs_revision') NOT NULL DEFAULT 'submitted',
            `reviewer_name` varchar(150) DEFAULT NULL,
            `reviewer_signature` varchar(150) DEFAULT NULL,
            `reviewer_notes` text DEFAULT NULL,
            `reviewed_at` datetime DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_pform_uuid` (`submission_id`),
            KEY `idx_pform_cat_code` (`portal_category`, `form_code`),
            KEY `idx_pform_user` (`submitted_by_user_id`),
            KEY `idx_pform_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 4. Daily MAR Charting (CTFLH-MAR-01) & MAR Competency Acknowledgments
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_mar_records` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `mar_id` varchar(100) NOT NULL,
            `record_type` enum('daily_mar','competency') NOT NULL DEFAULT 'daily_mar',
            `staff_user_id` varchar(100) NOT NULL,
            `staff_name` varchar(150) NOT NULL,
            `participant_name` varchar(150) DEFAULT NULL,
            `participant_dob` varchar(30) DEFAULT NULL,
            `nd_medicaid_id_enc` varchar(512) DEFAULT NULL,
            `mar_date` date DEFAULT NULL,
            `allergies` varchar(255) DEFAULT NULL,
            `pharmacy_phone` varchar(180) DEFAULT NULL,
            `service_auth_ref` varchar(150) DEFAULT NULL,
            `authorized_task` varchar(120) DEFAULT NULL,
            `scheduled_rows_json` longtext DEFAULT NULL,
            `prn_rows_json` longtext DEFAULT NULL,
            `exception_rows_json` longtext DEFAULT NULL,
            `competency_data_json` longtext DEFAULT NULL,
            `audit_amendments_json` longtext DEFAULT NULL,
            `staff_signature` varchar(150) DEFAULT NULL,
            `staff_shift` varchar(80) DEFAULT NULL,
            `additional_staff_sig` varchar(150) DEFAULT NULL,
            `additional_staff_shift` varchar(80) DEFAULT NULL,
            `incident_ref` varchar(120) DEFAULT NULL,
            `controlled_count_ref` varchar(120) DEFAULT NULL,
            `uploaded_vault_file` varchar(255) DEFAULT NULL,
            `status` enum('submitted','reviewed','needs_attention') NOT NULL DEFAULT 'submitted',
            `supervisor_review_name` varchar(150) DEFAULT NULL,
            `supervisor_review_sig` varchar(150) DEFAULT NULL,
            `supervisor_notes` text DEFAULT NULL,
            `supervisor_reviewed_at` datetime DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_mar_uuid` (`mar_id`),
            KEY `idx_mar_type_date` (`record_type`, `mar_date`),
            KEY `idx_mar_staff` (`staff_user_id`),
            KEY `idx_mar_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 5. Staff Training Resources (Official + Staff-Shared PDFs/Links)
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_training_resources` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `resource_id` varchar(100) NOT NULL,
            `title` varchar(180) NOT NULL,
            `category` varchar(80) NOT NULL DEFAULT 'Medication Training',
            `description` text DEFAULT NULL,
            `resource_type` enum('file','link','note') NOT NULL DEFAULT 'file',
            `vault_file` varchar(255) DEFAULT NULL,
            `external_url` varchar(500) DEFAULT NULL,
            `uploaded_by_user_id` varchar(100) NOT NULL,
            `uploaded_by_name` varchar(150) NOT NULL,
            `uploaded_by_role` enum('caregiver','admin') NOT NULL DEFAULT 'caregiver',
            `status` enum('approved','pending','archived') NOT NULL DEFAULT 'approved',
            `is_official` tinyint(1) NOT NULL DEFAULT 0,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_tres_uuid` (`resource_id`),
            KEY `idx_tres_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 6. Staff Training Completion Attestations
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_training_completions` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `user_id` varchar(100) NOT NULL,
            `full_name` varchar(150) NOT NULL,
            `resource_key` varchar(100) NOT NULL,
            `signature_name` varchar(150) NOT NULL,
            `notes` text DEFAULT NULL,
            `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_tcomp_user_key` (`user_id`, `resource_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // 7. Portal Auth & Document Audit Log (also drives IP rate limiting)
    $db->exec("
        CREATE TABLE IF NOT EXISTS `care_portal_auth_logs` (
            `id` bigint(20) NOT NULL AUTO_INCREMENT,
            `ip_address` varchar(64) NOT NULL,
            `user_id` varchar(100) DEFAULT NULL,
            `event_type` varchar(40) NOT NULL,
            `details` varchar(255) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `idx_pauth_rate` (`ip_address`, `event_type`, `created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
}

/**
 * Log a portal security/audit event
 */
function portal_log_event(\PDO $db, string $eventType, ?string $userId = null, ?string $details = null): void
{
    try {
        $stmt = $db->prepare("
            INSERT INTO care_portal_auth_logs (ip_address, user_id, event_type, details)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            care_client_ip(),
            $userId ? substr($userId, 0, 100) : null,
            substr($eventType, 0, 40),
            $details ? substr($details, 0, 255) : null,
        ]);
    } catch (\Throwable $e) {
        // Ignore logging errors
    }
}

/**
 * Check portal login rate limit (6 failures in 15 min locks IP for 15 min)
 */
function portal_is_rate_limited(\PDO $db): array
{
    $ip = care_client_ip();
    $stmt = $db->prepare("
        SELECT COUNT(*) AS cnt, MAX(created_at) AS last_attempt
        FROM care_portal_auth_logs
        WHERE ip_address = ?
          AND event_type = 'login_fail'
          AND created_at >= (NOW() - INTERVAL 15 MINUTE)
    ");
    $stmt->execute([$ip]);
    $row      = $stmt->fetch();
    $attempts = (int)($row['cnt'] ?? 0);

    if ($attempts >= 6 && !empty($row['last_attempt'])) {
        $elapsed = max(0, time() - strtotime((string)$row['last_attempt']));
        $remMins = max(1, (int)ceil((900 - $elapsed) / 60));
        return ['locked' => true, 'remaining_minutes' => $remMins, 'attempts' => $attempts];
    }
    return ['locked' => false, 'remaining_minutes' => 0, 'attempts' => $attempts];
}

/**
 * Fetch currently authenticated portal user from DB (verifying account is still active)
 */
function portal_current_user(\PDO $db): ?array
{
    static $cached = false;
    static $user   = null;
    if ($cached) {
        return $user;
    }
    $cached = true;

    if (empty($_SESSION['CTFLH_PORTAL_USER'])) {
        return null;
    }

    $stmt = $db->prepare("
        SELECT user_id, user_fullname, user_email, user_phone, user_address, user_type, user_status, created_at
        FROM care_users
        WHERE user_id = ?
          AND user_type IN ('caregiver', 'client')
          AND user_status = 'active'
        LIMIT 1
    ");
    $stmt->execute([$_SESSION['CTFLH_PORTAL_USER']]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$row) {
        unset($_SESSION['CTFLH_PORTAL_USER']);
        return null;
    }

    $parts = explode(' ', trim((string)$row['user_fullname']));
    $row['first_name'] = ucwords($parts[0] ?? 'User');
    $row['role_label'] = ($row['user_type'] === 'caregiver') ? 'Staff Member' : 'Client / Participant';
    $user = $row;
    return $user;
}

/**
 * Require an authenticated Portal user (optionally restricted by role)
 */
function portal_require_auth(\PDO $db, array $allowedRoles = ['caregiver', 'client']): array
{
    ensure_portal_schema($db);
    $user = portal_current_user($db);
    if (!$user) {
        $_SESSION['flash_error'] = 'Please sign in to access the Care That Feels Like Home Portal.';
        redirect(PROOT . 'portal/');
    }
    if (!in_array($user['user_type'], $allowedRoles, true)) {
        $_SESSION['flash_error'] = 'Your account role does not have permission to view that section.';
        redirect(PROOT . 'portal/dashboard');
    }
    return $user;
}

/**
 * Check if a staff user has accepted the active Policies & Procedures Manual version
 */
function portal_get_policy_acceptance(\PDO $db, string $userId, ?string $version = null): ?array
{
    $version = $version ?? portal_current_policy_version();
    $stmt = $db->prepare("
        SELECT * FROM care_portal_policy_acceptances
        WHERE user_id = ? AND policy_version = ?
        LIMIT 1
    ");
    $stmt->execute([$userId, $version]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $row ?: null;
}

/**
 * Enforce Staff Policies & Procedures acceptance gate on all Staff Portal modules
 */
function portal_require_policy_acceptance(\PDO $db, array $user): void
{
    if ($user['user_type'] !== 'caregiver') {
        return;
    }
    $curVer   = portal_current_policy_version();
    $accepted = portal_get_policy_acceptance($db, $user['user_id'], $curVer);
    if (!$accepted) {
        $_SESSION['flash_error'] = 'Please review and accept the updated Policies & Procedures Manual (v' . $curVer . ') to unlock the Staff Portal.';
        redirect(PROOT . 'portal/policies');
    }
}

/**
 * Live Portal counters for Admin Sidebar badges
 */
function get_portal_admin_counts(\PDO $db): array
{
    $counts = [
        'pending_portal_users'       => 0,
        'pending_agreements'         => 0,
        'pending_portal_forms'       => 0,
        'pending_mar_reviews'        => 0,
        'pending_training_resources' => 0,
    ];
    try {
        ensure_portal_schema($db);
        $counts['pending_portal_users']       = (int)$db->query("SELECT COUNT(*) FROM care_users WHERE user_type IN ('caregiver','client') AND user_status = 'pending'")->fetchColumn();
        $counts['pending_agreements']         = (int)$db->query("SELECT COUNT(*) FROM care_policy_agreements WHERE status = 'submitted_by_staff'")->fetchColumn();
        $counts['pending_portal_forms']       = (int)$db->query("SELECT COUNT(*) FROM care_portal_form_submissions WHERE status = 'submitted'")->fetchColumn();
        $counts['pending_mar_reviews']        = (int)$db->query("SELECT COUNT(*) FROM care_mar_records WHERE status = 'submitted'")->fetchColumn();
        $counts['pending_training_resources'] = (int)$db->query("SELECT COUNT(*) FROM care_training_resources WHERE status = 'pending'")->fetchColumn();
    } catch (\Throwable $e) {
        // Ignore if DB unavailable
    }
    return $counts;
}

/**
 * Format a normalized status badge for Portal/Admin tables
 */
function portal_status_badge(string $status): string
{
    $map = [
        'active'                  => ['badge-soft-success', 'fa-check-circle', 'Active'],
        'pending'                 => ['badge-soft-warning', 'fa-clock', 'Pending Approval'],
        'inactive'                => ['badge-soft-danger', 'fa-ban', 'Revoked / Inactive'],
        'submitted'               => ['badge-soft-warning', 'fa-paper-plane', 'Submitted'],
        'submitted_by_staff'      => ['badge-soft-warning', 'fa-hourglass-half', 'Awaiting Management'],
        'completed_by_management' => ['badge-soft-success', 'fa-check-double', 'Completed (Signed)'],
        'reviewed'                => ['badge-soft-info', 'fa-eye', 'Reviewed'],
        'approved'                => ['badge-soft-success', 'fa-check-circle', 'Approved'],
        'needs_revision'          => ['badge-soft-danger', 'fa-rotate-left', 'Needs Revision'],
        'needs_attention'         => ['badge-soft-danger', 'fa-triangle-exclamation', 'Needs Attention'],
        'archived'                => ['badge-soft-secondary', 'fa-box-archive', 'Archived'],
    ];
    $cfg = $map[$status] ?? ['badge-soft-secondary', 'fa-circle', ucfirst(str_replace('_', ' ', $status))];
    return '<span class="badge-soft ' . $cfg[0] . '"><i class="fas ' . $cfg[1] . '"></i> ' . e($cfg[2]) . '</span>';
}
