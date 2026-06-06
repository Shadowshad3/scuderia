<?php
/**
 * Date Solutions Scuderia Theme
 * Proprietary theme scaffold by Date Solutions.
 */
if (!defined('ABSPATH')) { exit; }

define('DS_SCUDERIA_THEME_VERSION', '1.6.0');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height' => 95,
        'width' => 240,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    register_nav_menus([
        'primary' => __('Primary Menu', 'dates-scuderia'),
        'footer'  => __('Footer Menu', 'dates-scuderia'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('dates-scuderia-main', get_template_directory_uri() . '/assets/css/main.css', [], DS_SCUDERIA_THEME_VERSION);
    wp_enqueue_script('dates-scuderia-main', get_template_directory_uri() . '/assets/js/main.js', [], DS_SCUDERIA_THEME_VERSION, true);
});

function ds_scuderia_asset($path) {
    return esc_url(get_template_directory_uri() . '/assets/' . ltrim($path, '/'));
}

function ds_scuderia_get_hero_media($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $video = get_post_meta($post_id, '_ds_hero_video_url', true);
    $image_id = get_post_meta($post_id, '_ds_hero_image_id', true);
    $image = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';
    if (!$image && has_post_thumbnail($post_id)) {
        $image = get_the_post_thumbnail_url($post_id, 'full');
    }
    return ['video' => $video, 'image' => $image];
}

add_action('add_meta_boxes', function () {
    add_meta_box('ds_page_hero', 'Scuderia Hero Media', 'ds_scuderia_hero_metabox', ['page', 'scuderia_product'], 'side', 'default');
    add_meta_box('ds_page_hero_content', 'Scuderia Hero Text', 'ds_scuderia_hero_content_metabox', ['page'], 'normal', 'high');
});

function ds_scuderia_hero_metabox($post) {
    wp_nonce_field('ds_scuderia_hero_save', 'ds_scuderia_hero_nonce');
    $video = get_post_meta($post->ID, '_ds_hero_video_url', true);
    $image_id = get_post_meta($post->ID, '_ds_hero_image_id', true);
    echo '<p><label><strong>Hero video URL</strong></label><br><input type="url" name="ds_hero_video_url" value="' . esc_attr($video) . '" style="width:100%" placeholder="https://...mp4"></p>';
    echo '<p><label><strong>Hero image ID</strong></label><br><input type="number" name="ds_hero_image_id" value="' . esc_attr($image_id) . '" style="width:100%" placeholder="Media ID"></p>';
    echo '<p class="description">You may also use the normal Featured Image as the hero background. Video takes priority over image.</p>';
}

function ds_scuderia_hero_content_metabox($post) {
    wp_nonce_field('ds_scuderia_hero_text_save', 'ds_scuderia_hero_text_nonce');
    $fields = [
        'eyebrow' => ['Hero eyebrow', 'Small label above title'],
        'heading' => ['Hero heading', 'Large hero title'],
        'intro' => ['Hero intro text', 'Short paragraph under title'],
        'button_text' => ['Button text', 'Example: Find Out More'],
        'button_url' => ['Button URL', 'Example: /who-we-are/'],
    ];
    echo '<table class="form-table"><tbody>';
    foreach ($fields as $key => $data) {
        $value = get_post_meta($post->ID, '_ds_hero_' . $key, true);
        echo '<tr><th><label for="ds_hero_' . esc_attr($key) . '">' . esc_html($data[0]) . '</label></th><td><input class="regular-text" type="text" id="ds_hero_' . esc_attr($key) . '" name="ds_hero_' . esc_attr($key) . '" value="' . esc_attr($value) . '" placeholder="' . esc_attr($data[1]) . '"></td></tr>';
    }
    echo '</tbody></table><p class="description">These fields make the hero text editable without touching the theme files.</p>';
}

add_action('save_post', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (wp_is_post_revision($post_id)) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }

    if (isset($_POST['ds_scuderia_hero_nonce']) && wp_verify_nonce($_POST['ds_scuderia_hero_nonce'], 'ds_scuderia_hero_save')) {
        update_post_meta($post_id, '_ds_hero_video_url', esc_url_raw($_POST['ds_hero_video_url'] ?? ''));
        update_post_meta($post_id, '_ds_hero_image_id', absint($_POST['ds_hero_image_id'] ?? 0));
    }

    if (isset($_POST['ds_scuderia_hero_text_nonce']) && wp_verify_nonce($_POST['ds_scuderia_hero_text_nonce'], 'ds_scuderia_hero_text_save')) {
        foreach (['eyebrow','heading','intro','button_text'] as $field) {
            update_post_meta($post_id, '_ds_hero_' . $field, sanitize_text_field($_POST['ds_hero_' . $field] ?? ''));
        }
        update_post_meta($post_id, '_ds_hero_button_url', esc_url_raw($_POST['ds_hero_button_url'] ?? ''));
    }
});

function ds_scuderia_get_hero_text($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    return [
        'eyebrow' => get_post_meta($post_id, '_ds_hero_eyebrow', true),
        'heading' => get_post_meta($post_id, '_ds_hero_heading', true),
        'intro' => get_post_meta($post_id, '_ds_hero_intro', true),
        'button_text' => get_post_meta($post_id, '_ds_hero_button_text', true),
        'button_url' => get_post_meta($post_id, '_ds_hero_button_url', true),
    ];
}

function ds_scuderia_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? 1 : 0);
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_panel('ds_scuderia_brand_panel', [
        'title' => __('Scuderia Website Content', 'dates-scuderia'),
        'priority' => 125,
        'description' => __('Edit common homepage and footer content without touching code.', 'dates-scuderia'),
    ]);

    $wp_customize->add_section('ds_scuderia_homepage', [
        'title' => __('Homepage Sections', 'dates-scuderia'),
        'panel' => 'ds_scuderia_brand_panel',
        'priority' => 10,
    ]);

    $home_settings = [
        'ds_home_intro_eyebrow' => ['label' => 'Intro eyebrow', 'default' => 'Quick, Bold, Decisive', 'sanitize' => 'sanitize_text_field'],
        'ds_home_intro_title' => ['label' => 'Intro title', 'default' => 'Direct importation and distribution of high-end agricultural products.', 'sanitize' => 'sanitize_text_field'],
        'ds_home_intro_text' => ['label' => 'Intro paragraph', 'default' => 'We are a company engaged in the direct importation and distribution of high-end products related to helping agricultural producers achieve their goals related to lessening disease pressure, increasing biosecurity, improving efficiency, and enhancing the overall growth of their operations, among others. We also provide services related to these matters for our clients.', 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_home_offerings_eyebrow' => ['label' => 'Offerings eyebrow', 'default' => 'What We’re Offering', 'sanitize' => 'sanitize_text_field'],
        'ds_home_offerings_title' => ['label' => 'Offerings title', 'default' => 'Best-in-class products and innovative services', 'sanitize' => 'sanitize_text_field'],
        'ds_home_offerings_intro' => ['label' => 'Offerings intro', 'default' => 'We only offer the highest quality products from the most reputable suppliers to ensure improved performance and a satisfying experience for everyone.', 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_home_products_eyebrow' => ['label' => 'Products CTA eyebrow', 'default' => 'Products & Services', 'sanitize' => 'sanitize_text_field'],
        'ds_home_products_title' => ['label' => 'Products CTA title', 'default' => 'Research-based and high-performance products', 'sanitize' => 'sanitize_text_field'],
        'ds_home_products_text' => ['label' => 'Products CTA text', 'default' => 'Browse Scuderia products by species and classification on the Products page.', 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_home_products_button' => ['label' => 'Products button text', 'default' => 'View Product Categories', 'sanitize' => 'sanitize_text_field'],
        'ds_home_suppliers_eyebrow' => ['label' => 'Suppliers eyebrow', 'default' => 'Our Trusted Suppliers', 'sanitize' => 'sanitize_text_field'],
        'ds_home_suppliers_title' => ['label' => 'Suppliers title', 'default' => 'Trusted supplier network', 'sanitize' => 'sanitize_text_field'],
        'ds_home_suppliers_text' => ['label' => 'Suppliers paragraph', 'default' => 'We bring you only the best possible products from these suppliers. We want to ensure great performance and reliability when addressing your concerns or helping you exceed your goals.', 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_home_supplier_names' => ['label' => 'Supplier names, one per line', 'default' => "Farmabase\nXVet GmbH\nPeruvian Pharmaceutical\nCima\nAidmics\nADM", 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_home_contact_eyebrow' => ['label' => 'Contact eyebrow', 'default' => 'Contact Us', 'sanitize' => 'sanitize_text_field'],
        'ds_home_contact_title' => ['label' => 'Contact title', 'default' => 'Ready to discuss your farm or production requirements?', 'sanitize' => 'sanitize_text_field'],
        'ds_home_contact_email' => ['label' => 'Contact email', 'default' => 'admin@scuderiaph.com', 'sanitize' => 'sanitize_email'],
        'ds_home_contact_phone' => ['label' => 'Contact phone', 'default' => '+639228347984', 'sanitize' => 'sanitize_text_field'],
        'ds_home_show_page_content' => ['label' => 'Show content from the Home page editor', 'default' => 0, 'sanitize' => 'ds_scuderia_sanitize_checkbox', 'type' => 'checkbox'],
    ];
    foreach ($home_settings as $id => $args) {
        $wp_customize->add_setting($id, ['default' => $args['default'], 'sanitize_callback' => $args['sanitize']]);
        $wp_customize->add_control($id, [
            'label' => __($args['label'], 'dates-scuderia'),
            'section' => 'ds_scuderia_homepage',
            'type' => $args['type'] ?? 'text',
        ]);
    }

    $wp_customize->add_section('ds_scuderia_footer', [
        'title' => __('Footer Details', 'dates-scuderia'),
        'panel' => 'ds_scuderia_brand_panel',
        'priority' => 20,
    ]);
    $settings = [
        'ds_footer_tagline' => ['label' => 'Footer tagline', 'default' => 'Passion for Excellence', 'sanitize' => 'sanitize_text_field'],
        'ds_footer_email' => ['label' => 'Footer email', 'default' => 'admin@scuderiaph.com', 'sanitize' => 'sanitize_email'],
        'ds_footer_phone' => ['label' => 'Footer phone', 'default' => '+639228347984', 'sanitize' => 'sanitize_text_field'],
        'ds_footer_address' => ['label' => 'Footer address', 'default' => 'Villa Scuderia, 178 Libis Kaliwa, Duhat, Bocaue, Bulacan', 'sanitize' => 'sanitize_textarea_field', 'type' => 'textarea'],
        'ds_footer_copyright' => ['label' => 'Copyright text', 'default' => 'Scuderia Marketing and Distribution Corporation. Website by Date Solutions.', 'sanitize' => 'sanitize_text_field'],
    ];
    foreach ($settings as $id => $args) {
        $wp_customize->add_setting($id, ['default' => $args['default'], 'sanitize_callback' => $args['sanitize']]);
        $wp_customize->add_control($id, [
            'label' => __($args['label'], 'dates-scuderia'),
            'section' => 'ds_scuderia_footer',
            'type' => $args['type'] ?? 'text',
        ]);
    }
});
