<?php

$menu_items = [

    [
        'title' => 'Dashboard',
        'page'  => 'dashboard.php',
        'icon'  => 'fa-gauge-high'
    ],

    [
        'title' => 'Audio Tracks',
        'page'  => 'audio.php',
        'icon'  => 'fa-music'
    ],

    [
        'title' => 'Videos',
        'page'  => 'video.php',
        'icon'  => 'fa-video'
    ],

    [
        'title' => 'Gallery',
        'page'  => 'gallery.php',
        'icon'  => 'fa-images'
    ],

    [
        'title' => 'Upcoming Concerts',
        'page'  => 'concerts.php',
        'icon'  => 'fa-calendar-days'
    ],

    [
        'title' => 'Band Members',
        'page'  => 'members.php',
        'icon'  => 'fa-users'
    ],

    [
        'title' => 'Contact Enquiries',
        'page'  => 'enquiries.php',
        'icon'  => 'fa-envelope'
    ]

];

?>

<aside class="admin-sidebar" id="admin-sidebar">

    <!-- Sidebar Brand -->

    <div class="sidebar-brand">

        <a href="<?= escape(admin_url('dashboard.php')); ?>">

            <?php if (
                is_file(ROOT_PATH . 'assets/images/logo.png')
            ): ?>

                <img src="<?= escape(asset_url('images/logo.png')); ?>"
                     alt="ChordLine"
                     class="sidebar-logo">

            <?php else: ?>

                <div class="sidebar-brand-text">

                    Chord<span>Line</span>

                </div>

            <?php endif; ?>

        </a>

        <span class="sidebar-brand-label">

            Admin Portal

        </span>

        <button type="button"
                class="sidebar-close"
                id="sidebar-close"
                aria-label="Close navigation">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>


    <!-- Sidebar Navigation -->

    <nav class="sidebar-navigation"
         aria-label="Admin navigation">

        <div class="sidebar-section-title">

            Main Menu

        </div>

        <?php foreach ($menu_items as $item): ?>

            <a href="<?= escape(admin_url($item['page'])); ?>"

               class="sidebar-link <?= $active_page === $item['page'] ? 'active' : ''; ?>"

               <?= $active_page === $item['page'] ? 'aria-current="page"' : ''; ?>>

                <i class="fa-solid <?= escape($item['icon']); ?>"></i>

                <span><?= escape($item['title']); ?></span>

            </a>

        <?php endforeach; ?>


        <div class="sidebar-section-title settings-title">

            Account &amp; Settings

        </div>


        <!-- Change Password -->

        <a href="<?= escape(admin_url('change-password.php')); ?>"

           class="sidebar-link <?= $active_page === 'change-password.php' ? 'active' : ''; ?>">

            <i class="fa-solid fa-lock"></i>

            <span>Change Password</span>

        </a>


        <!-- View Website -->

        <a href="<?= escape(site_url()); ?>"
           class="sidebar-link"
           target="_blank"
           rel="noopener noreferrer">

            <i class="fa-solid fa-globe"></i>

            <span>View Website</span>

            <i class="fa-solid fa-arrow-up-right-from-square external-icon"></i>

        </a>

    </nav>


    <!-- Sidebar Bottom -->

    <div class="sidebar-bottom">

        <div class="sidebar-user">

            <div class="sidebar-user-avatar">

                <i class="fa-solid fa-user"></i>

            </div>

            <div class="sidebar-user-details">

                <strong>
                    <?= escape($admin['name']); ?>
                </strong>

                <span>

                    <span class="online-dot"></span>

                    Logged in

                </span>

            </div>

        </div>


        <!-- Secure Logout -->

        <form method="POST"
              action="<?= escape(admin_url('logout.php')); ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(admin_csrf_token()); ?>">

            <button type="submit" class="sidebar-logout">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>