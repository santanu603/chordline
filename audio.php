<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db-functions.php';

$page_title = 'Audio';

$page_description = 'Listen to original songs, singles and music releases from ChordLine.';

$page_css = ['audio.css'];

$page_js = ['audio-player.js'];


// ========================================
// FETCH PUBLISHED AUDIO TRACKS
// ========================================

$tracks = db_fetch_all(

    "SELECT *
     FROM audio_tracks
     WHERE status = 1
     ORDER BY
        sort_order ASC,
        release_date DESC,
        id DESC"

);

$total_tracks = count($tracks);

$featured_tracks = 0;

foreach ($tracks as $track) {

    if ((int) $track['is_featured'] === 1) {

        $featured_tracks++;

    }

}

require __DIR__ . '/includes/header.php';

?>


<!-- =====================================
     AUDIO HERO SECTION
====================================== -->

<section class="audio-hero">

    <div class="audio-hero-overlay"></div>

    <div class="container audio-hero-content">

        <div class="audio-hero-label">

            <span></span>

            CHORDLINE OFFICIAL MUSIC

            <span></span>

        </div>

        <h1>

            FEEL THE <span>SOUND.</span>

        </h1>

        <p>

            Original music. Raw emotion. Pure rock.

        </p>

        <div class="audio-hero-actions">

            <a href="#music-collection"
               class="btn">

                <i class="fa-solid fa-headphones"></i>

                Explore Our Music

            </a>

            <?php if (SPOTIFY_URL !== ''): ?>

                <a href="<?= escape(SPOTIFY_URL); ?>"
                   class="btn btn-outline"
                   target="_blank"
                   rel="noopener noreferrer">

                    <i class="fa-brands fa-spotify"></i>

                    Listen on Spotify

                </a>

            <?php endif; ?>

        </div>

        <div class="audio-hero-stats">

            <div class="audio-hero-stat">

                <strong><?= $total_tracks; ?></strong>

                <span>Audio Tracks</span>

            </div>

            <div class="audio-hero-stat-divider"></div>

            <div class="audio-hero-stat">

                <strong><?= $featured_tracks; ?></strong>

                <span>Featured Tracks</span>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     MUSIC COLLECTION
====================================== -->

<section class="section music-collection"
         id="music-collection">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                OUR DISCOGRAPHY

            </span>

            <h2>

                Explore Our <span class="text-red">Music</span>

            </h2>

            <p>

                Discover our original compositions, singles
                and studio recordings.

            </p>

        </div>


        <?php if (!empty($tracks)): ?>


            <!-- SEARCH TOOLBAR -->

            <div class="music-toolbar">

                <div class="music-result-count">

                    <i class="fa-solid fa-music"></i>

                    <span id="music-result-count"
                          aria-live="polite">

                        <?= $total_tracks; ?>
                        <?= $total_tracks === 1 ? 'Track' : 'Tracks'; ?>

                    </span>

                </div>


                <div class="music-search-box">

                    <i class="fa-solid fa-search"></i>

                    <input type="search"
                           id="music-search"
                           placeholder="Search songs, artists, albums..."
                           aria-label="Search music">

                </div>

            </div>


            <!-- AUDIO TRACK LIST -->

            <div class="music-track-list"
                 id="music-track-list">

                <?php foreach ($tracks as $index => $track): ?>

                    <?php

                    $track_number = $index + 1;

                    require __DIR__ . '/includes/audio-card.php';

                    ?>

                <?php endforeach; ?>

            </div>


            <!-- NO SEARCH RESULTS -->

            <div class="music-empty-state"
                 id="music-no-results"
                 hidden>

                <i class="fa-solid fa-magnifying-glass"></i>

                <h3>No Matching Tracks</h3>

                <p>Try searching with a different keyword.</p>

                <button type="button"
                        class="btn"
                        id="music-clear-search">

                    Clear Search

                </button>

            </div>


        <?php else: ?>


            <!-- NO PUBLISHED TRACKS -->

            <div class="music-empty-state">

                <div class="music-empty-icon">

                    <i class="fa-solid fa-headphones"></i>

                </div>

                <h3>New Music Coming Soon</h3>

                <p>

                    We are working on something special.
                    Stay connected for our upcoming releases.

                </p>

                <a href="<?= escape(site_url('contact.php')); ?>"
                   class="btn btn-outline">

                    Stay Connected

                </a>

            </div>


        <?php endif; ?>

    </div>

</section>


<!-- =====================================
     MUSIC CONNECTION SECTION
====================================== -->

<section class="music-connect-section">

    <div class="container music-connect-inner">

        <div>

            <span class="section-label">

                BE PART OF OUR JOURNEY

            </span>

            <h2>

                MUSIC. PASSION. <span>CONNECTION.</span>

            </h2>

            <p>

                Follow ChordLine and stay connected with
                our music, releases and live performances.

            </p>

        </div>

        <div class="music-connect-actions">

            <?php if (YOUTUBE_URL !== ''): ?>

                <a href="<?= escape(YOUTUBE_URL); ?>"
                   class="btn"
                   target="_blank"
                   rel="noopener noreferrer">

                    <i class="fa-brands fa-youtube"></i>

                    YouTube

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


<?php require __DIR__ . '/includes/footer.php'; ?>