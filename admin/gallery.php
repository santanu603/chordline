<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/gallery-functions.php';

require_admin();

$page_title = 'Gallery Management';

$admin_page = 'gallery';

$current_page = 'gallery';

$page_css = ['gallery.css'];

$page_js = ['gallery.js'];

$error = '';


// ========================================
// FLASH MESSAGE
// ========================================

$success = $_SESSION['gallery_success'] ?? '';

unset($_SESSION['gallery_success']);


// ========================================
// HANDLE FORM SUBMISSIONS
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals(admin_csrf_token(), $token)
        ) {
            throw new RuntimeException(
                'Invalid security token. Refresh and try again.'
            );
        }

        $action = $_POST['action'] ?? '';

        // ====================================
        // ADD MULTIPLE PHOTOGRAPHS
        // ====================================

        if ($action === 'add') {

            $details = gallery_validate_details($_POST);

            $files = gallery_normalize_files(
                $_FILES['images'] ?? []
            );

            if (empty($files)) {
                throw new RuntimeException(
                    'Please select at least one photograph.'
                );
            }

            if (count($files) > GALLERY_MAX_FILES) {
                throw new RuntimeException(
                    'You can upload a maximum of 10 photographs.'
                );
            }

            $uploaded_paths = [];

            try {

                $pdo->beginTransaction();

                foreach ($files as $index => $file) {

                    $path = gallery_upload_image($file);

                    $uploaded_paths[] = $path;

                    $title = $details['title'];

                    // USE ORIGINAL FILE NAME IF TITLE IS EMPTY

                    if ($title === '') {

                        $title = pathinfo(
                            $file['name'],
                            PATHINFO_FILENAME
                        );

                        $title = str_replace(
                            ['_', '-'],
                            ' ',
                            $title
                        );

                        $title = mb_substr($title, 0, 200);
                    }

                    db_execute(

                        "INSERT INTO gallery
                        (
                            title,
                            image_file,
                            category,
                            description,
                            is_featured,
                            status,
                            sort_order
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)",

                        [
                            $title,
                            $path,
                            $details['category'],
                            $details['description'],
                            $details['is_featured'],
                            $details['status'],
                            $details['sort_order'] + $index
                        ]

                    );
                }

                $pdo->commit();

            } catch (Throwable $exception) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                foreach ($uploaded_paths as $path) {
                    gallery_delete_image($path);
                }

                throw $exception;
            }

            $_SESSION['gallery_success'] =
                count($uploaded_paths) .
                ' photograph(s) uploaded successfully.';
        }


        // ====================================
        // EDIT PHOTOGRAPH
        // ====================================

        elseif ($action === 'edit') {

            $id = filter_var(
                $_POST['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $photo = db_fetch_one(
                "SELECT * FROM gallery WHERE id = ?",
                [$id]
            );

            if (!$photo) {
                throw new RuntimeException(
                    'Photograph not found.'
                );
            }

            $details = gallery_validate_details($_POST);

            $new_path = null;

            $image_path = $photo['image_file'];

            try {

                if (
                    isset($_FILES['replacement_image']) &&
                    $_FILES['replacement_image']['error']
                        !== UPLOAD_ERR_NO_FILE
                ) {

                    $new_path = gallery_upload_image(
                        $_FILES['replacement_image']
                    );

                    $image_path = $new_path;
                }

                db_execute(

                    "UPDATE gallery SET
                        title = ?,
                        image_file = ?,
                        category = ?,
                        description = ?,
                        is_featured = ?,
                        status = ?,
                        sort_order = ?
                     WHERE id = ?",

                    [
                        $details['title'],
                        $image_path,
                        $details['category'],
                        $details['description'],
                        $details['is_featured'],
                        $details['status'],
                        $details['sort_order'],
                        $id
                    ]

                );

            } catch (Throwable $exception) {

                if ($new_path) {
                    gallery_delete_image($new_path);
                }

                throw $exception;
            }

            if ($new_path) {

                if (!gallery_delete_image($photo['image_file'])) {
                    error_log(
                        'Gallery: unable to delete replaced image.'
                    );
                }
            }

            $_SESSION['gallery_success'] =
                'Photograph updated successfully.';
        }


        // ====================================
        // DELETE PHOTOGRAPH
        // ====================================

        elseif ($action === 'delete') {

            $id = filter_var(
                $_POST['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $photo = db_fetch_one(
                "SELECT * FROM gallery WHERE id = ?",
                [$id]
            );

            if (!$photo) {
                throw new RuntimeException(
                    'Photograph not found.'
                );
            }

            db_execute(
                "DELETE FROM gallery WHERE id = ?",
                [$id]
            );

            if (gallery_delete_image($photo['image_file'])) {

                $_SESSION['gallery_success'] =
                    'Photograph deleted successfully.';

            } else {

                $_SESSION['gallery_success'] =
                    'Record deleted, but the image file could not be removed.';

                error_log(
                    'Gallery: unable to remove deleted photo file.'
                );
            }
        }


        // ====================================
        // TOGGLE PUBLISHING STATUS
        // ====================================

        elseif ($action === 'toggle_status') {

            $id = filter_var(
                $_POST['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            db_execute(

                "UPDATE gallery
                 SET status = IF(status = 1, 0, 1)
                 WHERE id = ?",

                [$id]

            );

            $_SESSION['gallery_success'] =
                'Publishing status updated.';
        }


        // ====================================
        // TOGGLE FEATURED STATUS
        // ====================================

        elseif ($action === 'toggle_featured') {

            $id = filter_var(
                $_POST['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            db_execute(

                "UPDATE gallery
                 SET is_featured =
                    IF(is_featured = 1, 0, 1)
                 WHERE id = ?",

                [$id]

            );

            $_SESSION['gallery_success'] =
                'Featured status updated.';

        } else {

            throw new RuntimeException('Invalid gallery action.');
        }


        // REDIRECT AFTER SUCCESSFUL SUBMISSION

        header('Location: ' . admin_url('gallery.php'));

        exit;

    } catch (PDOException $exception) {

        error_log($exception->getMessage());

        $error = 'A database error occurred. Please try again.';

    } catch (RuntimeException $exception) {

        $error = $exception->getMessage();

    } catch (Throwable $exception) {

        error_log($exception->getMessage());

        $error = 'An unexpected error occurred.';
    }
}


// ========================================
// FETCH EDIT RECORD
// ========================================

$edit_photo = null;

if (isset($_GET['edit'])) {

    $edit_id = filter_var(
        $_GET['edit'],
        FILTER_VALIDATE_INT
    );

    if ($edit_id) {

        $edit_photo = db_fetch_one(

            "SELECT * FROM gallery WHERE id = ?",

            [$edit_id]

        );
    }
}


// ========================================
// FETCH GALLERY DATA
// ========================================

$photos = db_fetch_all(

    "SELECT * FROM gallery
     ORDER BY sort_order ASC, id DESC"

);

$statistics = gallery_statistics();

$categories = gallery_categories();

$csrf_token = admin_csrf_token();

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/sidebar.php';

?>


<!-- MODULE STYLESHEET -->

<link rel="stylesheet"
      href="<?= escape(admin_url('assets/gallery.css')); ?>">


<div class="gallery-admin-module">


    <!-- PAGE HEADING -->

    <div class="ga-page-heading">

        <div>

            <span class="ga-eyebrow">

                CHORDLINE CONTENT MANAGEMENT

            </span>

            <h1>Gallery Management</h1>

            <p>

                Upload, organize and manage your band photographs.

            </p>

        </div>

        <a href="<?= escape(site_url('gallery.php')); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="ga-btn ga-btn-outline">

            <i class="fa-solid fa-arrow-up-right-from-square"></i>

            View Gallery

        </a>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if ($success): ?>

        <div class="ga-alert ga-success">

            <i class="fa-solid fa-circle-check"></i>

            <?= escape($success); ?>

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->

    <?php if ($error): ?>

        <div class="ga-alert ga-error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?= escape($error); ?>

        </div>

    <?php endif; ?>


    <!-- =================================
         STATISTICS
    ================================== -->

    <div class="ga-stat-grid">

        <div class="ga-stat-card">

            <div class="ga-stat-icon">

                <i class="fa-solid fa-images"></i>

            </div>

            <div>

                <span>Total Photos</span>

                <h2><?= (int) $statistics['total']; ?></h2>

            </div>

        </div>


        <div class="ga-stat-card">

            <div class="ga-stat-icon">

                <i class="fa-solid fa-eye"></i>

            </div>

            <div>

                <span>Published</span>

                <h2><?= (int) $statistics['published']; ?></h2>

            </div>

        </div>


        <div class="ga-stat-card">

            <div class="ga-stat-icon">

                <i class="fa-solid fa-star"></i>

            </div>

            <div>

                <span>Featured</span>

                <h2><?= (int) $statistics['featured']; ?></h2>

            </div>

        </div>


        <div class="ga-stat-card">

            <div class="ga-stat-icon">

                <i class="fa-solid fa-file"></i>

            </div>

            <div>

                <span>Drafts</span>

                <h2><?= (int) $statistics['drafts']; ?></h2>

            </div>

        </div>

    </div>


    <!-- =================================
         UPLOAD / EDIT FORM
    ================================== -->

    <section class="ga-panel" id="gallery-form">

        <div class="ga-panel-heading">

            <h2>

                <i class="fa-solid <?= $edit_photo
                    ? 'fa-pen-to-square'
                    : 'fa-cloud-arrow-up'; ?>"></i>

                <?= $edit_photo
                    ? 'Edit Photograph'
                    : 'Upload Photographs'; ?>

            </h2>

            <?php if ($edit_photo): ?>

                <a href="<?= escape(admin_url('gallery.php')); ?>"
                   class="ga-btn ga-btn-outline">

                    Cancel Edit

                </a>

            <?php endif; ?>

        </div>


        <form method="POST"
              enctype="multipart/form-data"
              id="gallery-upload-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($csrf_token); ?>">

            <input type="hidden"
                   name="action"
                   value="<?= $edit_photo ? 'edit' : 'add'; ?>">


            <?php if ($edit_photo): ?>

                <input type="hidden"
                       name="id"
                       value="<?= (int) $edit_photo['id']; ?>">

            <?php endif; ?>


            <!-- CURRENT IMAGE -->

            <?php if (
                $edit_photo &&
                uploaded_file_exists($edit_photo['image_file'])
            ): ?>

                <div class="ga-current-image">

                    <img src="<?= escape(
                        upload_url($edit_photo['image_file'])
                    ); ?>"
                         alt="Current photograph">

                    <span>Current Photograph</span>

                </div>

            <?php endif; ?>


            <!-- UPLOAD BOX -->

            <label class="ga-upload-zone"
                   for="gallery-images"
                   id="gallery-upload-zone">

                <i class="fa-solid fa-cloud-arrow-up"></i>

                <strong>

                    <?= $edit_photo
                        ? 'Choose Replacement Image'
                        : 'Click to Select or Drop Photographs'; ?>

                </strong>

                <span>

                    JPG, PNG, WEBP — Maximum 10 MB per image

                </span>

                <?php if (!$edit_photo): ?>

                    <small>

                        Select up to 10 photographs at once

                    </small>

                <?php else: ?>

                    <small>

                        Leave empty to keep the existing image

                    </small>

                <?php endif; ?>

            </label>


            <input type="file"

                   id="gallery-images"

                   name="<?= $edit_photo
                       ? 'replacement_image'
                       : 'images[]'; ?>"

                   accept="image/jpeg,image/png,image/webp"

                   class="ga-file-input"

                   <?= $edit_photo ? '' : 'multiple required'; ?>>


            <div id="gallery-file-message"
                 class="ga-file-message"
                 aria-live="polite">

            </div>


            <!-- IMAGE PREVIEWS -->

            <div class="ga-preview-grid"
                 id="gallery-preview">

            </div>


            <!-- FORM FIELDS -->

            <div class="ga-form-grid">

                <div class="ga-form-group">

                    <label for="photo-title">

                        Photo Title

                    </label>

                    <input type="text"
                           name="title"
                           id="photo-title"
                           maxlength="200"
                           placeholder="Enter photograph title"

                           value="<?= escape(
                               $edit_photo['title'] ?? ''
                           ); ?>">

                    <small>

                        Leave blank during upload to use the filename.

                    </small>

                </div>


                <div class="ga-form-group">

                    <label for="photo-category">

                        Category

                    </label>

                    <select name="category"
                            id="photo-category"
                            required>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= escape($category); ?>"

                                <?= (
                                    $edit_photo['category']
                                    ?? 'General'
                                ) === $category
                                    ? 'selected' : ''; ?>>

                                <?= escape($category); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="ga-form-group ga-full-width">

                    <label for="photo-description">

                        Description

                    </label>

                    <textarea name="description"
                              id="photo-description"
                              rows="4"
                              maxlength="5000"
                              placeholder="Write something about this photograph..."><?= escape(
                                  $edit_photo['description'] ?? ''
                              ); ?></textarea>

                </div>


                <div class="ga-form-group">

                    <label for="photo-status">

                        Publishing Status

                    </label>

                    <select name="status"
                            id="photo-status">

                        <option value="1"

                            <?= (int) (
                                $edit_photo['status'] ?? 1
                            ) === 1 ? 'selected' : ''; ?>>

                            Published

                        </option>

                        <option value="0"

                            <?= (int) (
                                $edit_photo['status'] ?? 1
                            ) === 0 ? 'selected' : ''; ?>>

                            Draft

                        </option>

                    </select>

                </div>


                <div class="ga-form-group">

                    <label for="photo-sort-order">

                        Display Order

                    </label>

                    <input type="number"
                           name="sort_order"
                           id="photo-sort-order"
                           min="0"
                           max="999999"

                           value="<?= (int) (
                               $edit_photo['sort_order'] ?? 0
                           ); ?>">

                    <small>

                        Lower numbers appear first.

                    </small>

                </div>


                <div class="ga-form-group ga-full-width">

                    <label class="ga-checkbox">

                        <input type="checkbox"
                               name="is_featured"
                               value="1"

                               <?= !empty(
                                   $edit_photo['is_featured']
                               ) ? 'checked' : ''; ?>>

                        <span>

                            <i class="fa-solid fa-star"></i>

                            Feature on Homepage

                        </span>

                    </label>

                </div>

            </div>


            <div class="ga-form-actions">

                <button type="submit"
                        class="ga-btn ga-btn-primary"
                        id="gallery-submit-btn">

                    <i class="fa-solid <?= $edit_photo
                        ? 'fa-floppy-disk'
                        : 'fa-upload'; ?>"></i>

                    <?= $edit_photo
                        ? 'Save Changes'
                        : 'Upload Photographs'; ?>

                </button>

            </div>

        </form>

    </section>


    <!-- =================================
         MANAGE PHOTOGRAPHS
    ================================== -->

    <section class="ga-panel">

        <div class="ga-panel-heading">

            <h2>

                <i class="fa-solid fa-images"></i>

                Manage Photographs

            </h2>

            <span class="ga-result-count"
                  id="gallery-result-count">

                <?= count($photos); ?> Photos

            </span>

        </div>


        <!-- SEARCH AND FILTER -->

        <div class="ga-toolbar">

            <div class="ga-search">

                <i class="fa-solid fa-search"></i>

                <input type="search"
                       id="gallery-search"
                       placeholder="Search photographs..."
                       aria-label="Search photographs">

            </div>


            <select id="gallery-category-filter"
                    aria-label="Filter by category">

                <option value="all">

                    All Categories

                </option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= escape($category); ?>">

                        <?= escape($category); ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <select id="gallery-status-filter"
                    aria-label="Filter by publishing status">

                <option value="all">All Status</option>

                <option value="1">Published</option>

                <option value="0">Draft</option>

                <option value="featured">Featured</option>

            </select>

        </div>


        <!-- PHOTO GRID -->

        <div class="ga-photo-grid"
             id="gallery-photo-grid">

            <?php foreach ($photos as $photo): ?>

                <article class="ga-photo-card"

                         data-search="<?= escape(
                             ($photo['title'] ?? '') . ' ' .
                             $photo['category'] . ' ' .
                             ($photo['description'] ?? '')
                         ); ?>"

                         data-category="<?= escape(
                             $photo['category']
                         ); ?>"

                         data-status="<?= (int) $photo['status']; ?>"

                         data-featured="<?= (int) $photo['is_featured']; ?>">


                    <!-- PHOTO -->

                    <div class="ga-photo-image">

                        <?php if (
                            uploaded_file_exists($photo['image_file'])
                        ): ?>

                            <a href="<?= escape(
                                upload_url($photo['image_file'])
                            ); ?>"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img src="<?= escape(
                                    upload_url($photo['image_file'])
                                ); ?>"

                                     alt="<?= escape(
                                         $photo['title'] ?? 'Gallery photo'
                                     ); ?>"

                                     loading="lazy">

                            </a>

                        <?php else: ?>

                            <div class="ga-image-placeholder">

                                <i class="fa-solid fa-image"></i>

                                <span>Image unavailable</span>

                            </div>

                        <?php endif; ?>


                        <?php if ($photo['is_featured']): ?>

                            <span class="ga-featured-badge">

                                <i class="fa-solid fa-star"></i>

                                Featured

                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- PHOTO DETAILS -->

                    <div class="ga-photo-content">

                        <span class="ga-category">

                            <?= escape($photo['category']); ?>

                        </span>

                        <h3>

                            <?= escape(
                                $photo['title'] ?: 'Untitled Photo'
                            ); ?>

                        </h3>

                        <p class="ga-photo-description">

                            <?= escape(
                                $photo['description'] ?? ''
                            ); ?>

                        </p>


                        <div class="ga-photo-meta">

                            <span class="ga-status <?= $photo['status']
                                ? 'ga-published'
                                : 'ga-draft'; ?>">

                                <?= $photo['status']
                                    ? 'Published'
                                    : 'Draft'; ?>

                            </span>

                            <span>

                                Order: <?= (int) $photo['sort_order']; ?>

                            </span>

                        </div>


                        <!-- ACTION BUTTONS -->

                        <div class="ga-photo-actions">


                            <!-- EDIT -->

                            <a href="<?= escape(
                                admin_url(
                                    'gallery.php?edit=' .
                                    (int) $photo['id'] .
                                    '#gallery-form'
                                )
                            ); ?>"
                               class="ga-icon-btn ga-edit"
                               title="Edit photograph"
                               aria-label="Edit photograph">

                                <i class="fa-solid fa-pen"></i>

                            </a>


                            <!-- FEATURED TOGGLE -->

                            <form method="POST">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($csrf_token); ?>">

                                <input type="hidden"
                                       name="action"
                                       value="toggle_featured">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int) $photo['id']; ?>">

                                <button type="submit"
                                        class="ga-icon-btn ga-star <?= $photo['is_featured']
                                            ? 'ga-star-active' : ''; ?>"

                                        title="Toggle featured status"
                                        aria-label="Toggle featured status">

                                    <i class="fa-solid fa-star"></i>

                                </button>

                            </form>


                            <!-- PUBLISHING TOGGLE -->

                            <form method="POST">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($csrf_token); ?>">

                                <input type="hidden"
                                       name="action"
                                       value="toggle_status">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int) $photo['id']; ?>">

                                <button type="submit"
                                        class="ga-icon-btn ga-visibility"

                                        title="<?= $photo['status']
                                            ? 'Unpublish photograph'
                                            : 'Publish photograph'; ?>"

                                        aria-label="<?= $photo['status']
                                            ? 'Unpublish photograph'
                                            : 'Publish photograph'; ?>">

                                    <i class="fa-solid <?= $photo['status']
                                        ? 'fa-eye-slash'
                                        : 'fa-eye'; ?>"></i>

                                </button>

                            </form>


                            <!-- DELETE -->

                            <form method="POST"
                                  class="ga-delete-form">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($csrf_token); ?>">

                                <input type="hidden"
                                       name="action"
                                       value="delete">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int) $photo['id']; ?>">

                                <button type="submit"
                                        class="ga-icon-btn ga-delete"
                                        title="Delete photograph"
                                        aria-label="Delete photograph">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- EMPTY STATE -->

        <div class="ga-empty-state"
             id="gallery-empty-state"
             <?= $photos ? 'hidden' : ''; ?>>

            <i class="fa-solid fa-images"></i>

            <h3>No Photographs Found</h3>

            <p>

                Upload photographs or change your search filters.

            </p>

        </div>

    </section>

</div>


<script src="<?= escape(
    admin_url('assets/gallery.js')
); ?>"></script>


<?php require __DIR__ . '/includes/footer.php'; ?>