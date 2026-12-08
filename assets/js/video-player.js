document.addEventListener("DOMContentLoaded", function () {

    // PREVENT DUPLICATE INITIALIZATION

    if (window.chordlineVideoInitialized) return;

    window.chordlineVideoInitialized = true;


    // ====================================
    // DOM ELEMENTS
    // ====================================

    const cards = Array.from(
        document.querySelectorAll(".video-library-card")
    );

    const filters = document.querySelectorAll(".video-filter");

    const search = document.getElementById("video-search");

    const resultCount = document.getElementById(
        "video-result-count"
    );

    const noResults = document.getElementById(
        "video-no-results"
    );

    const clearSearch = document.getElementById(
        "video-clear-search"
    );

    const modal = document.getElementById("video-modal");

    const modalTitle = document.getElementById(
        "video-modal-title"
    );

    const modalPlayer = document.getElementById(
        "video-modal-player"
    );

    const modalDescription = document.getElementById(
        "video-modal-description"
    );

    const modalClose = document.getElementById(
        "video-modal-close"
    );

    const playbackError = document.getElementById(
        "video-playback-error"
    );

    const externalLink = document.getElementById(
        "video-external-link"
    );

    if (!modal || !modalPlayer) return;

    let activeFilter = "all";

    let lastFocusedElement = null;


    // ====================================
    // THUMBNAIL FALLBACK
    // ====================================

    document.querySelectorAll(".video-thumbnail img")
        .forEach(function (image) {

            function hideBrokenImage() {
                image.hidden = true;
            }

            image.addEventListener(
                "error",
                hideBrokenImage
            );

            if (image.complete && image.naturalWidth === 0) {

                hideBrokenImage();
            }
        });


    // ====================================
    // PLAYBACK ERROR MESSAGE
    // ====================================

    function showPlaybackError(message) {

        playbackError.textContent = message;

        playbackError.hidden = false;
    }

    function clearPlaybackError() {

        playbackError.textContent = "";

        playbackError.hidden = true;
    }


    // ====================================
    // STOP EXISTING VIDEO
    // ====================================

    function stopVideo() {

        const video = modalPlayer.querySelector("video");

        if (video) {

            video.pause();

            video.removeAttribute("src");

            video.load();
        }

        const iframe = modalPlayer.querySelector("iframe");

        if (iframe) {

            iframe.src = "about:blank";
        }

        modalPlayer.replaceChildren();

        clearPlaybackError();
    }


    // ====================================
    // CREATE MP4 PLAYER
    // ====================================

    function createMP4Player(source, title) {

        const video = document.createElement("video");

        video.controls = true;

        video.playsInline = true;

        video.preload = "metadata";

        video.setAttribute("aria-label", title);

        video.src = source;

        video.addEventListener("error", function () {

            const messages = {
                1: "Video playback was interrupted.",
                2: "A network error occurred while loading the video.",
                3: "The video could not be decoded.",
                4: "Video file not found or format unsupported."
            };

            const code = video.error?.code || 0;

            showPlaybackError(
                messages[code] || "Unable to play this video."
            );

            console.error("Video playback error:", video.error);
        });

        modalPlayer.appendChild(video);

        return video;
    }


    // ====================================
    // CREATE YOUTUBE PLAYER
    // ====================================

    function createYouTubePlayer(videoId, title) {

        if (!/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {

            showPlaybackError("Invalid YouTube video ID.");

            return;
        }

        const iframe = document.createElement("iframe");

        const params = new URLSearchParams({

            autoplay: "1",

            rel: "0",

            playsinline: "1"

        });

        iframe.src =
            "https://www.youtube-nocookie.com/embed/" +
            videoId +
            "?" +
            params.toString();

        iframe.title = title;

        iframe.allow =
            "accelerometer; autoplay; clipboard-write; " +
            "encrypted-media; gyroscope; picture-in-picture; web-share";

        iframe.allowFullscreen = true;

        iframe.referrerPolicy =
            "strict-origin-when-cross-origin";

        modalPlayer.appendChild(iframe);


        // YOUTUBE FALLBACK LINK

        externalLink.href =
            "https://www.youtube.com/watch?v=" + videoId;

        externalLink.hidden = false;
    }


    // ====================================
    // OPEN VIDEO MODAL
    // ====================================

    function openVideo(card, trigger) {

        const type = card.dataset.type;

        const source = card.dataset.source;

        const title = card.dataset.title || "ChordLine Video";

        const description = card.dataset.description || "";

        if (!source) return;


        // STOP PREVIOUS VIDEO

        stopVideo();

        lastFocusedElement = trigger;

        modalTitle.textContent = title;

        modalDescription.textContent = description;

        modalDescription.hidden = description.trim() === "";

        externalLink.hidden = true;

        externalLink.removeAttribute("href");


        // FALLBACK FOR UNSUPPORTED BROWSERS

        if (typeof modal.showModal !== "function") {

            const fallbackURL = type === "youtube"

                ? "https://www.youtube.com/watch?v=" + source

                : source;

            window.open(
                fallbackURL,
                "_blank",
                "noopener,noreferrer"
            );

            return;
        }


        // OPEN MODAL FIRST

        if (!modal.open) {

            modal.showModal();
        }

        document.body.classList.add("video-modal-open");

        modalClose.focus();


        // CREATE VIDEO PLAYER

        if (type === "upload") {

            const video = createMP4Player(source, title);

            // Playback begins from the user's click.

            video.play().catch(function (error) {

                if (error.name === "AbortError") return;

                console.warn(
                    "Automatic video playback:",
                    error.message
                );

                if (error.name === "NotAllowedError") {

                    showPlaybackError(
                        "Press the Play button inside the video player."
                    );

                } else {

                    showPlaybackError(
                        "Unable to start playback. Please use the video controls."
                    );
                }
            });

            video.addEventListener(
                "playing",
                clearPlaybackError
            );

        } else if (type === "youtube") {

            createYouTubePlayer(source, title);

        } else {

            showPlaybackError("Unsupported video type.");
        }
    }


    // ====================================
    // VIDEO BUTTON CLICK EVENTS
    // ====================================

    cards.forEach(function (card) {

        const buttons = card.querySelectorAll(".video-open");

        buttons.forEach(function (button) {

            button.addEventListener("click", function () {

                openVideo(card, button);
            });
        });
    });


    // ====================================
    // CLOSE VIDEO MODAL
    // ====================================

    function closeModal() {

        if (modal.open) {

            modal.close();
        }
    }

    modalClose.addEventListener("click", closeModal);


    // CLOSE WHEN CLICKING OUTSIDE

    modal.addEventListener("click", function (event) {

        if (event.target !== modal) return;

        const rect = modal.getBoundingClientRect();

        const outside =
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom;

        if (outside) {

            closeModal();
        }
    });


    // ESCAPE KEY IS HANDLED BY NATIVE DIALOG

    modal.addEventListener("close", function () {

        stopVideo();

        document.body.classList.remove("video-modal-open");

        externalLink.hidden = true;

        externalLink.removeAttribute("href");

        if (lastFocusedElement) {

            lastFocusedElement.focus();
        }

        lastFocusedElement = null;
    });


    // ====================================
    // SEARCH AND FILTER VIDEOS
    // ====================================

    function filterVideos() {

        const keyword = (search?.value || "")
            .trim()
            .toLowerCase();

        let visibleCount = 0;

        cards.forEach(function (card) {

            const searchableText =
                (card.dataset.search || "").toLowerCase();

            const matchesSearch =
                searchableText.includes(keyword);

            let matchesFilter = false;

            if (activeFilter === "all") {

                matchesFilter = true;

            } else if (activeFilter === "featured") {

                matchesFilter =
                    card.dataset.featured === "1";

            } else {

                matchesFilter =
                    card.dataset.type === activeFilter;
            }

            const visible = matchesSearch && matchesFilter;

            card.hidden = !visible;

            if (visible) {

                visibleCount++;
            }
        });


        // UPDATE RESULT COUNT

        if (resultCount) {

            resultCount.textContent =
                visibleCount +
                (visibleCount === 1 ? " Video" : " Videos");
        }


        // NO RESULTS MESSAGE

        if (noResults) {

            noResults.hidden = visibleCount !== 0;
        }
    }


    // ====================================
    // FILTER BUTTON EVENTS
    // ====================================

    function setFilter(value) {

        activeFilter = value;

        filters.forEach(function (button) {

            const active =
                button.dataset.filter === activeFilter;

            button.classList.toggle("active", active);

            button.setAttribute(
                "aria-pressed",
                String(active)
            );
        });

        filterVideos();
    }

    filters.forEach(function (button) {

        button.addEventListener("click", function () {

            setFilter(button.dataset.filter);
        });
    });


    // ====================================
    // LIVE SEARCH
    // ====================================

    search?.addEventListener("input", filterVideos);


    // CLEAR ALL FILTERS

    clearSearch?.addEventListener("click", function () {

        if (search) {

            search.value = "";
        }

        setFilter("all");

        search?.focus();
    });


    // ====================================
    // STOP PLAYBACK WHEN LEAVING PAGE
    // ====================================

    window.addEventListener("pagehide", function () {

        if (modal.open) {

            modal.close();
        }

        stopVideo();

        document.body.classList.remove("video-modal-open");
    });


    // ====================================
    // HOMEPAGE VIDEO LINK
    // ====================================

    if (/^#video-\d+$/.test(window.location.hash)) {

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
        "ChordLine Video Player initialized successfully."
    );

});