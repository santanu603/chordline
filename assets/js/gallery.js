document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // PREVENT DUPLICATE INITIALIZATION
    // ====================================

    if (window.chordlinePublicGalleryInitialized) {
        return;
    }

    window.chordlinePublicGalleryInitialized = true;


    // ====================================
    // GALLERY ELEMENTS
    // ====================================

    const gallery = document.getElementById(
        "gallery-masonry"
    );

    if (!gallery) return;

    const items = Array.from(
        gallery.querySelectorAll(".gallery-item")
    );

    const filters = Array.from(
        document.querySelectorAll(".gallery-filter")
    );

    const photoCount = document.getElementById(
        "gallery-photo-count"
    );

    const noResults = document.getElementById(
        "gallery-no-results"
    );

    const resetFilter = document.getElementById(
        "gallery-reset-filter"
    );

    let visibleItems = [...items];

    let activeFilter = "all";


    // ====================================
    // CATEGORY FILTERING
    // ====================================

    function filterGallery(category) {

        activeFilter = category;

        visibleItems = [];

        items.forEach(function (item) {

            const matches =
                category === "all" ||
                item.dataset.category === category;

            item.hidden = !matches;

            if (matches) {

                visibleItems.push(item);
            }
        });


        filters.forEach(function (button) {

            const active =
                button.dataset.filter === category;

            button.classList.toggle(
                "active",
                active
            );

            button.setAttribute(
                "aria-pressed",
                String(active)
            );
        });


        if (photoCount) {

            const count = visibleItems.length;

            photoCount.textContent =

                `Showing ${count} ` +

                (count === 1
                    ? "photograph"
                    : "photographs");
        }


        if (noResults) {

            noResults.hidden =
                visibleItems.length !== 0;
        }
    }


    filters.forEach(function (button) {

        button.addEventListener(
            "click",
            function () {

                filterGallery(
                    button.dataset.filter
                );
            }
        );
    });


    resetFilter?.addEventListener(
        "click",
        function () {

            filterGallery("all");
        }
    );


    // ====================================
    // LIGHTBOX ELEMENTS
    // ====================================

    const lightbox = document.getElementById(
        "gallery-lightbox"
    );

    if (!lightbox) return;

    const image = document.getElementById(
        "lightbox-image"
    );

    const imageContainer = document.getElementById(
        "lightbox-image-container"
    );

    const counter = document.getElementById(
        "lightbox-counter"
    );

    const title = document.getElementById(
        "lightbox-title"
    );

    const category = document.getElementById(
        "lightbox-category"
    );

    const description = document.getElementById(
        "lightbox-description"
    );

    const thumbnails = document.getElementById(
        "lightbox-thumbnails"
    );

    const previousButton = document.getElementById(
        "lightbox-prev"
    );

    const nextButton = document.getElementById(
        "lightbox-next"
    );

    const closeButton = document.getElementById(
        "lightbox-close"
    );

    const zoomInButton = document.getElementById(
        "lightbox-zoom-in"
    );

    const zoomOutButton = document.getElementById(
        "lightbox-zoom-out"
    );

    const zoomLevel = document.getElementById(
        "lightbox-zoom-level"
    );

    const fullscreenButton = document.getElementById(
        "lightbox-fullscreen"
    );


    // ====================================
    // LIGHTBOX STATE
    // ====================================

    let currentIndex = 0;

    let lightboxItems = [];

    let previousFocus = null;

    let zoom = 1;

    let translateX = 0;

    let translateY = 0;

    let dragging = false;

    let pointerStartX = 0;

    let pointerStartY = 0;

    let startTranslateX = 0;

    let startTranslateY = 0;

    let pointerType = "";

    const MIN_ZOOM = 1;

    const MAX_ZOOM = 3;

    const ZOOM_STEP = 0.25;


    // ====================================
    // IMAGE TRANSFORM
    // ====================================

    function applyTransform() {

        const maxX = Math.max(

            0,

            (
                image.offsetWidth * zoom -
                imageContainer.clientWidth
            ) / 2

        );

        const maxY = Math.max(

            0,

            (
                image.offsetHeight * zoom -
                imageContainer.clientHeight
            ) / 2

        );


        translateX = Math.max(
            -maxX,
            Math.min(maxX, translateX)
        );

        translateY = Math.max(
            -maxY,
            Math.min(maxY, translateY)
        );


        image.style.transform =

            `translate(${translateX}px, ${translateY}px) ` +

            `scale(${zoom})`;


        image.classList.toggle(
            "is-zoomed",
            zoom > 1
        );

        zoomLevel.textContent =
            Math.round(zoom * 100) + "%";

        zoomOutButton.disabled =
            zoom <= MIN_ZOOM;

        zoomInButton.disabled =
            zoom >= MAX_ZOOM;
    }


    // ====================================
    // RESET IMAGE ZOOM
    // ====================================

    function resetZoom() {

        zoom = 1;

        translateX = 0;

        translateY = 0;

        dragging = false;

        image.classList.remove("is-dragging");

        applyTransform();
    }


    // ====================================
    // CHANGE ZOOM LEVEL
    // ====================================

    function changeZoom(amount) {

        zoom = Math.max(

            MIN_ZOOM,

            Math.min(
                MAX_ZOOM,
                zoom + amount
            )

        );


        if (zoom === MIN_ZOOM) {

            translateX = 0;

            translateY = 0;
        }

        applyTransform();
    }


    zoomInButton.addEventListener(
        "click",
        function () {

            changeZoom(ZOOM_STEP);
        }
    );


    zoomOutButton.addEventListener(
        "click",
        function () {

            changeZoom(-ZOOM_STEP);
        }
    );


    // DOUBLE CLICK TO ZOOM

    image.addEventListener(
        "dblclick",
        function () {

            if (zoom > 1) {

                resetZoom();

            } else {

                changeZoom(1);
            }
        }
    );


    // MOUSE WHEEL ZOOM

    imageContainer.addEventListener(

        "wheel",

        function (event) {

            event.preventDefault();

            changeZoom(

                event.deltaY < 0
                    ? ZOOM_STEP
                    : -ZOOM_STEP

            );
        },

        { passive: false }

    );


    // ====================================
    // CREATE THUMBNAILS
    // ====================================

    function createThumbnails() {

        thumbnails.replaceChildren();

        lightboxItems.forEach(
            function (item, index) {

                const button =
                    document.createElement("button");

                button.type = "button";

                button.className =
                    "lightbox-thumbnail";

                button.dataset.index = index;

                button.setAttribute(

                    "aria-label",

                    "View " +
                    item.dataset.title

                );

                const thumbnail =
                    document.createElement("img");

                thumbnail.src =
                    item.dataset.image;

                thumbnail.alt =
                    item.dataset.title;

                thumbnail.loading = "lazy";

                thumbnail.decoding = "async";

                button.appendChild(thumbnail);


                button.addEventListener(
                    "click",
                    function () {

                        showImage(index);
                    }
                );


                thumbnails.appendChild(button);
            }
        );
    }


    // ====================================
    // UPDATE ACTIVE THUMBNAIL
    // ====================================

    function updateThumbnails() {

        const buttons = thumbnails.querySelectorAll(
            ".lightbox-thumbnail"
        );

        buttons.forEach(function (button, index) {

            const active = index === currentIndex;

            button.classList.toggle(
                "active",
                active
            );

            if (active) {

                button.setAttribute(
                    "aria-current",
                    "true"
                );

                const left =

                    button.offsetLeft -

                    thumbnails.offsetLeft -

                    thumbnails.clientWidth / 2 +

                    button.offsetWidth / 2;


                thumbnails.scrollTo({

                    left: left,

                    behavior: window.matchMedia(
                        "(prefers-reduced-motion: reduce)"
                    ).matches
                        ? "auto"
                        : "smooth"

                });

            } else {

                button.removeAttribute(
                    "aria-current"
                );
            }
        });
    }


    // ====================================
    // DISPLAY SELECTED IMAGE
    // ====================================

    function showImage(index) {

        if (!lightboxItems.length) return;


        // LOOP THROUGH AVAILABLE PHOTOS

        currentIndex =

            (
                index +
                lightboxItems.length
            ) % lightboxItems.length;


        const item = lightboxItems[currentIndex];

        resetZoom();


        // UPDATE IMAGE

        image.src = item.dataset.image;

        image.alt =
            item.dataset.title || "ChordLine photograph";


        // UPDATE CAPTION

        title.textContent =
            item.dataset.title || "ChordLine Moment";

        category.textContent =
            item.dataset.category || "";

        description.textContent =
            item.dataset.description || "";


        // UPDATE IMAGE COUNTER

        counter.textContent =

            `${currentIndex + 1} / ${lightboxItems.length}`;


        // DISABLE NAVIGATION FOR SINGLE IMAGE

        previousButton.disabled =
            lightboxItems.length <= 1;

        nextButton.disabled =
            lightboxItems.length <= 1;


        updateThumbnails();
    }


    image.addEventListener(
        "load",
        applyTransform
    );


    image.addEventListener(
        "error",
        function () {

            description.textContent =
                "This photograph could not be loaded.";
        }
    );


    // ====================================
    // OPEN LIGHTBOX
    // ====================================

    function openLightbox(item) {

        if (lightbox.open) return;

        lightboxItems = [...visibleItems];

        const index = lightboxItems.indexOf(item);

        if (index < 0) return;

        previousFocus = document.activeElement;

        lightbox.showModal();

        document.body.classList.add(
            "gallery-lightbox-open"
        );

        createThumbnails();

        showImage(index);

        closeButton.focus({
            preventScroll: true
        });
    }


    // ====================================
    // CLOSE LIGHTBOX
    // ====================================

    function closeLightbox() {

        if (!lightbox.open) return;

        lightbox.close();
    }


    closeButton.addEventListener(
        "click",
        closeLightbox
    );


    lightbox.addEventListener(
        "close",
        function () {

            if (document.fullscreenElement === lightbox) {

                document.exitFullscreen()
                    .catch(function () {});
            }

            document.body.classList.remove(
                "gallery-lightbox-open"
            );

            resetZoom();

            image.removeAttribute("src");

            thumbnails.replaceChildren();

            if (previousFocus) {

                previousFocus.focus({
                    preventScroll: true
                });
            }
        }
    );


    // ====================================
    // GALLERY IMAGE CLICK EVENTS
    // ====================================

    items.forEach(function (item) {

        const button = item.querySelector(
            ".gallery-image-button"
        );

        button?.addEventListener(
            "click",
            function () {

                openLightbox(item);
            }
        );
    });


    // ====================================
    // PREVIOUS AND NEXT NAVIGATION
    // ====================================

    function previousImage() {

        if (lightboxItems.length > 1) {

            showImage(currentIndex - 1);
        }
    }


    function nextImage() {

        if (lightboxItems.length > 1) {

            showImage(currentIndex + 1);
        }
    }


    previousButton.addEventListener(
        "click",
        previousImage
    );


    nextButton.addEventListener(
        "click",
        nextImage
    );


    // ====================================
    // KEYBOARD CONTROLS
    // ====================================

    lightbox.addEventListener(
        "keydown",
        function (event) {

            if (!lightbox.open) return;

            switch (event.key) {

                case "ArrowLeft":

                    event.preventDefault();

                    previousImage();

                    break;


                case "ArrowRight":

                    event.preventDefault();

                    nextImage();

                    break;


                case "+":

                case "=":

                    event.preventDefault();

                    changeZoom(ZOOM_STEP);

                    break;


                case "-":

                    event.preventDefault();

                    changeZoom(-ZOOM_STEP);

                    break;


                case "0":

                    event.preventDefault();

                    resetZoom();

                    break;
            }
        }
    );


    // ====================================
    // FULLSCREEN MODE
    // ====================================

    if (

        !document.fullscreenEnabled ||

        typeof lightbox.requestFullscreen !== "function"

    ) {

        fullscreenButton.hidden = true;

    } else {

        fullscreenButton.addEventListener(

            "click",

            async function () {

                try {

                    if (
                        document.fullscreenElement === lightbox
                    ) {

                        await document.exitFullscreen();

                    } else {

                        await lightbox.requestFullscreen();
                    }

                } catch (error) {

                    console.warn(
                        "Fullscreen unavailable:",
                        error
                    );
                }
            }
        );
    }


    document.addEventListener(

        "fullscreenchange",

        function () {

            const icon = fullscreenButton.querySelector("i");

            const fullscreen =
                document.fullscreenElement === lightbox;

            icon.className = fullscreen

                ? "fa-solid fa-compress"

                : "fa-solid fa-expand";

            fullscreenButton.setAttribute(

                "aria-label",

                fullscreen
                    ? "Exit fullscreen"
                    : "Enter fullscreen"

            );

            requestAnimationFrame(applyTransform);
        }
    );


    // ====================================
    // IMAGE DRAGGING AND MOBILE SWIPE
    // ====================================

    imageContainer.addEventListener(

        "pointerdown",

        function (event) {

            if (!event.isPrimary) return;

            if (
                event.pointerType === "mouse" &&
                event.button !== 0
            ) {
                return;
            }

            pointerType = event.pointerType;

            pointerStartX = event.clientX;

            pointerStartY = event.clientY;

            startTranslateX = translateX;

            startTranslateY = translateY;

            dragging = true;


            if (zoom > 1) {

                image.classList.add(
                    "is-dragging"
                );
            }


            imageContainer.setPointerCapture(
                event.pointerId
            );
        }
    );


    imageContainer.addEventListener(

        "pointermove",

        function (event) {

            if (
                !dragging ||
                !event.isPrimary ||
                zoom <= 1
            ) {
                return;
            }


            translateX =

                startTranslateX +

                event.clientX -

                pointerStartX;


            translateY =

                startTranslateY +

                event.clientY -

                pointerStartY;


            applyTransform();
        }
    );


    imageContainer.addEventListener(

        "pointerup",

        function (event) {

            if (!dragging || !event.isPrimary) {
                return;
            }


            const distanceX =

                event.clientX - pointerStartX;


            const distanceY =

                event.clientY - pointerStartY;


            dragging = false;

            image.classList.remove(
                "is-dragging"
            );


            // SWIPE ONLY WHEN IMAGE IS NOT ZOOMED

            if (

                zoom === 1 &&

                pointerType === "touch" &&

                Math.abs(distanceX) > 60 &&

                Math.abs(distanceX) >
                    Math.abs(distanceY)

            ) {

                if (distanceX < 0) {

                    nextImage();

                } else {

                    previousImage();
                }
            }
        }
    );


    imageContainer.addEventListener(

        "pointercancel",

        function () {

            dragging = false;

            image.classList.remove(
                "is-dragging"
            );
        }
    );


    imageContainer.addEventListener(

        "lostpointercapture",

        function () {

            dragging = false;

            image.classList.remove(
                "is-dragging"
            );
        }
    );


    // ====================================
    // HANDLE WINDOW RESIZE
    // ====================================

    window.addEventListener(

        "resize",

        function () {

            if (lightbox.open) {

                applyTransform();
            }
        }
    );


    // INITIALIZE DEFAULT CATEGORY

    filterGallery(activeFilter);


    console.log(

        "ChordLine Public Gallery initialized successfully."

    );

});