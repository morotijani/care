<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();

$portalUser = portal_require_auth($dbConnection, ['caregiver', 'client']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$allClientForms = portal_client_forms_catalog();

// A3 Visibility Rule: Clients see only the 5 client-facing forms (01-B, 07-B, 08-B, 08-C, 10-B); Staff see all 29
if ($portalUser['user_type'] === 'client') {
    $availableForms = array_filter($allClientForms, function ($f) {
        return !empty($f['client_visible']);
    });
    $pageTitle = 'Client File Forms';
} else {
    $availableForms = $allClientForms;
    $pageTitle = 'Participant / Client File Forms (29 Forms)';
}

$portalCategory = 'client_file';
$blankDocKey    = 'client_forms';
$pageRoute      = 'portal/client-forms';
$subjectLabel   = 'Participant Name';
$idFieldLabel   = 'ND Medicaid ID';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
include __DIR__ . '/includes/form-engine.php';
include __DIR__ . '/includes/footer.php';
