<section class="page-banner">

    <div class="container">

        <h1>

            <?= escape($page_title ?? SITE_NAME); ?>

        </h1>

        <div class="breadcrumb">

            <a href="<?= escape(site_url()); ?>">

                Home

            </a>

            <i class="fa-solid fa-angle-right"></i>

            <span>

                <?= escape($page_title ?? 'Page'); ?>

            </span>

        </div>

    </div>

</section>