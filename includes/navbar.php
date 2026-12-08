<?php

// Detect Current Page

$current_page = basename(
    $_SERVER['SCRIPT_NAME'] ?? 'index.php'
);

// Navigation Menu

$navigation = [

    'index.php'    => 'Home',

    'about.php'    => 'About Us',

    'audio.php'    => 'Audio',

    'video.php'    => 'Video',

    'gallery.php'  => 'Gallery',

    'concerts.php' => 'Upcoming Concerts',

    'contact.php'  => 'Contact Us'

];

?>

<header class="site-header" id="site-header">

    <div class="container navbar-container">

        <!-- Band Logo -->

        <a href="<?= escape(site_url()); ?>"
           class="brand-logo"
           aria-label="ChordLine Home">

            <?php if (is_file(ROOT_PATH . 'assets/images/logo.png')): ?>

                <img src="<?= escape(asset_url('images/logo.png')); ?>"
                     alt="ChordLine Band Logo">

            <?php else: ?>

                <span class="brand-text">

                    Chord<span>Line</span>

                </span>

            <?php endif; ?>

        </a>

        <!-- Mobile Menu Button -->

        <button type="button"
                class="menu-toggle"
                id="menu-toggle"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="main-navigation">

            <span></span>

            <span></span>

            <span></span>

        </button>

        <!-- Main Navigation -->

        <nav class="main-navigation"
             id="main-navigation"
             aria-label="Main navigation">

            <ul class="nav-menu">

                <?php foreach ($navigation as $file => $label): ?>

                    <li>

                        <a href="<?= escape(site_url($file)); ?>"
                           class="nav-link <?= $current_page === $file ? 'active' : ''; ?>"
                           <?= $current_page === $file ? 'aria-current="page"' : ''; ?>>

                            <?= escape($label); ?>

                        </a>

                    </li>

                <?php endforeach; ?>

            </ul>

        </nav>

    </div>

</header>