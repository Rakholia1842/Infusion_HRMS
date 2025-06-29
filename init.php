<?php
session_start();

// Error reporting (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load DB connection
require_once __DIR__ . '/config/db.php';

// Autoload dependencies (PHPMailer, mPDF, etc.)
require_once __DIR__ . '/vendor/autoload.php';