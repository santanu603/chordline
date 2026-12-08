<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db-functions.php';


// ========================================
// PAGE CONFIGURATION
// ========================================

$page_title = 'Gallery';

$page_description =
    'Explore ChordLine photographs from live concerts, '
    . 'studio recordings, rehearsals and behind-the-scenes moments.';

$page_css = ['gallery.css'];

$page_js = ['gallery.js'];


// ========================================
// FETCH PUBLISHED PHOTOGRAPHS
// ========================================

$gallery_records = db_fetch_all(

    "SELECT *
     FROM gallery
     WHERE status = 1
     ORDER BY
        is_featured DESC,
        sort_order ASC,
        id DESC"

);


// ========================================
// REMOVE UNAVAILABLE IMAGES
// ========================================

$photos = array_values(

    array_filter(

        $gallery_records,

        function ($photo) {

            return uploaded_file_exists(
                $photo['image_file']
            );
        }

    )

);


// ========================================
// FETCH AVAILABLE CATEGORIES
// ========================================

$categories = [];

foreach ($photos as $photo) {

    $category = trim(
        $photo['category'] ?? 'General'
    );

    if ($category === '') {

        $category = 'General';
    }

    if (!isset($categories[$category])) {

        $categories[$category] = 0;
    }

    $categories[$category]++;
}

ksort($categories, SORT_NATURAL | SORT_FLAG_CASE);


// ========================================
// GALLERY STATISTICS
// ========================================

$total_photos = count($photos);

$total_categories = count($categories);

$featured_photos = count(

    array_filter(

        $photos,

        function ($photo) {

            return (int) $photo['is_featured'] === 1;
        }

    )

);


require __DIR__ . '/includes/header.php';

?>


<!-- ========================================
     GALLERY HERO SECTION
========================================= -->

<section class="gallery-hero"

    <?php if (asset_image_exists('gallery-banner.jpg')): ?>

        style="background-image: url('<?= escape(
            asset_url('images/gallery-banner.jpg')
        ); ?>');"

    <?php endif; ?>>

    <div class="gallery-hero-overlay"></div>

    <div class="container gallery-hero-content">

        <span class="gallery-hero-label">

            <i class="fa-solid fa-camera"></i>

            BEHIND THE MUSIC

        </span>

        <h1>

            CAPTURED <span>MOMENTS</span>

        </h1>

        <p>

            Every photograph tells a story.
            Explore our journey through music,
            live performances and unforgettable memories.

        </p>

        <a href="#photo-collection"
           class="btn gallery-explore-btn">

            Explore Gallery

            <i class="fa-solid fa-arrow-down"></i>

        </a>


        <!-- GALLERY STATISTICS -->

        <div class="gallery-hero-stats">

            <div class="gallery-stat">

                <strong><?= $total_photos; ?></strong>

                <span>Photographs</span>

            </div>

            <div class="gallery-stat">

                <strong><?= $total_categories; ?></strong>

                <span>Categories</span>

            </div>

            <div class="gallery-stat">

                <strong><?= $featured_photos; ?></strong>

                <span>Featured</span>

            </div>

        </div>

    </div>

</section>


<!-- ========================================
     PHOTO COLLECTION
========================================= -->

<section class="section gallery-collection"
         id="photo-collection">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">

                OUR PHOTO COLLECTION

            </span>

            <h2>

                LIFE THROUGH THE <span class="text-red">LENS</span>

            </h2>

            <p>

                From the stage to the studio,
                discover the moments that define ChordLine.

            </p>

        </div>


        <?php if (!empty($photos)): ?>


            <!-- CATEGORY FILTERS -->

            <div class="gallery-filters"
                 id="gallery-filters"
                 aria-label="Filter photographs">

                <button type="button"
                        class="gallery-filter active"
                        data-filter="all"
                        aria-pressed="true">

                    <i class="fa-solid fa-border-all"></i>

                    All Photos

                    <span><?= $total_photos; ?></span>

                </button>


                <?php foreach ($categories as $category => $count): ?>

                    <button type="button"
                            class="gallery-filter"

                            data-filter="<?= escape($category); ?>"

                            aria-pressed="false">

                        <?= escape($category); ?>

                        <span><?= (int) $count; ?></span>

                    </button>

                <?php endforeach; ?>

            </div>


            <!-- GALLERY TOOLBAR -->

            <div class="gallery-toolbar">

                <p id="gallery-photo-count"
                   aria-live="polite">

                    Showing <?= $total_photos; ?>

                    <?= $total_photos === 1
                        ? 'photograph'
                        : 'photographs'; ?>

                </p>

                <span>

                    <i class="fa-solid fa-expand"></i>

                    Click any photograph to enlarge

                </span>

            </div>


            <!-- MASONRY GALLERY -->

            <div class="gallery-masonry"
                 id="gallery-masonry">

                <?php foreach ($photos as $photo): ?>

                    <?php

                    $photo_title = trim(
                        $photo['title'] ?? ''
                    );

                    if ($photo_title === '') {

                        $photo_title = 'ChordLine Moment';
                    }

                    $photo_category = trim(
                        $photo['category'] ?? ''
                    );

                    if ($photo_category === '') {

                        $photo_category = 'General';
                    }

                    $photo_url = upload_url(
                        $photo['image_file']
                    );

                    ?>


                    <article class="gallery-item"

                             data-category="<?= escape(
                                 $photo_category
                             ); ?>"

                             data-title="<?= escape(
                                 $photo_title
                             ); ?>"

                             data-description="<?= escape(
                                 $photo['description'] ?? ''
                             ); ?>"

                             data-image="<?= escape(
                                 $photo_url
                             ); ?>">


                        <button type="button"
                                class="gallery-image-button"

                                aria-label="View <?= escape(
                                    $photo_title
                                ); ?>">


                            <img src="<?= escape($photo_url); ?>"

                                 alt="<?= escape($photo_title); ?>"

                                 loading="lazy"

                                 decoding="async">


                            <!-- FEATURED LABEL -->

                            <?php if ($photo['is_featured']): ?>

                                <span class="gallery-featured">

                                    <i class="fa-solid fa-star"></i>

                                    Featured

                                </span>

                            <?php endif; ?>


                            <!-- IMAGE HOVER OVERLAY -->

                            <span class="gallery-item-overlay">

                                <span class="gallery-zoom-icon">

                                    <i class="fa-solid fa-magnifying-glass-plus"></i>

                                </span>

                                <span class="gallery-item-details">

                                    <span class="gallery-item-category">

                                        <?= escape(
                                            $photo_category
                                        ); ?>

                                    </span>

                                    <span class="gallery-item-title">

                                        <?= escape(
                                            $photo_title
                                        ); ?>

                                    </span>

                                </span>

                            </span>

                        </button>

                    </article>

                <?php endforeach; ?>

            </div>


            <!-- NO FILTER RESULTS -->

            <div class="gallery-empty-state"
                 id="gallery-no-results"
                 hidden>

                <i class="fa-solid fa-images"></i>

                <h3>No Photographs Found</h3>

                <p>

                    There are no photographs in this category.

                </p>

                <button type="button"
                        class="btn"
                        id="gallery-reset-filter">

                    View All Photographs

                </button>

            </div>


        <?php else: ?>


            <!-- EMPTY GALLERY -->

            <div class="gallery-empty-state">

                <i class="fa-solid fa-camera-retro"></i>

                <h3>New Memories Coming Soon</h3>

                <p>

                    We are preparing our photo collection.
                    Stay connected for more moments from ChordLine.

                </p>

                <a href="<?= escape(site_url()); ?>"
                   class="btn">

                    Back to Homepage

                </a>

            </div>


        <?php endif; ?>

    </div>

</section>


<!-- ========================================
     GALLERY CALL TO ACTION
========================================= -->

<section class="gallery-connect-section">

    <div class="container gallery-connect-content">

        <span class="section-label">

            BE PART OF OUR JOURNEY

        </span>

        <h2>

            EXPERIENCE CHORDLINE <span>LIVE</span>

        </h2>

        <p>

            Photographs capture the moments.
            Live music creates the memories.

        </p>

        <div class="gallery-connect-buttons">

            <a href="<?= escape(
                site_url('concerts.php')
            ); ?>"
               class="btn">

                <i class="fa-solid fa-calendar-days"></i>

                Upcoming Concerts

            </a>


            <?php if (valid_external_url(INSTAGRAM_URL)): ?>

                <a href="<?= escape(INSTAGRAM_URL); ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline">

                    <i class="fa-brands fa-instagram"></i>

                    Follow on Instagram

                </a>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- ========================================
     FULLSCREEN IMAGE LIGHTBOX
========================================= -->

<dialog class="gallery-lightbox"
        id="gallery-lightbox"
        aria-label="Photograph viewer">


    <!-- TOP TOOLBAR -->

    <div class="lightbox-toolbar">

        <div class="lightbox-counter"
             id="lightbox-counter"
             aria-live="polite">

            1 / 1

        </div>


        <div class="lightbox-tools">

            <button type="button"
                    id="lightbox-zoom-out"
                    title="Zoom out"
                    aria-label="Zoom out">

                <i class="fa-solid fa-magnifying-glass-minus"></i>

            </button>


            <span id="lightbox-zoom-level">

                100%

            </span>


            <button type="button"
                    id="lightbox-zoom-in"
                    title="Zoom in"
                    aria-label="Zoom in">

                <i class="fa-solid fa-magnifying-glass-plus"></i>

            </button>


            <button type="button"
                    id="lightbox-fullscreen"
                    title="Fullscreen"
                    aria-label="Toggle fullscreen">

                <i class="fa-solid fa-expand"></i>

            </button>


            <button type="button"
                    id="lightbox-close"
                    class="lightbox-close"
                    title="Close"
                    aria-label="Close photograph viewer">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

    </div>


    <!-- MAIN IMAGE VIEWER -->

    <div class="lightbox-stage"
         id="lightbox-stage">


        <!-- PREVIOUS IMAGE -->

        <button type="button"
                class="lightbox-navigation lightbox-prev"
                id="lightbox-prev"
                aria-label="Previous photograph">

            <i class="fa-solid fa-chevron-left"></i>

        </button>


        <!-- PHOTOGRAPH -->

        <div class="lightbox-image-container"
             id="lightbox-image-container">

            <img id="lightbox-image"
                 alt=""
                 draggable="false">

        </div>


        <!-- NEXT IMAGE -->

        <button type="button"
                class="lightbox-navigation lightbox-next"
                id="lightbox-next"
                aria-label="Next photograph">

            <i class="fa-solid fa-chevron-right"></i>

        </button>

    </div>


    <!-- IMAGE CAPTION -->

    <div class="lightbox-caption">

        <span id="lightbox-category"></span>

        <h3 id="lightbox-title"></h3>

        <p id="lightbox-description"></p>

    </div>


    <!-- THUMBNAIL NAVIGATION -->

    <div class="lightbox-thumbnails"
         id="lightbox-thumbnails"
         aria-label="Photograph thumbnails">

    </div>

</dialog>


<?php require __DIR__ . '/includes/footer.php'; ?>