<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => 'CORPORATE SOCIAL RESPONSIBILITY',
        'background' => get_template_directory_uri().'/assets/images/Mask-Group-184.png'
    ]
);

?>

<style>
    .hero-overlay{
        background: none;
    }
</style>

<section class="feature-content">
    <div class="container">
        <?php the_content(); ?>
    </div>
</section>

<?php get_footer(); ?>
