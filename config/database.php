<?php

require_once __DIR__ . '/config.php';

// ========================================
// Database Configuration
// ========================================

$db_host = 'localhost';
$db_port = '3306';
$db_name = 'nemesysi_chordline_db';
$db_user = 'nemesysi_chordline_db';
$db_pass = 'Chordline@1234';
$db_charset = 'utf8mb4';

// Database Connection String

$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";

// PDO Configuration

$options = [

    PDO::ATTR_ERRMODE =>
        PDO::ERRMODE_EXCEPTION,

    PDO::ATTR_DEFAULT_FETCH_MODE =>
        PDO::FETCH_ASSOC,

    PDO::ATTR_EMULATE_PREPARES =>
        false

];

// Connect to Database

try {

    $pdo = new PDO(
        $dsn,
        $db_user,
        $db_pass,
        $options
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit('Database connection failed. Please check the configuration.');

}