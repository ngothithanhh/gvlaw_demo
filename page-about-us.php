<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => 'About Us',
        'background' => get_template_directory_uri().'/assets/images/gvlawyers-local-c0znI3Ou39qihvy.png'
    ]
);

get_template_part('template-parts/about/intro');
get_template_part('template-parts/about/culture');
get_template_part('template-parts/about/csr');
get_template_part('template-parts/about/core-values');
get_template_part('template-parts/about/awards');
get_template_part('template-parts/about/strategic-partners');
get_template_part('template-parts/about/sustainability');

?>

<?php get_footer(); ?>
