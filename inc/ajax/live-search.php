<?php

add_action('wp_ajax_gvlaw_live_search', 'gvlaw_live_search');
add_action('wp_ajax_nopriv_gvlaw_live_search', 'gvlaw_live_search');
add_action('wp_ajax_gvlaw_header_search', 'gvlaw_header_search');
add_action('wp_ajax_nopriv_gvlaw_header_search', 'gvlaw_header_search');

function gvlaw_live_search()
{
    check_ajax_referer('gvlaw_live_search', 'nonce');

    $keyword = sanitize_text_field(wp_unslash($_POST['keyword'] ?? ''));

    if (mb_strlen($keyword) < 2) {
        wp_die();
    }

    global $wpdb;

    $posts = $wpdb->get_results(
        $wpdb->prepare(
            "
            SELECT ID, post_title
            FROM {$wpdb->posts}
            WHERE post_status = 'publish'
            AND post_type = 'post'
            AND post_title LIKE %s
            ORDER BY post_date DESC
            LIMIT 10
            ",
            '%' . $wpdb->esc_like($keyword) . '%'
        )
    );

    if (!$posts) {
        echo '<div class="search-empty">' . esc_html(gvlaw_translate('No results found.')) . '</div>';
        wp_die();
    }

    foreach ($posts as $post) {
        ?>
        <a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="search-item">
            <div class="search-thumb"><?php echo get_the_post_thumbnail($post->ID, 'thumbnail'); ?></div>
            <div class="search-info">
                <h4><?php echo esc_html($post->post_title); ?></h4>
                <span><?php echo esc_html(get_the_date('d/m/Y', $post->ID)); ?></span>
            </div>
        </a>
        <?php
    }

    wp_die();
}

/** Search pages, people and posts from the header overlay only. */
function gvlaw_header_search()
{
    check_ajax_referer('gvlaw_live_search', 'nonce');

    $keyword = sanitize_text_field(wp_unslash($_POST['keyword'] ?? ''));
    $language = sanitize_key($_POST['lang'] ?? '');

    if (mb_strlen($keyword) < 2) {
        wp_die();
    }

    $query_args = [
        'post_type'      => ['post', 'page', 'partner'],
        'post_status'    => 'publish',
        'posts_per_page' => 10,
        's'              => $keyword,
    ];

    if ($language) {
        $query_args['lang'] = $language;
    }

    $results = new WP_Query($query_args);

    if (!$results->have_posts()) {
        echo '<div class="search-empty">' . esc_html(gvlaw_translate('No results found.')) . '</div>';
        wp_die();
    }

    while ($results->have_posts()) {
        $results->the_post();
        $type = get_post_type();
        $type_label = $type === 'partner'
            ? gvlaw_translate('People')
            : ($type === 'page' ? gvlaw_translate('Page') : gvlaw_translate('Article'));
        ?>
        <a href="<?php the_permalink(); ?>" class="search-item">
            <div class="search-thumb"><?php the_post_thumbnail('thumbnail'); ?></div>
            <div class="search-info">
                <span class="search-type"><?php echo esc_html($type_label); ?></span>
                <h4><?php the_title(); ?></h4>
            </div>
        </a>
        <?php
    }

    wp_reset_postdata();
    wp_die();
}
