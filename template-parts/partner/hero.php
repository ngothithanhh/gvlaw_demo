<?php
$our_people_page = get_page_by_path('our-people');
$our_people_url = $our_people_page
    ? get_permalink($our_people_page)
    : home_url('/our-people/');
?>

<section class="hero-banner">
    <div class="banner">
        
    </div>
    <div class="content">
        <div class="container">
            <div class="breadcrumb">

                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>

                <span> / </span>

                <a href="<?php echo esc_url($our_people_url); ?>">
                    Our People
                </a>


                <span> / </span>

                <span><?php the_title(); ?></span>

            </div>
        </div>
    </div>
</section>
