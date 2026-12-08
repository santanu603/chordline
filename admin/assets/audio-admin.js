document.addEventListener("DOMContentLoaded", function () {

    const coverInput = document.getElementById("cover_image");

    const coverPreview = document.getElementById("cover-preview");

    const coverPlaceholder = document.getElementById(
        "cover-placeholder"
    );

    const audioInput = document.getElementById("audio_file");

    const audioPreview = document.getElementById("audio-preview");

    const durationInput = document.getElementById("duration");

    const audioFileInfo = document.getElementById("audio-file-info");

    const audioForm = document.getElementById("audio-form");

    const submitButton = document.getElementById("audio-submit");

    let coverObjectURL = null;

    let audioObjectURL = null;

    const originalCover = coverPreview?.getAttribute("src") || "";

    const originalAudio = audioPreview?.getAttribute("src") || "";

    const originalDuration = durationInput?.value || "";


    // ====================================
    // COVER IMAGE PREVIEW
    // ====================================

    function resetCoverPreview() {

        if (coverObjectURL) {

            URL.revokeObjectURL(coverObjectURL);

            coverObjectURL = null;

        }

        if (!coverPreview) return;

        if (originalCover) {

            coverPreview.src = originalCover;

            coverPreview.hidden = false;

            if (coverPlaceholder) {
                coverPlaceholder.hidden = true;
            }

        } else {

            coverPreview.removeAttribute("src");

            coverPreview.hidden = true;

            if (coverPlaceholder) {
                coverPlaceholder.hidden = false;
            }

        }

    }

    coverInput?.addEventListener("change", function () {

        resetCoverPreview();

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [

            "image/jpeg",

            "image/png",

            "image/webp"

        ];

        if (!allowedTypes.includes(file.type)) {

            alert("Please select a JPG, PNG or WebP image.");

            this.value = "";

            return;

        }

        if (file.size > 5 * 1024 * 1024) {

            alert("Cover image must not exceed 5 MB.");

            this.value = "";

            return;

        }

        coverObjectURL = URL.createObjectURL(file);

        if (coverPreview) {

            coverPreview.src = coverObjectURL;

            coverPreview.hidden = false;

        }

        if (coverPlaceholder) {

            coverPlaceholder.hidden = true;

        }

    });


    // ====================================
    // AUDIO FILE PREVIEW
    // ====================================

    function resetAudioPreview() {

        if (audioPreview) {

            audioPreview.pause();

            audioPreview.removeAttribute("src");

            audioPreview.load();

        }

        if (audioObjectURL) {

            URL.revokeObjectURL(audioObjectURL);

            audioObjectURL = null;

        }

        if (durationInput) {

            durationInput.value = originalDuration;

        }

        if (audioFileInfo) {

            audioFileInfo.textContent = "";

        }

        if (audioPreview && originalAudio) {

            audioPreview.src = originalAudio;

            audioPreview.hidden = false;

            audioPreview.load();

        } else if (audioPreview) {

            audioPreview.hidden = true;

        }

    }

    audioInput?.addEventListener("change", function () {

        resetAudioPreview();

        const file = this.files[0];

        if (!file) return;

        if (!file.name.toLowerCase().endsWith(".mp3")) {

            alert("Please select an MP3 audio file.");

            this.value = "";

            return;

        }

        if (file.size > 50 * 1024 * 1024) {

            alert("Audio file must not exceed 50 MB.");

            this.value = "";

            return;

        }

        audioObjectURL = URL.createObjectURL(file);

        if (durationInput) {

            durationInput.value = "";

        }

        if (audioPreview) {

            audioPreview.src = audioObjectURL;

            audioPreview.hidden = false;

            audioPreview.load();

        }

        if (audioFileInfo) {

            const sizeMB = (
                file.size / (1024 * 1024)
            ).toFixed(2);

            audioFileInfo.textContent =

                file.name + " | " + sizeMB + " MB";

        }

    });


    // ====================================
    // AUTOMATIC DURATION DETECTION
    // ====================================

    audioPreview?.addEventListener(
        "loadedmetadata",
        function () {

            if (
                audioObjectURL &&
                Number.isFinite(this.duration) &&
                this.duration > 0 &&
                durationInput
            ) {

                durationInput.value = Math.round(this.duration);

            }

        }
    );

    audioPreview?.addEventListener("error", function () {

        if (audioObjectURL && audioFileInfo) {

            audioFileInfo.textContent =

                "Preview unavailable. Enter the duration manually.";

        }

    });


    // ====================================
    // PLAY ONLY ONE AUDIO TRACK AT A TIME
    // ====================================

    const audioPlayers = document.querySelectorAll("audio");

    audioPlayers.forEach(function (player) {

        player.addEventListener("play", function () {

            audioPlayers.forEach(function (otherPlayer) {

                if (otherPlayer !== player) {

                    otherPlayer.pause();

                }

            });

        });

    });


    // ====================================
    // PREVENT DUPLICATE SUBMISSIONS
    // ====================================

    let submitting = false;

    audioForm?.addEventListener("submit", function (event) {

        if (submitting) {

            event.preventDefault();

            return;

        }

        submitting = true;

        if (submitButton) {

            submitButton.disabled = true;

            submitButton.innerHTML =

                '<i class="fa-solid fa-spinner fa-spin"></i> ' +

                'Processing... Please wait';

        }

    });


    // Restore button when returning through browser history.

    window.addEventListener("pageshow", function (event) {

        if (event.persisted && submitting) {

            window.location.reload();

        }

    });

});