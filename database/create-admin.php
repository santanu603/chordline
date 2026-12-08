<?php

// ========================================
// CHORDLINE ADMIN ACCOUNT CREATOR
// Command Line Access Only
// ========================================

if (PHP_SAPI !== 'cli') {

    http_response_code(403);

    exit('Access denied.');

}

require_once __DIR__ . '/../config/database.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {

    exit("Database connection unavailable.\n");

}

echo "\n";

echo "====================================\n";

echo " CHORDLINE ADMIN ACCOUNT CREATOR\n";

echo "====================================\n\n";


// ========================================
// Administrator Information
// ========================================

echo "Enter full name: ";

$fullName = trim(fgets(STDIN));

echo "Enter username: ";

$username = trim(fgets(STDIN));

echo "Enter email: ";

$email = trim(fgets(STDIN));

echo "Enter password (visible while typing): ";

$password = rtrim(fgets(STDIN), "\r\n");

echo "Confirm password: ";

$confirmPassword = rtrim(fgets(STDIN), "\r\n");


// ========================================
// Validation
// ========================================

if (
    $fullName === ''
    || strlen($fullName) > 150
) {

    exit("Invalid full name.\n");

}

if (!preg_match(
    '/^[a-zA-Z0-9_.-]{4,50}$/',
    $username
)) {

    exit(
        "Username must contain 4-50 valid characters.\n"
    );

}

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 150
) {

    exit("Invalid email address.\n");

}

if (
    strlen($password) < 12
    || strlen($password) > 72
) {

    exit(
        "Password must contain 12-72 bytes.\n"
    );

}

if ($password !== $confirmPassword) {

    exit("Passwords do not match.\n");

}


// ========================================
// Check Existing Username
// ========================================

$stmt = $pdo->prepare(

    "SELECT id

     FROM admins

     WHERE username = ?

     LIMIT 1"

);

$stmt->execute([$username]);

if ($stmt->fetchColumn()) {

    exit("Username already exists.\n");

}


// ========================================
// Generate Secure Password Hash
// ========================================

$passwordHash = password_hash(

    $password,

    PASSWORD_DEFAULT

);


// ========================================
// Create Administrator
// ========================================

$stmt = $pdo->prepare(

    "INSERT INTO admins

        (username, password, full_name, email, status)

     VALUES (?, ?, ?, ?, 1)"

);

$stmt->execute([

    $username,

    $passwordHash,

    $fullName,

    $email

]);

echo "\n";

echo "Administrator created successfully!\n";

echo "Username: " . $username . "\n";

echo "Admin URL: http://localhost/chordline/admin/\n";

echo "\n";