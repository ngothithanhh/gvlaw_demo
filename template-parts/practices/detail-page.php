<?php

$title = $args['title'] ?? get_the_title();
$background = $args['background'] ?? get_template_directory_uri() . '/assets/images/Mask-Group-184.png';
$firm_label = preg_match('/\bLAW$/i', $title) ? $title . ' FIRM' : $title . ' LAW FIRM';

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title'      => $title,
        'background' => $background,
    ]
);
?>

<style>
    .hero-overlay {
        background: none;
    }
</style>

<section class="feature-content">
    <div class="container">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<div class="contact-info container">
    <div class="row">
        <div class="col-lg-6">
            <h3>
                <?php
                printf(
                    /* translators: %s is the practice name. */
                    esc_html__('GLOBAL VIETNAM LAWYERS | %s', 'gvlaw'),
                    esc_html($firm_label)
                );
                ?>
            </h3>

            <div class="office">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-4 (1).png'); ?>" alt="">
                <div>
                    <p>
                        <strong><?php esc_html_e('Ho Chi Minh:', 'gvlaw'); ?></strong>
                        8th Floor, Centec Tower, 72-74 Nguyen Thi Minh Khai Street, Xuan Hoa Ward,
                        Ho Chi Minh City, Viet Nam
                    </p>
                </div>
            </div>

            <div class="office">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-4 (1).png'); ?>" alt="">
                <div>
                    <p>
                        <strong><?php esc_html_e('Ha Noi:', 'gvlaw'); ?></strong>
                        10th Floor, CDC Building, 25 Le Dai Hanh Street, Hai Ba Trung Ward, Ha Noi, Vietnam
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="contact-item">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-5 (1).png'); ?>" alt="">
                <div>
                    <span><?php esc_html_e('E-mail', 'gvlaw'); ?></span>
                    <a href="mailto:info@gvlawyers.com.vn">info@gvlawyers.com.vn</a>
                </div>
            </div>

            <div class="contact-item">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-6 (1).png'); ?>" alt="">
                <div>
                    <span><?php esc_html_e('Hotline', 'gvlaw'); ?></span>
                    <a href="tel:+842836223555">+84 (28) 3622 3555</a>
                </div>
            </div>

            <div class="contact-item">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-7.png'); ?>" alt="">
                <div>
                    <span><?php esc_html_e('Monday to Friday', 'gvlaw'); ?></span>
                    <p>8:30-18:30</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_template_part('template-parts/home/practices'); ?>

<?php get_footer(); ?>
