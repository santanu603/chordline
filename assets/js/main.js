/* ========================================
   CHORDLINE OFFICIAL WEBSITE
   Main JavaScript
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // Mobile Navigation
    // ====================================

    const menuToggle = document.getElementById("menu-toggle");

    const navigation = document.getElementById("main-navigation");

    function closeMenu() {

        if (!menuToggle || !navigation) {

            return;

        }

        menuToggle.classList.remove("active");

        navigation.classList.remove("active");

        menuToggle.setAttribute("aria-expanded", "false");

        menuToggle.setAttribute(
            "aria-label",
            "Open navigation menu"
        );

    }

    if (menuToggle && navigation) {

        menuToggle.addEventListener("click", function () {

            const isOpen = navigation.classList.toggle("active");

            menuToggle.classList.toggle("active", isOpen);

            menuToggle.setAttribute(
                "aria-expanded",
                String(isOpen)
            );

            menuToggle.setAttribute(
                "aria-label",
                isOpen
                    ? "Close navigation menu"
                    : "Open navigation menu"
            );

        });

        // Close Menu After Clicking a Link

        const navLinks = navigation.querySelectorAll(".nav-link");

        navLinks.forEach(function (link) {

            link.addEventListener("click", closeMenu);

        });

        // Close Menu When Clicking Outside

        document.addEventListener("click", function (event) {

            if (
                !navigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {

                closeMenu();

            }

        });

        // Close Menu Using Escape Key

        document.addEventListener("keydown", function (event) {

            if (
                event.key === "Escape" &&
                navigation.classList.contains("active")
            ) {

                closeMenu();

                menuToggle.focus();

            }

        });

        // Reset Menu on Desktop

        window.addEventListener("resize", function () {

            if (window.innerWidth > 1100) {

                closeMenu();

            }

        });

    }

    // ====================================
    // Sticky Header Shadow
    // ====================================

    const header = document.getElementById("site-header");

    // ====================================
    // Back to Top Button
    // ====================================

    const backToTop = document.getElementById("back-to-top");

    function handleScroll() {

        const scrollPosition = window.scrollY;

        if (header) {

            header.classList.toggle(
                "scrolled",
                scrollPosition > 40
            );

        }

        if (backToTop) {

            backToTop.classList.toggle(
                "show",
                scrollPosition > 300
            );

        }

    }

    window.addEventListener(
        "scroll",
        handleScroll,
        { passive: true }
    );

    handleScroll();

    if (backToTop) {

        backToTop.addEventListener("click", function () {

            const reduceMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)"
            ).matches;

            window.scrollTo({

                top: 0,

                behavior: reduceMotion ? "instant" : "smooth"

            });

        });

    }

    console.log("ChordLine website loaded successfully.");

});