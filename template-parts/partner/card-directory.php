<?php

$positions = get_the_terms(get_the_ID(), 'position');
$position_name = '';

if ($positions && !is_wp_error($positions)) {
    $position_name = $positions[0]->name;
}
?>

<article class="people-card">
    <a class="people-card__link" href="<?php the_permalink(); ?>">
        <div class="people-card__image">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php else : ?>
                <div class="people-card__placeholder" aria-hidden="true">
                    <i class="bi bi-person"></i>
                </div>
            <?php endif; ?>
        </div>

        <div class="people-card__content">
            <h2><?php the_title(); ?></h2>

            <?php if ($position_name) : ?>
                <p><?php echo esc_html($position_name); ?></p>
            <?php endif; ?>
        </div>
    </a>
</article>
