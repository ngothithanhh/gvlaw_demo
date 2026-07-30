<?php

$paged = max(
    1,
    (int) get_query_var('paged'),
    (int) get_query_var('page')
);

$lawyer_search = isset($_GET['lawyer_search'])
    ? sanitize_text_field(wp_unslash($_GET['lawyer_search']))
    : '';

$lawyer_position = isset($_GET['lawyer_position'])
    ? sanitize_title(wp_unslash($_GET['lawyer_position']))
    : '';

$current_language = function_exists('pll_current_language')
    ? pll_current_language('slug')
    : '';

$partner_query_args = [
    'post_type'      => 'partner',
    'posts_per_page' => 12,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'paged'          => $paged,
];

if ($current_language) {
    $partner_query_args['lang'] = $current_language;
}

if ($lawyer_search) {
    $partner_query_args['s'] = $lawyer_search;
}

if ($lawyer_position) {
    $partner_query_args['tax_query'] = [
        [
            'taxonomy' => 'position',
            'field'    => 'slug',
            'terms'    => $lawyer_position,
        ],
    ];
}

$partner_query = new WP_Query($partner_query_args);
$position_query_args = [
    'taxonomy'   => 'position',
    'hide_empty' => true,
];

if ($current_language) {
    $position_query_args['lang'] = $current_language;
}

$positions = get_terms($position_query_args);

$page_id = get_queried_object_id();
$people_page_url = get_permalink($page_id);

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title'      => 'OUR PEOPLE',
        'background' => get_template_directory_uri() . '/assets/images/Mask-Group-184.png',
    ]
);
?>

<style>
    .hero-overlay {
        background: none;
    }
</style>

<?php
$page_content = get_post_field(
    'post_content',
    $page_id
);
?>

<?php if (trim($page_content)) : ?>
    <section class="people-intro">
        <div class="container">
            <div class="people-intro__content">
                <?php
                echo wp_kses_post(
                    apply_filters('the_content', $page_content)
                );
                ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="partner-directory py-5">
    <div class="container">
        <form class="partner-filter" method="get" action="<?php echo esc_url($people_page_url); ?>">
            <label class="screen-reader-text" for="lawyer-search">
                <?php esc_html_e('Search lawyers', 'gvlaw'); ?>
            </label>
            <input
                id="lawyer-search"
                type="search"
                name="lawyer_search"
                value="<?php echo esc_attr($lawyer_search); ?>"
                placeholder="<?php echo esc_attr(gvlaw_translate('Search...')); ?>"
            >

            <label class="screen-reader-text" for="lawyer-position">
                <?php esc_html_e('Filter by position', 'gvlaw'); ?>
            </label>
            <select id="lawyer-position" name="lawyer_position">
                <option value=""><?php esc_html_e('Position...', 'gvlaw'); ?></option>

                <?php if (!is_wp_error($positions)) : ?>
                    <?php foreach ($positions as $position) : ?>
                        <option
                            value="<?php echo esc_attr($position->slug); ?>"
                            <?php selected($lawyer_position, $position->slug); ?>
                        >
                            <?php echo esc_html($position->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <button type="submit"><?php esc_html_e('Search', 'gvlaw'); ?></button>
        </form>

        <?php if ($partner_query->have_posts()) : ?>
            <div class="row g-4">
                <?php while ($partner_query->have_posts()) : $partner_query->the_post(); ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 d-flex justify-content-center">
                        <?php get_template_part('template-parts/partner/card-directory'); ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <?php if ($partner_query->max_num_pages > 1) : ?>
                <nav class="mt-5 d-flex justify-content-center" aria-label="<?php echo esc_attr(gvlaw_translate('Lawyer pagination')); ?>">
                    <?php
                    echo paginate_links([
                        'total'     => $partner_query->max_num_pages,
                        'current'   => $paged,
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;',
                        'add_args'  => array_filter([
                            'lawyer_search'   => $lawyer_search,
                            'lawyer_position' => $lawyer_position,
                        ]),
                    ]);
                    ?>
                </nav>
            <?php endif; ?>
        <?php else : ?>
            <p><?php esc_html_e('No lawyers found.', 'gvlaw'); ?></p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>

<?php get_footer(); ?>
