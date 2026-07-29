<?php

?>

<section class="about-intro" aria-labelledby="about-intro-title">
    <div class="container">
        <div class="about-intro__flow">
            <header class="about-intro__lead">
                <h2 id="about-intro-title"><?php echo esc_html(gvlaw_translate('A Leading International Law Firm')); ?></h2>
                <span class="about-intro__rule" aria-hidden="true"></span>
            </header>

            <div class="about-intro__copy">
                <?php gvlaw_language_template_part('template-parts/about/intro-copy'); ?>
            </div>

            <?php gvlaw_language_template_part('template-parts/about/intro-actions'); ?>
        </div>
    </div>
</section>
