<?php

get_header();

get_template_part(
    'template-parts/about/hero',
    null,
    [
        'title' => get_the_title(),
        'background' => get_template_directory_uri() . '/assets/images/contact.png'
    ]
);
?>

<style>
    .hero-overlay {
        background: none;
    }
</style>

<section class="contact-section">

    <div class="container">

        <div class="row">

            <!-- LEFT -->

            <div class="col-lg-6">

                <div class="contact-office">

                    <h2 class="section-title">
                        FIND AND CONTACT US IN
                    </h2>

                    <div class="office-tabs">

                        <button
                            class="office-tab active"
                            data-office="hcm">

                            HO CHI MINH

                        </button>

                        <button
                            class="office-tab"
                            data-office="hn">

                            HA NOI

                        </button>

                    </div>

                    <!-- HCM -->

                    <div
                        class="office-content active"
                        id="office-hcm">

                        <h3>

                            Ho Chi Minh City – Head Office

                        </h3>

                        <ul>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-4 (1).png'); ?>" alt="">


                                <span>

                                    8th Floor, Centec Tower,
                                    72–74 Nguyen Thi Minh Khai Street,
                                    Xuan Hoa Ward,
                                    Ho Chi Minh City,
                                    Vietnam

                                </span>

                            </li>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/email.png'); ?>" alt="">

                                <a href="mailto:info@gvlawyers.com.vn">

                                    info@gvlawyers.com.vn

                                </a>

                            </li>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/phone.png'); ?>" alt="">

                                <a href="tel:+842836223555">

                                    +84 (28) 3622 3555

                                </a>

                            </li>

                        </ul>

                    </div>

                    <!-- HANOI -->

                    <div
                        class="office-content"
                        id="office-hn">

                        <h3>

                            Ha Noi Office

                        </h3>

                        <ul>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/svg-4 (1).png'); ?>" alt="">

                                <span>

                                    10C1, 10th Floor, CDC Building, 25 Le Dai Hanh Street, Hai Ba Trung Ward, Hanoi, Vietnam

                                </span>

                            </li>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/email.png'); ?>" alt="">

                                <a href="mailto:info@gvlawyers.com.vn">

                                    info@gvlawyers.com.vn

                                </a>

                            </li>

                            <li>

                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/phone.png'); ?>" alt="">

                                <a href="tel:+84 (28) 3622 3555">

                                    +84 (28) 3622 3555

                                </a>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-6">

                <div class="contact-form">

                    <h2 class="section-title">

                        CONNECTING WITH US

                    </h2>

                    <?php
                    echo do_shortcode(
                        '[contact-form-7 id="368c41a" title="contact"]'
                    );
                    ?>

                </div>

            </div>

        </div>

    </div>

</section>


<?php get_footer(); ?>
