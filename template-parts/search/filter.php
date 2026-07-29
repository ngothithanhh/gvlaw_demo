<?php

$search = $_GET['search'] ?? '';
$year   = $_GET['year'] ?? '';
$cat    = $_GET['category'] ?? '';

$taxonomy = $args['taxonomy'] ?? 'category';

$terms = get_terms([
    'taxonomy'   => $taxonomy,
    'hide_empty' => true,
]);

// echo '<pre>';
// print_r($terms);
// echo '</pre>';

?>

<form method="GET" class="publication-filter">

    <input
        type="text"
        name="search"
        value="<?= esc_attr($search); ?>"
        placeholder="<?php echo esc_attr(gvlaw_translate('Search...')); ?>"
    >

    <select name="category">

        <option value="">Category</option>

        <?php foreach ($terms as $term) : ?>

            <option
                value="<?= $term->term_id; ?>"
                <?= selected($cat, $term->term_id, false); ?>
            >
                <?= esc_html($term->name); ?>
            </option>

            

        <?php endforeach; ?>

    </select>

    <select name="year">

        <option value="">Year</option>

        <?php for ($i = date('Y'); $i >= 2012; $i--) : ?>

            <option
                value="<?= $i; ?>"
                <?= selected($year, $i, false); ?>
            >
                <?= $i; ?>
            </option>

        <?php endfor; ?>

    </select>

    <button class="submit" type="submit">SEARCH</button>

</form>
