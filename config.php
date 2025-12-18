<?php
// Project folder name
define('PROJECT_FOLDER', 'Convert_to_php');

// Auto-detect protocol + host
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Base URL of project
define('BASE_URL', $protocol . "://" . $host . "/" . PROJECT_FOLDER . "/");

// Uploads URL (browser)
define('UPLOADS_URL', rtrim(BASE_URL, '/') . '/public/uploads/');

// Uploads directory on server (filesystem)
define('UPLOADS_DIR', rtrim(__DIR__, '/') . '/public/uploads/');
