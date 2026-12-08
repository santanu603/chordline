<?php

$track_id = (int) $track['id'];

$track_number = $track_number ?? 1;

$track_title = $track['title'];

$track_artist = $track['artist'] ?: SITE_NAME;

$track_album = $track['album'] ?: 'Single';

$track_duration = (int) ($track['duration'] ?? 0);

$track_cover = !empty($track['cover_image'])
    ? upload_url($track['cover_image'])
    : '';

$audio_path = str_replace('\\', '/', $track['audio_file']);

$audio_path = ltrim($audio_path, '/');

$audio_path = preg_replace('#^uploads/#i', '', $audio_path);

$track_audio = upload_url($audio_path);

$search_text = implode(' ', [
    $track_title,
    $track_artist,
    $track_album
]);

$duration_text = $track_duration > 0
    ? sprintf(
        '%d:%02d',
        intdiv($track_duration, 60),
        $track_duration % 60
    )
    : '0:00';

?>

<article class="music-track"
         id="track-<?= $track_id; ?>"
         data-track-id="<?= $track_id; ?>"
         data-search="<?= escape($search_text); ?>">

    <!-- ALBUM ARTWORK -->

    <div class="music-cover">

        <?php if ($track_cover): ?>

            <img src="<?= escape($track_cover); ?>"
                 alt="<?= escape($track_title); ?> artwork"
                 loading="lazy">

        <?php else: ?>

            <div class="music-cover-placeholder">

                <i class="fa-solid fa-compact-disc"></i>

                <span>CHORDLINE</span>

            </div>

        <?php endif; ?>

        <div class="music-cover-overlay">

            <button type="button"
                class="music-play-button"
                aria-label="Play <?= escape($track_title); ?>">

            <i class="fa-solid fa-play"></i>

        </button>

        </div>

        <?php if ((int) $track['is_featured'] === 1): ?>

            <span class="music-featured-label">

                <i class="fa-solid fa-star"></i>

                Featured

            </span>

        <?php endif; ?>

    </div>


    <!-- TRACK CONTENT -->

    <div class="music-track-content">

        <div class="music-track-header">

            <div class="music-track-info">

                <span class="music-track-number">

                    TRACK <?= str_pad(
                        (string) $track_number,
                        2,
                        '0',
                        STR_PAD_LEFT
                    ); ?>

                </span>

                <h2 class="music-track-title">

                    <?= escape($track_title); ?>

                </h2>

                <div class="music-track-meta">

                    <span>

                        <i class="fa-solid fa-microphone"></i>

                        <?= escape($track_artist); ?>

                    </span>

                    <span>

                        <i class="fa-solid fa-compact-disc"></i>

                        <?= escape($track_album); ?>

                    </span>

                    <?php if (!empty($track['release_date'])): ?>

                        <span>

                            <i class="fa-regular fa-calendar"></i>

                            <?= escape(
                                format_date($track['release_date'])
                            ); ?>

                        </span>

                    <?php endif; ?>

                </div>

            </div>


            <button type="button"
                    class="music-play-button"
                    aria-label="Play <?= escape($track_title); ?>">

                <i class="fa-solid fa-play"></i>

            </button>

        </div>


        <!-- SONG DESCRIPTION -->

        <?php if (!empty($track['description'])): ?>

            <p class="music-description">

                <?= nl2br(escape($track['description'])); ?>

            </p>

        <?php endif; ?>


        <!-- CUSTOM PLAYER -->

        <div class="music-player">

            <audio class="music-audio"
                id="audio-<?= $track_id; ?>"
                src="<?= escape($track_audio); ?>"
                preload="metadata"
                data-duration="<?= $track_duration; ?>">
            </audio>


            <!-- WAVEFORM PROGRESS -->

            <div class="music-waveform">

                <div class="waveform-bars"
                     aria-hidden="true">

                </div>

                <input type="range"
                       class="music-seek"
                       min="0"
                       max="100"
                       step="0.1"
                       value="0"
                       aria-label="Seek <?= escape($track_title); ?>">

            </div>


            <!-- PLAYER CONTROLS -->

            <div class="music-player-controls">

                <div class="music-time">

                    <span class="music-current-time">

                        0:00

                    </span>

                    <span class="music-time-divider">/</span>

                    <span class="music-total-time">

                        <?= escape($duration_text); ?>

                    </span>

                </div>


                <div class="music-playing-indicator">

                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>

                    <small>Now Playing</small>

                </div>


                <div class="music-volume-controls">

                    <button type="button"
                            class="music-mute-button"
                            aria-label="Mute">

                        <i class="fa-solid fa-volume-high"></i>

                    </button>

                    <input type="range"
                           class="music-volume"
                           min="0"
                           max="1"
                           step="0.01"
                           value="0.8"
                           aria-label="Volume">

                </div>

            </div>

            <p class="music-player-error"
               role="status"
               hidden></p>

        </div>

    </div>

</article>