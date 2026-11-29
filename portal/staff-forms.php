<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
care_send_private_headers();

$portalUser = portal_require_auth($dbConnection, ['caregiver']);
portal_require_policy_acceptance($dbConnection, $portalUser);

$availableForms = portal_staff_forms_catalog();
$pageTitle      = 'Staff Individual Personnel & EVV Forms (' . count($availableForms) . ' Forms)';
$portalCategory = 'staff_file';
$blankDocKey    = 'staff_forms';
$pageRoute      = 'portal/staff-forms';
$subjectLabel   = 'Employee Name';
$idFieldLabel   = 'Employee ID';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
include __DIR__ . '/includes/form-engine.php';
include __DIR__ . '/includes/footer.php';
