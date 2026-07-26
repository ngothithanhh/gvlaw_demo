
<?php

$query = get_query_var('publication_query');

if (!$query || !$query->have_posts()) {
    echo '<p>No posts found.</p>';
    return;
}

$query->the_post();

?>
<div class="publication-grid">

    <!-- // Featured Post -->
   

    <article class="featured-post">

        <a href="<?php the_permalink(); ?>">

            <div class="thumbnail">

                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('large');
                }
                ?>

                <div class="content">

                    <h3><?php the_title(); ?></h3>

                </div>

            </div>

            

        </a>

    </article>

    <!-- Small Posts -->

    <div class="small-posts">

        <?php while ($query->have_posts()) : $query->the_post(); ?>

            <article class="small-post">

                <a href="<?php the_permalink(); ?>">

                    <div class="thumbnail">

                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium_large');
                        }
                        ?>

                        <div class="content">

                            <h4>

                                <?php the_title(); ?>

                            </h4>

                        </div>

                    </div>

                    

                </a>

            </article>

        <?php endwhile; ?>

    </div>

</div>