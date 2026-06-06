<?php
if (!defined('ABSPATH')) { exit; }

function ds_scuderia_get_species_order() {
    return ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'];
}

add_shortcode('ds_scuderia_product_tabs', function ($atts) {
    $atts = shortcode_atts(['limit' => -1], $atts);

    $species_terms = get_terms([
        'taxonomy' => 'species',
        'hide_empty' => true,
    ]);

    if (empty($species_terms) || is_wp_error($species_terms)) {
        return '<p>No products available yet.</p>';
    }

    $order = ds_scuderia_get_species_order();
    usort($species_terms, function ($a, $b) use ($order) {
        $pa = array_search($a->name, $order, true);
        $pb = array_search($b->name, $order, true);
        $pa = ($pa === false) ? 999 : $pa;
        $pb = ($pb === false) ? 999 : $pb;
        return $pa <=> $pb ?: strcmp($a->name, $b->name);
    });

    ob_start();
    echo '<div class="ds-product-browser" data-browser="scuderia-products">';

    echo '<div class="ds-browser-heading">';
    echo '<p class="eyebrow red">Product Library</p>';
    echo '<h2>Choose a species, then choose a category</h2>';
    echo '<p>Products are organized using the updated classification sheet. Each card can be edited in WordPress with its own image, product details, and brochure information.</p>';
    echo '</div>';

    echo '<div class="ds-tabs ds-species-tabs" role="tablist">';
    $i = 0;
    foreach ($species_terms as $term) {
        $active = $i === 0 ? ' is-active' : '';
        echo '<button class="ds-tab ds-species-tab' . esc_attr($active) . '" data-target="ds-panel-' . esc_attr($term->slug) . '" type="button">' . esc_html($term->name) . '</button>';
        $i++;
    }
    echo '</div>';

    $i = 0;
    foreach ($species_terms as $term) {
        $active = $i === 0 ? ' is-active' : '';
        echo '<div id="ds-panel-' . esc_attr($term->slug) . '" class="ds-panel ds-species-panel' . esc_attr($active) . '">';
        echo ds_scuderia_render_species_products($term, intval($atts['limit']));
        echo '</div>';
        $i++;
    }

    echo '</div>';
    return ob_get_clean();
});

function ds_scuderia_render_species_products($species_term, $limit = -1) {
    $q = new WP_Query([
        'post_type' => 'scuderia_product',
        'posts_per_page' => $limit,
        'tax_query' => [[
            'taxonomy' => 'species',
            'field' => 'term_id',
            'terms' => $species_term->term_id,
        ]],
        'orderby' => 'title',
        'order' => 'ASC',
    ]);

    if (!$q->have_posts()) {
        return '<p>No products under this species yet.</p>';
    }

    $products = [];
    $classes = [];

    while ($q->have_posts()) {
        $q->the_post();
        $post_id = get_the_ID();
        $terms = get_the_terms($post_id, 'product_classification');
        $term_slugs = [];
        $term_names = [];

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $t) {
                $term_slugs[] = $t->slug;
                $term_names[] = $t->name;
                $classes[$t->slug] = $t->name;
            }
        }

        $products[] = [
            'id' => $post_id,
            'title' => function_exists('ds_scuderia_product_display_title') ? ds_scuderia_product_display_title($post_id) : get_the_title(),
            'excerpt' => get_the_excerpt(),
            'permalink' => get_permalink(),
            'image' => get_the_post_thumbnail_url($post_id, 'medium_large'),
            'classes' => $term_slugs,
            'class_names' => $term_names,
            'supplier' => get_post_meta($post_id, '_ds_supplier', true),
            'subtitle' => get_post_meta($post_id, '_ds_subtitle', true),
            'consumed_via' => get_post_meta($post_id, '_ds_consumed_via', true),
            'icon_label' => get_post_meta($post_id, '_ds_icon_label', true),
            'select_area_only' => function_exists('ds_scuderia_product_is_select_area_only') ? ds_scuderia_product_is_select_area_only($post_id) : false,
        ];
    }
    wp_reset_postdata();

    asort($classes, SORT_NATURAL | SORT_FLAG_CASE);

    $out = '<div class="ds-classification-tabs">';
    $out .= '<button class="ds-filter is-active" type="button" data-filter="all">All Products <span>' . count($products) . '</span></button>';
    foreach ($classes as $slug => $name) {
        $count = 0;
        foreach ($products as $p) { if (in_array($slug, $p['classes'], true)) { $count++; } }
        $out .= '<button class="ds-filter" type="button" data-filter="' . esc_attr($slug) . '">' . esc_html($name) . ' <span>' . intval($count) . '</span></button>';
    }
    $out .= '</div>';

    $out .= '<div class="product-grid ds-filter-grid">';
    foreach ($products as $p) {
        $class_attr = implode(' ', array_map('sanitize_html_class', $p['classes']));
        $badge = !empty($p['class_names']) ? $p['class_names'][0] : 'Product';
        $subtitle = $p['subtitle'] ?: $p['excerpt'];
        $supplier = $p['supplier'] ? '<span class="supplier">' . esc_html($p['supplier']) . '</span>' : '';
        $via = $p['consumed_via'] ? '<span class="via">Via ' . esc_html($p['consumed_via']) . '</span>' : '';

        $out .= '<a class="product-card ds-product-item ' . esc_attr($class_attr) . '" data-classes="' . esc_attr(implode(',', $p['classes'])) . '" href="' . esc_url($p['permalink']) . '">';
        if ($p['image']) {
            $out .= '<span class="product-thumb" style="background-image:url(' . esc_url($p['image']) . ')"></span>';
        } else {
            $out .= '<span class="product-thumb product-thumb-placeholder"><span>' . esc_html($p['icon_label'] ?: mb_substr($p['title'], 0, 2)) . '</span></span>';
        }
        $out .= '<span class="badge">' . esc_html($badge) . '</span>';
        $out .= '<h3>' . esc_html($p['title']) . '</h3>';
        $out .= '<p>' . esc_html($subtitle) . '</p>';
        $out .= '<span class="card-meta">' . $supplier . $via . '</span>';
        $out .= '<strong class="view-link">View details →</strong>';
        $out .= '</a>';
    }
    $out .= '</div>';
    foreach ($products as $p) {
        if (!empty($p['select_area_only'])) {
            $out .= '<p class="product-area-note">* For select areas only.</p>';
            break;
        }
    }

    return $out;
}



function ds_scuderia_home_offering_defaults() {
    return [
        'Swine' => [
            'Anticoccidials',
            'Non-Antibiotic Growth Promotion and Performance Enhancement',
            'Non-Antibiotic Diarrhea Control',
            'NSAIDs',
            'Antimicrobial',
            'Dewormers',
            'Fly Control',
            'Energy Supplementation',
            'Disinfectants',
            'Swine Weighing Scale',
            'Sperm Analyzer',
        ],
        'Poultry' => [
            'Gut Health',
            'Non-Antibiotic Growth Promotion and Performance Enhancement',
            'Non-Antibiotic Diarrhea Control',
            'NSAIDs',
            'Antimicrobial',
            'Dewormers',
            'Fly Control',
            'Energy Supplementation',
            'Disinfectants',
        ],
        'Aquaculture' => [
            'Digestive Integrity',
            'Disease Control',
            'Energy Supplementation',
            'Non-Antibiotic Growth Promotion and Performance',
            'Pathogen Reduction',
            'Pellet Durability',
            'Toxin Binders',
            'Water Quality Assurance',
        ],
        'Crop Nutrition' => [
            'Foliar Fertilizers',
            'Soil Conditioners',
        ],
    ];
}

function ds_scuderia_get_home_offering_items_for_species($species_name) {
    $items = [];

    $species = get_term_by('name', $species_name, 'species');
    if ($species && !is_wp_error($species)) {
        $products = get_posts([
            'post_type' => 'scuderia_product',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'tax_query' => [[
                'taxonomy' => 'species',
                'field' => 'term_id',
                'terms' => $species->term_id,
            ]],
        ]);

        if (!empty($products)) {
            $term_ids = [];
            foreach ($products as $product_id) {
                $terms = wp_get_post_terms($product_id, 'product_classification');
                if (!empty($terms) && !is_wp_error($terms)) {
                    foreach ($terms as $term) {
                        $term_ids[$term->term_id] = $term->name;
                    }
                }
            }
            if (!empty($term_ids)) {
                $items = array_values($term_ids);
                natcasesort($items);
                $items = array_values($items);
            }
        }
    }

    $defaults = ds_scuderia_home_offering_defaults();
    if (empty($items) && isset($defaults[$species_name])) {
        $items = $defaults[$species_name];
    }

    return apply_filters('ds_scuderia_home_offering_items', $items, $species_name);
}

add_shortcode('ds_scuderia_home_offerings', function ($atts) {
    $atts = shortcode_atts([
        'eyebrow' => 'What We’re Offering',
        'title' => 'Best-in-class products and innovative services',
        'intro' => 'We only offer the highest quality products from the most reputable suppliers to ensure improved performance and a satisfying experience for everyone.',
        'species' => 'Swine,Poultry,Aquaculture,Crop Nutrition',
    ], $atts, 'ds_scuderia_home_offerings');

    $species_names = array_filter(array_map('trim', explode(',', $atts['species'])));
    if (empty($species_names)) {
        $species_names = array_keys(ds_scuderia_home_offering_defaults());
    }

    ob_start();
    ?>
    <section class="home-offerings-section" data-home-offerings="scuderia">
        <div class="container">
            <div class="home-offerings-heading">
                <p class="eyebrow"><?php echo esc_html($atts['eyebrow']); ?></p>
                <h2><?php echo esc_html($atts['title']); ?></h2>
                <p><?php echo esc_html($atts['intro']); ?></p>
            </div>
            <div class="home-offerings-layout">
                <div class="home-offering-tabs" role="tablist" aria-label="Product offering species">
                    <?php foreach ($species_names as $index => $species_name):
                        $target = 'home-offering-' . sanitize_title($species_name);
                    ?>
                        <button class="home-offering-tab<?php echo $index === 0 ? ' is-active' : ''; ?>" type="button" data-target="<?php echo esc_attr($target); ?>">
                            <?php echo esc_html($species_name); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="home-offering-panels">
                    <?php foreach ($species_names as $index => $species_name):
                        $target = 'home-offering-' . sanitize_title($species_name);
                        $items = ds_scuderia_get_home_offering_items_for_species($species_name);
                    ?>
                        <div id="<?php echo esc_attr($target); ?>" class="home-offering-panel<?php echo $index === 0 ? ' is-active' : ''; ?>">
                            <div class="home-offering-panel-inner">
                                <h3><?php echo esc_html($species_name); ?></h3>
                                <?php if (!empty($items)): ?>
                                    <ul>
                                        <?php foreach ($items as $item): ?>
                                            <li><?php echo esc_html($item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>No classifications added yet.</p>
                                <?php endif; ?>
                                <a class="offering-link" href="<?php echo esc_url(home_url('/products/')); ?>">View products →</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
});

add_shortcode('ds_scuderia_product_summary', function () {
    if (get_post_type() !== 'scuderia_product') { return ''; }

    $species = wp_get_post_terms(get_the_ID(), 'species', ['fields' => 'names']);
    $classifications = wp_get_post_terms(get_the_ID(), 'product_classification', ['fields' => 'names']);

    $rows = [
        'Brand' => get_post_meta(get_the_ID(), '_ds_brand', true) ?: get_the_title(),
        'Supplier' => get_post_meta(get_the_ID(), '_ds_supplier', true),
        'Species' => implode(', ', $species),
        'Classification' => implode(', ', $classifications),
        'Consumed Via' => get_post_meta(get_the_ID(), '_ds_consumed_via', true),
        'Description' => get_post_meta(get_the_ID(), '_ds_description', true),
        'Active Ingredient' => get_post_meta(get_the_ID(), '_ds_active_ingredient', true),
        'Formulation' => get_post_meta(get_the_ID(), '_ds_formulation', true),
        'Packaging' => get_post_meta(get_the_ID(), '_ds_packaging', true),
    ];

    $out = '<table class="summary-table"><tbody>';
    foreach ($rows as $label => $value) {
        if ($value === '') { continue; }
        $out .= '<tr><th>' . esc_html($label) . '</th><td>' . esc_html($value) . '</td></tr>';
    }
    $out .= '</tbody></table>';
    if (function_exists('ds_scuderia_product_is_select_area_only') && ds_scuderia_product_is_select_area_only(get_the_ID())) {
        $out .= '<p class="product-area-note">* For select areas only.</p>';
    }

    return $out;
});

function ds_scuderia_textarea_to_section($meta_key, $title, $as_list = false) {
    $value = trim(get_post_meta(get_the_ID(), $meta_key, true));
    if ($value === '') { return ''; }

    $out = '<section class="product-info-section"><h2>' . esc_html($title) . '</h2>';
    if ($as_list) {
        $out .= '<ul class="feature-list">';
        foreach (preg_split('/\r\n|\r|\n/', $value) as $line) {
            $line = trim($line);
            if ($line !== '') { $out .= '<li>' . esc_html($line) . '</li>'; }
        }
        $out .= '</ul>';
    } else {
        $out .= wpautop(esc_html($value));
    }
    $out .= '</section>';

    return $out;
}

add_shortcode('ds_scuderia_product_details', function () {
    if (get_post_type() !== 'scuderia_product') { return ''; }
    $out  = ds_scuderia_textarea_to_section('_ds_formula', 'Formula / Composition');
    $out .= ds_scuderia_textarea_to_section('_ds_directions', 'Directions for Use');
    $out .= ds_scuderia_textarea_to_section('_ds_withdrawal', 'Withdrawal Period');
    $out .= ds_scuderia_textarea_to_section('_ds_presentation', 'Presentation / Notes');
    return $out;
});

add_shortcode('ds_scuderia_careers_form', function () {
    ob_start(); ?>
    <form class="careers-form" method="post" enctype="multipart/form-data">
        <input type="text" name="first_name" placeholder="First name" required>
        <input type="text" name="middle_name" placeholder="Middle name">
        <input type="text" name="last_name" placeholder="Last name" required>
        <input type="email" name="email" placeholder="Email address" required>
        <input type="file" name="resume" accept=".pdf,.doc,.docx">
        <button type="submit">Submit Application</button>
        <p class="form-note">This starter form is front-end ready. Connect it to SMTP/Form plugin before live launch.</p>
    </form>
    <?php return ob_get_clean();
});


add_shortcode('ds_scuderia_product_gallery', function () {
    if (get_post_type() !== 'scuderia_product') { return ''; }
    $ids_raw = get_post_meta(get_the_ID(), '_ds_gallery_ids', true);
    if (!$ids_raw) { return ''; }
    $ids = array_filter(array_map('absint', preg_split('/\s*,\s*/', $ids_raw)));
    if (!$ids) { return ''; }
    $out = '<section class="product-gallery"><h2>Product Images</h2><div class="product-gallery-grid">';
    foreach ($ids as $id) {
        $img = wp_get_attachment_image($id, 'large');
        if ($img) { $out .= '<figure>' . $img . '</figure>'; }
    }
    $out .= '</div></section>';
    return $out;
});

add_shortcode('ds_scuderia_product_brochure', function () {
    if (get_post_type() !== 'scuderia_product') { return ''; }
    $url = get_post_meta(get_the_ID(), '_ds_brochure_url', true);
    if (!$url) { return ''; }
    return '<p class="product-brochure"><a class="btn btn-primary" href="' . esc_url($url) . '" target="_blank" rel="noopener">View Product Brochure</a></p>';
});
