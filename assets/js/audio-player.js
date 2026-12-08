document.addEventListener("DOMContentLoaded", function () {

    const tracks = document.querySelectorAll(".music-track");

    let currentAudio = null;
    let globalVolume = 0.8;
    let globalMuted = false;

    const allAudio = document.querySelectorAll(".music-audio");

    function formatTime(seconds) {

        if (!Number.isFinite(seconds)) return "0:00";

        const minutes = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);

        return minutes + ":" + String(secs).padStart(2, "0");
    }

    tracks.forEach(function (card) {

        const audio = card.querySelector(".music-audio");

        const playButtons = card.querySelectorAll(
            ".music-play-button, .cover-play-button"
        );

        const seek = card.querySelector(".music-seek");
        const volume = card.querySelector(".music-volume");
        const muteButton = card.querySelector(".music-mute-button");

        const currentTime = card.querySelector(".music-current-time");
        const totalTime = card.querySelector(".music-total-time");

        const waveform = card.querySelector(".waveform-bars");
        const errorBox = card.querySelector(".music-player-error");

        if (!audio) return;

        audio.volume = globalVolume;
        audio.muted = globalMuted;

        // GENERATE WAVEFORM

        waveform.innerHTML = "";

        for (let i = 0; i < 80; i++) {

            const bar = document.createElement("span");

            bar.className = "waveform-bar";

            bar.style.height = (
                15 + Math.abs(
                    Math.sin(i * 1.7) *
                    Math.cos(i * 0.31)
                ) * 85
            ) + "%";

            waveform.appendChild(bar);
        }

        const bars = waveform.querySelectorAll(".waveform-bar");

        // UPDATE PLAY AND PAUSE BUTTONS

        function updateButtons() {

            const playing = !audio.paused && !audio.ended;

            card.classList.toggle("is-playing", playing);

            playButtons.forEach(function (button) {

                button.innerHTML = playing
                    ? '<i class="fa-solid fa-pause"></i>'
                    : '<i class="fa-solid fa-play"></i>';

                button.setAttribute(
                    "aria-label",
                    playing ? "Pause track" : "Play track"
                );
            });
        }

        // RED PLAY BUTTONS

        playButtons.forEach(function (button) {

            button.onclick = function (event) {

                event.preventDefault();
                event.stopPropagation();

                if (errorBox) {
                    errorBox.hidden = true;
                }

                if (!audio.paused) {

                    audio.pause();

                } else {

                    allAudio.forEach(function (otherAudio) {

                        if (otherAudio !== audio) {
                            otherAudio.pause();
                        }
                    });

                    currentAudio = audio;

                    audio.play().catch(function (error) {

                        console.error("Playback failed:", error);

                        if (error.name === "AbortError") return;

                        if (errorBox) {
                            errorBox.textContent = error.message;
                            errorBox.hidden = false;
                        }

                        updateButtons();
                    });
                }
            };
        });

        // SYNCHRONIZE PLAYER STATE

        audio.addEventListener("play", updateButtons);
        audio.addEventListener("playing", updateButtons);
        audio.addEventListener("pause", updateButtons);

        audio.addEventListener("ended", function () {

            audio.currentTime = 0;

            updateButtons();
            updateProgress();
        });

        // UPDATE WAVEFORM AND TIME

        function updateProgress() {

            const duration = Number.isFinite(audio.duration)
                ? audio.duration
                : Number(audio.dataset.duration) || 0;

            const percentage = duration > 0
                ? (audio.currentTime / duration) * 100
                : 0;

            seek.value = percentage;

            currentTime.textContent = formatTime(audio.currentTime);
            totalTime.textContent = formatTime(duration);

            bars.forEach(function (bar, index) {

                bar.classList.toggle(
                    "played",
                    index < (percentage / 100) * bars.length
                );
            });
        }

        audio.addEventListener("loadedmetadata", updateProgress);
        audio.addEventListener("durationchange", updateProgress);
        audio.addEventListener("timeupdate", updateProgress);

        // SEEK CONTROL

        seek.addEventListener("input", function () {

            if (Number.isFinite(audio.duration)) {

                audio.currentTime =
                    (Number(this.value) / 100) * audio.duration;

                updateProgress();
            }
        });

        // GLOBAL VOLUME AND MUTE

        function syncVolume() {

            allAudio.forEach(function (item) {

                item.volume = globalVolume;
                item.muted = globalMuted;
            });

            document.querySelectorAll(".music-volume")
                .forEach(function (slider) {

                    slider.value = globalMuted ? 0 : globalVolume;

                    const percent = Number(slider.value) * 100;

                    slider.style.background =
                        `linear-gradient(to right,
                        #d90429 ${percent}%,
                        #444444 ${percent}%)`;
                });

            document.querySelectorAll(".music-mute-button")
                .forEach(function (button) {

                    const muted = globalMuted || globalVolume === 0;

                    button.innerHTML = muted
                        ? '<i class="fa-solid fa-volume-xmark"></i>'
                        : '<i class="fa-solid fa-volume-high"></i>';

                    button.setAttribute(
                        "aria-label",
                        muted ? "Unmute" : "Mute"
                    );
                });
        }

        volume.addEventListener("input", function () {

            globalVolume = Number(this.value);
            globalMuted = false;

            syncVolume();
        });

        muteButton.addEventListener("click", function () {

            if (globalVolume === 0) {

                globalVolume = 0.8;
                globalMuted = false;

            } else {

                globalMuted = !globalMuted;
            }

            syncVolume();
        });

        // AUDIO ERROR

        audio.addEventListener("error", function () {

            updateButtons();

            if (errorBox) {

                errorBox.textContent =
                    "Unable to load the audio file.";

                errorBox.hidden = false;
            }
        });

        updateButtons();
        updateProgress();
        syncVolume();

    });

    // LIVE SEARCH

    const search = document.getElementById("music-search");
    const resultCount = document.getElementById("music-result-count");
    const noResults = document.getElementById("music-no-results");
    const clearSearch = document.getElementById("music-clear-search");

    function filterTracks() {

        const keyword = (search?.value || "").trim().toLowerCase();

        let count = 0;

        tracks.forEach(function (card) {

            const text = (card.dataset.search || "").toLowerCase();

            const match = text.includes(keyword);

            card.hidden = !match;

            if (match) {

                count++;

            } else {

                card.querySelector(".music-audio")?.pause();
            }
        });

        if (resultCount) {

            resultCount.textContent =
                count + (count === 1 ? " Track" : " Tracks");
        }

        if (noResults) {

            noResults.hidden = count !== 0;
        }
    }

    search?.addEventListener("input", filterTracks);

    clearSearch?.addEventListener("click", function () {

        search.value = "";
        filterTracks();
        search.focus();
    });

    // HOMEPAGE TRACK LINK

    if (/^#track-\d+$/.test(window.location.hash)) {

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

    console.log("ChordLine Audio Player V2 initialized.");

});