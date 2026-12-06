<?php
// Database connection. Credentials come from config/config.local.php,
// which is not in git (template: config/config.example.php).
$hrmsConfig = $hrmsConfig ?? require __DIR__ . '/load_config.php';

try {
    $dbCfg = $hrmsConfig['db'];
    $dsn = "mysql:host={$dbCfg['host']};dbname={$dbCfg['name']}"
        . (!empty($dbCfg['port']) ? ';port=' . (int) $dbCfg['port'] : '');
    $pdo = new PDO($dsn, $dbCfg['user'], $dbCfg['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log('HRMS DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please try again later.');
}
