<?php

require_once __DIR__ . '/includes/audio-functions.php';

require_admin();

$page_title = 'Audio Management';

$active_page = 'audio.php';

$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search'])
    : '';

$search = mb_substr($search, 0, 200);

$filter = is_string($_GET['filter'] ?? null)
    ? $_GET['filter']
    : '';

$stats = get_audio_statistics();

$tracks = get_audio_tracks($search, $filter);

$flash = get_audio_flash();

require __DIR__ . '/includes/header.php';

?>


<!-- PAGE HEADING -->

<div class="audio-page-heading">

    <div>

        <h2>Audio Management</h2>

        <p>Manage songs, singles and album releases.</p>

    </div>

    <a href="<?= escape(admin_url('audio-add.php')); ?>"
       class="admin-btn admin-btn-primary">

        <i class="fa-solid fa-plus"></i>

        Add Audio Track

    </a>

</div>


<!-- FLASH MESSAGE -->

<?php if ($flash): ?>

    <div class="admin-alert <?= $flash['type'] === 'success'
        ? 'admin-alert-success'
        : 'admin-alert-error'; ?>">

        <?= escape($flash['message']); ?>

    </div>

<?php endif; ?>


<!-- AUDIO STATISTICS -->

<div class="audio-stats-grid">

    <?php

    $cards = [

        [
            'title' => 'Total Tracks',
            'value' => $stats['total'],
            'icon'  => 'fa-music'
        ],

        [
            'title' => 'Published',
            'value' => $stats['published'],
            'icon'  => 'fa-globe'
        ],

        [
            'title' => 'Drafts',
            'value' => $stats['drafts'],
            'icon'  => 'fa-file'
        ],

        [
            'title' => 'Featured',
            'value' => $stats['featured'],
            'icon'  => 'fa-star'
        ]

    ];

    ?>

    <?php foreach ($cards as $card): ?>

        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid <?= escape($card['icon']); ?>"></i>

            </div>

            <div class="stat-number">

                <?= number_format((int) $card['value']); ?>

            </div>

            <div class="stat-title">

                <?= escape($card['title']); ?>

            </div>

        </div>

    <?php endforeach; ?>

</div>


<!-- AUDIO MANAGEMENT TABLE -->

<section class="dashboard-section">

    <div class="admin-panel">

        <div class="audio-table-header">

            <div>

                <h3>All Audio Tracks</h3>

                <p><?= count($tracks); ?> tracks found</p>

            </div>

            <form method="GET"
                  action="<?= escape(admin_url('audio.php')); ?>"
                  class="audio-search-form">

                <input type="search"
                       name="search"
                       class="admin-input"
                       placeholder="Search songs..."
                       value="<?= escape($search); ?>">

                <select name="filter"
                        class="admin-input">

                    <option value="">All Tracks</option>

                    <option value="published"
                        <?= $filter === 'published' ? 'selected' : ''; ?>>

                        Published

                    </option>

                    <option value="draft"
                        <?= $filter === 'draft' ? 'selected' : ''; ?>>

                        Drafts

                    </option>

                    <option value="featured"
                        <?= $filter === 'featured' ? 'selected' : ''; ?>>

                        Featured

                    </option>

                </select>

                <button type="submit"
                        class="admin-btn admin-btn-primary"
                        aria-label="Search">

                    <i class="fa-solid fa-search"></i>

                </button>

                <a href="<?= escape(admin_url('audio.php')); ?>"
                   class="admin-btn admin-btn-outline">

                    Reset

                </a>

            </form>

        </div>


        <?php if (empty($tracks)): ?>

            <div class="empty-state">

                <div class="empty-state-icon">

                    <i class="fa-solid fa-music"></i>

                </div>

                <h3>No Audio Tracks Found</h3>

                <p>

                    Upload a new song or change your search filters.

                </p>

                <a href="<?= escape(admin_url('audio-add.php')); ?>"
                   class="admin-btn admin-btn-primary">

                    <i class="fa-solid fa-plus"></i>

                    Add Audio Track

                </a>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="admin-table audio-table">

                    <thead>

                        <tr>

                            <th>Track</th>

                            <th>Album</th>

                            <th>Duration</th>

                            <th>Release Date</th>

                            <th>Preview</th>

                            <th>Status</th>

                            <th>Featured</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($tracks as $track): ?>

                        <tr>

                            <!-- SONG INFORMATION -->

                            <td>

                                <div class="audio-track-info">

                                    <div class="audio-track-cover">

                                        <?php if (!empty($track['cover_image'])): ?>

                                            <img src="<?= escape(
                                                upload_url($track['cover_image'])
                                            ); ?>"
                                                 alt="Cover artwork"
                                                 loading="lazy">

                                        <?php else: ?>

                                            <i class="fa-solid fa-compact-disc"></i>

                                        <?php endif; ?>

                                    </div>

                                    <div>

                                        <strong>

                                            <?= escape($track['title']); ?>

                                        </strong>

                                        <small>

                                            <?= escape($track['artist']); ?>

                                        </small>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <?= escape($track['album'] ?: 'Single'); ?>

                            </td>


                            <td>

                                <?= escape(
                                    format_audio_duration($track['duration'])
                                ); ?>

                            </td>


                            <td>

                                <?= $track['release_date']
                                    ? escape(format_date($track['release_date']))
                                    : '—'; ?>

                            </td>


                            <!-- AUDIO PREVIEW -->

                            <td>

                                <audio controls
                                       preload="none"
                                       class="admin-audio-player">

                                    <source src="<?= escape(
                                        upload_url($track['audio_file'])
                                    ); ?>"
                                            type="audio/mpeg">

                                </audio>

                            </td>


                            <!-- PUBLISH STATUS -->

                            <td>

                                <form method="POST"
                                      action="<?= escape(
                                          admin_url('audio-status.php')
                                      ); ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= escape(admin_csrf_token()); ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $track['id']; ?>">

                                    <input type="hidden"
                                           name="field"
                                           value="status">

                                    <button type="submit"
                                            class="audio-status <?= $track['status']
                                                ? 'audio-published'
                                                : 'audio-draft'; ?>">

                                        <i class="fa-solid <?= $track['status']
                                            ? 'fa-circle-check'
                                            : 'fa-circle'; ?>"></i>

                                        <?= $track['status']
                                            ? 'Published'
                                            : 'Draft'; ?>

                                    </button>

                                </form>

                            </td>


                            <!-- FEATURED STATUS -->

                            <td>

                                <form method="POST"
                                      action="<?= escape(
                                          admin_url('audio-status.php')
                                      ); ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= escape(admin_csrf_token()); ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $track['id']; ?>">

                                    <input type="hidden"
                                           name="field"
                                           value="is_featured">

                                    <button type="submit"
                                            class="audio-feature-button <?= $track['is_featured']
                                                ? 'featured-active'
                                                : ''; ?>"
                                            title="Toggle featured status"
                                            aria-label="Toggle featured status"
                                            aria-pressed="<?= $track['is_featured']
                                                ? 'true'
                                                : 'false'; ?>">

                                        <i class="<?= $track['is_featured']
                                            ? 'fa-solid'
                                            : 'fa-regular'; ?> fa-star"></i>

                                    </button>

                                </form>

                            </td>


                            <!-- ACTION BUTTONS -->

                            <td>

                                <div class="audio-actions">

                                    <a href="<?= escape(
                                        admin_url(
                                            'audio-edit.php?id=' .
                                            (int) $track['id']
                                        )
                                    ); ?>"
                                       class="audio-action-btn audio-edit-btn"
                                       title="Edit track"
                                       aria-label="Edit track">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                    </a>


                                    <form method="POST"
                                          action="<?= escape(
                                              admin_url('audio-delete.php')
                                          ); ?>"
                                          data-confirm="Are you sure you want to permanently delete this audio track?">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= escape(admin_csrf_token()); ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $track['id']; ?>">

                                        <button type="submit"
                                                class="audio-action-btn audio-delete-btn"
                                                title="Delete track"
                                                aria-label="Delete track">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</section>

<script src="<?= escape(
    admin_url('assets/audio-admin.js')
); ?>"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>