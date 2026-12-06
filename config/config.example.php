<?php
// Copy this file to config/config.local.php and fill in real values.
// config.local.php is ignored by git: never commit real credentials.
// For testing, the HRMS_CONFIG environment variable can point to another file.
return [
    'db' => [
        'host' => 'localhost',
        'port' => null,          // e.g. 3306; null = default
        'name' => 'database_name',
        'user' => 'database_user',
        'pass' => 'database_password',
    ],
    // true shows PHP errors in the browser; keep false on the live site.
    'debug' => false,
    // Sites whose images an offer letter template may use (https only; subdomains included).
    // They are downloaded by the server and embedded; the PDF renderer itself has no network access.
    'pdf_image_hosts' => ['infusionbi.com'],
    'mail' => [
        'transport' => 'smtp',   // 'smtp' sends; 'log' writes .eml files to log_dir (testing)
        'host' => 'smtp.example.com',
        'port' => 465,
        'user' => 'mailbox@example.com',
        'pass' => 'mailbox_password',
        'from' => 'mailbox@example.com',
        'from_name' => 'HR Department',
        // 'log_dir' => __DIR__ . '/../mail_log',
    ],
];
