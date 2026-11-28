<?php
require_once dirname(__DIR__) . '/system/DatabaseConnector.php';
ensure_portal_schema($dbConnection);

if (!empty($_SESSION['CTFLH_PORTAL_USER'])) {
    portal_log_event($dbConnection, 'logout', $_SESSION['CTFLH_PORTAL_USER'], 'User signed out');
    unset($_SESSION['CTFLH_PORTAL_USER']);
}

$_SESSION['flash_success'] = 'You have securely signed out of the Portal.';
redirect(PROOT . 'portal/');
