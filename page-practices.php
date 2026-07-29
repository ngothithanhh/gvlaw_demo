<?php

$practices_file_url = get_post_meta(
    get_queried_object_id(),
    'gvlaw_practices_file_url',
    true
);

if (!$practices_file_url) {
    $about_page_id = gvlaw_page_id('about-us');

    if ($about_page_id) {
        $practices_file_url = get_post_meta(
            $about_page_id,
            'gvlaw_about_profile_url',
            true
        );
    }
}

if (!$practices_file_url) {
    $practices_file_url = 'https://gvlawyers.com.vn/wp-content/uploads/2026/07/GLOBAL-VIETNAM-LAWYERS-PROFILE-.EN_.final-7.2026.pdf';
}

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title'      => gvlaw_translate('PRACTICES'),
        'background' => get_template_directory_uri() . '/assets/images/Group-2231.png',
    ]
);
?>

<style>
    .practices-heading {
        padding-bottom: 30px;
    }

    .practices-item > a {
        padding: 5px 10px;
    }

    a {
        text-decoration: none;
    }

    .practices-content h3 {
        font-weight: 700;
    }
</style>

<?php get_template_part('template-parts/home/practices'); ?>

<div class="practices-file">
    <a
        class="practices-file__button"
        href="<?php echo esc_url($practices_file_url); ?>"
        target="_blank"
        rel="noopener"
    >
        <?php echo esc_html(gvlaw_translate("GV LAWYERS' PROFILE")); ?>
        <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
    </a>
</div>

<?php get_footer(); ?>
