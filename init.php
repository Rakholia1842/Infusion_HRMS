<?php
$hrmsConfig = require __DIR__ . '/config/load_config.php';

// Errors are logged, and shown in the browser only when 'debug' is true.
error_reporting(E_ALL);
ini_set('display_errors', !empty($hrmsConfig['debug']) ? '1' : '0');
ini_set('log_errors', '1');

// Session cookie: not readable by scripts, not sent cross-site, HTTPS-only on HTTPS.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Load DB connection
require_once __DIR__ . '/config/db.php';

// Shared security helpers
require_once __DIR__ . '/includes/security.php';

// Every POST must come from this site (CSRF protection).
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && PHP_SAPI !== 'cli') {
    hrms_require_same_origin();
}

// Autoload dependencies (PHPMailer, mPDF, etc.)
require_once __DIR__ . '/vendor/autoload.php';
