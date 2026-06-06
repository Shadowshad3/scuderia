<?php
if (!defined('ABSPATH')) { exit; }

add_action('init', 'ds_scuderia_register_product_cpt');
function ds_scuderia_register_product_cpt() {
    register_post_type('scuderia_product', [
        'labels' => [
            'name' => 'Scuderia Products',
            'singular_name' => 'Scuderia Product',
            'add_new_item' => 'Add New Product',
            'edit_item' => 'Edit Product',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-products',
        'has_archive' => true,
        'rewrite' => ['slug' => 'products'],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('species', ['scuderia_product'], [
        'labels' => ['name' => 'Species', 'singular_name' => 'Species'],
        'public' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'species'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('product_classification', ['scuderia_product'], [
        'labels' => ['name' => 'Classifications', 'singular_name' => 'Classification'],
        'public' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'classification'],
        'show_in_rest' => true,
    ]);
}

add_action('add_meta_boxes', function () {
    add_meta_box('ds_product_summary', 'Product Summary and Details', 'ds_scuderia_product_summary_metabox', 'scuderia_product', 'normal', 'high');
});

function ds_scuderia_product_summary_metabox($post) {
    wp_nonce_field('ds_product_summary_save', 'ds_product_summary_nonce');

    $simple_fields = [
        'supplier' => 'Supplier',
        'brand' => 'Brand',
        'subtitle' => 'Product Subtitle',
        'description' => 'Description',
        'active_ingredient' => 'Active Ingredient',
        'formulation' => 'Formulation',
        'packaging' => 'Packaging',
        'consumed_via' => 'Consumed Via',
        'brochure_url' => 'Brochure / PDF URL',
        'gallery_ids' => 'Product Gallery Image IDs',
        'icon_label' => 'Product Icon Label',
    ];

    echo '<p><strong>Images:</strong> Use the normal WordPress <em>Featured Image</em> box for the main product image. For multiple images, upload them in Media Library and paste their IDs in <em>Product Gallery Image IDs</em> separated by commas.</p>';
    echo '<p><strong>Brochure:</strong> Upload PDF/brochure in Media Library and paste the file URL in <em>Brochure / PDF URL</em>.</p>';
    echo '<table class="form-table"><tbody>';

    foreach ($simple_fields as $field => $label) {
        $value = get_post_meta($post->ID, '_ds_' . $field, true);
        echo '<tr><th><label for="ds_' . esc_attr($field) . '">' . esc_html($label) . '</label></th><td><input class="regular-text" type="text" id="ds_' . esc_attr($field) . '" name="ds_' . esc_attr($field) . '" value="' . esc_attr($value) . '"></td></tr>';
    }

    $textarea_fields = [
        'features' => 'Main Features - hidden on front-end' ,
        'formula' => 'Formula / Composition',
        'directions' => 'Directions for Use',
        'withdrawal' => 'Withdrawal Period',
        'presentation' => 'Presentation / Notes',
    ];

    foreach ($textarea_fields as $field => $label) {
        $value = get_post_meta($post->ID, '_ds_' . $field, true);
        echo '<tr><th><label for="ds_' . esc_attr($field) . '">' . esc_html($label) . '</label></th><td><textarea class="large-text" rows="5" id="ds_' . esc_attr($field) . '" name="ds_' . esc_attr($field) . '">' . esc_textarea($value) . '</textarea></td></tr>';
    }

    echo '</tbody></table>';
}

add_action('save_post_scuderia_product', function ($post_id) {
    if (!isset($_POST['ds_product_summary_nonce']) || !wp_verify_nonce($_POST['ds_product_summary_nonce'], 'ds_product_summary_save')) { return; }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }

    $text_fields = ['supplier','brand','subtitle','description','active_ingredient','formulation','packaging','consumed_via','gallery_ids','icon_label'];
    foreach ($text_fields as $field) {
        update_post_meta($post_id, '_ds_' . $field, sanitize_text_field($_POST['ds_' . $field] ?? ''));
    }
    update_post_meta($post_id, '_ds_brochure_url', esc_url_raw($_POST['ds_brochure_url'] ?? ''));

    $textarea_fields = ['features','formula','directions','withdrawal','presentation'];
    foreach ($textarea_fields as $field) {
        update_post_meta($post_id, '_ds_' . $field, sanitize_textarea_field($_POST['ds_' . $field] ?? ''));
    }
});

function ds_scuderia_install_terms() {
    $species = ['Swine','Poultry','Aquaculture','Crop Nutrition','Ruminants','All Species'];
    foreach ($species as $term) {
        if (!term_exists($term, 'species')) { wp_insert_term($term, 'species'); }
    }

    $classes = [
        'Anticoccidials',
        'Antibiotics',
        'Dewormers',
        'Disinfectants',
        'Energy Supplementation',
        'Equipment',
        'Fly Control',
        'Gut Health',
        'Digestive Integrity',
        'Disease Control',
        'Litter Conditioner',
        'Non-Antibiotic Diarrhea Control',
        'Non-Antibiotic Growth Promotion and Performance Enhancement',
        'NSAIDs',
        'Pathogen Reduction',
        'Pellet Durability',
        'Toxin Binders',
        'Water Quality Assurance',
        'Swine Weighing Scale',
        'Sperm Analyzer',
        'Foliar Fertilizers',
        'Soil Conditioners',
        'General Products',
    ];
    foreach ($classes as $term) {
        if (!term_exists($term, 'product_classification')) { wp_insert_term($term, 'product_classification'); }
    }
}

function ds_scuderia_seed_products() {
    $seed_version = '2026-06-06-client-update-v1';
    if (get_option('ds_scuderia_products_seeded_version') === $seed_version) { return; }

    $products = ds_scuderia_seed_product_data();

    foreach ($products as $p) {
        $post_id = ds_scuderia_find_existing_product($p);

        $features = '';
        if (!empty($p['features']) && is_array($p['features'])) {
            $features = implode("\n", $p['features']);
        }

        $content = ds_scuderia_build_default_product_content($p);

        $postarr = [
            'post_type' => 'scuderia_product',
            'post_status' => 'publish',
            'post_title' => $p['title'],
            'post_excerpt' => $p['subtitle'] ?? ($p['description'] ?? ''),
            'post_content' => $content,
        ];

        if ($post_id) {
            $postarr['ID'] = $post_id;
            wp_update_post($postarr);
        } else {
            $post_id = wp_insert_post($postarr);
        }

        if ($post_id && !is_wp_error($post_id)) {
            wp_set_object_terms($post_id, $p['species'], 'species');
            wp_set_object_terms($post_id, $p['classification'], 'product_classification');

            foreach (['supplier','brand','subtitle','description','active_ingredient','formulation','packaging','consumed_via','icon_label'] as $field) {
                update_post_meta($post_id, '_ds_' . $field, $p[$field] ?? '');
            }

            if (empty($p['icon_label'])) { update_post_meta($post_id, '_ds_icon_label', ds_scuderia_product_icon_label_from_name($p['title'], $p['brand'] ?? '')); }
            update_post_meta($post_id, '_ds_features', $features);
            foreach (['formula','directions','withdrawal','presentation'] as $field) {
                if (!empty($p[$field])) {
                    update_post_meta($post_id, '_ds_' . $field, $p[$field]);
                }
            }
        }
    }

    ds_scuderia_retire_removed_products();

    update_option('ds_scuderia_products_seeded', 1);
    update_option('ds_scuderia_products_seeded_version', $seed_version);
}

function ds_scuderia_find_existing_product($p) {
    $titles = array_merge([$p['title']], $p['aliases'] ?? []);
    foreach ($titles as $title) {
        $existing = get_page_by_title($title, OBJECT, 'scuderia_product');
        if ($existing) { return $existing->ID; }
    }
    return 0;
}

function ds_scuderia_build_default_product_content($p) {
    $out = '';
    if (!empty($p['subtitle'])) {
        $out .= '<p class="product-subtitle"><strong>' . esc_html($p['subtitle']) . '</strong></p>';
    }
    return $out;
}

function ds_scuderia_product_icon_label_from_name($title, $brand = '') {
    $haystack = strtoupper($title . ' ' . $brand);
    $map = [
        'ENERGY CORE PREMIX' => 'ECP',
        'ENERGY CORE LIQUID' => 'ECL',
        'FARMAXILIN WSP' => 'Fx WSP',
        'SPECTOMIX WSP' => 'Sm WSP',
        'SUPRAMULIN 80' => 'Sn80',
        'SUPRAMULIN 20' => 'Sn20',
        'FARMAFLOR 30' => 'Ff30',
        'FARMAFLOR 10' => 'Ff10',
        'FARMAFLOR 4' => 'Ff4',
        'FARMAXILIN 50' => 'Fx50',
        'ISPERM MCASA' => 'IS',
        'METAVOLIN HERBAL' => 'MH',
        'CONTROL PIG' => 'CP',
        '42 DEGREE' => '42D',
        'BESTAQUAM' => 'BQ',
        'FB-DOXI' => 'Fd',
        'HI-BAC' => 'Hb',
        'IVERBASE' => 'Iv',
        'OXYVERM' => 'Ov',
        'LINCOFARM' => 'Lf',
        'MAX-MINERAL' => 'MM',
        'PROMOTIN TR' => 'Pt',
        'SPECTOMIX' => 'Sm',
        'T-GROW' => 'Tg',
        'TURBOVIM' => 'Tv',
    ];
    foreach ($map as $needle => $label) {
        if (strpos($haystack, $needle) !== false) { return $label; }
    }
    return mb_substr(preg_replace('/[^A-Za-z0-9]/', '', $brand ?: $title), 0, 2);
}

function ds_scuderia_product_is_select_area_only($post_id) {
    $supplier = get_post_meta($post_id, '_ds_supplier', true);
    $brand = get_post_meta($post_id, '_ds_brand', true);
    $title = get_the_title($post_id);
    return (strcasecmp($supplier, 'ADM') === 0 || stripos($brand . ' ' . $title, 'Bestaquam') !== false);
}

function ds_scuderia_product_display_title($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $title = get_the_title($post_id);
    if (ds_scuderia_product_is_select_area_only($post_id) && substr($title, -1) !== '*') {
        $title .= '*';
    }
    return $title;
}

function ds_scuderia_retire_removed_products() {
    foreach (['FARMAFLOR 50 Premix', 'Farmaflor 50'] as $title) {
        $post = get_page_by_title($title, OBJECT, 'scuderia_product');
        if ($post && $post->post_status !== 'draft') {
            wp_update_post(['ID' => $post->ID, 'post_status' => 'draft']);
        }
    }
}

function ds_scuderia_seed_product_data() {
    return [
        [
                    'title' => 'HI-BAC Premix',
                    'aliases' => ['Hi-Bac'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Hi-Bac',
                    'subtitle' => 'Tilmicosin 50% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Tilmicosin (as phosphate)',
                    'formulation' => 'In-Feed, 50%',
                    'packaging' => '25kg Bag',
                    'features' => ['Superior efficacy in the fight against respiratory pathogens in poultry and swine.', 'Excellent stability and miscibility.', 'Manufactured with corrected active molecule concentration.'],
                ],
        [
                    'title' => 'SUPRAMULIN 80 Premix',
                    'aliases' => ['Supramulin 80'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Supramulin 80',
                    'subtitle' => 'Tiamulin 80% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Tiamulin hydrogen fumarate',
                    'formulation' => 'In-Feed, 80%',
                    'packaging' => '15kg Bag',
                    'features' => ['Safety and efficacy in the control of respiratory and enteric diseases.', 'Thermostability and stability in feed.', 'More concentrated formula and excellent miscibility.'],
                ],
        [
                    'title' => 'SUPRAMULIN 20 Premix',
                    'aliases' => ['Supramulin 20'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Supramulin 20',
                    'subtitle' => 'Tiamulin 20% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Tiamulin hydrogen fumarate',
                    'formulation' => 'In-Feed, 20%',
                    'packaging' => '10kg Pail',
                    'features' => ['Helps control enteric diseases in swine and mycoplasmosis in poultry.', 'Thermostability and multidose stability.', 'Excellent miscibility.'],
                ],
        [
                    'title' => 'FARMAFLOR 30 Premix',
                    'aliases' => ['Farmaflor 30'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Farmaflor 30',
                    'subtitle' => 'Florfenicol 30% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Florfenicol',
                    'formulation' => 'In-Feed, 30%',
                    'packaging' => '25kg Bag',
                    'features' => ['More concentrated florfenicol formula.', 'Reduced warehouse stock and formula space.', 'Excellent fluidity and thermostability.'],
                ],
        [
                    'title' => 'FARMAFLOR 4 Premix',
                    'aliases' => ['Farmaflor 4'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Farmaflor 4',
                    'subtitle' => 'Florfenicol 4% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Florfenicol',
                    'formulation' => 'In-Feed, 4%',
                    'packaging' => '20kg Bag',
                    'features' => ['Wide protection of swine health.', 'Excellent fluidity.', 'Thermostability and proven efficacy.'],
                ],
        [
                    'title' => 'FARMAXILIN Premix',
                    'aliases' => ['Farmaxilin 50'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Farmaxilin 50',
                    'subtitle' => 'Amoxicillin 50% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Amoxicillin (as trihydrate)',
                    'formulation' => 'In-Feed, 50%',
                    'packaging' => '20kg Bag',
                    'features' => ['A single product, many solutions.', 'Broad-spectrum bactericidal action.', 'Excellent stability and miscibility.'],
                ],
        [
                    'title' => 'PROMOTIN TR Premix',
                    'aliases' => [],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Promotin TR',
                    'subtitle' => 'Colistin 50% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Colistin (as sulfate)',
                    'formulation' => 'In-Feed, 50%',
                    'packaging' => '25kg Bag',
                    'features' => ['Efficacy against bacterial enteritis in poultry and swine.', 'Corrected molecular formulation.', 'Designed for feed-based use.'],
                ],
        [
                    'title' => 'SPECTOMIX Premix',
                    'aliases' => ['Spectomix'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Spectomix',
                    'subtitle' => 'Lincomycin 22% + Spectinomycin 22% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Lincomycin + Spectinomycin',
                    'formulation' => 'In-Feed, 44%',
                    'packaging' => '25kg Bag',
                    'features' => ['Broad-spectrum solution against enteric diseases.', 'Combination of lincomycin and spectinomycin.', 'Excellent stability, fluidity and miscibility.'],
                ],
        [
                    'title' => 'LINCOFARM TR Premix',
                    'aliases' => [],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Lincofarm TR',
                    'subtitle' => 'Lincomycin 44% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Lincomycin (as hydrochloride)',
                    'formulation' => 'In-Feed, 44%',
                    'packaging' => '25kg Bag',
                    'features' => ['Proven efficacy in enteric disease control.', 'Thermostability and high solubility in water.', 'Stability in feed.'],
                ],
        [
                    'title' => 'FB-DOXI Premix',
                    'aliases' => ['FB-Doxi'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'FB-Doxi',
                    'subtitle' => 'Doxycycline 50% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Doxycycline (as hyclate)',
                    'formulation' => 'In-Feed, 50%',
                    'packaging' => '25kg Bag',
                    'features' => ['Superior efficacy in respiratory disease control.', 'High oral absorption and liposolubility.', 'Excellent fluidity and miscibility.'],
                ],
        [
                    'title' => 'T-GROW Premix',
                    'aliases' => ['T-Grow'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Feed',
                    'brand' => 'T-Grow',
                    'subtitle' => 'Tylosin 25% Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Tylosin (as phosphate)',
                    'formulation' => 'In-Feed, 25%',
                    'packaging' => '25kg Bag',
                    'features' => ['Ideal treatment for necrotic enteritis of poultry and ileitis of swine.', 'Corrected product with excellent miscibility.', 'Zero withdrawal period.'],
                ],
        [
                    'title' => 'IVERBASE Premix',
                    'aliases' => ['Iverbase'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine'],
                    'classification' => ['Dewormers'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Iverbase',
                    'subtitle' => 'Ivermectin 0.6% Premix',
                    'description' => 'Antiparasitic',
                    'active_ingredient' => 'Ivermectin',
                    'formulation' => 'In-Feed, 0.6%',
                    'packaging' => '25kg Bag',
                    'features' => ['Complete control of endoparasites and ectoparasites of swine.', 'Supports control of roundworms and ectoparasites.', 'Helps reduce losses at slaughter.'],
                ],
        [
                    'title' => 'OXYVERM Premix',
                    'aliases' => ['Oxyverm'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Dewormers'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Oxyverm',
                    'subtitle' => 'Oxybendazole 10% Premix Powder',
                    'description' => 'Dewormer',
                    'active_ingredient' => 'Oxybendazole',
                    'formulation' => 'Feed Premix, 10%',
                    'packaging' => '10kg Pail',
                    'features' => ['Elimination of roundworms in poultry and swine.', 'Excellent efficacy in the control of roundworms.', 'High safety in use.'],
                ],
        [
                    'title' => 'FARMAFLOR 10% Solution',
                    'aliases' => ['Farmaflor 10'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Water',
                    'brand' => 'Farmaflor 10',
                    'subtitle' => 'Florfenicol 10% Solution',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Florfenicol',
                    'formulation' => 'Solution, 10%',
                    'packaging' => '500mL Sachet',
                    'features' => ['Broad protection for poultry and swine health in solution form.', 'Rapid absorption and distribution in tissues.', 'Excellent solubility.'],
                ],
        [
                    'title' => 'FARMAXILIN WSP',
                    'aliases' => [],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Water',
                    'brand' => 'Farmaxilin 50 WSP',
                    'subtitle' => 'Amoxicillin 50% Water-Soluble Premix Powder',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Amoxicillin (as trihydrate)',
                    'formulation' => 'WSPremix, 50%',
                    'packaging' => '200g Sachets',
                    'features' => ['Water-soluble amoxicillin premix.', 'Stability in chlorinated and non-chlorinated water.', 'Thermostability and stability when mixed with feed.'],
                ],
        [
                    'title' => 'SPECTOMIX WSP',
                    'aliases' => [],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Water',
                    'brand' => 'Spectomix WSP',
                    'subtitle' => 'Lincomycin 22% + Spectinomycin 22% Water-Soluble Premix',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Lincomycin + Spectinomycin',
                    'formulation' => 'WSPremix, 22% + 22%',
                    'packaging' => '200g x 25 Sachets',
                    'features' => ['Water-soluble broad-spectrum antimicrobial.', 'Supports intestinal health management.', 'Excellent stability and miscibility.'],
                ],
        [
                    'title' => 'FB-DOXI WSP',
                    'aliases' => [],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Antibiotics'],
                    'consumed_via' => 'Water',
                    'brand' => 'FB-Doxi WSP',
                    'subtitle' => 'Doxycycline 50% Water-Soluble Premix Powder',
                    'description' => 'Antimicrobial',
                    'active_ingredient' => 'Doxycycline (as hyclate)',
                    'formulation' => 'WSPremix, 50%',
                    'packaging' => '200g x 25 Sachets',
                    'features' => ['Water-soluble doxycycline premix.', 'High oral absorption and high affinity for respiratory tract.', 'Greater antibacterial activity.'],
                ],
        [
                    'title' => 'COXIFARM PLUS Premix',
                    'aliases' => ['Coxifarm Plus'],
                    'supplier' => 'Farmabase',
                    'species' => ['Poultry'],
                    'classification' => ['Anticoccidials'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Coxifarm Plus',
                    'subtitle' => 'Salinomycin 21.6% + Diclazuril 0.3%',
                    'description' => 'Anticoccidial',
                    'active_ingredient' => 'Salinomycin + Diclazuril',
                    'formulation' => 'In-Feed, 21.6% + 0.3%',
                    'packaging' => '20kg Bag',
                    'features' => ['Synergistic effect on the control of coccidiosis.', 'Proven efficacy and excellent miscibility.', 'Flexible use in poultry programs.'],
                ],
        [
                    'title' => 'ENRABASE Premix',
                    'aliases' => ['Enrabase'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Enrabase',
                    'subtitle' => 'Enramycin 8% Premix',
                    'description' => 'Performance Enhancer',
                    'active_ingredient' => 'Enramycin',
                    'formulation' => 'In-Feed, 8%',
                    'packaging' => '25kg Bag',
                    'features' => ['Consistency and safety in maintaining intestinal health.', 'Preserves intestinal integrity.', 'Excellent stability and miscibility.'],
                ],
        [
                    'title' => 'CYDEX Premix',
                    'aliases' => ['Cydex'],
                    'supplier' => 'Farmabase',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Fly Control'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Cydex',
                    'subtitle' => 'Cyromazine 25% Premix',
                    'description' => 'Larvicide (IGR)',
                    'active_ingredient' => 'Cyromazine',
                    'formulation' => 'In-Feed, 25%',
                    'packaging' => '10kg Pail / 300g Jar',
                    'features' => ['Larvicide for the continuous control of flies.', 'Highly effective larvicide.', 'Flexible use in feed or spray applications.'],
                ],
        [
                    'title' => 'TURBOVIM Liquid',
                    'aliases' => ['Turbovim'],
                    'supplier' => 'XVet',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Water',
                    'brand' => 'Turbovim',
                    'subtitle' => 'Vitamins, Minerals, Amino Acid Supplement',
                    'description' => 'Vitamin, Mineral, Amino Acid Supplement',
                    'active_ingredient' => 'Vitamins, minerals and amino acids',
                    'formulation' => 'Liquid',
                    'packaging' => '1L and 5L plastic bottles',
                    'features' => ['Turbocharged support for mitigation of stress.', 'Helps improve growth performance.', 'Supports feed conversion and efficiency.'],
                ],
        [
                    'title' => 'MAX-MINERAL Liquid',
                    'aliases' => ['Max-Mineral'],
                    'supplier' => 'XVet',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Water',
                    'brand' => 'Max-Mineral',
                    'subtitle' => 'Egg Production Mineral Supplement',
                    'description' => 'Egg Production Supplement',
                    'active_ingredient' => 'Copper, Manganese, Zinc, Calcium, Phosphorus',
                    'formulation' => 'Liquid',
                    'packaging' => '5L plastic bottle',
                    'features' => ['Supply what is essential.', 'Supports egg quality and yield.', 'Helps correct mineral deficiency-related issues.'],
                ],
        [
                    'title' => 'METAVOLIN HERBAL Liquid',
                    'aliases' => ['Metavolin Herbal'],
                    'supplier' => 'XVet',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Water',
                    'brand' => 'Metavolin Herbal',
                    'subtitle' => 'Liver Tonic / Protectant',
                    'description' => 'Liver Tonic / Protectant',
                    'active_ingredient' => 'Botanical and mineral blend',
                    'formulation' => 'Liquid',
                    'packaging' => '5L plastic bottle',
                    'features' => ['Holistic botanical solution to hepatic problems.', 'Supports faster growth and improved feed efficiency.', 'Supports long-term hepatic protection.'],
                ],
        [
                    'title' => '42 DEGREE Liquid',
                    'aliases' => ['42 Degree'],
                    'supplier' => 'XVet',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['NSAIDs'],
                    'consumed_via' => 'Water',
                    'brand' => '42 Degree',
                    'subtitle' => 'Botanically-derived Anti-Inflammatory Drug (NSAID)',
                    'description' => 'NSAID',
                    'active_ingredient' => 'Botanical extracts and electrolytes',
                    'formulation' => 'Liquid',
                    'packaging' => '1L plastic bottle',
                    'features' => ['Quick recovery from critical conditions.', 'Helps fight dehydration and elevated body temperature.', 'Supplies additional electrolytes.'],
                ],
        [
                    'title' => 'ENERGY CORE Premix',
                    'aliases' => [],
                    'supplier' => 'Peruvian Pharmaceutical',
                    'species' => ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'],
                    'classification' => ['Energy Supplementation', 'Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Energy Core Premix',
                    'subtitle' => 'Nutritional Energy Source',
                    'description' => 'Energy Source',
                    'active_ingredient' => 'Calcium propionate, Propylene Glycol, Methionine, Vit B12',
                    'formulation' => 'Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Alternative energy source for animal feed.', 'Partially replaces fats and oils.', 'Supports feed cost and pellet durability objectives.'],
                ],
        [
                    'title' => 'ENERGY CORE Liquid',
                    'aliases' => [],
                    'supplier' => 'Peruvian Pharmaceutical',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Energy Supplementation', 'Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Water',
                    'brand' => 'Energy Core Liquid',
                    'subtitle' => 'Nutritional Energy Source',
                    'description' => 'Energy Source',
                    'active_ingredient' => 'Calcium propionate, Propylene Glycol, Methionine, Vit B12',
                    'formulation' => 'Liquid',
                    'packaging' => '1L bottles',
                    'features' => ['Energy source in liquid form.', 'Supports return to full feeding.', 'Designed for drinking water administration.'],
                ],
        [
                    'title' => 'BACTFUN TOTAL Premix',
                    'aliases' => ['Bactfun Total'],
                    'supplier' => 'Peruvian Pharmaceutical',
                    'species' => ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Bactfun Total',
                    'subtitle' => 'Bacteria and Fungi Feed Sanitizer',
                    'description' => 'Bacteria and Fungi Feed Sanitizer',
                    'active_ingredient' => 'Ammonium Propionate, Ammonium Formate, Propionic Acid, Formic Acid, Acetic Acid',
                    'formulation' => 'Powder / Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Total bacterial and fungal control.', 'Helps reduce bacterial, yeast and fungi loads in feed.', 'Non-corrosive handling advantage compared with propionic acid.'],
                ],
        [
                    'title' => 'BISMU-TOTAL 10% Oral',
                    'aliases' => ['Bismu-Total 10%'],
                    'supplier' => 'Peruvian Pharmaceutical',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Diarrhea Control'],
                    'consumed_via' => 'Water',
                    'brand' => 'Bismu-Total 10%',
                    'subtitle' => 'Non-Antibiotic Antidiarrheal',
                    'description' => 'Non-Antibiotic Diarrhea Control',
                    'active_ingredient' => 'Bismuth Subsalicylate',
                    'formulation' => 'Oral Liquid',
                    'packaging' => '1L bottle',
                    'features' => ['Tool for treating piglet scouring and weanling diarrhea.', 'Protects intestinal mucosa.', 'Adsorbs toxins in the gastrointestinal tract.'],
                ],
        [
                    'title' => 'FD 30% Oral',
                    'aliases' => [],
                    'supplier' => 'Peruvian Pharmaceutical',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['NSAIDs'],
                    'consumed_via' => 'Water',
                    'brand' => 'FD 30% Oral',
                    'subtitle' => 'Paracetamol Oral Solution',
                    'description' => 'NSAID',
                    'active_ingredient' => 'Paracetamol',
                    'formulation' => 'Oral Liquid',
                    'packaging' => '1L bottle',
                    'features' => ['Tool in mitigating post-vaccination reactions.', 'Helps reduce post-vaccination reaction effects.', 'Supports return to full feeding.'],
                ],
        [
                    'title' => 'BESTAQUAM',
                    'aliases' => ['Bestaquam'],
                    'supplier' => 'Bestar',
                    'species' => ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'],
                    'classification' => ['Disinfectants'],
                    'consumed_via' => '',
                    'brand' => 'Bestaquam',
                    'subtitle' => 'Farm Biosecurity Disinfectant',
                    'description' => 'Disinfectant',
                    'active_ingredient' => 'Didecyl Dimethyl Ammonium Bromide',
                    'formulation' => 'Liquid, 50%',
                    'packaging' => '25L Drum',
                    'features' => ['Best choice for farm biosecurity.', 'Stability in high temperatures and high pH.', 'Proven activity against ASFV and AIV.'],
                ],
        [
                    'title' => 'OILIS HC Premix',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Poultry'],
                    'classification' => ['Anticoccidials'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Oilis HC',
                    'subtitle' => 'Plant-derived Anticoccidial',
                    'description' => 'Citrus and Origanum-derived Anticoccidial',
                    'active_ingredient' => 'Citrus sp. and Origanum sp. extracts',
                    'formulation' => 'Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Natural solution to manage coccidiosis.', 'Supports improved gut health.', 'No microbial resistance induced.'],
                ],
        [
                    'title' => 'T5X Premium',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'T5X',
                    'subtitle' => 'Mycotoxin Binder, Detoxifier, Gut Immunostimulant',
                    'description' => 'Mycotoxin Binder',
                    'active_ingredient' => 'Mineral clay, grapeseed extract, yeast cell walls, vitamin E, BHT, selenium, betaine',
                    'formulation' => 'Premix',
                    'packaging' => '20kg Bag',
                    'features' => ['Ultimate solution against mycotoxins.', 'Binding, detoxification, antioxidants and immunostimulation.', 'Supports FCR and ADG performance.'],
                ],
        [
                    'title' => 'B-Safe HC',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'B-Safe HC',
                    'subtitle' => 'Natural and Reliable AGP Substitute',
                    'description' => 'Non-Antibiotic Growth Promotion',
                    'active_ingredient' => 'Patented copper-zeolite matrix',
                    'formulation' => 'Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Keeps pathogens under control.', 'Optimizes intestinal microflora.', 'Strengthens digestive defenses.'],
                ],
        [
                    'title' => 'Power Jet SD',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Swine', 'Poultry', 'Aquaculture', 'Ruminants', 'All Species'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Power Jet SD',
                    'subtitle' => 'Systemic Immunomodulator and Gut Inflammation Modulator',
                    'description' => 'Gut Inflammation Modulator',
                    'active_ingredient' => 'Macleaya cordata and Magnolia officinalis extracts',
                    'formulation' => 'Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Preserves intestinal integrity and efficiently uses energy.', 'Modulates intestinal inflammation and immune response.', 'Supports nutrient absorption.'],
                ],
        [
                    'title' => 'Purlite',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Swine', 'Poultry'],
                    'classification' => ['Litter Conditioner'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Purlite',
                    'subtitle' => 'Litter Conditioner',
                    'description' => 'Litter Conditioner',
                    'active_ingredient' => 'Blend of vegetal and mineral raw materials including essential oils',
                    'formulation' => 'Powder',
                    'packaging' => '25kg Bag',
                    'features' => ['Drive hygiene on-farm.', 'Strengthens vitality of weak piglets at birth.', 'Improves litter quality through drying and odor-binding effects.'],
                ],
        [
                    'title' => 'Perfegg',
                    'aliases' => [],
                    'supplier' => 'ADM',
                    'species' => ['Poultry'],
                    'classification' => ['Non-Antibiotic Growth Promotion and Performance Enhancement'],
                    'consumed_via' => 'Feed',
                    'brand' => 'Perfegg',
                    'subtitle' => 'Anti-Diabetic Egg Production Supplement',
                    'description' => 'Egg Production Supplement',
                    'active_ingredient' => 'Ferula spp. extract (Ferutinine)',
                    'formulation' => 'Premix',
                    'packaging' => '25kg Bag',
                    'features' => ['Optimizes egg production in late laying phase.', 'Increases egg production and consistency.', 'Optimizes FCR.'],
                ],
        [
                    'title' => 'Control Pig',
                    'aliases' => ['Control Pig'],
                    'supplier' => 'Cima',
                    'species' => ['Swine'],
                    'classification' => ['Swine Weighing Scale'],
                    'consumed_via' => '',
                    'brand' => 'Control Pig',
                    'subtitle' => 'Swine Weighing Scale',
                    'description' => 'Equipment',
                    'active_ingredient' => '',
                    'formulation' => 'Weighing Scale',
                    'packaging' => 'Wooden Crate',
                    'features' => ['Fast and accurate weighing of pigs in motion.', 'Time and labor savings due to ease of use.', 'Historical weight data can be gathered through USB drive.'],
                ],

        [
                    'title' => 'iSperm MCasa',
                    'aliases' => ['iSperm', 'MCasa'],
                    'supplier' => 'Aidmics',
                    'species' => ['Swine'],
                    'classification' => ['Sperm Analyzer'],
                    'consumed_via' => '',
                    'brand' => 'iSperm',
                    'subtitle' => 'Smart Semen Analyzer',
                    'description' => 'Equipment',
                    'active_ingredient' => '',
                    'formulation' => 'Semen Analyzer',
                    'packaging' => 'Portable Carrying Case',
                    'icon_label' => 'IS',
                    'features' => [],
                ],
    ];
}
