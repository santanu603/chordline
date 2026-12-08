<?php

$is_edit = $is_edit ?? false;

$errors = $errors ?? [];

?>

<div class="admin-panel audio-form-panel">

    <form method="POST"
          enctype="multipart/form-data"
          class="admin-form"
          id="audio-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(admin_csrf_token()); ?>">

        <?php if ($is_edit): ?>

            <input type="hidden"
                   name="id"
                   value="<?= (int) $track['id']; ?>">

        <?php endif; ?>


        <?php if (!empty($errors)): ?>

            <div class="admin-alert admin-alert-error">

                <?php foreach ($errors as $error): ?>

                    <div><?= escape($error); ?></div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <!-- SONG INFORMATION -->

        <div class="audio-form-heading">

            <i class="fa-solid fa-music"></i>

            <h3>Song Information</h3>

        </div>


        <div class="form-grid">

            <div class="admin-form-group">

                <label for="title">Song Title *</label>

                <input type="text"
                       name="title"
                       id="title"
                       class="admin-input"
                       maxlength="200"
                       value="<?= escape($data['title']); ?>"
                       placeholder="Enter song title"
                       required>

            </div>


            <div class="admin-form-group">

                <label for="artist">Artist Name *</label>

                <input type="text"
                       name="artist"
                       id="artist"
                       class="admin-input"
                       maxlength="150"
                       value="<?= escape($data['artist']); ?>"
                       required>

            </div>


            <div class="admin-form-group">

                <label for="album">Album / Single Name</label>

                <input type="text"
                       name="album"
                       id="album"
                       class="admin-input"
                       maxlength="150"
                       value="<?= escape($data['album'] ?? ''); ?>"
                       placeholder="Enter album name">

            </div>


            <div class="admin-form-group">

                <label for="release_date">Release Date</label>

                <input type="date"
                       name="release_date"
                       id="release_date"
                       class="admin-input"
                       value="<?= escape($data['release_date'] ?? ''); ?>">

            </div>

        </div>


        <div class="admin-form-group">

            <label for="description">Song Description</label>

            <textarea name="description"
                      id="description"
                      class="admin-input"
                      maxlength="10000"
                      placeholder="Write something about this song..."><?= escape($data['description'] ?? ''); ?></textarea>

        </div>


        <!-- MEDIA UPLOADS -->

        <div class="audio-form-heading">

            <i class="fa-solid fa-cloud-arrow-up"></i>

            <h3>Audio & Artwork</h3>

        </div>


        <div class="form-grid">

            <!-- COVER ARTWORK -->

            <div class="admin-form-group">

                <label for="cover_image">Cover Artwork</label>

                <div class="media-upload-box">

                    <div class="cover-preview-box">

                        <img id="cover-preview"

                             <?php if (!empty($data['cover_image'])): ?>

                                 src="<?= escape(
                                     upload_url($data['cover_image'])
                                 ); ?>"

                             <?php else: ?>

                                 hidden

                             <?php endif; ?>

                             alt="Cover preview">

                        <div id="cover-placeholder"
                             <?= !empty($data['cover_image']) ? 'hidden' : ''; ?>>

                            <i class="fa-solid fa-image"></i>

                        </div>

                    </div>

                    <input type="file"
                           name="cover_image"
                           id="cover_image"
                           class="admin-input"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small>

                        JPG, PNG or WebP. Maximum 5 MB.

                    </small>

                    <?php if (
                        $is_edit &&
                        !empty($data['cover_image'])
                    ): ?>

                        <label class="audio-checkbox">

                            <input type="checkbox"
                                   name="remove_cover"
                                   value="1">

                            Remove existing cover

                        </label>

                    <?php endif; ?>

                </div>

            </div>


            <!-- MP3 UPLOAD -->

            <div class="admin-form-group">

                <label for="audio_file">

                    Audio File <?= $is_edit ? '' : '*'; ?>

                </label>

                <div class="media-upload-box">

                    <div class="audio-upload-icon">

                        <i class="fa-solid fa-file-audio"></i>

                    </div>

                    <input type="file"
                           name="audio_file"
                           id="audio_file"
                           class="admin-input"
                           accept=".mp3,audio/mpeg"
                           <?= $is_edit ? '' : 'required'; ?>>

                    <small>

                        MP3 format only. Maximum 50 MB.

                    </small>

                    <?php if ($is_edit): ?>

                        <small>

                            Leave empty to retain the current audio.

                        </small>

                    <?php endif; ?>

                    <audio id="audio-preview"
                           controls
                           preload="metadata"

                           <?php if (!empty($data['audio_file'])): ?>

                               src="<?= escape(
                                   upload_url($data['audio_file'])
                               ); ?>"

                           <?php else: ?>

                               hidden

                           <?php endif; ?>>

                    </audio>

                    <span id="audio-file-info"></span>

                </div>

            </div>

        </div>


        <div class="form-grid">

            <div class="admin-form-group">

                <label for="duration">

                    Duration (seconds)

                </label>

                <input type="number"
                       name="duration"
                       id="duration"
                       class="admin-input"
                       min="1"
                       max="86400"
                       value="<?= escape($data['duration'] ?? ''); ?>"
                       placeholder="Automatically detected">

                <small class="audio-help">

                    Detected from the selected MP3 when supported.

                </small>

            </div>


            <div class="admin-form-group">

                <label for="sort_order">Display Order</label>

                <input type="number"
                       name="sort_order"
                       id="sort_order"
                       class="admin-input"
                       min="0"
                       max="999999"
                       value="<?= escape($data['sort_order']); ?>">

                <small class="audio-help">

                    Lower numbers appear first.

                </small>

            </div>

        </div>


        <!-- PUBLISHING SETTINGS -->

        <div class="audio-form-heading">

            <i class="fa-solid fa-sliders"></i>

            <h3>Publishing Settings</h3>

        </div>


        <div class="audio-publish-settings">

            <label class="audio-checkbox">

                <input type="checkbox"
                       name="status"
                       value="1"
                       <?= (int) $data['status'] === 1 ? 'checked' : ''; ?>>

                <span>

                    <strong>Publish on Website</strong>

                    <small>

                        Make this track available on the public website.

                    </small>

                </span>

            </label>


            <label class="audio-checkbox">

                <input type="checkbox"
                       name="is_featured"
                       value="1"
                       <?= (int) $data['is_featured'] === 1 ? 'checked' : ''; ?>>

                <span>

                    <strong>Featured Track</strong>

                    <small>

                        Include this track in homepage featured music.

                    </small>

                </span>

            </label>

        </div>


        <div class="audio-form-actions">

            <button type="submit"
                    class="admin-btn admin-btn-primary"
                    id="audio-submit">

                <i class="fa-solid <?= $is_edit
                    ? 'fa-floppy-disk'
                    : 'fa-cloud-arrow-up'; ?>"></i>

                <?= $is_edit
                    ? 'Save Changes'
                    : 'Upload Audio Track'; ?>

            </button>

            <a href="<?= escape(admin_url('audio.php')); ?>"
               class="admin-btn admin-btn-outline">

                Cancel

            </a>

        </div>

    </form>

</div>

<script src="<?= escape(
    admin_url('assets/audio-admin.js')
); ?>"></script>