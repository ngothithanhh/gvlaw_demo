<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => get_the_title(),
        'background' => get_template_directory_uri() . '/assets/images/Mask-Group-184.png'
    ]
);
?>

<style>
    .hero-overlay {
        background: none;
    }
</style>

<section class="recent-project-page">
    <div class="container">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<?php get_footer(); ?>
