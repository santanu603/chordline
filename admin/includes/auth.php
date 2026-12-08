<?php

require_once __DIR__ . '/../../includes/functions.php';

require_once __DIR__ . '/../../config/database.php';


// ========================================
// Authentication Configuration
// ========================================

define('ADMIN_SESSION_TIMEOUT', 1800);

define('ADMIN_MAX_SESSION_TIME', 28800);

define('ADMIN_MAX_LOGIN_ATTEMPTS', 5);

define('ADMIN_LOCKOUT_MINUTES', 15);


// ========================================
// Database Connection
// ========================================

function admin_db(): PDO
{
    global $pdo;

    if (!($pdo instanceof PDO)) {

        throw new RuntimeException(
            'PDO database connection is unavailable.'
        );

    }

    return $pdo;
}


// ========================================
// Start Secure Admin Session
// ========================================

function admin_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {

        return;

    }

    $secure = !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');

    ini_set('session.use_only_cookies', '1');

    ini_set('session.use_trans_sid', '0');

    session_name('CHORDLINE_ADMIN');

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/',

        'secure' => $secure,

        'httponly' => true,

        'samesite' => 'Lax'

    ]);

    session_start();
}


// ========================================
// Prevent Admin Page Caching
// ========================================

function admin_no_cache(): void
{
    header(
        'Cache-Control: no-store, no-cache, must-revalidate'
    );

    header('Pragma: no-cache');

    header('Expires: 0');
}


// ========================================
// Admin URL Helper
// ========================================

function admin_url(string $path = ''): string
{
    return site_url(
        'admin/' . ltrim($path, '/')
    );
}


// ========================================
// Admin Redirect
// ========================================

function admin_redirect(string $path): void
{
    header(
        'Location: ' . admin_url($path)
    );

    exit;
}


// ========================================
// CSRF Token
// ========================================

function admin_csrf_token(): string
{
    admin_session_start();

    if (empty($_SESSION['admin_csrf_token'])) {

        $_SESSION['admin_csrf_token'] = bin2hex(
            random_bytes(32)
        );

    }

    return $_SESSION['admin_csrf_token'];
}


// ========================================
// Verify CSRF Token
// ========================================

function admin_verify_csrf($token): bool
{
    admin_session_start();

    return is_string($token)

        && !empty($_SESSION['admin_csrf_token'])

        && hash_equals(
            $_SESSION['admin_csrf_token'],
            $token
        );
}


// ========================================
// Generate Login Attempt Key
// ========================================

function admin_attempt_key(string $username): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    return hash(
        'sha256',
        strtolower(trim($username)) . '|' . $ip
    );
}


// ========================================
// Check Login Lockout
// ========================================

function admin_is_locked(string $username): bool
{
    $pdo = admin_db();

    $stmt = $pdo->prepare(

        "SELECT attempt_key

         FROM admin_login_attempts

         WHERE attempt_key = ?

         AND locked_until > NOW()

         LIMIT 1"

    );

    $stmt->execute([

        admin_attempt_key($username)

    ]);

    return (bool) $stmt->fetchColumn();
}


// ========================================
// Record Failed Login Attempt
// ========================================

function admin_record_failed_login(
    string $username
): void
{
    $pdo = admin_db();

    $key = admin_attempt_key($username);

    $pdo->beginTransaction();

    try {

        $stmt = $pdo->prepare(

            "INSERT INTO admin_login_attempts

                (attempt_key, attempts, last_attempt)

             VALUES (?, 0, NOW())

             ON DUPLICATE KEY UPDATE

                attempt_key = attempt_key"

        );

        $stmt->execute([$key]);

        $stmt = $pdo->prepare(

            "SELECT attempts,

                    (last_attempt < DATE_SUB(
                        NOW(), INTERVAL 15 MINUTE
                    )) AS window_expired,

                    (locked_until IS NOT NULL
                     AND locked_until <= NOW())
                     AS lock_expired,

                    (locked_until > NOW())
                     AS currently_locked

             FROM admin_login_attempts

             WHERE attempt_key = ?

             FOR UPDATE"

        );

        $stmt->execute([$key]);

        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!empty($record['currently_locked'])) {

            $pdo->commit();

            return;

        }

        $attempts = (int) $record['attempts'];

        if (
            !empty($record['window_expired'])
            || !empty($record['lock_expired'])
        ) {

            $attempts = 0;

        }

        $attempts++;

        $lockMinutes = (int) ADMIN_LOCKOUT_MINUTES;

        if ($attempts >= ADMIN_MAX_LOGIN_ATTEMPTS) {

            $sql = "UPDATE admin_login_attempts

                    SET attempts = ?,

                        last_attempt = NOW(),

                        locked_until = DATE_ADD(
                            NOW(),
                            INTERVAL {$lockMinutes} MINUTE
                        )

                    WHERE attempt_key = ?";

        } else {

            $sql = "UPDATE admin_login_attempts

                    SET attempts = ?,

                        last_attempt = NOW(),

                        locked_until = NULL

                    WHERE attempt_key = ?";

        }

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$attempts, $key]);

        $pdo->commit();

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {

            $pdo->rollBack();

        }

        throw $e;

    }
}


// ========================================
// Clear Login Attempts
// ========================================

function admin_clear_login_attempts(
    string $username
): void
{
    $stmt = admin_db()->prepare(

        "DELETE FROM admin_login_attempts

         WHERE attempt_key = ?"

    );

    $stmt->execute([

        admin_attempt_key($username)

    ]);
}


// ========================================
// Administrator Login
// ========================================

function admin_login(
    string $username,
    string $password
): array
{
    admin_session_start();

    $username = trim($username);

    if (
        $username === ''
        || $password === ''
        || strlen($username) > 100
        || strlen($password) > 1024
    ) {

        return [

            'success' => false,

            'message' => 'Please enter valid login credentials.'

        ];

    }

    if (admin_is_locked($username)) {

        return [

            'success' => false,

            'message' =>
                'Too many login attempts. Please try again later.'

        ];

    }

    $pdo = admin_db();

    $stmt = $pdo->prepare(

        "SELECT id, username, password,
                full_name, email, status

         FROM admins

         WHERE username = ?

         LIMIT 1"

    );

    $stmt->execute([$username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);


    // Dummy hash reduces username timing differences.

    $dummyHash =
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

    $hash = $admin['password'] ?? $dummyHash;

    $passwordValid = password_verify(
        $password,
        $hash
    );


    // Validate Credentials

    if (
        !$admin
        || !$passwordValid
        || (int) $admin['status'] !== 1
    ) {

        admin_record_failed_login($username);

        return [

            'success' => false,

            'message' => admin_is_locked($username)

                ? 'Too many login attempts. Try again in 15 minutes.'

                : 'Invalid username or password.'

        ];

    }


    // Upgrade Password Hash When Required

    if (password_needs_rehash(
        $admin['password'],
        PASSWORD_DEFAULT
    )) {

        $newHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $pdo->prepare(

            "UPDATE admins

             SET password = ?

             WHERE id = ?"

        );

        $stmt->execute([

            $newHash,

            $admin['id']

        ]);

    }


    // Update Last Login

    $stmt = $pdo->prepare(

        "UPDATE admins

         SET last_login = NOW()

         WHERE id = ?"

    );

    $stmt->execute([$admin['id']]);


    // Reset Failed Attempts

    admin_clear_login_attempts($username);


    // Create Authenticated Session

    session_regenerate_id(true);

    $_SESSION = [];

    $_SESSION['admin_id'] = (int) $admin['id'];

    $_SESSION['admin_username'] = $admin['username'];

    $_SESSION['admin_name'] = $admin['full_name'];

    $_SESSION['admin_email'] = $admin['email'];

    $_SESSION['admin_login_time'] = time();

    $_SESSION['admin_last_activity'] = time();

    $_SESSION['admin_csrf_token'] = bin2hex(
        random_bytes(32)
    );

    return [

        'success' => true,

        'message' => 'Login successful.'

    ];
}


// ========================================
// Check Admin Authentication
// ========================================

function admin_is_logged_in(): bool
{
    admin_session_start();

    if (empty($_SESSION['admin_id'])) {

        return false;

    }

    $lastActivity = (int) (
        $_SESSION['admin_last_activity'] ?? 0
    );

    $loginTime = (int) (
        $_SESSION['admin_login_time'] ?? 0
    );

    if (

        time() - $lastActivity > ADMIN_SESSION_TIMEOUT

        || time() - $loginTime > ADMIN_MAX_SESSION_TIME

    ) {

        admin_logout();

        return false;

    }


    // Confirm Account Still Exists and Is Active

    $stmt = admin_db()->prepare(

        "SELECT id

         FROM admins

         WHERE id = ?

         AND status = 1

         LIMIT 1"

    );

    $stmt->execute([

        $_SESSION['admin_id']

    ]);

    if (!$stmt->fetchColumn()) {

        admin_logout();

        return false;

    }

    $_SESSION['admin_last_activity'] = time();

    return true;
}


// ========================================
// Protect Admin Pages
// ========================================

function require_admin(): void
{
    admin_no_cache();

    if (!admin_is_logged_in()) {

        admin_redirect('index.php?expired=1');

    }
}


// ========================================
// Get Logged-in Administrator
// ========================================

function current_admin(): array
{
    admin_session_start();

    return [

        'id' => $_SESSION['admin_id'] ?? null,

        'username' => $_SESSION['admin_username'] ?? '',

        'name' => $_SESSION['admin_name'] ?? '',

        'email' => $_SESSION['admin_email'] ?? ''

    ];
}


// ========================================
// Secure Logout
// ========================================

function admin_logout(): void
{
    admin_session_start();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(

            session_name(),

            '',

            [

                'expires' => time() - 42000,

                'path' => $params['path'],

                'domain' => $params['domain'],

                'secure' => $params['secure'],

                'httponly' => $params['httponly'],

                'samesite' => 'Lax'

            ]

        );

    }

    session_destroy();
}