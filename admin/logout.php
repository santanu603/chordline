<?php

require_once __DIR__ . '/includes/auth.php';

admin_session_start();

admin_no_cache();


// ========================================
// Accept POST Requests Only
// ========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    header('Allow: POST');

    exit('Method not allowed.');

}


// ========================================
// Validate CSRF Token
// ========================================

if (!admin_verify_csrf(
    $_POST['csrf_token'] ?? ''
)) {

    http_response_code(403);

    exit('Invalid security token.');

}


// ========================================
// Destroy Admin Session
// ========================================

admin_logout();


// ========================================
// Redirect to Login
// ========================================

admin_redirect('index.php?logout=1');