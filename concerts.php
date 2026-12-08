<?php

require_once __DIR__ . '/includes/functions.php';

require_once __DIR__ . '/includes/db-functions.php';


// ========================================
// PAGE CONFIGURATION
// ========================================

$page_title = 'Upcoming Concerts';

$page_description = 'Discover upcoming ChordLine concerts, live performances and music events.';

$page_css = ['concerts.css'];

$page_js = ['concerts.js'];

$today = date('Y-m-d');

$now = date('Y-m-d H:i:s');


// ========================================
// UPCOMING CONCERTS
// ========================================

$upcoming_concerts = db_fetch_all(

    "SELECT *

     FROM concerts

     WHERE status = 1

     AND event_status = 'scheduled'

     AND event_date >= ?

     ORDER BY event_date ASC,

              event_time IS NULL ASC,

              event_time ASC,

              id ASC",

    [$today]

);


// ========================================
// NEXT CONCERT FOR COUNTDOWN
// ========================================

$next_concert = db_fetch_one(

    "SELECT *

     FROM concerts

     WHERE status = 1

     AND event_status = 'scheduled'

     AND event_time IS NOT NULL

     AND TIMESTAMP(event_date, event_time) > ?

     ORDER BY event_date ASC,

              event_time ASC,

              id ASC

     LIMIT 1",

    [$now]

);


// ========================================
// POSTPONED AND CANCELLED EVENTS
// ========================================

$concert_announcements = db_fetch_all(

    "SELECT *

     FROM concerts

     WHERE status = 1

     AND event_status IN ('postponed', 'cancelled')

     AND event_date >= ?

     ORDER BY event_date ASC",

    [$today]

);


// ========================================
// PAST CONCERTS
// ========================================

$past_concerts = db_fetch_all(

    "SELECT *

     FROM concerts

     WHERE status = 1

     AND (

         event_status = 'completed'

         OR (

             event_status = 'scheduled'

             AND event_date < ?

         )

     )

     ORDER BY event_date DESC,

              event_time DESC,

              id DESC",

    [$today]

);


// ========================================
// COUNTDOWN DATE WITH TIMEZONE
// ========================================

$countdown_target = null;

if ($next_concert) {

    $concert_datetime = new DateTime(

        $next_concert['event_date'] . ' ' .

        $next_concert['event_time'],

        new DateTimeZone('Asia/Kolkata')

    );

    $countdown_target = $concert_datetime->format(DATE_ATOM);
}


// ========================================
// HERO BANNER
// ========================================

$concert_banner = asset_image_exists('concerts-banner.jpg')

    ? asset_url('images/concerts-banner.jpg')

    : null;


require __DIR__ . '/includes/header.php';

?>


<!-- ====================================
     CONCERT HERO SECTION
===================================== -->

<section class="concerts-hero"

    <?php if ($concert_banner): ?>

        style="background-image: url('<?= escape($concert_banner); ?>');"

    <?php endif; ?>>

    <div class="concerts-hero-overlay"></div>

    <div class="container concerts-hero-content">

        <span class="concerts-hero-label">

            <i class="fa-solid fa-bolt"></i>

            CHORDLINE LIVE

        </span>

        <h1>

            FEEL THE

            <span>LIVE ENERGY</span>

        </h1>

        <p>

            One stage. One crowd. One unforgettable night.

            Experience the power of live music with ChordLine.

        </p>

        <div class="concerts-hero-buttons">

            <a href="#upcoming-concerts" class="btn">

                <i class="fa-solid fa-calendar-days"></i>

                Upcoming Shows

            </a>

            <a href="<?= escape(site_url('contact.php')); ?>"

               class="btn btn-outline">

                <i class="fa-solid fa-microphone-lines"></i>

                Book ChordLine

            </a>

        </div>

    </div>

</section>


<!-- ====================================
     CONCERT STATISTICS
===================================== -->

<section class="concert-public-stats">

    <div class="container concert-public-stats-grid">

        <div class="concert-public-stat">

            <i class="fa-solid fa-calendar-check"></i>

            <strong><?= count($upcoming_concerts); ?></strong>

            <span>Upcoming Shows</span>

        </div>

        <div class="concert-public-stat">

            <i class="fa-solid fa-microphone-lines"></i>

            <strong><?= count($past_concerts); ?></strong>

            <span>Past Event Records</span>

        </div>

        <div class="concert-public-stat">

            <i class="fa-solid fa-guitar"></i>

            <strong>100%</strong>

            <span>Passion for Music</span>

        </div>

    </div>

</section>


<!-- ====================================
     NEXT CONCERT COUNTDOWN
===================================== -->

<?php if ($next_concert && $countdown_target): ?>

<section class="section next-concert-section">

    <div class="container">

        <div class="next-concert-box"

             id="next-concert-countdown"

             data-target="<?= escape($countdown_target); ?>">

            <span class="next-concert-label">

                <span class="concert-live-dot"></span>

                COUNTDOWN TO OUR NEXT SHOW

            </span>

            <h2>

                <?= escape($next_concert['event_name']); ?>

            </h2>

            <div class="next-concert-meta">

                <span>

                    <i class="fa-solid fa-calendar-days"></i>

                    <?= escape(format_date(
                        $next_concert['event_date']
                    )); ?>

                </span>

                <span>

                    <i class="fa-solid fa-clock"></i>

                    <?= escape(format_time(
                        $next_concert['event_time']
                    )); ?>

                </span>

                <span>

                    <i class="fa-solid fa-location-dot"></i>

                    <?= escape($next_concert['venue']); ?>

                </span>

            </div>


            <!-- COUNTDOWN BOXES -->

            <div class="concert-countdown-grid">

                <div class="concert-countdown-item">

                    <strong id="countdown-days">00</strong>

                    <span>Days</span>

                </div>

                <div class="concert-countdown-item">

                    <strong id="countdown-hours">00</strong>

                    <span>Hours</span>

                </div>

                <div class="concert-countdown-item">

                    <strong id="countdown-minutes">00</strong>

                    <span>Minutes</span>

                </div>

                <div class="concert-countdown-item">

                    <strong id="countdown-seconds">00</strong>

                    <span>Seconds</span>

                </div>

            </div>

            <p id="countdown-message" hidden></p>

            <a href="#concert-<?= (int) $next_concert['id']; ?>"

               class="btn">

                View Concert Details

                <i class="fa-solid fa-arrow-down"></i>

            </a>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- ====================================
     UPCOMING CONCERTS
===================================== -->

<section class="section upcoming-concert-section"

         id="upcoming-concerts">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                MEET US ON STAGE

            </span>

            <h2>UPCOMING <span class="text-red">CONCERTS</span></h2>

            <p>

                Find out where we are performing next.

                We can't wait to see you in the crowd.

            </p>

        </div>


        <?php if (!empty($upcoming_concerts)): ?>

            <div class="live-concert-list">

                <?php foreach ($upcoming_concerts as $concert): ?>

                    <?php require __DIR__ . '/includes/concert-card.php'; ?>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="concert-empty-state">

                <i class="fa-solid fa-calendar-days"></i>

                <h3>NEW SHOWS COMING SOON</h3>

                <p>

                    We are working on our next live performances.

                    Stay connected with ChordLine for upcoming announcements.

                </p>

                <?php if (valid_external_url(FACEBOOK_URL)): ?>

                    <a href="<?= escape(FACEBOOK_URL); ?>"

                       class="btn"

                       target="_blank"

                       rel="noopener noreferrer">

                        <i class="fa-brands fa-facebook-f"></i>

                        Follow Us on Facebook

                    </a>

                <?php else: ?>

                    <a href="<?= escape(site_url('contact.php')); ?>"

                       class="btn">

                        Contact ChordLine

                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- ====================================
     CONCERT ANNOUNCEMENTS
===================================== -->

<?php if (!empty($concert_announcements)): ?>

<section class="section concert-announcement-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                IMPORTANT UPDATES

            </span>

            <h2>EVENT <span class="text-red">ANNOUNCEMENTS</span></h2>

            <p>

                Latest updates regarding changes to our concert schedule.

            </p>

        </div>

        <div class="live-concert-list">

            <?php foreach ($concert_announcements as $concert): ?>

                <?php require __DIR__ . '/includes/concert-card.php'; ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- ====================================
     PAST CONCERTS
===================================== -->

<?php if (!empty($past_concerts)): ?>

<section class="section past-concert-section"

         id="past-concerts">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                OUR LIVE JOURNEY

            </span>

            <h2>PAST <span class="text-red">CONCERTS</span></h2>

            <p>

                Explore the archive of our live event journey.

            </p>

        </div>

        <div class="past-concert-grid">

            <?php foreach ($past_concerts as $concert): ?>

                <?php require __DIR__ . '/includes/concert-card.php'; ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- ====================================
     BOOKING CALL TO ACTION
===================================== -->

<section class="section concert-booking-section">

    <div class="container">

        <div class="concert-booking-box">

            <i class="fa-solid fa-microphone-lines"></i>

            <span class="section-label">

                LET'S MAKE SOME NOISE

            </span>

            <h2>

                BRING CHORDLINE

                <span>TO YOUR STAGE</span>

            </h2>

            <p>

                Available for music festivals, college fests,

                corporate events, club performances and private events.

                Get in touch with us for live show bookings.

            </p>

            <div class="concert-booking-buttons">

                <a href="<?= escape(site_url('contact.php')); ?>"

                   class="btn">

                    <i class="fa-solid fa-envelope"></i>

                    Book ChordLine

                </a>

                <?php if (!empty(BAND_WHATSAPP)): ?>

                    <a href="https://wa.me/<?= escape(
                        preg_replace('/\D/', '', BAND_WHATSAPP)
                    ); ?>"

                       class="btn btn-outline"

                       target="_blank"

                       rel="noopener noreferrer">

                        <i class="fa-brands fa-whatsapp"></i>

                        WhatsApp Us

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>


<!-- ====================================
     CONCERT POSTER LIGHTBOX
===================================== -->

<dialog class="concert-lightbox"

        id="concert-lightbox"

        aria-label="Concert poster viewer">

    <div class="concert-lightbox-content">

        <button type="button"

                class="concert-lightbox-close"

                id="concert-lightbox-close"

                aria-label="Close poster">

            <i class="fa-solid fa-xmark"></i>

        </button>

        <img id="concert-lightbox-image"

             alt="Concert poster">

        <p id="concert-lightbox-title"></p>

    </div>

</dialog>


<?php require __DIR__ . '/includes/footer.php'; ?>