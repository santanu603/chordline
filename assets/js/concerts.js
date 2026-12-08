document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // PREVENT DUPLICATE INITIALIZATION
    // ====================================

    if (window.chordlinePublicConcertsInitialized) {

        return;
    }

    window.chordlinePublicConcertsInitialized = true;


    // ====================================
    // NEXT CONCERT COUNTDOWN
    // ====================================

    const countdown = document.getElementById(
        "next-concert-countdown"
    );

    if (countdown) {

        const targetDate = new Date(
            countdown.dataset.target
        ).getTime();

        const daysElement = document.getElementById(
            "countdown-days"
        );

        const hoursElement = document.getElementById(
            "countdown-hours"
        );

        const minutesElement = document.getElementById(
            "countdown-minutes"
        );

        const secondsElement = document.getElementById(
            "countdown-seconds"
        );

        const message = document.getElementById(
            "countdown-message"
        );

        const countdownGrid = countdown.querySelector(
            ".concert-countdown-grid"
        );

        let countdownInterval = null;


        function formatNumber(number) {

            return String(number).padStart(2, "0");
        }


        function updateCountdown() {

            const currentTime = Date.now();

            const distance = targetDate - currentTime;


            // INVALID DATE

            if (!Number.isFinite(targetDate)) {

                countdownGrid.hidden = true;

                message.hidden = false;

                message.textContent =
                    "Concert schedule will be announced soon.";

                clearInterval(countdownInterval);

                return;
            }


            // COUNTDOWN COMPLETED

            if (distance <= 0) {

                daysElement.textContent = "00";

                hoursElement.textContent = "00";

                minutesElement.textContent = "00";

                secondsElement.textContent = "00";

                message.hidden = false;

                message.textContent =
                    "It's showtime! The scheduled concert time has arrived.";

                clearInterval(countdownInterval);

                return;
            }


            // CALCULATE REMAINING TIME

            const days = Math.floor(

                distance / (1000 * 60 * 60 * 24)

            );

            const hours = Math.floor(

                (distance % (1000 * 60 * 60 * 24))

                / (1000 * 60 * 60)

            );

            const minutes = Math.floor(

                (distance % (1000 * 60 * 60))

                / (1000 * 60)

            );

            const seconds = Math.floor(

                (distance % (1000 * 60)) / 1000

            );


            // UPDATE COUNTDOWN DISPLAY

            daysElement.textContent = formatNumber(days);

            hoursElement.textContent = formatNumber(hours);

            minutesElement.textContent = formatNumber(minutes);

            secondsElement.textContent = formatNumber(seconds);
        }


        // START COUNTDOWN

        countdownInterval = setInterval(
            updateCountdown,
            1000
        );

        updateCountdown();
    }


    // ====================================
    // CONCERT POSTER LIGHTBOX
    // ====================================

    const lightbox = document.getElementById(
        "concert-lightbox"
    );

    const lightboxImage = document.getElementById(
        "concert-lightbox-image"
    );

    const lightboxTitle = document.getElementById(
        "concert-lightbox-title"
    );

    const closeButton = document.getElementById(
        "concert-lightbox-close"
    );

    const posterButtons = document.querySelectorAll(
        ".concert-poster-button"
    );

    let lastFocusedButton = null;


    if (lightbox && lightboxImage && lightboxTitle) {

        posterButtons.forEach(function (button) {

            button.addEventListener("click", function () {

                const poster = this.dataset.poster;

                const title = this.dataset.title;

                if (!poster || lightbox.open) {

                    return;
                }

                lastFocusedButton = this;

                lightboxImage.src = poster;

                lightboxImage.alt = title || "Concert poster";

                lightboxTitle.textContent = title || "";

                lightbox.showModal();

            });

        });


        // CLOSE BUTTON

        closeButton?.addEventListener("click", function () {

            lightbox.close();

        });


        // CLOSE WHEN CLICKING OUTSIDE

        lightbox.addEventListener("click", function (event) {

            if (event.target === lightbox) {

                lightbox.close();
            }

        });


        // RESTORE FOCUS AFTER CLOSING

        lightbox.addEventListener("close", function () {

            lightboxImage.removeAttribute("src");

            lightboxTitle.textContent = "";

            lastFocusedButton?.focus();

        });

    }


    // ====================================
    // DIRECT CONCERT LINK
    // ====================================

    if (/^#concert-\d+$/.test(window.location.hash)) {

        const target = document.getElementById(

            window.location.hash.substring(1)

        );

        if (target) {

            target.style.borderColor = "#d90429";

            target.scrollIntoView({

                behavior: "auto",

                block: "center"

            });

        }

    }


    console.log(

        "ChordLine Public Concerts initialized."

    );

});