/* ========================================
   CHORDLINE ADMIN PORTAL
   MASTER ADMIN JAVASCRIPT
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById(
        "admin-sidebar"
    );

    const sidebarToggle = document.getElementById(
        "sidebar-toggle"
    );

    const sidebarClose = document.getElementById(
        "sidebar-close"
    );

    const sidebarOverlay = document.getElementById(
        "sidebar-overlay"
    );

    const mobileScreen = window.matchMedia(
        "(max-width: 991px)"
    );


    // ====================================
    // OPEN MOBILE SIDEBAR
    // ====================================

    function openSidebar() {

        if (!sidebar || !mobileScreen.matches) {

            return;

        }

        sidebar.classList.add("open");

        sidebar.removeAttribute("inert");

        sidebarOverlay?.classList.add("active");

        document.body.classList.add("sidebar-open");

        sidebarToggle?.setAttribute(
            "aria-expanded",
            "true"
        );

        sidebarClose?.focus();

    }


    // ====================================
    // CLOSE MOBILE SIDEBAR
    // ====================================

    function closeSidebar(restoreFocus = true) {

        sidebar?.classList.remove("open");

        sidebarOverlay?.classList.remove("active");

        document.body.classList.remove("sidebar-open");

        sidebarToggle?.setAttribute(
            "aria-expanded",
            "false"
        );

        if (mobileScreen.matches) {

            sidebar?.setAttribute("inert", "");

        } else {

            sidebar?.removeAttribute("inert");

        }

        if (restoreFocus && mobileScreen.matches) {

            sidebarToggle?.focus();

        }

    }


    // ====================================
    // SIDEBAR EVENTS
    // ====================================

    sidebarToggle?.addEventListener("click", function () {

        if (sidebar?.classList.contains("open")) {

            closeSidebar();

        } else {

            openSidebar();

        }

    });

    sidebarClose?.addEventListener("click", function () {

        closeSidebar();

    });

    sidebarOverlay?.addEventListener("click", function () {

        closeSidebar();

    });


    // ====================================
    // ESCAPE KEY
    // ====================================

    document.addEventListener("keydown", function (event) {

        if (
            event.key === "Escape" &&
            sidebar?.classList.contains("open")
        ) {

            closeSidebar();

        }

    });


    // ====================================
    // RESPONSIVE SCREEN CHANGE
    // ====================================

    mobileScreen.addEventListener("change", function () {

        closeSidebar(false);

    });

    closeSidebar(false);


    // ====================================
    // CONFIRMATION FOR FUTURE DELETE FORMS
    // ====================================

    document.querySelectorAll(
        "form[data-confirm]"
    ).forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const message = form.dataset.confirm ||

                "Are you sure you want to continue?";

            if (!window.confirm(message)) {

                event.preventDefault();

            }

        });

    });


    console.log(
        "ChordLine Admin Portal initialized successfully."
    );

});