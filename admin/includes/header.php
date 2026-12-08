<?php

require_once __DIR__ . '/auth.php';

require_admin();

$admin = current_admin();

$page_title = $page_title ?? 'Dashboard';

$active_page = $active_page ?? basename(
    $_SERVER['SCRIPT_NAME']
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots"
          content="noindex, nofollow">

    <title>
        <?= escape($page_title); ?> | ChordLine Admin
    </title>

    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Admin CSS -->

    <link rel="stylesheet"
          href="<?= escape(admin_url('assets/admin.css')); ?>">

    <!-- Favicon -->

    <?php if (is_file(ROOT_PATH . 'assets/images/fav.png')): ?>

        <link rel="icon"
              type="image/png"
              href="<?= escape(asset_url('images/fav.png')); ?>">

    <?php endif; ?>

</head>

<body>

<div class="admin-layout">

    <!-- Sidebar -->

    <?php require __DIR__ . '/sidebar.php'; ?>


    <!-- Mobile Overlay -->

    <div class="sidebar-overlay"
         id="sidebar-overlay"></div>


    <!-- Main Content -->

    <div class="admin-main">

        <!-- Top Navigation -->

        <header class="admin-topbar">

            <div class="topbar-left">

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebar-toggle"
                        aria-label="Toggle navigation"
                        aria-controls="admin-sidebar"
                        aria-expanded="false">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <div class="topbar-title">

                    <h1><?= escape($page_title); ?></h1>

                    <span>ChordLine Administration</span>

                </div>

            </div>


            <div class="topbar-right">

                <div class="topbar-date">

                    <i class="fa-regular fa-calendar"></i>

                    <span><?= date('d M Y'); ?></span>

                </div>


                <a href="<?= escape(site_url()); ?>"
                   class="topbar-website"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="View Official Website">

                    <i class="fa-solid fa-globe"></i>

                </a>


                <div class="topbar-profile">

                    <div class="profile-avatar">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <div class="profile-info">

                        <strong>
                            <?= escape($admin['name']); ?>
                        </strong>

                        <span>Administrator</span>

                    </div>

                </div>

            </div>

        </header>


        <!-- Page Content Starts -->

        <main class="admin-content">