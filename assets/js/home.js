/* ========================================
   CHORDLINE OFFICIAL WEBSITE
   Homepage JavaScript
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // 1. HERO SLIDER
    // ====================================

    const slider = document.getElementById("hero-slider");

    if (slider) {

        const slides = slider.querySelectorAll(".hero-slide");

        const dots = slider.querySelectorAll(".hero-dot");

        const prevButton = document.getElementById("hero-prev");

        const nextButton = document.getElementById("hero-next");

        const pauseButton = document.getElementById("hero-pause");

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        );

        let currentSlide = 0;

        let sliderInterval = null;

        let userPaused = reducedMotion.matches;

        let pointerInside = false;

        let focusInside = false;

        const slideDelay = 6500;


        // Show Selected Slide

        function showSlide(index) {

            if (!slides.length) {
                return;
            }

            currentSlide = (
                index + slides.length
            ) % slides.length;

            slides.forEach(function (slide, i) {

                const active = i === currentSlide;

                slide.classList.toggle("active", active);

                slide.setAttribute(
                    "aria-hidden",
                    String(!active)
                );

                slide.inert = !active;

            });

            dots.forEach(function (dot, i) {

                const active = i === currentSlide;

                dot.classList.toggle("active", active);

                dot.setAttribute(
                    "aria-pressed",
                    String(active)
                );

            });

        }


        // Next Slide

        function nextSlide() {

            showSlide(currentSlide + 1);

        }


        // Previous Slide

        function previousSlide() {

            showSlide(currentSlide - 1);

        }


        // Stop Automatic Slider

        function stopSlider() {

            if (sliderInterval !== null) {

                clearInterval(sliderInterval);

                sliderInterval = null;

            }

        }


        // Start Automatic Slider

        function startSlider() {

            stopSlider();

            if (
                slides.length <= 1 ||
                userPaused ||
                pointerInside ||
                focusInside ||
                document.hidden
            ) {

                return;

            }

            sliderInterval = setInterval(
                nextSlide,
                slideDelay
            );

        }


        // Update Pause Button

        function updatePauseButton() {

            if (!pauseButton) {
                return;
            }

            const icon = pauseButton.querySelector("i");

            if (icon) {

                icon.className = userPaused

                    ? "fa-solid fa-play"

                    : "fa-solid fa-pause";

            }

            pauseButton.setAttribute(
                "aria-label",
                userPaused
                    ? "Resume slideshow"
                    : "Pause slideshow"
            );

        }


        // Next Button

        if (nextButton) {

            nextButton.addEventListener("click", function () {

                nextSlide();

                startSlider();

            });

        }


        // Previous Button

        if (prevButton) {

            prevButton.addEventListener("click", function () {

                previousSlide();

                startSlider();

            });

        }


        // Navigation Dots

        dots.forEach(function (dot) {

            dot.addEventListener("click", function () {

                const index = Number(dot.dataset.slide);

                showSlide(index);

                startSlider();

            });

        });


        // Pause / Resume Button

        if (pauseButton) {

            pauseButton.addEventListener("click", function () {

                userPaused = !userPaused;

                updatePauseButton();

                startSlider();

            });

        }


        // Pause When Mouse Is Over Slider

        slider.addEventListener("mouseenter", function () {

            pointerInside = true;

            stopSlider();

        });

        slider.addEventListener("mouseleave", function () {

            pointerInside = false;

            startSlider();

        });


        // Pause While Keyboard Focus Is Inside

        slider.addEventListener("focusin", function () {

            focusInside = true;

            stopSlider();

        });

        slider.addEventListener("focusout", function (event) {

            if (!slider.contains(event.relatedTarget)) {

                focusInside = false;

                startSlider();

            }

        });


        // Pause When Browser Tab Is Hidden

        document.addEventListener(
            "visibilitychange",
            startSlider
        );


        // Respect Reduced Motion Preference

        reducedMotion.addEventListener("change", function (event) {

            userPaused = event.matches;

            updatePauseButton();

            startSlider();

        });


        // Initialize Slider

        showSlide(0);

        updatePauseButton();

        startSlider();

    }


    // ====================================
    // 2. AUDIO AND VIDEO PLAYBACK
    // ====================================

    const mediaPlayers = document.querySelectorAll(
        ".home-audio-player, .video-preview video"
    );

    mediaPlayers.forEach(function (player) {

        player.addEventListener("play", function () {

            mediaPlayers.forEach(function (otherPlayer) {

                if (otherPlayer !== player) {

                    otherPlayer.pause();

                }

            });

        });

    });


    // ====================================
    // 3. GALLERY LIGHTBOX
    // ====================================

    const galleryItems = document.querySelectorAll(
        "[data-gallery-image]"
    );

    const lightbox = document.getElementById(
        "gallery-lightbox"
    );

    const lightboxImage = document.getElementById(
        "lightbox-image"
    );

    const lightboxCaption = document.getElementById(
        "lightbox-caption"
    );

    const lightboxClose = document.getElementById(
        "lightbox-close"
    );

    let previousFocus = null;


    if (
        lightbox &&
        lightboxImage &&
        lightboxCaption &&
        typeof lightbox.showModal === "function"
    ) {

        galleryItems.forEach(function (item) {

            item.addEventListener("click", function (event) {

                event.preventDefault();

                previousFocus = item;

                lightboxImage.src = item.href;

                lightboxImage.alt = item.dataset.title
                    || "ChordLine photograph";

                lightboxCaption.textContent =
                    item.dataset.title || "";

                lightbox.showModal();

                if (lightboxClose) {

                    lightboxClose.focus();

                }

            });

        });


        // Close Button

        if (lightboxClose) {

            lightboxClose.addEventListener("click", function () {

                lightbox.close();

            });

        }


        // Close When Clicking Outside

        lightbox.addEventListener("click", function (event) {

            if (event.target !== lightbox) {
                return;
            }

            const rect = lightbox.getBoundingClientRect();

            const outside =

                event.clientX < rect.left ||

                event.clientX > rect.right ||

                event.clientY < rect.top ||

                event.clientY > rect.bottom;

            if (outside) {

                lightbox.close();

            }

        });


        // Reset After Closing

        lightbox.addEventListener("close", function () {

            lightboxImage.removeAttribute("src");

            lightboxCaption.textContent = "";

            if (previousFocus) {

                previousFocus.focus();

            }

        });

    }

    console.log("ChordLine homepage initialized.");

});