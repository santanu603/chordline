    </main>

    <!-- ===============================
         Website Footer
    ================================ -->

    <footer class="site-footer">

        <div class="container footer-grid">

            <!-- Footer Brand -->

            <div class="footer-column footer-about">

                <a href="<?= escape(site_url()); ?>"
                   class="footer-logo">

                    <?php if (is_file(ROOT_PATH . 'assets/images/logo.png')): ?>

                        <img src="<?= escape(asset_url('images/logo.png')); ?>"
                             alt="ChordLine Logo">

                    <?php else: ?>

                        <span class="brand-text">

                            Chord<span>Line</span>

                        </span>

                    <?php endif; ?>

                </a>

                <p>

                    Music. Passion. Connection.

                    Welcome to the official world of
                    ChordLine. Stay connected with our
                    music, performances and musical journey.

                </p>

                <!-- Footer Social Media -->

                <div class="footer-socials">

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

            <!-- Quick Links -->

            <div class="footer-column">

                <h3>Quick Links</h3>

                <ul class="footer-links">

                    <li>

                        <a href="<?= escape(site_url('index.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Home

                        </a>

                    </li>

                    <li>

                        <a href="<?= escape(site_url('about.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            About Us

                        </a>

                    </li>

                    <li>

                        <a href="<?= escape(site_url('gallery.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Gallery

                        </a>

                    </li>

                    <li>

                        <a href="<?= escape(site_url('contact.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Contact Us

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Music and Events -->

            <div class="footer-column">

                <h3>Music & Events</h3>

                <ul class="footer-links">

                    <li>

                        <a href="<?= escape(site_url('audio.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Audio Tracks

                        </a>

                    </li>

                    <li>

                        <a href="<?= escape(site_url('video.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Music Videos

                        </a>

                    </li>

                    <li>

                        <a href="<?= escape(site_url('concerts.php')); ?>">

                            <i class="fa-solid fa-angle-right"></i>
                            Upcoming Concerts

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Contact Information -->

            <div class="footer-column">

                <h3>Get In Touch</h3>

                <ul class="footer-contact">

                    <li>

                        <i class="fa-solid fa-location-dot"></i>

                        <span>

                            <?= escape(BAND_LOCATION); ?>

                        </span>

                    </li>

                    <?php if (BAND_PHONE !== ''): ?>

                        <li>

                            <i class="fa-solid fa-phone"></i>

                            <a href="tel:<?= escape(BAND_PHONE); ?>">

                                <?= escape(BAND_PHONE); ?>

                            </a>

                        </li>

                    <?php endif; ?>

                    <?php if (BAND_EMAIL !== ''): ?>

                        <li>

                            <i class="fa-solid fa-envelope"></i>

                            <a href="mailto:<?= escape(BAND_EMAIL); ?>">

                                <?= escape(BAND_EMAIL); ?>

                            </a>

                        </li>

                    <?php endif; ?>

                </ul>

                <a href="<?= escape(site_url('contact.php')); ?>"
                   class="btn footer-booking-btn">

                    <i class="fa-solid fa-calendar-check"></i>

                    Book Our Band

                </a>

            </div>

        </div>

        <!-- Footer Bottom -->

        <div class="footer-bottom">

            <div class="container footer-bottom-inner">

                <p>

                    &copy; <?= date('Y'); ?>

                    <?= escape(SITE_NAME); ?>.

                    All Rights Reserved.

                </p>

                <p>

                    Made for the love of music

                    <i class="fa-solid fa-heart"></i>

                </p>

            </div>

        </div>

    </footer>

    <!-- Back to Top Button -->

    <button type="button"
            class="back-to-top"
            id="back-to-top"
            aria-label="Back to top">

        <i class="fa-solid fa-arrow-up"></i>

    </button>

    <!-- Floating WhatsApp Button -->

    <?php if (BAND_WHATSAPP !== ''): ?>

        <a href="https://wa.me/<?= escape(preg_replace('/\D/', '', BAND_WHATSAPP)); ?>"
           class="whatsapp-button"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Contact ChordLine on WhatsApp">

            <i class="fa-brands fa-whatsapp"></i>

        </a>

    <?php endif; ?>

    <!-- Main JavaScript -->

    <script src="<?= escape(asset_url('js/main.js')); ?>"></script>

    <!-- PAGE SPECIFIC JAVASCRIPT -->

<?php foreach (($page_js ?? []) as $script): ?>

    <script src="<?= escape(asset_url('js/' . $script)); ?>"></script>

<?php endforeach; ?>

    <!-- Page Specific JavaScript -->

<?php foreach (($page_js ?? []) as $js_file): ?>

    <script src="<?= escape(asset_url('js/' . $js_file)); ?>"></script>

<?php endforeach; ?>

<?php foreach (array_unique($page_js ?? []) as $js_file): ?>

    <script src="<?= escape(
        asset_url('js/' . $js_file)
    ); ?>"></script>

<?php endforeach; ?>

</body>

</html>