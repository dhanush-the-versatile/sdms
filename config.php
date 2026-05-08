<?php
/*
========================================
COLLEGE SDMS CONFIGURATION FILE
Global System Settings
========================================
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
========================================
SITE SETTINGS
========================================
*/

define('SITE_NAME', 'College_name Skill Development Management System');

/*
IMPORTANT:
Since project is inside:

public_html/sdms

BASE URL must include /sdms
*/

define('BASE_URL', 'BASE_URL_HERE');

define('API_BASE_URL', 'API_URL_HERE'); // Set this to your actual API URL


/*
========================================
API ENDPOINTS
========================================
*/

define('FETCH_API', API_BASE_URL . 'fetch_api.php');

define('INSERT_API', API_BASE_URL . 'insert_api.php');

define('UPDATE_API', API_BASE_URL . 'update_api.php');


/*
========================================
UPLOAD PATHS
========================================
*/

define('UPLOAD_PATH', __DIR__ . '/uploads/');

define('CERTIFICATE_PATH', UPLOAD_PATH . 'certificates/');

define('PHOTO_PATH', UPLOAD_PATH . 'photos/');

define('REPORT_PATH', UPLOAD_PATH . 'reports/');


/*
========================================
FILE VALIDATION SETTINGS
========================================
*/

define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

$allowed_types = [
    'application/pdf',
    'image/jpeg',
    'image/png'
];


/*
========================================
DEFAULT TIMEZONE
========================================
*/

date_default_timezone_set('Asia/Kolkata');


/*
========================================
ROLE CONSTANTS
========================================
*/

define('ROLE_STUDENT', 'Student');

define('ROLE_FACULTY', 'Faculty');

define('ROLE_HOD', 'HOD');

define('ROLE_DEAN', 'Dean');

define('ROLE_ADMIN', 'Admin');

define('ROLE_PRINCIPAL', 'Principal');


/*
========================================
DEFAULT REDIRECT PATHS
========================================
*/

define('STUDENT_DASHBOARD',
    BASE_URL . '/dashboards/student/dashboard.php');

define('FACULTY_DASHBOARD',
    BASE_URL . '/dashboards/faculty/dashboard.php');

define('HOD_DASHBOARD',
    BASE_URL . '/dashboards/hod/dashboard.php');

define('DEAN_DASHBOARD',
    BASE_URL . '/dashboards/dean/dashboard.php');

define('ADMIN_DASHBOARD',
    BASE_URL . '/dashboards/admin/dashboard.php');

define('PRINCIPAL_DASHBOARD',
    BASE_URL . '/dashboards/principal/dashboard.php');


/*
========================================
ERROR REPORTING
(Enable during development only)
========================================
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);


/*
========================================
SECURITY SETTINGS
========================================
*/

define('SESSION_TIMEOUT', 3600); // 1 hour


/*
========================================
END OF CONFIG
========================================
*/
?>