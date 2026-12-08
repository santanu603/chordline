<?php

require_once __DIR__ . '/includes/auth.php';

require_admin();

$admin = current_admin();

$page_title = 'Change Password';

$active_page = 'change-password.php';

$error = '';


// ========================================
// PROCESS PASSWORD CHANGE
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $currentPassword = is_string(
        $_POST['current_password'] ?? null
    ) ? $_POST['current_password'] : '';

    $newPassword = is_string(
        $_POST['new_password'] ?? null
    ) ? $_POST['new_password'] : '';

    $confirmPassword = is_string(
        $_POST['confirm_password'] ?? null
    ) ? $_POST['confirm_password'] : '';


    if (!admin_verify_csrf($_POST['csrf_token'] ?? '')) {

        $error = 'Invalid security token. Please try again.';

    } elseif (

        $currentPassword === '' ||

        $newPassword === '' ||

        $confirmPassword === ''

    ) {

        $error = 'Please complete all password fields.';

    } elseif (strlen($currentPassword) > 1024) {

        $error = 'Invalid current password.';

    } elseif (

        strlen($newPassword) < 12 ||

        strlen($newPassword) > 72 ||

        str_contains($newPassword, "\0")

    ) {

        $error = 'New password must contain 12-72 bytes.';

    } elseif ($newPassword !== $confirmPassword) {

        $error = 'New passwords do not match.';

    } elseif ($currentPassword === $newPassword) {

        $error = 'Please choose a different password.';

    } elseif (admin_is_locked($admin['username'])) {

        $error = 'Too many attempts. Please try again later.';

    } else {

        try {

            $pdo = admin_db();

            $stmt = $pdo->prepare(

                "SELECT password

                 FROM admins

                 WHERE id = ?

                 AND status = 1

                 LIMIT 1"

            );

            $stmt->execute([$admin['id']]);

            $storedHash = $stmt->fetchColumn();


            if (

                !$storedHash ||

                !password_verify(
                    $currentPassword,
                    $storedHash
                )

            ) {

                admin_record_failed_login(
                    $admin['username']
                );

                $error = 'Current password is incorrect.';

            } else {

                $newHash = password_hash(

                    $newPassword,

                    PASSWORD_DEFAULT

                );

                $stmt = $pdo->prepare(

                    "UPDATE admins

                     SET password = ?

                     WHERE id = ?

                     AND status = 1

                     AND password = ?"

                );

                $stmt->execute([

                    $newHash,

                    $admin['id'],

                    $storedHash

                ]);

                if ($stmt->rowCount() !== 1) {

                    throw new RuntimeException(
                        'Password update conflict.'
                    );

                }

                admin_clear_login_attempts(
                    $admin['username']
                );

                admin_logout();

                admin_redirect(
                    'index.php?password_changed=1'
                );

            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = 'Unable to update password. Please try again.';

        }

    }

}

require __DIR__ . '/includes/header.php';

?>


<section class="section-heading">

    <div>

        <h2>Account Security</h2>

        <p>

            Update your administrator account password.

        </p>

    </div>

</section>


<div class="admin-panel" style="max-width: 650px;">

    <form method="POST"
          action="<?= escape(admin_url('change-password.php')); ?>"
          class="admin-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(admin_csrf_token()); ?>">


        <?php if ($error !== ''): ?>

            <div class="admin-alert admin-alert-error"
                 role="alert">

                <?= escape($error); ?>

            </div>

        <?php endif; ?>


        <div class="admin-form-group">

            <label for="current_password">

                Current Password

            </label>

            <input type="password"
                   id="current_password"
                   name="current_password"
                   class="admin-input"
                   autocomplete="current-password"
                   maxlength="1024"
                   required>

        </div>


        <div class="admin-form-group">

            <label for="new_password">

                New Password

            </label>

            <input type="password"
                   id="new_password"
                   name="new_password"
                   class="admin-input"
                   autocomplete="new-password"
                   minlength="12"
                   maxlength="72"
                   required>

        </div>


        <div class="admin-form-group">

            <label for="confirm_password">

                Confirm New Password

            </label>

            <input type="password"
                   id="confirm_password"
                   name="confirm_password"
                   class="admin-input"
                   autocomplete="new-password"
                   minlength="12"
                   maxlength="72"
                   required>

        </div>


        <p style="color: #aaaaaa; font-size: 11px; margin-bottom: 20px;">

            Choose a strong password containing 12-72 bytes.

            You will be logged out after changing your password.

        </p>


        <button type="submit"
                class="admin-btn admin-btn-primary">

            <i class="fa-solid fa-shield-halved"></i>

            Update Password

        </button>


        <a href="<?= escape(admin_url('dashboard.php')); ?>"
           class="admin-btn admin-btn-outline">

            Cancel

        </a>

    </form>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>