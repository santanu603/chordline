<?php

require_once __DIR__ . '/functions.php';

// Default Page Information

$page_title = $page_title ?? 'Home';

$page_description = $page_description
    ?? SITE_DESCRIPTION;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="<?= escape($page_description); ?>">

    <meta name="theme-color"
          content="#080808">

    <title>
        <?= escape($page_title); ?> | <?= escape(SITE_NAME); ?>
    </title>

    <!-- Favicon -->

    <?php if (is_file(ROOT_PATH . 'assets/images/fav.png')): ?>

        <link rel="icon"
              type="image/png"
              href="<?= escape(asset_url('images/fav.png')); ?>">

    <?php endif; ?>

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

    <!-- Main Stylesheet -->

    <link rel="stylesheet"
          href="<?= escape(asset_url('css/style.css')); ?>">

    <!-- Responsive Stylesheet -->

    <link rel="stylesheet"
          href="<?= escape(asset_url('css/responsive.css')); ?>">

    <!-- PAGE SPECIFIC STYLESHEETS -->

<?php foreach (($page_css ?? []) as $stylesheet): ?>

    <link rel="stylesheet"
          href="<?= escape(asset_url('css/' . $stylesheet)); ?>">

<?php endforeach; ?>

    <!-- Page Specific Stylesheets -->

<?php foreach (($page_css ?? []) as $css_file): ?>

    <link rel="stylesheet"
          href="<?= escape(asset_url('css/' . $css_file)); ?>">

<?php endforeach; ?>

<?php foreach (array_unique($page_css ?? []) as $css_file): ?>

    <link rel="stylesheet"
          href="<?= escape(
              asset_url('css/' . $css_file)
          ); ?>">

<?php endforeach; ?>

</head>

<body>

    <!-- ===============================
         Top Bar
    ================================ -->

    <div class="top-bar">

        <div class="container top-bar-inner">

            <div class="top-bar-left">

                <i class="fa-solid fa-music"></i>

                <span>Official Band Website</span>

            </div>

            <div class="top-bar-right">

                <div class="top-location">

                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        <?= escape(BAND_LOCATION); ?>
                    </span>

                </div>

                <div class="top-socials">

                    <?php if (FACEBOOK_URL !== ''): ?>

                        <a href="<?= escape(FACEBOOK_URL); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook">

                            <i class="fa-brands fa-facebook-f"></i>

                        </a>

                    <?php endif; ?>

                    <?php if (INSTAGRAM_URL !== ''): ?>

                        <a href="<?= escape(INSTAGRAM_URL); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram">

                            <i class="fa-brands fa-instagram"></i>

                        </a>

                    <?php endif; ?>

                    <?php if (YOUTUBE_URL !== ''): ?>

                        <a href="<?= escape(YOUTUBE_URL); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="YouTube">

                            <i class="fa-brands fa-youtube"></i>

                        </a>

                    <?php endif; ?>

                    <?php if (SPOTIFY_URL !== ''): ?>

                        <a href="<?= escape(SPOTIFY_URL); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Spotify">

                            <i class="fa-brands fa-spotify"></i>

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- Navigation Bar -->

    <?php require __DIR__ . '/navbar.php'; ?>

    <!-- Main Page Content -->

    <main class="main-content" id="main-content">