<?php
/**
 * Public Safe Endpoint for the Official CTFLH Policies & Procedures Manual PDF ONLY.
 * All other documents in assets/media/documents/portal/ remain strictly behind .htaccess & Portal login.
 */
require_once __DIR__ . '/system/DatabaseConnector.php';

$docs = portal_official_documents();
$filename = $docs['policies']['filename'] ?? 'CTFLH - POLICIES AND PROCEDURES.pdf';
$filePath = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'media'
          . DIRECTORY_SEPARATOR . 'documents' . DIRECTORY_SEPARATOR . 'portal'
          . DIRECTORY_SEPARATOR . $filename;

if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('Policies & Procedures PDF is currently unavailable.');
}

$isInline    = (isset($_GET['inline']) && $_GET['inline'] === '1');
$disposition = $isInline ? 'inline' : 'attachment';
$downloadAs  = 'CTFLH-Policies-and-Procedures-Manual-Nov-2026.pdf';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: ' . $disposition . '; filename="' . $downloadAs . '"');
header('Cache-Control: public, max-age=3600');

readfile($filePath);
exit;
