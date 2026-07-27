<?php

require_once get_template_directory() . '/inc/ajax/live-search.php';
require_once get_template_directory() . '/inc/ajax/publications.php';

function gvlaw_setup()
{
    // die('functions.php loaded');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => __('Primary Menu', 'gvlaw'),
    ]);
}
add_action('after_setup_theme', 'gvlaw_setup');

function gvlaw_assets()
{
    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        [],
        '5.3.8'
    );

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.8',
        true
    );

    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css',
        [],
        '1.13.1'
    );

    // Swiper CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11.2.10'
    );

    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        '11.2.10',
        true
    );

    wp_enqueue_style(
        'style',
        get_template_directory_uri() . '/style.css',
        [],
        filemtime(get_template_directory() . '/style.css')
    );

    wp_enqueue_style(
        'header-css',
        get_template_directory_uri() . '/assets/css/header.css',
        [],
        filemtime(get_template_directory() . '/assets/css/header.css')
    );

    wp_enqueue_style(
        'filter-css',
        get_template_directory_uri() . '/assets/css/filter.css',
        [],
        filemtime(get_template_directory() . '/assets/css/filter.css')
    );

    wp_enqueue_style(
        'footer-css',
        get_template_directory_uri() . '/assets/css/footer.css',
        [],
        filemtime(get_template_directory() . '/assets/css/footer.css')
    );

    wp_enqueue_style(
        'responsive-css',
        get_template_directory_uri() . '/assets/css/responsive.css',
        [],
        filemtime(get_template_directory() . '/assets/css/responsive.css')
    );

    wp_enqueue_script(
        'menu-js',
        get_template_directory_uri() . '/assets/js/menu.js',
        [],
        filemtime(get_template_directory() . '/assets/js/menu.js'),
        true
    );

    wp_enqueue_script(
        'gvlaw-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    wp_localize_script(
        'gvlaw-main',
        'gvlaw_ajax',
        [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('gvlaw_live_search'),
        ]
    );

    wp_enqueue_style(
        'home',
        get_template_directory_uri() . '/assets/css/home.css',
        [],
        filemtime(get_template_directory() . '/assets/css/home.css')
    );

    wp_enqueue_style(
        'sidebar',
        get_template_directory_uri() . '/assets/css/sidebar.css',
        [],
        filemtime(get_template_directory() . '/assets/css/sidebar.css')
    );

    wp_enqueue_style(
        'live-search-css',
        get_template_directory_uri() . '/assets/css/live-search.css',
        [],
        filemtime(get_template_directory() . '/assets/css/live-search.css')
    );

    wp_enqueue_style(
        'partner-detail-css',
        get_template_directory_uri() . '/assets/css/partner-detail.css',
        ['partners-home'],
        filemtime(get_template_directory() . '/assets/css/partner-detail.css')
    );

    wp_enqueue_style(
        'post-detail-css',
        get_template_directory_uri() . '/assets/css/post-detail.css',
        [],
        filemtime(get_template_directory() . '/assets/css/post-detail.css')
    );

    wp_enqueue_style(
        'content-feature-css',
        get_template_directory_uri() . '/assets/css/content-feature.css',
        [],
        filemtime(get_template_directory() . '/assets/css/content-feature.css')
    );

    wp_enqueue_style(
        'card-css',
        get_template_directory_uri() . '/assets/css/card.css',
        [],
        filemtime(get_template_directory() . '/assets/css/card.css')
    );

    

    if(is_front_page()){
        wp_enqueue_style(
            'hero',
            get_template_directory_uri() . '/assets/css/hero.css',
            ['home'],
            filemtime(get_template_directory() . '/assets/css/hero.css')
        );


        wp_enqueue_style(
            'about-home',
            get_template_directory_uri() . '/assets/css/about-home.css',
            ['home'],
            filemtime(get_template_directory() . '/assets/css/about-home.css')

        );

        wp_enqueue_script(
        'scroll-animation-js',
        get_template_directory_uri() . '/assets/js/scroll-animation.js',
        [],
        filemtime(get_template_directory() . '/assets/js/scroll-animation.js'),
        true
        );

        wp_enqueue_style(
            'practices-home',
            get_template_directory_uri() . '/assets/css/practices-home.css',
            ['home'],
            filemtime(get_template_directory() . '/assets/css/practices-home.css')

        );

        wp_enqueue_style(
            'partners-home',
            get_template_directory_uri() . '/assets/css/partners-home.css',
            ['home'],
            filemtime(get_template_directory() . '/assets/css/partners-home.css')

        );


        wp_enqueue_script(
            'partners-slider-js',
            get_template_directory_uri() . '/assets/js/partners-slider.js',
            ['swiper-js'],
            filemtime(get_template_directory() . '/assets/js/partners-slider.js'),
            true
        );

        wp_enqueue_script(
            'awards-slider-js',
            get_template_directory_uri() . '/assets/js/awards-slider.js',
            ['swiper-js'],
            filemtime(get_template_directory() . '/assets/js/awards-slider.js'),
            true
        );

        wp_enqueue_script(
            'counter-animation-js',
            get_template_directory_uri() . '/assets/js/counter-animation.js',
            ['swiper-js'],
            filemtime(get_template_directory() . '/assets/js/counter-animation.js'),
            true
        );


        wp_enqueue_style(
            'banner-intro-home-css',
            get_template_directory_uri() . '/assets/css/banner-intro-home.css',
            ['partners-home'],
            filemtime(get_template_directory() . '/assets/css/banner-intro-home.css')
        );

        wp_enqueue_style(
            'awards-home-css',
            get_template_directory_uri() . '/assets/css/awards-home.css',
            [],
            filemtime(get_template_directory() . '/assets/css/awards-home.css')
        );

        wp_enqueue_style(
            'publications-home-css',
            get_template_directory_uri() . '/assets/css/publications-home.css',
            [],
            filemtime(get_template_directory() . '/assets/css/publications-home.css')
        );

        wp_enqueue_script(
            'home-js',
            get_template_directory_uri() . '/assets/js/home.js',
            ['jquery'],
            '1.0',
            true
        );

        wp_localize_script('home-js', 'gvlaw_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('publication_nonce')
        ]);

    }

    if(is_page('about-us')){
        wp_enqueue_style(
            'hero-about-css',
            get_template_directory_uri() . '/assets/css/about/hero-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/hero-about.css')
        );

        wp_enqueue_style(
            'about-intro-css',
            get_template_directory_uri() . '/assets/css/about/intro-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/intro-about.css')
        );

        wp_enqueue_style(
            'about-culture-css',
            get_template_directory_uri() . '/assets/css/about/culture-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/culture-about.css')
        );

        wp_enqueue_style(
            'about-csr-css',
            get_template_directory_uri() . '/assets/css/about/csr-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/csr-about.css')
        );

        wp_enqueue_style(
            'core-values-css',
            get_template_directory_uri() . '/assets/css/about/core-values-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/core-values-about.css')
        );

        wp_enqueue_style(
            'awards-about-css',
            get_template_directory_uri() . '/assets/css/about/awards-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/awards-about.css')
        );

        wp_enqueue_script(
            'partners-slider-js',
            get_template_directory_uri() . '/assets/js/partners-slider.js',
            ['swiper-js'],
            filemtime(get_template_directory() . '/assets/js/partners-slider.js'),
            true
        );

        wp_enqueue_style(
            'strategic-partners-about-css',
            get_template_directory_uri() . '/assets/css/about/strategic-partners-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/strategic-partners-about.css')
        );

        wp_enqueue_style(
            'sustainability-about-css',
            get_template_directory_uri() . '/assets/css/about/sustainability-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/sustainability-about.css')
        );


    }

    if (is_page([
        'our-culture',
        'corporate-social-responsibility',
        'our-core-values',
        'strategy-partnership',
        'honor-ranks-awards',
        'articles',
        'legal-updates',
        'news-events',
        'job-opportunies',
        'practices',
        'real-estate',
        'our-people',
        'our-clients',
        'recent-major-projects',
        'contact',
    ])) {
        wp_enqueue_style(
            'hero-about-css',
            get_template_directory_uri() . '/assets/css/about/hero-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/hero-about.css')
        );
    }

    if (is_page('our-people')) {
        wp_enqueue_style(
            'hero-about-css',
            get_template_directory_uri() . '/assets/css/about/hero-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/hero-about.css')
        );

        wp_enqueue_style(
            'our-people',
            get_template_directory_uri() . '/assets/css/our-people.css',
            [],
            filemtime(get_template_directory() . '/assets/css/our-people.css')
        );


    }

    if(is_page('practices')){
        wp_enqueue_style(
            'practices-home',
            get_template_directory_uri() . '/assets/css/practices-home.css',
            [],
            filemtime(get_template_directory() . '/assets/css/practices-home.css')

        );

        wp_enqueue_script(
            'scroll-animation-js',
            get_template_directory_uri() . '/assets/js/scroll-animation.js',
            [],
            filemtime(get_template_directory() . '/assets/js/scroll-animation.js'),
            true
        );

    }

    if (is_page([
        'real-estate',
        'banking',
        'in-house-counseling',
        'family-law',
        'corporate-social-responsibility',
        'corporate-governance-compliance',
        'corporate-and-private-equity',
        'commercial-arbitration',
        'civil-advisory-and-litigation',
        'maritime-shipping',
        'legal-translation',
        'labour-employment',
        'intellectual-property',
        'inbound-outbound-investment',
        'tax',
        'mergers-acquisitions',
    ])) {
        wp_enqueue_style(
            'hero-about-css',
            get_template_directory_uri() . '/assets/css/about/hero-about.css',
            [],
            filemtime(get_template_directory() . '/assets/css/about/hero-about.css')
        );

        wp_enqueue_style(
            'practices-feature',
            get_template_directory_uri() . '/assets/css/practices-feature.css',
            [],
            filemtime(get_template_directory() . '/assets/css/practices-feature.css')

        );

        wp_enqueue_style(
            'practices-home',
            get_template_directory_uri() . '/assets/css/practices-home.css',
            [],
            filemtime(get_template_directory() . '/assets/css/practices-home.css')

        );

        wp_enqueue_script(
            'scroll-animation-js',
            get_template_directory_uri() . '/assets/js/scroll-animation.js',
            [],
            filemtime(get_template_directory() . '/assets/js/scroll-animation.js'),
            true
        );
    }

    if(is_page('our-clients')){
        wp_enqueue_style(
            'our-clients',
            get_template_directory_uri() . '/assets/css/our-clients.css',
            [],
            filemtime(get_template_directory() . '/assets/css/our-clients.css')

        );
    }

    if(is_page('client-evaluation')){
         wp_enqueue_style(
            'evaluation',
            get_template_directory_uri() . '/assets/css/evaluation.css',
            [],
            filemtime(get_template_directory() . '/assets/css/evaluation.css')

        );
    }

    if(is_page('recent-major-projects')){
        wp_enqueue_style(
            'recent-project',
            get_template_directory_uri() . '/assets/css/recent-project.css',
            [],
            filemtime(get_template_directory() . '/assets/css/recent-project.css')

        );

    }

    if(is_page('contact')){
        wp_enqueue_style(
            'contact',
            get_template_directory_uri() . '/assets/css/contact.css',
            [],
            filemtime(get_template_directory() . '/assets/css/contact.css')

        );

        wp_enqueue_script(
            'contact-js',
            get_template_directory_uri() . '/assets/js/contact.js',
            [],
            filemtime(get_template_directory() . '/assets/js/contact.js'),
            true
        );
    }



    if (is_singular('partner')) {
        wp_enqueue_style(
            'partner-detail',
            get_template_directory_uri() . '/assets/css/partner-detail.css',
            [],
            filemtime(get_template_directory() . '/assets/css/partner-detail.css')
        );
    }
}
add_action('wp_enqueue_scripts', 'gvlaw_assets');
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/taxonomies.php';

/**
 * Build WP_Query từ Search + Category + Year
 */
function gvlaw_get_filtered_posts($args = [])
{
    $search  = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
    $cat     = isset($_GET['category']) ? absint($_GET['category']) : '';
    $year    = isset($_GET['year']) ? absint($_GET['year']) : '';

    $defaults = [
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'paged'          => max(1, get_query_var('paged')),
    ];

    $args = wp_parse_args($args, $defaults);

    if (!empty($search)) {
        $args['s'] = $search;
    }

    // if (!empty($cat)) {
    //     $args['cat'] = $cat;
    // }

    if ($cat) {
        // Nếu người dùng chọn category thì dùng category đó
        $args['cat'] = (int) $cat;

        // Bỏ category_name mặc định để tránh xung đột
        unset($args['category_name']);
    }

    if (!empty($year)) {
        $args['date_query'] = [
            [
                'year' => $year,
            ]
        ];
    }

    return new WP_Query($args);
}
