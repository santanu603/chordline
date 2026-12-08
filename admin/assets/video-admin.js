document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("vm-upload-form");

    if (!form) return;

    const sourceInputs = document.querySelectorAll(
        'input[name="video_type"]'
    );

    const uploadSection = document.getElementById(
        "vm-upload-section"
    );

    const youtubeSection = document.getElementById(
        "vm-youtube-section"
    );

    const videoInput = document.getElementById(
        "vm-video-file"
    );

    const youtubeInput = document.getElementById(
        "vm-youtube-url"
    );

    const thumbnailInput = document.getElementById(
        "vm-thumbnail"
    );

    const localPreview = document.getElementById(
        "vm-local-preview"
    );

    const thumbnailPreview = document.getElementById(
        "vm-thumbnail-preview"
    );

    const youtubePreview = document.getElementById(
        "vm-youtube-preview"
    );

    const saveButton = document.getElementById(
        "vm-save-button"
    );

    const uploadMessage = document.getElementById(
        "vm-upload-message"
    );

    let videoObjectURL = null;
    let imageObjectURL = null;


    // ====================================
    // VIDEO SOURCE SELECTION
    // ====================================

    function updateVideoSource() {

        const selected = document.querySelector(
            'input[name="video_type"]:checked'
        );

        const isYoutube = selected?.value === "youtube";

        uploadSection.hidden = isYoutube;
        youtubeSection.hidden = !isYoutube;

        videoInput.disabled = isYoutube;
        youtubeInput.disabled = !isYoutube;

        youtubeInput.required = isYoutube;

        if (isYoutube) {

            localPreview.pause();

            uploadSection.querySelectorAll("video")
                .forEach(video => video.pause());

            updateYoutubePreview();
        }
    }

    sourceInputs.forEach(function (input) {

        input.addEventListener(
            "change",
            updateVideoSource
        );
    });


    // ====================================
    // EXTRACT YOUTUBE VIDEO ID
    // ====================================

    function getYoutubeId(value) {

        try {

            const url = new URL(value);

            if (!["http:", "https:"].includes(url.protocol)) {
                return null;
            }

            const host = url.hostname.toLowerCase();

            const path = url.pathname
                .split("/")
                .filter(Boolean);

            let id = null;

            if (host === "youtu.be") {

                id = path[0];

            } else if ([
                "youtube.com",
                "www.youtube.com",
                "m.youtube.com"
            ].includes(host)) {

                if (path[0] === "watch") {

                    id = url.searchParams.get("v");

                } else if ([
                    "embed",
                    "shorts",
                    "live"
                ].includes(path[0])) {

                    id = path[1];
                }
            }

            return /^[a-zA-Z0-9_-]{11}$/.test(id || "")
                ? id
                : null;

        } catch {

            return null;
        }
    }


    // ====================================
    // YOUTUBE THUMBNAIL PREVIEW
    // ====================================

    function updateYoutubePreview() {

        const id = getYoutubeId(
            youtubeInput.value.trim()
        );

        if (!id) {

            youtubePreview.hidden = true;

            youtubePreview.removeAttribute("src");

            return;
        }

        youtubePreview.src =
            "https://i.ytimg.com/vi/" +
            id +
            "/hqdefault.jpg";

        youtubePreview.hidden = false;
    }

    youtubeInput.addEventListener(
        "input",
        updateYoutubePreview
    );

    youtubePreview.addEventListener("error", function () {

        youtubePreview.hidden = true;
    });


    // ====================================
    // LOCAL MP4 PREVIEW
    // ====================================

    videoInput.addEventListener("change", function () {

        const file = this.files[0];

        localPreview.pause();
        localPreview.removeAttribute("src");
        localPreview.load();
        localPreview.hidden = true;

        if (videoObjectURL) {

            URL.revokeObjectURL(videoObjectURL);
            videoObjectURL = null;
        }

        if (!file) return;

        if (!/\.mp4$/i.test(file.name)) {

            alert("Please select an MP4 video.");

            this.value = "";

            return;
        }

        if (file.size > 200 * 1024 * 1024) {

            alert("Video size must not exceed 200 MB.");

            this.value = "";

            return;
        }

        videoObjectURL = URL.createObjectURL(file);

        localPreview.src = videoObjectURL;

        localPreview.hidden = false;
    });


    // ====================================
    // THUMBNAIL PREVIEW
    // ====================================

    const originalThumbnail =
        thumbnailPreview.getAttribute("src");

    thumbnailInput.addEventListener("change", function () {

        const file = this.files[0];

        if (imageObjectURL) {

            URL.revokeObjectURL(imageObjectURL);
            imageObjectURL = null;
        }

        if (originalThumbnail) {

            thumbnailPreview.src = originalThumbnail;
            thumbnailPreview.hidden = false;

        } else {

            thumbnailPreview.removeAttribute("src");
            thumbnailPreview.hidden = true;
        }

        if (!file) return;

        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if (!allowedTypes.includes(file.type)) {

            alert("Select a JPG, PNG or WebP image.");

            this.value = "";

            return;
        }

        if (file.size > 5 * 1024 * 1024) {

            alert("Thumbnail must not exceed 5 MB.");

            this.value = "";

            return;
        }

        imageObjectURL = URL.createObjectURL(file);

        thumbnailPreview.src = imageObjectURL;

        thumbnailPreview.hidden = false;
    });


    // ====================================
    // FORM SUBMISSION
    // ====================================

    form.addEventListener("submit", function (event) {

        const source = document.querySelector(
            'input[name="video_type"]:checked'
        )?.value;

        if (
            source === "youtube" &&
            !getYoutubeId(youtubeInput.value.trim())
        ) {

            event.preventDefault();

            alert("Please enter a valid YouTube video URL.");

            youtubeInput.focus();

            return;
        }

        localPreview.pause();

        saveButton.disabled = true;

        saveButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

        uploadMessage.hidden = false;
    });


    // ====================================
    // DELETE CONFIRMATION
    // ====================================

    document.querySelectorAll(".vm-delete-form")
        .forEach(function (deleteForm) {

            deleteForm.addEventListener(
                "submit",
                function (event) {

                    const confirmed = confirm(
                        "Are you sure you want to delete this video?\n\n" +
                        "This action cannot be undone."
                    );

                    if (!confirmed) {

                        event.preventDefault();
                    }
                }
            );
        });


    // ====================================
    // RESTORE BUTTON AFTER BACK NAVIGATION
    // ====================================

    const originalButtonText = saveButton.innerHTML;

    window.addEventListener("pageshow", function () {

        saveButton.disabled = false;

        saveButton.innerHTML = originalButtonText;

        uploadMessage.hidden = true;
    });


    // INITIALIZE

    updateVideoSource();

    console.log("ChordLine Video Management initialized.");

});