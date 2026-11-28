<?php
/**
 * Authenticated Portal Document & Encrypted Vault Streamer
 * Serves:
 *  1) ?doc=<key>[&download=1] — Official agency PDFs from assets/media/documents/portal/ (blocked from direct HTTP!)
 *  2) ?vault_type=agreement|form|mar|resource&id=<uuid>[&download=1] — AES-256-GCM encrypted user uploads
 */
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
ensure_portal_schema($dbConnection);

$isAdmin    = admin_is_logged_in();
$portalUser = portal_current_user($dbConnection);

if (!$isAdmin && !$portalUser) {
    http_response_code(403);
    exit('403 Forbidden — Authentication required.');
}

$role       = $isAdmin ? 'admin' : $portalUser['user_type'];
$actorId    = $isAdmin ? ($_SESSION['CTFLHADMIN'] ?? 'admin') : $portalUser['user_id'];
$isDownload = (isset($_GET['download']) && $_GET['download'] === '1');

// Security headers allowing same-origin iframe PDF previews
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// MODE 1: Official Agency Portal PDF
if (!empty($_GET['doc'])) {
    $docKey = trim((string)$_GET['doc']);
    $docs   = portal_official_documents();
    if (!isset($docs[$docKey])) {
        http_response_code(404);
        exit('Document not found.');
    }
    $doc = $docs[$docKey];
    if (!in_array($role, $doc['roles'], true)) {
        http_response_code(403);
        exit('403 Forbidden — Your role cannot access this document.');
    }

    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'media'
              . DIRECTORY_SEPARATOR . 'documents' . DIRECTORY_SEPARATOR . 'portal'
              . DIRECTORY_SEPARATOR . $doc['filename'];

    if (!is_file($filePath) || !is_readable($filePath)) {
        http_response_code(404);
        exit('Official PDF file is missing on server.');
    }

    portal_log_event($dbConnection, $isDownload ? 'doc_download' : 'doc_view', $actorId, 'Official PDF: ' . $docKey);

    $disposition = $isDownload ? 'attachment' : 'inline';
    header('Content-Type: application/pdf');
    header('Content-Length: ' . filesize($filePath));
    header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $doc['filename']) . '"');
    readfile($filePath);
    exit;
}

// MODE 2: Encrypted Vault Upload (pvault:...)
if (!empty($_GET['vault_type']) && !empty($_GET['id'])) {
    $vType = trim((string)$_GET['vault_type']);
    $recId = trim((string)$_GET['id']);
    $vaultRef = null;
    $allowed  = false;

    if ($vType === 'agreement') {
        $stmt = $dbConnection->prepare("SELECT user_id, uploaded_vault_file FROM care_policy_agreements WHERE agreement_id = ? LIMIT 1");
        $stmt->execute([$recId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['uploaded_vault_file'])) {
            $allowed  = $isAdmin || ($portalUser && $row['user_id'] === $portalUser['user_id']);
            $vaultRef = $row['uploaded_vault_file'];
        }
    } elseif ($vType === 'form') {
        $stmt = $dbConnection->prepare("SELECT submitted_by_user_id, uploaded_vault_file FROM care_portal_form_submissions WHERE submission_id = ? LIMIT 1");
        $stmt->execute([$recId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['uploaded_vault_file'])) {
            $allowed  = $isAdmin || ($portalUser && $row['submitted_by_user_id'] === $portalUser['user_id']);
            $vaultRef = $row['uploaded_vault_file'];
        }
    } elseif ($vType === 'mar') {
        $stmt = $dbConnection->prepare("SELECT staff_user_id, uploaded_vault_file FROM care_mar_records WHERE mar_id = ? LIMIT 1");
        $stmt->execute([$recId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['uploaded_vault_file'])) {
            $allowed  = $isAdmin || ($portalUser && $row['staff_user_id'] === $portalUser['user_id']);
            $vaultRef = $row['uploaded_vault_file'];
        }
    } elseif ($vType === 'resource') {
        $stmt = $dbConnection->prepare("SELECT uploaded_by_user_id, status, vault_file FROM care_training_resources WHERE resource_id = ? LIMIT 1");
        $stmt->execute([$recId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['vault_file'])) {
            $allowed = $isAdmin
                || ($portalUser && $portalUser['user_type'] === 'caregiver' && ($row['status'] === 'approved' || $row['uploaded_by_user_id'] === $portalUser['user_id']));
            $vaultRef = $row['vault_file'];
        }
    }

    if (!$allowed || empty($vaultRef)) {
        http_response_code(403);
        exit('403 Forbidden — Access denied or file not found.');
    }

    $decrypted = care_read_portal_upload($vaultRef);
    if (!$decrypted) {
        http_response_code(404);
        exit('Unable to decrypt requested vault file.');
    }

    portal_log_event($dbConnection, 'vault_access', $actorId, $vType . ':' . $recId);

    $disposition = $isDownload ? 'attachment' : 'inline';
    header('Content-Type: ' . $decrypted['mime']);
    header('Content-Length: ' . $decrypted['size']);
    header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $decrypted['filename']) . '"');
    echo $decrypted['bytes'];
    exit;
}

http_response_code(400);
exit('Invalid document request.');
