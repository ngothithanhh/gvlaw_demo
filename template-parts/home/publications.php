<?php

$query = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 5,
    'post_status'    => 'publish'
]);


?>

<section class="publications">

    <div class="container">

        <div class="section-heading">

            <h2>PUBLICATIONS</h2>

        </div>

        <div class="publication-filter">

            <button class="filter-btn active" data-slug="all">
                ALL
            </button>

            <button class="filter-btn" data-slug="articles">
                ARTICLES
            </button>

            <button class="filter-btn" data-slug="legal-updates">
                LEGAL UPDATES
            </button>

            <button class="filter-btn" data-slug="news">
                NEWS
            </button>

            <button class="filter-btn" data-slug="publications">
                PUBLICATIONS
            </button>

        </div>

        <div class="publication-wrapper">

            <?php

            set_query_var('publication_query', $query);

            get_template_part(
                'template-parts/home/publication',
                'grid'
            );

            ?>

        </div>

    </div>

</section>

<?php wp_reset_postdata(); ?>