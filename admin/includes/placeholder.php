<?php

require_once __DIR__ . '/auth.php';

require_admin();

$module_icon = $module_icon ?? 'fa-screwdriver-wrench';

$module_description = $module_description ??

    'This management module will be available soon.';

$module_phase = $module_phase ?? 'Upcoming Phase';

require __DIR__ . '/header.php';

?>

<section class="dashboard-welcome">

    <div class="welcome-content">

        <span class="welcome-label">

            ChordLine Content Management

        </span>

        <h2><?= escape($page_title); ?></h2>

        <p><?= escape($module_description); ?></p>

    </div>

    <div class="welcome-art" aria-hidden="true">

        <i class="fa-solid <?= escape($module_icon); ?>"></i>

    </div>

</section>


<section class="dashboard-section">

    <div class="admin-panel">

        <div class="empty-state">

            <div class="empty-state-icon">

                <i class="fa-solid <?= escape($module_icon); ?>"></i>

            </div>

            <h3>Module Under Development</h3>

            <p>

                This module will be implemented during

                <?= escape($module_phase); ?>.

            </p>

            <a href="<?= escape(admin_url('dashboard.php')); ?>"
               class="admin-btn admin-btn-primary">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Dashboard

            </a>

        </div>

    </div>

</section>

<?php require __DIR__ . '/footer.php'; ?>