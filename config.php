<?php
// Global Configuration
session_start();

// Base URL
define('BASE_URL', 'http://localhost/Prescripto_PHP_VERSION');

// File paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');
define('DOCTOR_UPLOAD_PATH', UPLOAD_PATH . 'doctors/');
define('PATIENT_UPLOAD_PATH', UPLOAD_PATH . 'patients/');
define('DOCUMENT_UPLOAD_PATH', UPLOAD_PATH . 'documents/');

// Create upload directories if they don't exist
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}
if (!file_exists(DOCTOR_UPLOAD_PATH)) {
    mkdir(DOCTOR_UPLOAD_PATH, 0777, true);
}
if (!file_exists(PATIENT_UPLOAD_PATH)) {
    mkdir(PATIENT_UPLOAD_PATH, 0777, true);
}
if (!file_exists(DOCUMENT_UPLOAD_PATH)) {
    mkdir(DOCUMENT_UPLOAD_PATH, 0777, true);
}

// Timezone
// Set timezone to Pakistan
date_default_timezone_set('Asia/Karachi');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
