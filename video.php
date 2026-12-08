<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db-functions.php';

$page_title = 'Videos';

$page_description = 'Watch official music videos, live performances and studio recordings from ChordLine.';

$page_css = ['video.css'];

$page_js = ['video-player.js'];


// ========================================
// FETCH PUBLISHED VIDEOS
// ========================================

$videos = db_fetch_all(

    "SELECT *
     FROM videos
     WHERE status = 1
     ORDER BY
        is_featured DESC,
        sort_order ASC,
        COALESCE(release_date, DATE(created_at)) DESC,
        id DESC"

);


// ========================================
// PREPARE PLAYABLE VIDEOS
// ========================================

$available_videos = [];

foreach ($videos as $video) {

    $source = '';
    $thumbnail = '';
    $youtube_id = null;

    if ($video['video_type'] === 'youtube') {

        $youtube_id = youtube_video_id(
            $video['youtube_url'] ?? ''
        );

        if (!$youtube_id) {
            continue;
        }

        $source = $youtube_id;

    } elseif ($video['video_type'] === 'upload') {

        if (!uploaded_file_exists($video['video_file'])) {
            continue;
        }

        $source = upload_url($video['video_file']);

    } else {

        continue;
    }


    // CUSTOM THUMBNAIL

    if (
        !empty($video['thumbnail']) &&
        uploaded_file_exists($video['thumbnail'])
    ) {

        $thumbnail = upload_url($video['thumbnail']);

    } elseif ($youtube_id) {

        $thumbnail =
            'https://i.ytimg.com/vi/' .
            $youtube_id .
            '/hqdefault.jpg';
    }

    $video['player_source'] = $source;

    $video['thumbnail_url'] = $thumbnail;

    $available_videos[] = $video;
}

$total_videos = count($available_videos);

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/page-banner.php';

?>


<!-- =====================================
     VIDEO LIBRARY
====================================== -->

<section class="section video-library"
         id="video-library">

    <div class="container">

        <!-- SECTION HEADING -->

        <div class="section-heading">

            <span class="section-label">

                CHORDLINE OFFICIAL VIDEOS

            </span>

            <h2>

                Experience The
                <span class="text-red">Energy.</span>

            </h2>

            <p>

                Discover our official music videos,
                live concert performances, studio
                recordings and unforgettable moments.

            </p>

        </div>


        <?php if ($available_videos): ?>


            <!-- SEARCH TOOLBAR -->

            <div class="video-toolbar">

                <div class="video-count">

                    <i class="fa-solid fa-film"></i>

                    <span id="video-result-count"
                          aria-live="polite">

                        <?= $total_videos; ?>

                        <?= $total_videos === 1
                            ? 'Video' : 'Videos'; ?>

                    </span>

                </div>

                <div class="video-search-box">

                    <i class="fa-solid fa-search"></i>

                    <input type="search"
                           id="video-search"
                           placeholder="Search videos..."
                           aria-label="Search videos">

                </div>

            </div>


            <!-- VIDEO FILTERS -->

            <div class="video-filters"
                 aria-label="Filter videos">

                <button type="button"
                        class="video-filter active"
                        data-filter="all"
                        aria-pressed="true">

                    <i class="fa-solid fa-border-all"></i>

                    All Videos

                </button>

                <button type="button"
                        class="video-filter"
                        data-filter="featured"
                        aria-pressed="false">

                    <i class="fa-solid fa-star"></i>

                    Featured

                </button>

                <button type="button"
                        class="video-filter"
                        data-filter="youtube"
                        aria-pressed="false">

                    <i class="fa-brands fa-youtube"></i>

                    YouTube

                </button>

                <button type="button"
                        class="video-filter"
                        data-filter="upload"
                        aria-pressed="false">

                    <i class="fa-solid fa-file-video"></i>

                    MP4 Videos

                </button>

            </div>


            <!-- VIDEO GRID -->

            <div class="video-library-grid"
                 id="video-grid">

                <?php foreach ($available_videos as $video): ?>

                    <?php

                    $video_id = (int) $video['id'];

                    $video_title = $video['title'];

                    $description =
                        $video['description'] ?? '';

                    $search_text =
                        $video_title . ' ' .
                        $description . ' ChordLine';

                    $featured =
                        (int) $video['is_featured'] === 1;

                    $is_youtube =
                        $video['video_type'] === 'youtube';

                    ?>

                    <article class="video-library-card"

                             id="video-<?= $video_id; ?>"

                             data-type="<?= escape(
                                 $video['video_type']
                             ); ?>"

                             data-featured="<?= $featured
                                 ? '1' : '0'; ?>"

                             data-search="<?= escape(
                                 $search_text
                             ); ?>"

                             data-title="<?= escape(
                                 $video_title
                             ); ?>"

                             data-description="<?= escape(
                                 $description
                             ); ?>"

                             data-source="<?= escape(
                                 $video['player_source']
                             ); ?>">

                        <!-- VIDEO THUMBNAIL -->

                        <button type="button"
                                class="video-thumbnail video-open"

                                aria-label="Play <?= escape(
                                    $video_title
                                ); ?>">

                            <!-- FALLBACK IMAGE -->

                            <span class="video-thumb-placeholder">

                                <i class="fa-solid fa-film"></i>

                            </span>


                            <?php if ($video['thumbnail_url']): ?>

                                <img src="<?= escape(
                                    $video['thumbnail_url']
                                ); ?>"

                                     alt="<?= escape(
                                         $video_title
                                     ); ?>"

                                     loading="lazy">

                            <?php endif; ?>


                            <span class="video-thumb-overlay"></span>


                            <!-- FEATURED BADGE -->

                            <?php if ($featured): ?>

                                <span class="video-featured-badge">

                                    <i class="fa-solid fa-star"></i>

                                    Featured

                                </span>

                            <?php endif; ?>


                            <!-- VIDEO TYPE -->

                            <span class="video-type-badge">

                                <?php if ($is_youtube): ?>

                                    <i class="fa-brands fa-youtube"></i>

                                    YouTube

                                <?php else: ?>

                                    <i class="fa-solid fa-video"></i>

                                    MP4

                                <?php endif; ?>

                            </span>


                            <!-- RED PLAY BUTTON -->

                            <span class="video-play-icon">

                                <i class="fa-solid fa-play"></i>

                            </span>

                        </button>


                        <!-- VIDEO INFORMATION -->

                        <div class="video-library-content">

                            <span class="video-category">

                                <?= $is_youtube
                                    ? 'YOUTUBE VIDEO'
                                    : 'OFFICIAL VIDEO'; ?>

                            </span>

                            <h3>

                                <?= escape($video_title); ?>

                            </h3>


                            <!-- VIDEO META -->

                            <div class="video-meta">

                                <span>

                                    <i class="fa-solid fa-music"></i>

                                    ChordLine

                                </span>

                                <?php if (!empty($video['release_date'])): ?>

                                    <span>

                                        <i class="fa-regular fa-calendar"></i>

                                        <?= escape(
                                            format_date(
                                                $video['release_date']
                                            )
                                        ); ?>

                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- DESCRIPTION -->

                            <?php if ($description !== ''): ?>

                                <p class="video-description">

                                    <?= escape($description); ?>

                                </p>

                            <?php endif; ?>


                            <!-- WATCH BUTTON -->

                            <button type="button"
                                    class="video-watch-btn video-open">

                                <i class="fa-solid fa-circle-play"></i>

                                Watch Video

                                <i class="fa-solid fa-arrow-right"></i>

                            </button>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


            <!-- NO SEARCH RESULTS -->

            <div class="empty-state"
                 id="video-no-results"
                 hidden>

                <i class="fa-solid fa-magnifying-glass"></i>

                <h2>No Videos Found</h2>

                <p>

                    Try a different search keyword
                    or change your selected filter.

                </p>

                <button type="button"
                        class="btn"
                        id="video-clear-search">

                    Clear Filters

                </button>

            </div>


        <?php else: ?>


            <!-- NO PUBLISHED VIDEOS -->

            <div class="empty-state">

                <i class="fa-solid fa-video"></i>

                <h2>Videos Coming Soon</h2>

                <p>

                    We are working on exciting new videos.
                    Stay connected with ChordLine for
                    upcoming releases and live performances.

                </p>

                <a href="<?= escape(site_url('audio.php')); ?>"
                   class="btn">

                    <i class="fa-solid fa-headphones"></i>

                    Listen To Our Music

                </a>

            </div>


        <?php endif; ?>

    </div>

</section>


<!-- =====================================
     YOUTUBE PROMOTION SECTION
====================================== -->

<section class="video-promo-section">

    <div class="container video-promo-inner">

        <div class="video-promo-content">

            <span class="section-label">

                STAY CONNECTED

            </span>

            <h2>

                Never Miss A
                <span>Beat.</span>

            </h2>

            <p>

                Follow ChordLine for new music videos,
                live performances and exclusive
                behind-the-scenes moments.

            </p>

        </div>

        <div class="video-promo-actions">

            <?php if (valid_external_url(YOUTUBE_URL)): ?>

                <a href="<?= escape(YOUTUBE_URL); ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn">

                    <i class="fa-brands fa-youtube"></i>

                    Subscribe on YouTube

                </a>

            <?php endif; ?>

            <a href="<?= escape(site_url('concerts.php')); ?>"
               class="btn btn-outline">

                <i class="fa-solid fa-ticket"></i>

                Upcoming Concerts

            </a>

        </div>

    </div>

</section>


<!-- =====================================
     VIDEO PLAYER MODAL
====================================== -->

<dialog class="video-modal"
        id="video-modal"
        aria-labelledby="video-modal-title">

    <div class="video-modal-header">

        <div>

            <span class="video-modal-label">

                CHORDLINE VIDEO PLAYER

            </span>

            <h2 id="video-modal-title">

                Video Player

            </h2>

        </div>

        <button type="button"
                class="video-modal-close"
                id="video-modal-close"
                aria-label="Close video player">

            <i class="fa-solid fa-xmark"></i>

        </button>

    </div>


    <!-- DYNAMIC PLAYER -->

    <div class="video-modal-player"
         id="video-modal-player">

    </div>


    <!-- PLAYBACK ERROR -->

    <p class="video-playback-error"
       id="video-playback-error"
       role="alert"
       hidden>

    </p>


    <!-- VIDEO DESCRIPTION -->

    <div class="video-modal-details">

        <div class="video-modal-artist">

            <i class="fa-solid fa-music"></i>

            ChordLine

        </div>

        <p id="video-modal-description"></p>

        <a id="video-external-link"
           class="btn btn-outline"
           target="_blank"
           rel="noopener noreferrer"
           hidden>

            <i class="fa-brands fa-youtube"></i>

            Watch on YouTube

        </a>

    </div>

</dialog>


<?php require __DIR__ . '/includes/footer.php'; ?>