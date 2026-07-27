<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => 'OUR CORE VALUES',
        'background' => get_template_directory_uri().'/assets/images/gvlawyers-local-c0znI3Ou39qihvy.png'
    ]
);

?>


<section class="feature-content">
    <div class="container">
        <?php the_content(); ?>
    </div>
</section>

<?php get_footer(); ?>
