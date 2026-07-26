<?php

add_action('wp_ajax_filter_publications', 'gvlaw_filter_publications');
add_action('wp_ajax_nopriv_filter_publications', 'gvlaw_filter_publications');

function gvlaw_filter_publications()
{
    check_ajax_referer('publication_nonce', 'nonce');

    $slug = sanitize_text_field($_POST['slug']);

    $args = [
        'post_type'      => 'post',
        'posts_per_page' => 5,
        'post_status'    => 'publish'
    ];

    if ($slug !== 'all') {
        $args['category_name'] = $slug;
    }

    $query = new WP_Query($args);

    ob_start();

    set_query_var('publication_query', $query);

    get_template_part(
        'template-parts/home/publication',
        'grid'
    );

    wp_reset_postdata();

    wp_send_json_success([
        'html' => ob_get_clean()
    ]);
}