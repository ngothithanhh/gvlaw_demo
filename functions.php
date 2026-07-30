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

/**
 * Return a Polylang string translation, or the source string when Polylang
 * is inactive or that string has not been translated yet.
 */
function gvlaw_translate($string)
{
    return function_exists('pll__') ? pll__($string) : $string;
}

/**
 * Find a page from its default-language slug and return its current-language
 * equivalent. The source page ID is returned if a translation is not ready.
 */
function gvlaw_page_id($default_slug)
{
    static $page_ids = [];

    if (array_key_exists($default_slug, $page_ids)) {
        return $page_ids[$default_slug];
    }

    $page = get_page_by_path($default_slug, OBJECT, 'page');

    if (!$page) {
        return $page_ids[$default_slug] = 0;
    }

    if (function_exists('pll_get_post') && function_exists('pll_current_language')) {
        $translation_id = pll_get_post($page->ID, pll_current_language());

        if ($translation_id) {
            return $page_ids[$default_slug] = (int) $translation_id;
        }
    }

    return $page_ids[$default_slug] = (int) $page->ID;
}

/** Build a permalink to a page in the current language. */
function gvlaw_page_url($default_slug)
{
    $page_id = gvlaw_page_id($default_slug);

    return $page_id
        ? get_permalink($page_id)
        : home_url('/' . trim($default_slug, '/') . '/');
}

/**
 * Find a taxonomy term from its default-language slug and return the ID of
 * the equivalent term in the current language.
 */
function gvlaw_term_id($taxonomy, $default_slug)
{
    $term = get_term_by('slug', $default_slug, $taxonomy);

    if (!$term) {
        return 0;
    }

    if (function_exists('pll_get_term') && function_exists('pll_current_language')) {
        $translation_id = pll_get_term($term->term_id, pll_current_language());

        if ($translation_id) {
            return (int) $translation_id;
        }
    }

    return (int) $term->term_id;
}

/**
 * Match the active page against one or more default-language slugs and their
 * current-language translations. Use this for language-safe CSS/JS loading.
 */
function gvlaw_is_page($default_slugs)
{
    $page_ids = array_filter(array_map('gvlaw_page_id', (array) $default_slugs));

    return $page_ids
        ? is_page($page_ids)
        : is_page($default_slugs);
}

/** Render an EN/VI partial, falling back to English when needed. */
function gvlaw_language_template_part($slug, $args = [])
{
    $language = function_exists('pll_current_language')
        ? pll_current_language()
        : 'en';

    $name = locate_template($slug . '-' . $language . '.php')
        ? $language
        : 'en';

    get_template_part($slug, $name, $args);
}

/**
 * Use the source page's slug-based template for its Polylang translations.
 *
 * Example: page-contact.php normally applies only to /contact/. This maps it
 * to a linked translation such as /vi/lien-he/ as well.
 */
function gvlaw_load_translated_page_template($template)
{
    if (!is_page() || !function_exists('pll_get_post_translations')) {
        return $template;
    }

    $translations = pll_get_post_translations(get_queried_object_id());

    if (!$translations) {
        return $template;
    }

    foreach ($translations as $translation_id) {
        $source_slug = get_post_field('post_name', $translation_id);
        $source_template = $source_slug
            ? locate_template('page-' . $source_slug . '.php')
            : '';

        if ($source_template) {
            return $source_template;
        }
    }

    return $template;
}
add_filter('template_include', 'gvlaw_load_translated_page_template', 99);

/** Static front-end copy managed in Languages > Translations > GV Law Theme. */
function gvlaw_theme_strings()
{
    return [
        'Open menu', 'Close menu', 'Home', 'Search', 'Search...', 'archives',
        'No results found.', 'No posts found.', 'No partners found.',
        "GV LAWYERS' PROFILE", 'Read more', 'Read More', 'Hotline',
        'Welcome to', 'Global Vietnam lawyers', 'CONTACT US', 'contact us',
        'READ MORE', 'SEE ALL',
        'All Rights Reserved.', 'HCMC – Head Office', 'HANOI – Branch Office',
        'HONOR RANKS & AWARDS', 'PUBLICATIONS', 'AWARDS AND RANKINGS',
        'ALL', 'ARTICLES', 'LEGAL UPDATES', 'NEWS', 'PRACTICES', 'Practices',
        'YEARS OF EXPERIENCE', 'PARTNERS AND STAFFS', 'CLIENTS',
        'BOARD OF', 'PARTNERS', 'meet our team',
        'LAW OFFICES IN', 'HO CHI MINH CITY AND HA NOI', 'TRUSTED VIETNAM',
        'LAW FIRM', 'THE FIRM WAS FOUNDED ON THE FOLLOWING PRINCIPLES',
        'INTEGRITY', 'AFFORDABLE', 'Integrity', 'Loyalty', 'Efficiency',
        'CORPORATE CULTURE', 'A MIXTURE OF TRADITION AND INNOVATION',
        'CORPORATE STAFF', 'ORGANIZATIONAL STRUCTURE',
        'CORPORATE SOCIAL RESPONSIBILITY', 'STRATEGY PARTNERSHIP',
        'OUR CORE VALUES', 'OUR SUSTAINABILITY POLICIES',
        'OUR PERSONAL DATA PROTECTION POLICIES', 'Related Posts', 'Tags:',
        'Category', 'Year', 'SEARCH', 'Practice Areas', 'Biography',
        'Education', 'Professional Memberships', 'Languages', 'Memberships',
        'Expert', 'Full Profile', 'Search lawyers', 'Filter by position',
        'Position...', 'Lawyer pagination', 'No lawyers found.',
        'Ho Chi Minh:', 'Ha Noi:', 'E-mail', 'Monday to Friday',
        'A Leading International Law Firm', 'Contact GV Lawyers',
        'Download GVL Profile', 'Download now',
        'Real Estate', 'Civil Advisory and Litigation', 'Intellectual Property',
        'Labour & Employment', 'Maritime & Shipping', 'Legal Translation',
        'Mergers & Acquisitions', 'Banking', 'In-house Counseling', 'Family Law',
        'Corporate Governance & Compliance', 'Corporate and Private Equity',
        'Commercial Arbitration', 'Inbound & Outbound Investment', 'Tax',
        'FIND AND CONTACT US IN', 'HO CHI MINH', 'HA NOI',
        'Ho Chi Minh City – Head Office', 'Ha Noi Office', 'CONNECTING WITH US',
        'People', 'Page', 'Article',
        'TOP INTERNATIONAL LAW FIRM IN VIETNAM',
        'GLOBAL VIETNAM LAWYERS (GV LAWYERS) is a group of dedicated and well experienced lawyers who have started and advanced their careers with the most distinguished law firms in Viet Nam. Proudly based in Vietnam, GLOBAL VIETNAM LAWYERS provides full range of legal services to Vietnamese, foreign and foreign-based corporations and individuals in domestic and cross-border matters.',
        'Our legal staff consists of more than 60 Senior Associates, Associates and Para-Legal Officers altogether. It is growing fast given the increasing demand for our…',
        'When it comes to legal disputes that involve civil litigation, you can count on our experienced lawyers to provide you with the best legal representation with reasonable legal fees…',
        'We deliver practical and objective advice, and do not cause our clients to incur unnecessary legal costs',
        'We do our best to allow everyone to have access to legal advice, by charging fees that we believe are reasonable and fair',
        'With its wide range of practices GV Lawyers is capable of providing effective and timely transactional and dispute-handling assistance to domestic and foreign clients and business partners.',
        'Global Vietnam Lawyers, a gathering of committed and seasoned lawyers poised to become a global-standard Vietnamese',
    ];
}

function gvlaw_register_polylang_strings()
{
    if (!function_exists('pll_register_string')) {
        return;
    }

    foreach (gvlaw_theme_strings() as $string) {
        pll_register_string('gvlaw_' . md5($string), $string, 'GV Law Theme');
    }
}
add_action('init', 'gvlaw_register_polylang_strings', 20);

/**
 * Translate registered legacy text nodes while the templates are migrated to
 * explicit gvlaw_translate() calls. Only exact registered UI strings change.
 */
function gvlaw_translate_legacy_markup($markup)
{
    if (!function_exists('pll_current_language')) {
        return $markup;
    }

    if (function_exists('pll_default_language') && pll_current_language() === pll_default_language()) {
        return $markup;
    }

    $strings = array_fill_keys(gvlaw_theme_strings(), true);

    return preg_replace_callback(
        '/>([^<>]+)</u',
        static function ($matches) use ($strings) {
            $source = trim(html_entity_decode(preg_replace('/\s+/u', ' ', $matches[1]), ENT_QUOTES, get_bloginfo('charset')));

            if (!isset($strings[$source])) {
                return $matches[0];
            }

            return '>' . esc_html(gvlaw_translate($source)) . '<';
        },
        $markup
    );
}

function gvlaw_start_legacy_translation_buffer()
{
    if (!is_admin() && function_exists('pll_current_language')) {
        ob_start('gvlaw_translate_legacy_markup');
    }
}
add_action('template_redirect', 'gvlaw_start_legacy_translation_buffer', 0);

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
            'lang'     => function_exists('pll_current_language') ? pll_current_language() : '',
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

        wp_localize_script('home-js', 'gvlaw_publications_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('publication_nonce')
        ]);

    }

    if (gvlaw_is_page('about-us')) {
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

    if (gvlaw_is_page([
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

    if (gvlaw_is_page('our-people')) {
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

    if (gvlaw_is_page('practices')) {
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

    if (gvlaw_is_page([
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

    if (gvlaw_is_page('our-clients')) {
        wp_enqueue_style(
            'our-clients',
            get_template_directory_uri() . '/assets/css/our-clients.css',
            [],
            filemtime(get_template_directory() . '/assets/css/our-clients.css')

        );
    }

    if (gvlaw_is_page('client-evaluation')) {
         wp_enqueue_style(
            'evaluation',
            get_template_directory_uri() . '/assets/css/evaluation.css',
            [],
            filemtime(get_template_directory() . '/assets/css/evaluation.css')

        );
    }

    if (gvlaw_is_page('recent-major-projects')) {
        wp_enqueue_style(
            'recent-project',
            get_template_directory_uri() . '/assets/css/recent-project.css',
            [],
            filemtime(get_template_directory() . '/assets/css/recent-project.css')

        );

    }

    if (gvlaw_is_page('contact')) {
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

    // Loaded last so responsive rules can safely refine every page template.
    wp_enqueue_style(
        'gvlaw-mobile',
        get_template_directory_uri() . '/assets/css/mobile.css',
        [],
        filemtime(get_template_directory() . '/assets/css/mobile.css')
    );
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
