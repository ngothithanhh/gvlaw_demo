<?php

$title = $args['title'] ?? get_the_title();
$category_slug = $args['category_slug'] ?? '';
$background = $args['background'] ?? get_template_directory_uri() . '/assets/images/Mask-Group-184.png';

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title'      => $title,
        'background' => $background,
    ]
);

$paged = max(1, get_query_var('paged'));

$query = gvlaw_get_filtered_posts([
    'category_name'  => $category_slug,
    'posts_per_page' => 9,
    'paged'          => $paged,
]);
?>

<style>
    .hero-overlay {
        background: none;
    }
</style>

<section class="publication-page py-5">
    <div class="container">
        <?php get_template_part('template-parts/search/filter'); ?>

        <?php if ($query->have_posts()) : ?>
            <div class="row g-4">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="col-lg-4 col-md-6">
                        <?php get_template_part('template-parts/news/card'); ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="mt-5 d-flex justify-content-center">
                <?php
                echo paginate_links([
                    'total'     => $query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '&laquo;',
                    'next_text' => '&raquo;',
                ]);
                ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e('No posts found.', 'gvlaw'); ?></p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>

<?php get_footer(); ?>
