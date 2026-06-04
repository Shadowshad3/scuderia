<?php
/**
 * Date Solutions Scuderia Theme
 * Proprietary theme scaffold by Date Solutions.
 */
if (!defined('ABSPATH')) { exit; }

define('DS_SCUDERIA_THEME_VERSION', '1.4.0');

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

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('ds_scuderia_footer', [
        'title' => __('Scuderia Footer Details', 'dates-scuderia'),
        'priority' => 130,
    ]);
    $settings = [
        'ds_footer_tagline' => ['label' => 'Footer tagline', 'default' => 'Passion for Excellence', 'sanitize' => 'sanitize_text_field'],
        'ds_footer_email' => ['label' => 'Footer email', 'default' => 'admin@scuderiaph.com', 'sanitize' => 'sanitize_email'],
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
