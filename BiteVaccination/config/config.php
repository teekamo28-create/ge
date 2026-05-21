<?php
define('BASE_URL', 'http://localhost/BiteVaccination/');
define('APP_NAME', 'Animal Bite Center Management System');
define('APP_VERSION', '1.0.0');

require_once __DIR__ . '/../helpers/Format.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/ChartData.php';

// Change in production; used for encrypting sensitive stored values
define('ENCRYPTION_KEY', 'bite_vaccination_app_secret_key_change_me');

// Set session settings BEFORE starting session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
$secureFlag = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int)($_SERVER['SERVER_PORT'] ?? 80) === 443;
ini_set('session.cookie_secure', $secureFlag ? 1 : 0);
ini_set('session.cookie_samesite', 'Strict');

// Start session
session_start();

// Timezone
date_default_timezone_set('Asia/Manila');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_PATIENT', 'patient');

// Vaccination schedule
define('VACCINATION_DAYS', [0, 3, 7, 14, 28]); // Anti-rabies series: days after first dose

// Email settings (for notifications)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@bitecenter.com');
define('FROM_NAME', 'Animal Bite Center');

