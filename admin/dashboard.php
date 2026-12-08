<?php

require_once __DIR__ . '/includes/auth.php';

require_admin();

require_once __DIR__ . '/includes/dashboard-data.php';

$admin = current_admin();

$page_title = 'Dashboard';

$active_page = 'dashboard.php';


// ========================================
// DASHBOARD STATISTICS
// ========================================

$stats = [

    [
        'title' => 'Audio Tracks',
        'count' => dashboard_count('audio_tracks'),
        'icon'  => 'fa-music',
        'page'  => 'audio.php'
    ],

    [
        'title' => 'Videos',
        'count' => dashboard_count('videos'),
        'icon'  => 'fa-video',
        'page'  => 'video.php'
    ],

    [
        'title' => 'Gallery Photos',
        'count' => dashboard_count('gallery'),
        'icon'  => 'fa-images',
        'page'  => 'gallery.php'
    ],

    [
        'title' => 'Total Concerts',
        'count' => dashboard_count('concerts'),
        'icon'  => 'fa-calendar-days',
        'page'  => 'concerts.php'
    ],

    [
        'title' => 'Band Members',
        'count' => dashboard_count('band_members'),
        'icon'  => 'fa-users',
        'page'  => 'members.php'
    ],

    [
        'title' => 'Contact Enquiries',
        'count' => dashboard_count('enquiries'),
        'icon'  => 'fa-envelope',
        'page'  => 'enquiries.php'
    ]

];


// ========================================
// QUICK ACTIONS
// ========================================

$quick_actions = [

    [
        'title' => 'Upload Audio',
        'description' => 'Manage songs and releases',
        'icon' => 'fa-music',
        'page' => 'audio.php'
    ],

    [
        'title' => 'Add Video',
        'description' => 'Manage music and live videos',
        'icon' => 'fa-video',
        'page' => 'video.php'
    ],

    [
        'title' => 'Upload Photos',
        'description' => 'Manage band photographs',
        'icon' => 'fa-images',
        'page' => 'gallery.php'
    ],

    [
        'title' => 'Add Concert',
        'description' => 'Manage upcoming live shows',
        'icon' => 'fa-calendar-plus',
        'page' => 'concerts.php'
    ]

];

$upcoming_concerts = dashboard_upcoming_concerts();

$recent_content = dashboard_recent_content();

require __DIR__ . '/includes/header.php';

?>


<!-- =====================================
     WELCOME BANNER
====================================== -->

<section class="dashboard-welcome">

    <div class="welcome-content">

        <span class="welcome-label">

            <span class="online-dot"></span>

            ChordLine Management Portal

        </span>

        <h2>

            Welcome Back,

            <span><?= escape($admin['name']); ?>!</span>

        </h2>

        <p>

            Your music. Your stage. Your website.

            Manage everything from one place.

        </p>

        <a href="<?= escape(site_url()); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="admin-btn admin-btn-primary">

            <i class="fa-solid fa-globe"></i>

            View Official Website

            <i class="fa-solid fa-arrow-up-right-from-square"></i>

        </a>

    </div>

    <div class="welcome-art" aria-hidden="true">

        <i class="fa-solid fa-guitar"></i>

    </div>

</section>


<!-- =====================================
     STATISTICS SECTION
====================================== -->

<section class="dashboard-section">

    <div class="section-heading">

        <div>

            <h2>Website Overview</h2>

            <p>Current content statistics from your website.</p>

        </div>

        <span class="live-status">

            <span class="online-dot"></span>

            Database Snapshot

        </span>

    </div>


    <div class="stats-grid">

        <?php foreach ($stats as $stat): ?>

            <a href="<?= escape(admin_url($stat['page'])); ?>"
               class="stat-card">

                <div class="stat-card-top">

                    <div class="stat-icon">

                        <i class="fa-solid <?= escape($stat['icon']); ?>"></i>

                    </div>

                    <i class="fa-solid fa-arrow-up-right-from-square stat-arrow"></i>

                </div>

                <div class="stat-number">

                    <?= $stat['count'] === null
                        ? '—'
                        : number_format($stat['count']); ?>

                </div>

                <div class="stat-title">

                    <?= escape($stat['title']); ?>

                </div>

                <div class="stat-card-footer">

                    Manage Content

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </a>

        <?php endforeach; ?>

    </div>

</section>


<!-- =====================================
     UPCOMING CONCERTS
====================================== -->

<section class="upcoming-summary">

    <div class="upcoming-icon">

        <i class="fa-solid fa-calendar-check"></i>

    </div>

    <div class="upcoming-info">

        <h3>Upcoming Concerts</h3>

        <p>

            <strong>

                <?= $upcoming_concerts === null
                    ? '—'
                    : number_format($upcoming_concerts); ?>

            </strong>

            concerts scheduled from today onward.

        </p>

    </div>

    <a href="<?= escape(admin_url('concerts.php')); ?>"
       class="admin-btn admin-btn-outline">

        Manage Concerts

        <i class="fa-solid fa-arrow-right"></i>

    </a>

</section>


<!-- =====================================
     QUICK ACTIONS
====================================== -->

<section class="dashboard-section">

    <div class="section-heading">

        <div>

            <h2>Quick Actions</h2>

            <p>Access frequently used management tools.</p>

        </div>

    </div>

    <div class="quick-actions-grid">

        <?php foreach ($quick_actions as $action): ?>

            <a href="<?= escape(admin_url($action['page'])); ?>"
               class="quick-action-card">

                <div class="quick-action-icon">

                    <i class="fa-solid <?= escape($action['icon']); ?>"></i>

                </div>

                <div class="quick-action-info">

                    <h3><?= escape($action['title']); ?></h3>

                    <p><?= escape($action['description']); ?></p>

                </div>

                <i class="fa-solid fa-chevron-right quick-action-arrow"></i>

            </a>

        <?php endforeach; ?>

    </div>

</section>


<!-- =====================================
     RECENT CONTENT
====================================== -->

<section class="dashboard-section">

    <div class="section-heading">

        <div>

            <h2>Recent Content</h2>

            <p>Latest additions to the ChordLine website.</p>

        </div>

    </div>


    <div class="admin-panel">

        <?php if (empty($recent_content)): ?>

            <div class="empty-state">

                <div class="empty-state-icon">

                    <i class="fa-solid fa-inbox"></i>

                </div>

                <h3>No Recent Content Available</h3>

                <p>

                    Recently uploaded music, videos,

                    photographs and concerts will appear here

                    when available.

                </p>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Content Title</th>

                            <th>Category</th>

                            <th>Date Added</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($recent_content as $item): ?>

                            <tr>

                                <td>

                                    <div class="table-content-title">

                                        <span class="table-icon">

                                            <i class="fa-solid <?= escape($item['icon']); ?>"></i>

                                        </span>

                                        <?= escape($item['title']); ?>

                                    </div>

                                </td>

                                <td>

                                    <span class="content-type">

                                        <?= escape($item['type']); ?>

                                    </span>

                                </td>

                                <td>

                                    <?= escape(
                                        format_date($item['created_at'])
                                    ); ?>

                                </td>

                                <td>

                                    <a href="<?= escape(admin_url($item['page'])); ?>"
                                       class="table-action">

                                        View

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</section>


<?php require __DIR__ . '/includes/footer.php'; ?>