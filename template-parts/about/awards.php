<section class="about-awards">

    <div class="container">

        <div class="section-heading">
            <h2>HONOR RANKS & AWARDS</h2>
            <span></span>
        </div>

        <?php

        $query = new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => 9,
            'category_name'  => 'honor-ranks-awards', // slug category
            'post_status'    => 'publish'
        ]);

        if($query->have_posts()) :
        ?>

        <div class="swiper awardsSwiper">

            <div class="swiper-wrapper">

                <?php while($query->have_posts()) : $query->the_post(); ?>

                    <div class="swiper-slide">

                        <article class="award-card">

                            <a href="<?php the_permalink(); ?>">

                                <div class="award-image">

                                    <?php if(has_post_thumbnail()) : ?>

                                        <?php the_post_thumbnail('large'); ?>

                                    <?php endif; ?>

                                </div>

                                <div class="award-content">

                                    <h3><?php the_title(); ?></h3>

                                </div>

                            </a>

                        </article>

                    </div>

                <?php endwhile; ?>

            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

        </div>

        <?php endif; wp_reset_postdata(); ?>

        <div class="text-center mt-5">

            <a href="<?php echo esc_url(gvlaw_page_url('honor-ranks-awards')); ?>"
               class="btn-read-more">

                <?php echo esc_html(gvlaw_translate('READ MORE')); ?>

            </a>

        </div>

    </div>

</section>
