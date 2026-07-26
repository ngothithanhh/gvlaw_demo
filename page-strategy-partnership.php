<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => 'Strategy Partnership',
        'background' => get_template_directory_uri().'/assets/images/gvlawyers-local-c0znI3Ou39qihvy.png'
    ]
);

?>

<style>
    .wp-block-heading{
        color: #DA1E48;
        text-align: left;
    }

    .feature-content .wp-block-columns:nth-of-type(2) > .wp-block-column:nth-child(2),
    .feature-content .wp-block-columns:nth-of-type(2) > .wp-block-column:nth-child(1){
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 30px;
    }

</style>


<section class="feature-content">
    <div class="container">
        <?php the_content(); ?>
    </div>
</section>

<?php get_footer(); ?>
