<?php
get_header();
get_template_part('template-parts/about/hero', null, [
    'title' => get_the_title(),
    'background' => get_template_directory_uri() . '/assets/images/contact.png',
]);
?>
<section class="contact-section">
    <div class="container">
        <?php gvlaw_language_template_part('template-parts/contact/copy'); ?>
    </div>
</section>
<?php get_footer(); ?>
