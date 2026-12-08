<?php

require_once __DIR__ . '/includes/auth.php';

require_admin();

require_once __DIR__ . '/includes/video-functions.php';

$page_title = 'Video Management';
$active_page = 'video';

$errors = [];


// ========================================
// DEFAULT FORM DATA
// ========================================

$data = [
    'id' => 0,
    'title' => '',
    'description' => '',
    'video_type' => 'upload',
    'video_file' => null,
    'youtube_url' => '',
    'thumbnail' => null,
    'release_date' => '',
    'is_featured' => 0,
    'status' => 1,
    'sort_order' => 0
];


// ========================================
// REDIRECT HELPER
// ========================================

function video_redirect($message)
{
    header(
        'Location: ' .
        site_url('admin/video.php?message=' . $message)
    );

    exit;
}


// ========================================
// PROCESS FORM REQUEST
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST)) {

        http_response_code(413);

        exit('Upload request is too large. Check php.ini.');
    }

    // Validate CSRF token.

    if (!hash_equals(
        (string) admin_csrf_token(),
        (string) ($_POST['csrf_token'] ?? '')
    )) {

        http_response_code(403);

        exit('Invalid security token.');
    }

    $action = $_POST['action'] ?? '';

    $id = max(0, (int) ($_POST['id'] ?? 0));


    // ====================================
    // DELETE VIDEO
    // ====================================

    if ($action === 'delete') {

        $video = db_fetch_one(
            "SELECT * FROM videos WHERE id = ?",
            [$id]
        );

        if ($video) {

            db_execute(
                "DELETE FROM videos WHERE id = ?",
                [$id]
            );

            try {

                video_cleanup_file($video['video_file']);
                video_cleanup_file($video['thumbnail']);

            } catch (Throwable $e) {

                error_log($e->getMessage());
            }
        }

        video_redirect('deleted');
    }


    // ====================================
    // CHANGE PUBLISH STATUS
    // ====================================

    if ($action === 'toggle-status') {

        db_execute(
            "UPDATE videos
             SET status = IF(status = 1, 0, 1)
             WHERE id = ?",
            [$id]
        );

        video_redirect('status-updated');
    }


    // ====================================
    // CHANGE FEATURED STATUS
    // ====================================

    if ($action === 'toggle-featured') {

        db_execute(
            "UPDATE videos
             SET is_featured = IF(is_featured = 1, 0, 1)
             WHERE id = ?",
            [$id]
        );

        video_redirect('featured-updated');
    }


    // ====================================
    // ADD OR UPDATE VIDEO
    // ====================================

    if ($action === 'save') {

        $existing = null;

        if ($id > 0) {

            $existing = db_fetch_one(
                "SELECT * FROM videos WHERE id = ?",
                [$id]
            );

            if (!$existing) {

                http_response_code(404);

                exit('Video not found.');
            }
        }

        $data = array_merge($data, $existing ?: []);

        $data['id'] = $id;

        $data['title'] = trim($_POST['title'] ?? '');

        $data['description'] = trim(
            $_POST['description'] ?? ''
        );

        $data['video_type'] = $_POST['video_type'] ?? '';

        $data['youtube_url'] = trim(
            $_POST['youtube_url'] ?? ''
        );

        $data['release_date'] = trim(
            $_POST['release_date'] ?? ''
        );

        $data['is_featured'] =
            isset($_POST['is_featured']) ? 1 : 0;

        $data['status'] =
            isset($_POST['status']) ? 1 : 0;

        $data['sort_order'] = max(
            0,
            min(999999, (int) ($_POST['sort_order'] ?? 0))
        );


        // VALIDATE FORM DATA

        if (
            $data['title'] === '' ||
            mb_strlen($data['title']) > 200
        ) {

            $errors[] = 'Enter a valid video title.';
        }

        if (mb_strlen($data['description']) > 10000) {

            $errors[] = 'Description is too long.';
        }

        if (!in_array(
            $data['video_type'],
            ['upload', 'youtube'],
            true
        )) {

            $errors[] = 'Select a valid video type.';
        }

        if (!video_valid_date($data['release_date'])) {

            $errors[] = 'Invalid release date.';
        }

        $youtube_id = null;

        if ($data['video_type'] === 'youtube') {

            $youtube_id = video_youtube_id(
                $data['youtube_url']
            );

            if (!$youtube_id) {

                $errors[] = 'Enter a valid YouTube video URL.';
            }
        }

        if (
            $data['video_type'] === 'upload' &&
            !video_has_upload('video_file') &&
            empty($existing['video_file'])
        ) {

            $errors[] = 'Please select an MP4 video.';
        }


        // SAVE VIDEO AND THUMBNAIL

        if (empty($errors)) {

            $new_files = [];

            $video_file = $existing['video_file'] ?? null;

            $thumbnail = $existing['thumbnail'] ?? null;

            $youtube_url = null;

            try {

                if ($data['video_type'] === 'upload') {

                    if (video_has_upload('video_file')) {

                        $video_file = video_upload_file(
                            'video_file',
                            'video'
                        );

                        $new_files[] = $video_file;
                    }

                } else {

                    $video_file = null;

                    $youtube_url =
                        'https://www.youtube.com/watch?v=' .
                        $youtube_id;
                }

                if (video_has_upload('thumbnail')) {

                    $thumbnail = video_upload_file(
                        'thumbnail',
                        'thumbnail'
                    );

                    $new_files[] = $thumbnail;
                }

                $params = [
                    $data['title'],
                    $data['description'] ?: null,
                    $data['video_type'],
                    $video_file,
                    $youtube_url,
                    $thumbnail,
                    $data['release_date'] ?: null,
                    $data['is_featured'],
                    $data['status'],
                    $data['sort_order']
                ];


                // UPDATE EXISTING VIDEO

                if ($id > 0) {

                    $params[] = $id;

                    db_execute(

                        "UPDATE videos SET
                            title = ?,
                            description = ?,
                            video_type = ?,
                            video_file = ?,
                            youtube_url = ?,
                            thumbnail = ?,
                            release_date = ?,
                            is_featured = ?,
                            status = ?,
                            sort_order = ?
                         WHERE id = ?",

                        $params
                    );


                // INSERT NEW VIDEO

                } else {

                    db_execute(

                        "INSERT INTO videos (
                            title,
                            description,
                            video_type,
                            video_file,
                            youtube_url,
                            thumbnail,
                            release_date,
                            is_featured,
                            status,
                            sort_order
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",

                        $params
                    );
                }

            } catch (Throwable $e) {

                foreach ($new_files as $file) {

                    video_delete_file($file);
                }

                error_log($e->getMessage());

                $errors[] = $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Unable to save the video. Please try again.';
            }


            // REMOVE REPLACED FILES AFTER DATABASE SAVE

            if (empty($errors)) {

                try {

                    if (
                        !empty($existing['video_file']) &&
                        $existing['video_file'] !== $video_file
                    ) {

                        video_cleanup_file(
                            $existing['video_file']
                        );
                    }

                    if (
                        !empty($existing['thumbnail']) &&
                        $existing['thumbnail'] !== $thumbnail
                    ) {

                        video_cleanup_file(
                            $existing['thumbnail']
                        );
                    }

                } catch (Throwable $e) {

                    error_log($e->getMessage());
                }

                video_redirect(
                    $id > 0 ? 'updated' : 'added'
                );
            }
        }
    }
}


// ========================================
// LOAD VIDEO FOR EDITING
// ========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {

    $edit_id = max(0, (int) $_GET['edit']);

    $edit_video = db_fetch_one(
        "SELECT * FROM videos WHERE id = ?",
        [$edit_id]
    );

    if ($edit_video) {

        $data = array_merge($data, $edit_video);

    } else {

        $errors[] = 'Video not found.';
    }
}

$is_edit = (int) $data['id'] > 0;


// ========================================
// VIDEO STATISTICS
// ========================================

$stats = db_fetch_one(

    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 1), 0) AS published,
        COALESCE(SUM(status = 0), 0) AS drafts,
        COALESCE(SUM(is_featured = 1 AND status = 1), 0)
            AS featured
     FROM videos"
);


// ========================================
// SEARCH AND FILTER
// ========================================

$search = trim($_GET['search'] ?? '');

$filter_type = $_GET['type'] ?? '';

$filter_status = $_GET['status'] ?? '';

$sql = "SELECT * FROM videos WHERE 1 = 1";

$params = [];

if ($search !== '') {

    $sql .= " AND title LIKE ?";

    $params[] = '%' . $search . '%';
}

if (in_array($filter_type, ['upload', 'youtube'], true)) {

    $sql .= " AND video_type = ?";

    $params[] = $filter_type;
}

if (in_array($filter_status, ['0', '1'], true)) {

    $sql .= " AND status = ?";

    $params[] = (int) $filter_status;
}

$sql .= " ORDER BY sort_order ASC, id DESC";

$videos = db_fetch_all($sql, $params);


// ========================================
// SUCCESS MESSAGES
// ========================================

$messages = [
    'added' => 'Video added successfully.',
    'updated' => 'Video updated successfully.',
    'deleted' => 'Video deleted successfully.',
    'status-updated' => 'Publishing status updated.',
    'featured-updated' => 'Featured status updated.'
];

$success = $messages[$_GET['message'] ?? ''] ?? '';

require __DIR__ . '/includes/header.php';

?>

<link rel="stylesheet"
      href="<?= escape(site_url('admin/assets/video-admin.css')); ?>">

<div class="vm-page">

    <!-- PAGE HEADING -->

    <div class="vm-heading">

        <div>

            <span class="vm-label">MEDIA MANAGEMENT</span>

            <h1>Video Management</h1>

            <p>
                Manage music videos, live performances
                and studio recordings.
            </p>

        </div>

        <a href="<?= escape(site_url('admin/video.php#video-form')); ?>"
           class="vm-btn">

            <i class="fa-solid fa-plus"></i>
            Add Video

        </a>

    </div>


    <!-- STATISTICS -->

    <div class="vm-stats">

        <?php

        $stat_cards = [
            ['Total Videos', 'total', 'fa-video'],
            ['Published', 'published', 'fa-circle-check'],
            ['Drafts', 'drafts', 'fa-file'],
            ['Featured', 'featured', 'fa-star']
        ];

        ?>

        <?php foreach ($stat_cards as $stat): ?>

            <div class="vm-stat">

                <div class="vm-stat-icon">

                    <i class="fa-solid <?= escape($stat[2]); ?>"></i>

                </div>

                <div>

                    <strong>
                        <?= (int) $stats[$stat[1]]; ?>
                    </strong>

                    <span><?= escape($stat[0]); ?></span>

                </div>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if ($success): ?>

        <div class="vm-alert vm-alert-success">

            <i class="fa-solid fa-circle-check"></i>

            <?= escape($success); ?>

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGES -->

    <?php if ($errors): ?>

        <div class="vm-alert vm-alert-error">

            <?php foreach ($errors as $error): ?>

                <p><?= escape($error); ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <!-- ADD / EDIT VIDEO FORM -->

    <section class="vm-panel" id="video-form">

        <div class="vm-panel-heading">

            <h2>

                <i class="fa-solid fa-film"></i>

                <?= $is_edit ? 'Edit Video' : 'Add New Video'; ?>

            </h2>

            <?php if ($is_edit): ?>

                <a href="<?= escape(site_url('admin/video.php')); ?>"
                   class="vm-btn vm-btn-outline">

                    Cancel Edit

                </a>

            <?php endif; ?>

        </div>


        <form method="POST"
              action="<?= escape(site_url('admin/video.php')); ?>"
              enctype="multipart/form-data"
              id="vm-upload-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(admin_csrf_token()); ?>">

            <input type="hidden"
                   name="action"
                   value="save">

            <input type="hidden"
                   name="id"
                   value="<?= (int) $data['id']; ?>">


            <!-- VIDEO SOURCE SELECTION -->

            <div class="vm-source-grid">

                <label class="vm-source-card">

                    <input type="radio"
                           name="video_type"
                           value="upload"
                           <?= $data['video_type'] === 'upload'
                               ? 'checked' : ''; ?>>

                    <i class="fa-solid fa-file-video"></i>

                    <strong>Upload MP4 Video</strong>

                    <span>Upload directly from your computer</span>

                </label>

                <label class="vm-source-card">

                    <input type="radio"
                           name="video_type"
                           value="youtube"
                           <?= $data['video_type'] === 'youtube'
                               ? 'checked' : ''; ?>>

                    <i class="fa-brands fa-youtube"></i>

                    <strong>YouTube Video</strong>

                    <span>Use an existing YouTube video link</span>

                </label>

            </div>


            <div class="vm-form-grid">

                <!-- VIDEO TITLE -->

                <div class="vm-field vm-full">

                    <label for="vm-title">Video Title *</label>

                    <input type="text"
                           id="vm-title"
                           name="title"
                           maxlength="200"
                           required
                           placeholder="Enter video title"
                           value="<?= escape($data['title']); ?>">

                </div>


                <!-- MP4 FILE -->

                <div class="vm-field vm-full"
                     id="vm-upload-section">

                    <label for="vm-video-file">
                        Select MP4 Video
                    </label>

                    <div class="vm-upload-box">

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        <input type="file"
                               name="video_file"
                               id="vm-video-file"
                               accept="video/mp4,.mp4">

                        <small>MP4 format only. Maximum 200 MB.</small>

                    </div>

                    <?php if (!empty($data['video_file'])): ?>

                        <video class="vm-video-preview"
                               controls
                               preload="none"
                               src="<?= escape(
                                   upload_url($data['video_file'])
                               ); ?>">
                        </video>

                        <small>
                            Leave empty to keep the existing video.
                        </small>

                    <?php endif; ?>

                    <video id="vm-local-preview"
                           class="vm-video-preview"
                           controls
                           preload="metadata"
                           hidden>
                    </video>

                </div>


                <!-- YOUTUBE URL -->

                <div class="vm-field vm-full"
                     id="vm-youtube-section">

                    <label for="vm-youtube-url">
                        YouTube Video URL
                    </label>

                    <input type="url"
                           id="vm-youtube-url"
                           name="youtube_url"
                           maxlength="500"
                           placeholder="https://www.youtube.com/watch?v=..."
                           value="<?= escape($data['youtube_url']); ?>">

                    <small>
                        Supports standard YouTube, Shorts
                        and youtu.be links.
                    </small>

                    <img id="vm-youtube-preview"
                         class="vm-thumbnail-preview"
                         alt="YouTube thumbnail preview"
                         hidden>

                </div>


                <!-- THUMBNAIL -->

                <div class="vm-field vm-full">

                    <label for="vm-thumbnail">
                        Custom Video Thumbnail
                    </label>

                    <div class="vm-upload-box">

                        <i class="fa-solid fa-image"></i>

                        <input type="file"
                               name="thumbnail"
                               id="vm-thumbnail"
                               accept="image/jpeg,image/png,image/webp">

                        <small>
                            JPG, PNG or WebP. Maximum 5 MB.
                        </small>

                    </div>

                    <img id="vm-thumbnail-preview"
                         class="vm-thumbnail-preview"
                         alt="Custom video thumbnail"
                         <?php if (!empty($data['thumbnail'])): ?>
                             src="<?= escape(
                                 upload_url($data['thumbnail'])
                             ); ?>"
                         <?php else: ?>
                             hidden
                         <?php endif; ?>>

                </div>


                <!-- DESCRIPTION -->

                <div class="vm-field vm-full">

                    <label for="vm-description">
                        Video Description
                    </label>

                    <textarea id="vm-description"
                              name="description"
                              maxlength="10000"
                              rows="5"
                              placeholder="Write something about this video..."><?= escape($data['description']); ?></textarea>

                </div>


                <!-- RELEASE DATE -->

                <div class="vm-field">

                    <label for="vm-release-date">
                        Release Date
                    </label>

                    <input type="date"
                           name="release_date"
                           id="vm-release-date"
                           value="<?= escape($data['release_date']); ?>">

                </div>


                <!-- SORT ORDER -->

                <div class="vm-field">

                    <label for="vm-sort-order">
                        Sort Order
                    </label>

                    <input type="number"
                           name="sort_order"
                           id="vm-sort-order"
                           min="0"
                           max="999999"
                           value="<?= (int) $data['sort_order']; ?>">

                    <small>
                        Lower numbers appear first.
                    </small>

                </div>

            </div>


            <!-- PUBLISHING OPTIONS -->

            <div class="vm-options">

                <label class="vm-checkbox">

                    <input type="checkbox"
                           name="status"
                           value="1"
                           <?= (int) $data['status'] === 1
                               ? 'checked' : ''; ?>>

                    <span>

                        <strong>Publish Video</strong>

                        <small>Display on the public website</small>

                    </span>

                </label>

                <label class="vm-checkbox">

                    <input type="checkbox"
                           name="is_featured"
                           value="1"
                           <?= (int) $data['is_featured'] === 1
                               ? 'checked' : ''; ?>>

                    <span>

                        <strong>Featured Video</strong>

                        <small>Prioritize on the homepage</small>

                    </span>

                </label>

            </div>


            <!-- UPLOAD PROGRESS MESSAGE -->

            <div id="vm-upload-message"
                 class="vm-upload-message"
                 role="status"
                 hidden>

                <i class="fa-solid fa-spinner fa-spin"></i>

                Saving video. Please wait and do not close this page.

            </div>


            <!-- SUBMIT BUTTON -->

            <div class="vm-form-actions">

                <button type="submit"
                        class="vm-btn"
                        id="vm-save-button">

                    <i class="fa-solid fa-floppy-disk"></i>

                    <?= $is_edit ? 'Update Video' : 'Save Video'; ?>

                </button>

                <a href="<?= escape(site_url('admin/video.php')); ?>"
                   class="vm-btn vm-btn-outline">

                    Cancel

                </a>

            </div>

        </form>

    </section>


    <!-- ALL VIDEOS -->

    <section class="vm-panel">

        <div class="vm-panel-heading">

            <h2>

                <i class="fa-solid fa-list"></i>

                All Videos

            </h2>

            <span><?= count($videos); ?> Videos</span>

        </div>


        <!-- SEARCH AND FILTER -->

        <form method="GET" class="vm-filter">

            <input type="search"
                   name="search"
                   placeholder="Search video title..."
                   aria-label="Search video title"
                   value="<?= escape($search); ?>">

            <select name="type" aria-label="Video type">

                <option value="">All Types</option>

                <option value="upload"
                    <?= $filter_type === 'upload'
                        ? 'selected' : ''; ?>>

                    MP4 Upload

                </option>

                <option value="youtube"
                    <?= $filter_type === 'youtube'
                        ? 'selected' : ''; ?>>

                    YouTube

                </option>

            </select>

            <select name="status" aria-label="Publishing status">

                <option value="">All Status</option>

                <option value="1"
                    <?= $filter_status === '1'
                        ? 'selected' : ''; ?>>

                    Published

                </option>

                <option value="0"
                    <?= $filter_status === '0'
                        ? 'selected' : ''; ?>>

                    Draft

                </option>

            </select>

            <button type="submit" class="vm-btn">

                <i class="fa-solid fa-search"></i>

                Filter

            </button>

            <a href="<?= escape(site_url('admin/video.php')); ?>"
               class="vm-btn vm-btn-outline">

                Reset

            </a>

        </form>


        <?php if ($videos): ?>

            <div class="vm-table-wrapper">

                <table class="vm-table">

                    <thead>

                        <tr>

                            <th>Thumbnail</th>
                            <th>Video Details</th>
                            <th>Type</th>
                            <th>Release Date</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($videos as $video): ?>

                            <?php

                            $thumbnail_url = '';

                            if (!empty($video['thumbnail'])) {

                                $thumbnail_url = upload_url(
                                    $video['thumbnail']
                                );

                            } elseif ($video['video_type'] === 'youtube') {

                                $yt_id = video_youtube_id(
                                    $video['youtube_url'] ?? ''
                                );

                                if ($yt_id) {

                                    $thumbnail_url =
                                        'https://i.ytimg.com/vi/' .
                                        $yt_id .
                                        '/hqdefault.jpg';
                                }
                            }

                            ?>

                            <tr>

                                <!-- THUMBNAIL -->

                                <td>

                                    <div class="vm-table-thumb">

                                        <?php if ($thumbnail_url): ?>

                                            <img src="<?= escape($thumbnail_url); ?>"
                                                 alt="<?= escape($video['title']); ?>"
                                                 loading="lazy">

                                        <?php else: ?>

                                            <i class="fa-solid fa-circle-play"></i>

                                        <?php endif; ?>

                                    </div>

                                </td>


                                <!-- DETAILS -->

                                <td>

                                    <strong class="vm-video-title">

                                        <?= escape($video['title']); ?>

                                    </strong>

                                    <small class="vm-video-meta">

                                        Sort Order:
                                        <?= (int) $video['sort_order']; ?>

                                    </small>

                                </td>


                                <!-- TYPE -->

                                <td>

                                    <?php if ($video['video_type'] === 'youtube'): ?>

                                        <span class="vm-type-youtube">

                                            <i class="fa-brands fa-youtube"></i>

                                            YouTube

                                        </span>

                                    <?php else: ?>

                                        <span class="vm-type-upload">

                                            <i class="fa-solid fa-file-video"></i>

                                            MP4

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- RELEASE DATE -->

                                <td>

                                    <?= !empty($video['release_date'])
                                        ? escape(format_date($video['release_date']))
                                        : 'Not set'; ?>

                                </td>


                                <!-- PUBLISH STATUS -->

                                <td>

                                    <form method="POST">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= escape(admin_csrf_token()); ?>">

                                        <input type="hidden"
                                               name="action"
                                               value="toggle-status">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $video['id']; ?>">

                                        <button type="submit"
                                                class="vm-status <?= (int) $video['status'] === 1
                                                    ? 'vm-published'
                                                    : 'vm-draft'; ?>">

                                            <?= (int) $video['status'] === 1
                                                ? 'Published'
                                                : 'Draft'; ?>

                                        </button>

                                    </form>

                                </td>


                                <!-- FEATURED STATUS -->

                                <td>

                                    <form method="POST">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= escape(admin_csrf_token()); ?>">

                                        <input type="hidden"
                                               name="action"
                                               value="toggle-featured">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $video['id']; ?>">

                                        <button type="submit"
                                                class="vm-featured <?= (int) $video['is_featured'] === 1
                                                    ? 'vm-featured-active'
                                                    : ''; ?>"
                                                title="Toggle featured status"
                                                aria-label="Toggle featured status">

                                            <i class="fa-solid fa-star"></i>

                                        </button>

                                    </form>

                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="vm-actions">

                                        <?php if ($video['video_type'] === 'youtube'): ?>

                                            <?php $preview_id = video_youtube_id(
                                                $video['youtube_url'] ?? ''
                                            ); ?>

                                            <?php if ($preview_id): ?>

                                                <a href="<?= escape(
                                                    'https://www.youtube.com/watch?v=' .
                                                    $preview_id
                                                ); ?>"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="vm-icon-btn vm-view"
                                                   title="Watch Video"
                                                   aria-label="Watch Video">

                                                    <i class="fa-solid fa-eye"></i>

                                                </a>

                                            <?php endif; ?>

                                        <?php elseif (!empty($video['video_file'])): ?>

                                            <a href="<?= escape(
                                                upload_url($video['video_file'])
                                            ); ?>"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="vm-icon-btn vm-view"
                                               title="Watch Video"
                                               aria-label="Watch Video">

                                                <i class="fa-solid fa-eye"></i>

                                            </a>

                                        <?php endif; ?>


                                        <a href="<?= escape(
                                            site_url(
                                                'admin/video.php?edit=' .
                                                (int) $video['id'] .
                                                '#video-form'
                                            )
                                        ); ?>"
                                           class="vm-icon-btn vm-edit"
                                           title="Edit Video"
                                           aria-label="Edit Video">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        <form method="POST"
                                              class="vm-delete-form">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= escape(admin_csrf_token()); ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="delete">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int) $video['id']; ?>">

                                            <button type="submit"
                                                    class="vm-icon-btn vm-delete"
                                                    title="Delete Video"
                                                    aria-label="Delete Video">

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

        <?php else: ?>

            <div class="vm-empty">

                <i class="fa-solid fa-video-slash"></i>

                <h3>No Videos Found</h3>

                <p>Add your first video or change the search filters.</p>

            </div>

        <?php endif; ?>

    </section>

</div>

<script src="<?= escape(
    site_url('admin/assets/video-admin.js')
); ?>"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>