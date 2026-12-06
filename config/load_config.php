<?php
// Returns the settings array from config/config.local.php,
// or from the file named by the HRMS_CONFIG environment variable (testing).
$file = getenv('HRMS_CONFIG') ?: __DIR__ . '/config.local.php';
if (!is_file($file)) {
    error_log('HRMS: settings file is missing (copy config/config.example.php to config/config.local.php).');
    http_response_code(500);
    exit('The server is not configured yet.');
}
return require $file;
