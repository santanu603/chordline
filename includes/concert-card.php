<?php

$concert_id = (int) $concert['id'];

$concert_name = $concert['event_name'];

$concert_timestamp = strtotime($concert['event_date']);

$concert_day = date('d', $concert_timestamp);

$concert_month = strtoupper(date('M', $concert_timestamp));

$concert_year = date('Y', $concert_timestamp);

$concert_poster = uploaded_file_exists($concert['poster'] ?? null)
    ? upload_url($concert['poster'])
    : null;

$is_past = $concert['event_date'] < date('Y-m-d')
    || $concert['event_status'] === 'completed';

$is_scheduled = $concert['event_status'] === 'scheduled';

$venue_location = implode(', ', array_filter([
    $concert['venue'],
    $concert['address'],
    $concert['city']
]));

$map_url = 'https://www.google.com/maps/search/?api=1&query='
    . rawurlencode($venue_location);

$entry_labels = [
    'free' => 'Free Entry',
    'paid' => 'Paid Entry',
    'invite' => 'Invitation Only'
];

$entry_label = $entry_labels[$concert['entry_type']]
    ?? 'Entry Details Soon';

?>

<article class="live-concert-card <?= $is_past ? 'past-concert-card' : ''; ?>"

         id="concert-<?= $concert_id; ?>">

    <!-- CONCERT POSTER -->

    <div class="live-concert-poster">

        <?php if ($concert_poster): ?>

            <button type="button"

                    class="concert-poster-button"

                    data-poster="<?= escape($concert_poster); ?>"

                    data-title="<?= escape($concert_name); ?>"

                    aria-label="View concert poster">

                <img src="<?= escape($concert_poster); ?>"

                     alt="<?= escape($concert_name); ?>"

                     loading="lazy">

                <span class="concert-poster-overlay">

                    <i class="fa-solid fa-expand"></i>

                </span>

            </button>

        <?php else: ?>

            <div class="concert-image-placeholder">

                <i class="fa-solid fa-guitar"></i>

                <h3>CHORDLINE</h3>

                <span>LIVE IN CONCERT</span>

            </div>

        <?php endif; ?>


        <!-- DATE BOX -->

        <div class="live-concert-date">

            <strong><?= $concert_day; ?></strong>

            <span><?= $concert_month; ?></span>

            <small><?= $concert_year; ?></small>

        </div>

    </div>


    <!-- CONCERT INFORMATION -->

    <div class="live-concert-content">

        <div class="live-concert-labels">

            <?php if ($concert['event_status'] === 'cancelled'): ?>

                <span class="live-status status-cancelled">

                    Cancelled

                </span>

            <?php elseif ($concert['event_status'] === 'postponed'): ?>

                <span class="live-status status-postponed">

                    Postponed

                </span>

            <?php elseif ($concert['event_status'] === 'completed'): ?>

                <span class="live-status status-past">

                    Completed

                </span>

            <?php elseif ($is_past): ?>

                <span class="live-status status-past">

                    Past Event

                </span>

            <?php else: ?>

                <span class="live-status status-upcoming">

                    Upcoming

                </span>

            <?php endif; ?>


            <?php if ($concert['is_featured'] && !$is_past && $is_scheduled): ?>

                <span class="live-featured-label">

                    <i class="fa-solid fa-star"></i>

                    Featured

                </span>

            <?php endif; ?>

        </div>


        <!-- CONCERT NAME -->

        <h2 class="live-concert-title">

            <?= escape($concert_name); ?>

        </h2>


        <!-- CONCERT META INFORMATION -->

        <div class="live-concert-meta">

            <div>

                <i class="fa-regular fa-calendar"></i>

                <span>

                    <?= escape(format_date($concert['event_date'])); ?>

                </span>

            </div>

            <div>

                <i class="fa-regular fa-clock"></i>

                <span>

                    <?= !empty($concert['event_time'])

                        ? escape(format_time($concert['event_time']))

                        : 'Time to be announced'; ?>

                </span>

            </div>

            <div>

                <i class="fa-solid fa-location-dot"></i>

                <span>

                    <?= escape($concert['venue']); ?>

                    <?php if (!empty($concert['city'])): ?>

                        , <?= escape($concert['city']); ?>

                    <?php endif; ?>

                </span>

            </div>

            <?php if (!empty($concert['address'])): ?>

                <div>

                    <i class="fa-solid fa-map"></i>

                    <span>

                        <?= escape($concert['address']); ?>

                    </span>

                </div>

            <?php endif; ?>

        </div>


        <!-- DESCRIPTION -->

        <?php if (!empty($concert['description'])): ?>

            <p class="live-concert-description">

                <?= nl2br(escape($concert['description'])); ?>

            </p>

        <?php endif; ?>


        <!-- ENTRY INFORMATION -->

        <div class="live-concert-entry">

            <i class="fa-solid fa-ticket"></i>

            <span>

                <?= escape($entry_label); ?>

                <?php if (
                    $concert['entry_type'] === 'paid'
                    && $concert['ticket_price'] !== null
                ): ?>

                    — ₹<?= number_format(
                        (float) $concert['ticket_price'],
                        2
                    ); ?>

                <?php endif; ?>

            </span>

        </div>


        <!-- ACTION BUTTONS -->

        <?php if (!$is_past && $is_scheduled): ?>

            <div class="live-concert-actions">

                <?php if (
                    valid_external_url($concert['booking_url'] ?? '')
                ): ?>

                    <a href="<?= escape($concert['booking_url']); ?>"

                       class="btn concert-book-btn"

                       target="_blank"

                       rel="noopener noreferrer">

                        <i class="fa-solid fa-ticket"></i>

                        <?= $concert['entry_type'] === 'paid'
                            ? 'Book Tickets'
                            : 'Event Details'; ?>

                    </a>

                <?php elseif ($concert['entry_type'] !== 'free'): ?>

                    <a href="<?= escape(site_url('contact.php')); ?>"

                       class="btn concert-book-btn">

                        <i class="fa-solid fa-envelope"></i>

                        Enquire Now

                    </a>

                <?php endif; ?>


                <a href="<?= escape($map_url); ?>"

                   class="btn btn-outline concert-map-btn"

                   target="_blank"

                   rel="noopener noreferrer">

                    <i class="fa-solid fa-location-arrow"></i>

                    View Venue

                </a>

            </div>

        <?php elseif ($concert['event_status'] === 'postponed'): ?>

            <p class="concert-event-notice">

                Please stay tuned for the revised concert schedule.

            </p>

        <?php elseif ($concert['event_status'] === 'cancelled'): ?>

            <p class="concert-event-notice">

                This event has been cancelled.

            </p>

        <?php endif; ?>

    </div>

</article>