<?php
$title = $args['title'] ?? get_the_title();
$background = $args['background'] ?? get_template_directory_uri() . '/assets/images/gvlawyers-local-c0znI3Ou39qihvy.png';
?>

<section class="hero-banner" style="background-image:url('<?php echo esc_url($background); ?>');">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="hero-content">

            <h1><?php echo esc_html($title); ?></h1>

            <div class="breadcrumb">

                <?php
                if(function_exists('bcn_display')){
                    bcn_display();
                }else{
                    echo '<a href="'.home_url().'">Home </a> / '.$title;
                }
                ?>

            </div>

        </div>

    </div>

</section>