<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => get_the_title(),
        'background' => get_template_directory_uri() . '/assets/images/luat-vinasite-top-pkt1QCXP1rRzf3c.png'
    ]
);
?>

<section class="client-page">
    <div class="container">

        <?php the_content(); ?>

    </div>
</section>

<?php get_footer(); ?>