<article class="publication-card h-100">

    <a href="<?php the_permalink(); ?>">

        <div class="publication-image">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php endif; ?>

            <div class="overlay-heading">
                
            </div>

            <div class="publication-content">

                <h3><?php the_title(); ?></h3>

            </div>
        </div>
        

    </a>

</article>