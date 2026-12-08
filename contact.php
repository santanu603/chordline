<?php

require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us';

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/page-banner.php';

?>

<section class="section">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                Let's Connect

            </span>

            <h2>Get In Touch</h2>

            <p>

                Contact ChordLine for live performances,
                bookings and musical collaborations.

            </p>

        </div>

        <div class="empty-state">

            <i class="fa-solid fa-envelope"></i>

            <h2>Contact ChordLine</h2>

            <p>

                <?= escape(BAND_LOCATION); ?>

            </p>

            <?php if (BAND_EMAIL !== ''): ?>

                <p>

                    <a href="mailto:<?= escape(BAND_EMAIL); ?>">

                        <?= escape(BAND_EMAIL); ?>

                    </a>

                </p>

            <?php endif; ?>

            <?php if (BAND_PHONE !== ''): ?>

                <p>

                    <a href="tel:<?= escape(BAND_PHONE); ?>">

                        <?= escape(BAND_PHONE); ?>

                    </a>

                </p>

            <?php endif; ?>

            <p>

                Our online booking enquiry form
                will be available soon.

            </p>

        </div>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>