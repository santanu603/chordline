<?php

require_once __DIR__ . '/includes/functions.php';

require_once __DIR__ . '/includes/db-functions.php';

// ========================================
// Page Configuration
// ========================================

$page_title = 'Home';

$page_description = 'Welcome to the official website of ChordLine. Explore our music, videos, gallery and upcoming live concerts.';

$page_css = ['home.css'];

$page_js = ['home.js'];

// ========================================
// Hero Slider Configuration
// ========================================

$hero_slides = [

    [
        'image' => 'hero-1.jpg',
        'label' => 'Official Band Website',
        'title' => 'ChordLine',
        'subtitle' => 'Feel the Music. Live the Moment.'
    ],

    [
        'image' => 'hero-2.jpg',
        'label' => 'Experience The Energy',
        'title' => 'Live The Music',
        'subtitle' => 'Every Stage. Every Beat. Every Moment.'
    ],

    [
        'image' => 'hero-3.jpg',
        'label' => 'Beyond The Stage',
        'title' => 'Our Musical Journey',
        'subtitle' => 'Driven by Passion. Connected by Music.'
    ]

];

// ========================================
// Fetch Latest Audio Tracks
// ========================================

$latest_tracks = db_fetch_all(

    "SELECT *
     FROM audio_tracks
     WHERE status = 1
     ORDER BY
        COALESCE(release_date, DATE(created_at)) DESC,
        id DESC
     LIMIT 3"

);

// ========================================
// Fetch Featured Videos
// ========================================

$featured_videos = db_fetch_all(

    "SELECT *
     FROM videos
     WHERE status = 1
     ORDER BY
        is_featured DESC,
        sort_order ASC,
        id DESC
     LIMIT 3"

);

// ========================================
// Fetch Upcoming Concerts
// ========================================

$upcoming_concerts = db_fetch_all(

     "SELECT *

     FROM concerts

     WHERE status = 1

     AND is_featured = 1

     AND event_status = 'scheduled'

     AND event_date >= ?

     ORDER BY event_date ASC,

              event_time IS NULL ASC,

              event_time ASC

     LIMIT 3",

    [date('Y-m-d')]

);

// ========================================
// Fetch Gallery Photographs
// ========================================

$gallery_photos = db_fetch_all(

     "SELECT *
     FROM gallery
     WHERE status = 1
     AND is_featured = 1
     ORDER BY sort_order ASC, id DESC
     LIMIT 6"

);

require __DIR__ . '/includes/header.php';

?>


<!-- =====================================
     1. HERO SLIDER
====================================== -->

<section class="hero-slider"
         id="hero-slider"
         aria-label="ChordLine highlights">

    <?php foreach ($hero_slides as $index => $slide): ?>

        <div class="hero-slide <?= $index === 0 ? 'active' : ''; ?>"
             aria-hidden="<?= $index === 0 ? 'false' : 'true'; ?>"
             <?= $index !== 0 ? 'inert' : ''; ?>>

            <div class="hero-background">

                <?php if (asset_image_exists($slide['image'])): ?>

                    <img src="<?= escape(asset_url(
                        'images/' . $slide['image']
                    )); ?>"
                         alt=""
                         loading="<?= $index === 0 ? 'eager' : 'lazy'; ?>">

                <?php endif; ?>

            </div>

            <div class="hero-overlay"></div>

            <div class="container hero-content">

                <span class="hero-label">

                    <?= escape($slide['label']); ?>

                </span>

                <?php if ($index === 0): ?>

                    <h1 class="hero-title">

                        Chord<span>Line</span>

                    </h1>

                <?php else: ?>

                    <h2 class="hero-title">

                        <?= escape($slide['title']); ?>

                    </h2>

                <?php endif; ?>

                <p class="hero-subtitle">

                    <?= escape($slide['subtitle']); ?>

                </p>

                <div class="hero-buttons">

                    <a href="<?= escape(site_url('audio.php')); ?>"
                       class="btn">

                        <i class="fa-solid fa-headphones"></i>

                        Explore Music

                    </a>

                    <a href="<?= escape(site_url('concerts.php')); ?>"
                       class="btn btn-outline">

                        <i class="fa-solid fa-calendar-days"></i>

                        Upcoming Concerts

                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>


    <!-- Slider Navigation -->

    <button type="button"
            class="hero-arrow hero-prev"
            id="hero-prev"
            aria-label="Previous slide">

        <i class="fa-solid fa-chevron-left"></i>

    </button>

    <button type="button"
            class="hero-arrow hero-next"
            id="hero-next"
            aria-label="Next slide">

        <i class="fa-solid fa-chevron-right"></i>

    </button>


    <!-- Slider Indicators -->

    <div class="hero-controls">

        <div class="hero-dots">

            <?php foreach ($hero_slides as $index => $slide): ?>

                <button type="button"
                        class="hero-dot <?= $index === 0 ? 'active' : ''; ?>"
                        data-slide="<?= $index; ?>"
                        aria-label="Show slide <?= $index + 1; ?>"
                        aria-pressed="<?= $index === 0 ? 'true' : 'false'; ?>">

                </button>

            <?php endforeach; ?>

        </div>

        <button type="button"
                class="hero-pause"
                id="hero-pause"
                aria-label="Pause slideshow">

            <i class="fa-solid fa-pause"></i>

        </button>

    </div>


    <!-- Scroll Down -->

    <a href="#about-band"
       class="hero-scroll"
       aria-label="Scroll to about section">

        <span>Scroll Down</span>

        <i class="fa-solid fa-chevron-down"></i>

    </a>

</section>


<!-- =====================================
     2. ABOUT CHORDLINE
====================================== -->

<section class="section home-about"
         id="about-band">

    <div class="container">

        <div class="about-grid">

            <!-- Band Photograph -->

            <div class="about-image-wrapper">

                <div class="about-image">

                    <?php if (asset_image_exists('hero-1.jpg')): ?>

                        <img src="<?= escape(asset_url('images/hero-1.jpg')); ?>"
                             alt="ChordLine band members"
                             loading="lazy">

                    <?php else: ?>

                        <div class="band-image-placeholder">

                            <i class="fa-solid fa-users"></i>

                            <span>ChordLine</span>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="about-image-badge">

                    <i class="fa-solid fa-music"></i>

                    <span>Music Is Our Identity</span>

                </div>

            </div>


            <!-- About Content -->

            <div class="about-content">

                <span class="section-label">

                    Who We Are

                </span>

                <h2>

                    More Than

                    <span>Just Music</span>

                </h2>

                <div class="red-line"></div>

                <p>

                    ChordLine is a Kolkata-based band
                    brought together by a shared passion
                    for music and live performances.

                </p>

                <p>

                    Our journey is about creativity,
                    expression and connecting with people
                    through music. From the rehearsal room
                    to the live stage, every performance
                    represents our dedication to the art
                    we love.

                </p>

                <p>

                    Explore our music, discover our story
                    and become a part of our musical journey.

                </p>

                <a href="<?= escape(site_url('about.php')); ?>"
                   class="btn">

                    Discover Our Story

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     3. LATEST AUDIO RELEASES
====================================== -->

<section class="section section-dark home-audio">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                Turn Up The Volume

            </span>

            <h2>

                Latest <span class="text-red">Releases</span>

            </h2>

            <p>

                Discover the latest sounds from ChordLine.

            </p>

        </div>


        <?php if (!empty($latest_tracks)): ?>

            <div class="home-track-list">

                <?php foreach ($latest_tracks as $track): ?>

                    <article class="home-track">

                        <!-- Album Cover -->

                        <div class="track-cover">

                            <?php if (
                                uploaded_file_exists(
                                    $track['cover_image']
                                )
                            ): ?>

                                <img src="<?= escape(upload_url(
                                    $track['cover_image']
                                )); ?>"
                                     alt="<?= escape($track['title']); ?> cover"
                                     loading="lazy">

                            <?php else: ?>

                                <div class="media-placeholder">

                                    <i class="fa-solid fa-compact-disc"></i>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- Track Information -->

                        <div class="track-content">

                            <h3>

                                <?= escape($track['title']); ?>

                            </h3>

                            <p class="track-meta">

                                <?= escape($track['artist']); ?>

                                <?php if (!empty($track['album'])): ?>

                                    &bull;

                                    <?= escape($track['album']); ?>

                                <?php endif; ?>

                            </p>

                            <?php if (
                                uploaded_file_exists(
                                    $track['audio_file']
                                )
                            ): ?>

                                <audio controls
                                       preload="none"
                                       class="home-audio-player"
                                       aria-label="<?= escape(
                                           'Play ' . $track['title']
                                       ); ?>">

                                    <source src="<?= escape(upload_url(
                                        $track['audio_file']
                                    )); ?>"
                                            type="audio/mpeg">

                                    Your browser does not support audio playback.

                                </audio>

                            <?php else: ?>

                                <p class="media-unavailable">

                                    Audio temporarily unavailable.

                                </p>

                            <?php endif; ?>

                        </div>


                        <!-- Track Duration -->

                        <?php if (!empty($track['duration'])): ?>

                            <div class="track-duration">

                                <i class="fa-regular fa-clock"></i>

                                <?= escape(format_duration(
                                    $track['duration']
                                )); ?>

                            </div>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <i class="fa-solid fa-headphones"></i>

                <h2>New Music Coming Soon</h2>

                <p>

                    Stay tuned for our upcoming music releases.

                </p>

            </div>

        <?php endif; ?>


        <div class="section-action">

            <a href="<?= escape(site_url('audio.php')); ?>"
               class="btn btn-outline">

                Explore All Music

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


<!-- =====================================
     4. FEATURED VIDEOS
====================================== -->

<section class="section home-videos">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                Watch Us Perform

            </span>

            <h2>

                Featured <span class="text-red">Videos</span>

            </h2>

            <p>

                Experience our music beyond the sound.

            </p>

        </div>


        <?php if (!empty($featured_videos)): ?>

            <div class="home-video-grid">

                <?php foreach ($featured_videos as $video): ?>

                    <?php

                    $youtube_id = youtube_video_id(
                        $video['youtube_url']
                    );

                    ?>

                    <article class="home-video-card">

                        <div class="video-preview">

                            <?php if (
                                $video['video_type'] === 'youtube'
                                && $youtube_id !== null
                            ): ?>

                                <iframe
                                    src="https://www.youtube-nocookie.com/embed/<?= escape($youtube_id); ?>"
                                    title="<?= escape($video['title']); ?>"
                                    loading="lazy"
                                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                    allowfullscreen>

                                </iframe>

                            <?php elseif (
                                $video['video_type'] === 'upload'
                                && uploaded_file_exists(
                                    $video['video_file']
                                )
                            ): ?>

                                <video controls
                                       preload="none"
                                       playsinline

                                    <?php if (
                                        uploaded_file_exists(
                                            $video['thumbnail']
                                        )
                                    ): ?>

                                        poster="<?= escape(upload_url(
                                            $video['thumbnail']
                                        )); ?>"

                                    <?php endif; ?>>

                                    <source src="<?= escape(upload_url(
                                        $video['video_file']
                                    )); ?>"
                                            type="video/mp4">

                                    Your browser does not support video playback.

                                </video>

                            <?php else: ?>

                                <div class="media-placeholder">

                                    <i class="fa-solid fa-video"></i>

                                    <span>Video Unavailable</span>

                                </div>

                            <?php endif; ?>

                        </div>


                        <div class="video-card-content">

                            <h3>

                                <?= escape($video['title']); ?>

                            </h3>

                            <?php if (!empty($video['release_date'])): ?>

                                <p class="video-date">

                                    <i class="fa-regular fa-calendar"></i>

                                    <?= escape(format_date(
                                        $video['release_date']
                                    )); ?>

                                </p>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <i class="fa-solid fa-circle-play"></i>

                <h2>Videos Coming Soon</h2>

                <p>

                    Our live performances and music videos
                    will be available here soon.

                </p>

            </div>

        <?php endif; ?>


        <div class="section-action">

            <a href="<?= escape(site_url('video.php')); ?>"
               class="btn btn-outline">

                View All Videos

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


<!-- ====================================
     HOMEPAGE FEATURED CONCERTS
===================================== -->

<section class="section home-live-concert-section"

         id="home-concerts">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                EXPERIENCE CHORDLINE LIVE

            </span>

            <h2>

                UPCOMING <span class="text-red">SHOWS</span>

            </h2>

            <p>

                Discover our upcoming live performances.

                See you in the crowd!

            </p>

        </div>


        <?php if (!empty($upcoming_concerts)): ?>

            <div class="home-live-concert-grid">

                <?php foreach ($upcoming_concerts as $concert): ?>

                    <?php

                    $event_timestamp = strtotime(
                        $concert['event_date']
                    );

                    $poster = uploaded_file_exists(
                        $concert['poster'] ?? null
                    )

                        ? upload_url($concert['poster'])

                        : null;

                    ?>

                    <article class="home-live-concert-card">


                        <!-- POSTER -->

                        <div class="home-live-concert-poster">

                            <?php if ($poster): ?>

                                <img src="<?= escape($poster); ?>"

                                     alt="<?= escape($concert['event_name']); ?>"

                                     loading="lazy">

                            <?php else: ?>

                                <div class="home-concert-placeholder">

                                    <i class="fa-solid fa-guitar"></i>

                                    <h3>CHORDLINE</h3>

                                    <span>LIVE IN CONCERT</span>

                                </div>

                            <?php endif; ?>


                            <!-- DATE -->

                            <div class="home-live-concert-date">

                                <strong>

                                    <?= date('d', $event_timestamp); ?>

                                </strong>

                                <span>

                                    <?= strtoupper(
                                        date('M', $event_timestamp)
                                    ); ?>

                                </span>

                                <small>

                                    <?= date('Y', $event_timestamp); ?>

                                </small>

                            </div>

                        </div>


                        <!-- EVENT DETAILS -->

                        <div class="home-live-concert-content">

                            <span class="home-concert-entry">

                                <?php if (
                                    $concert['entry_type'] === 'free'
                                ): ?>

                                    Free Entry

                                <?php elseif (
                                    $concert['entry_type'] === 'paid'
                                ): ?>

                                    Ticketed Event

                                <?php else: ?>

                                    Invitation Only

                                <?php endif; ?>

                            </span>

                            <h3>

                                <?= escape($concert['event_name']); ?>

                            </h3>

                            <p>

                                <i class="fa-solid fa-location-dot"></i>

                                <?= escape($concert['venue']); ?>

                                <?php if (!empty($concert['city'])): ?>

                                    , <?= escape($concert['city']); ?>

                                <?php endif; ?>

                            </p>

                            <p>

                                <i class="fa-regular fa-clock"></i>

                                <?= !empty($concert['event_time'])

                                    ? escape(format_time(
                                        $concert['event_time']
                                    ))

                                    : 'Time to be announced'; ?>

                            </p>

                            <a href="<?= escape(

                                site_url(

                                    'concerts.php#concert-' .

                                    (int) $concert['id']

                                )

                            ); ?>"

                               class="home-concert-details-link">

                                Concert Details

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="home-concert-empty">

                <i class="fa-solid fa-calendar-days"></i>

                <h3>MORE SHOWS COMING SOON</h3>

                <p>

                    Stay tuned for our next live performance announcement.

                </p>

            </div>

        <?php endif; ?>


        <div class="home-concert-view-all">

            <a href="<?= escape(site_url('concerts.php')); ?>"

               class="btn">

                View All Concerts

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


<!-- =====================================
     6. PHOTO GALLERY
====================================== -->

<section class="section home-gallery">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                Behind The Music

            </span>

            <h2>

                Captured <span class="text-red">Moments</span>

            </h2>

            <p>

                Memories from our stage, studio
                and musical journey.

            </p>

        </div>


        <?php if (!empty($gallery_photos)): ?>

            <div class="home-gallery-grid">

                <?php foreach ($gallery_photos as $photo): ?>

                    <?php if (
                        uploaded_file_exists($photo['image_file'])
                    ): ?>

                        <a href="<?= escape(upload_url(
                            $photo['image_file']
                        )); ?>"
                           class="home-gallery-item"
                           data-gallery-image
                           data-title="<?= escape(
                               $photo['title'] ?? 'ChordLine'
                           ); ?>">

                            <img src="<?= escape(upload_url(
                                $photo['image_file']
                            )); ?>"
                                 alt="<?= escape(
                                     $photo['title'] ?? 'ChordLine photograph'
                                 ); ?>"
                                 loading="lazy">

                            <div class="gallery-overlay">

                                <i class="fa-solid fa-magnifying-glass-plus"></i>

                                <span>

                                    <?= escape(
                                        $photo['title'] ?? ''
                                    ); ?>

                                </span>

                            </div>

                        </a>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <i class="fa-solid fa-images"></i>

                <h2>Memories Coming Soon</h2>

                <p>

                    Explore our photographs and
                    behind-the-scenes moments soon.

                </p>

            </div>

        <?php endif; ?>


        <div class="section-action">

            <a href="<?= escape(site_url('gallery.php')); ?>"
               class="btn btn-outline">

                Explore Full Gallery

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


<!-- =====================================
     7. BAND BOOKING SECTION
====================================== -->

<section class="booking-section">

    <div class="container booking-content">

        <span class="booking-label">

            Let's Create Something Unforgettable

        </span>

        <h2>

            Bring ChordLine

            <span>To Your Stage</span>

        </h2>

        <p>

            Live Concerts &bull; Festivals &bull;
            Cultural Events &bull; Private Shows

        </p>

        <a href="<?= escape(site_url('contact.php')); ?>"
           class="booking-btn">

            <i class="fa-solid fa-calendar-check"></i>

            Book Our Band

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</section>


<!-- =====================================
     8. GALLERY LIGHTBOX
====================================== -->

<dialog class="gallery-lightbox"
        id="gallery-lightbox"
        aria-label="Gallery image preview">

    <button type="button"
            class="lightbox-close"
            id="lightbox-close"
            aria-label="Close image">

        <i class="fa-solid fa-xmark"></i>

    </button>

    <img id="lightbox-image"
         alt="">

    <p id="lightbox-caption"></p>

</dialog>


<?php require __DIR__ . '/includes/footer.php'; ?>