<?php

require_once __DIR__ . '/includes/auth.php';

admin_session_start();

admin_no_cache();


// ========================================
// Redirect Already Logged-in Administrator
// ========================================

if (admin_is_logged_in()) {

    admin_redirect('dashboard.php');

}

admin_session_start();


// ========================================
// Initialize Variables
// ========================================

$error = '';

$success = '';

$username = '';


// ========================================
// Login Messages
// ========================================

if (isset($_GET['logout'])) {

    $success = 'You have been logged out successfully.';

}

if (isset($_GET['password_changed'])) {

    $success = 'Password updated successfully. Please sign in with your new password.';

}

if (isset($_GET['expired'])) {

    $error = 'Please sign in to access the admin portal.';

}


// ========================================
// Process Login Form
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = is_string($_POST['username'] ?? null)

        ? trim($_POST['username'])

        : '';

    $password = is_string($_POST['password'] ?? null)

        ? $_POST['password']

        : '';

    $csrfToken = $_POST['csrf_token'] ?? '';

    $success = '';

    if (!admin_verify_csrf($csrfToken)) {

        $error = 'Invalid request. Please refresh and try again.';

    } else {

        try {

            $result = admin_login(
                $username,
                $password
            );

            if ($result['success']) {

                admin_redirect('dashboard.php');

            }

            $error = $result['message'];

        } catch (Throwable $e) {

            error_log(
                'Admin login error: ' . $e->getMessage()
            );

            $error = 'Unable to sign in. Please try again later.';

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots"
          content="noindex, nofollow">

    <title>Admin Login | ChordLine</title>

    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Login Stylesheet -->

    <link rel="stylesheet"
          href="<?= escape(admin_url('assets/login.css')); ?>">

</head>

<body>

    <main class="login-page">

        <div class="background-glow glow-one"></div>

        <div class="background-glow glow-two"></div>

        <div class="login-wrapper">

            <div class="login-card">

                <!-- Brand Logo -->

                <div class="login-brand">

                    <a href="<?= escape(site_url()); ?>">

                        <?php if (
                            asset_image_exists('logo.png')
                        ): ?>

                            <img
                                src="<?= escape(asset_url('images/logo.png')); ?>"
                                alt="ChordLine Logo"
                                class="login-logo">

                        <?php else: ?>

                            <div class="brand-text">

                                Chord<span>Line</span>

                            </div>

                        <?php endif; ?>

                    </a>

                    <span class="brand-label">

                        Admin Portal

                    </span>

                </div>


                <!-- Login Heading -->

                <div class="login-heading">

                    <h1>Welcome Back</h1>

                    <p>

                        Sign in to manage your band's website.

                    </p>

                </div>


                <!-- Error Message -->

                <?php if ($error !== ''): ?>

                    <div class="alert alert-error"
                         role="alert">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <span>

                            <?= escape($error); ?>

                        </span>

                    </div>

                <?php endif; ?>


                <!-- Success Message -->

                <?php if ($success !== ''): ?>

                    <div class="alert alert-success"
                         role="status">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>

                            <?= escape($success); ?>

                        </span>

                    </div>

                <?php endif; ?>


                <!-- Login Form -->

                <form method="POST"
                      action="<?= escape(admin_url('index.php')); ?>"
                      id="login-form">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape(admin_csrf_token()); ?>">


                    <!-- Username -->

                    <div class="form-group">

                        <label for="username">

                            Username

                        </label>

                        <div class="input-wrapper">

                            <i class="fa-regular fa-user input-icon"></i>

                            <input type="text"
                                   id="username"
                                   name="username"
                                   placeholder="Enter your username"
                                   value="<?= escape($username); ?>"
                                   autocomplete="username"
                                   maxlength="100"
                                   required>

                        </div>

                    </div>


                    <!-- Password -->

                    <div class="form-group">

                        <label for="password">

                            Password

                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock input-icon"></i>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   maxlength="1024"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    id="password-toggle"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                <i class="fa-regular fa-eye"></i>

                            </button>

                        </div>

                    </div>


                    <!-- Login Button -->

                    <button type="submit"
                            class="login-button"
                            id="login-button">

                        <i class="fa-solid fa-right-to-bracket"></i>

                        <span>Sign In</span>

                    </button>

                </form>


                <!-- Back to Website -->

                <div class="back-to-website">

                    <a href="<?= escape(site_url()); ?>">

                        <i class="fa-solid fa-arrow-left"></i>

                        Back to Official Website

                    </a>

                </div>

            </div>


            <!-- Security Information -->

            <div class="login-security">

                <i class="fa-solid fa-shield-halved"></i>

                <span>

                    Restricted Access &bull; Authorized Administrators Only

                </span>

            </div>


            <!-- Copyright -->

            <div class="login-copyright">

                &copy; <?= date('Y'); ?> ChordLine.

                All Rights Reserved.

            </div>

        </div>

    </main>

    <script src="<?= escape(admin_url('assets/login.js')); ?>"></script>

</body>

</html>