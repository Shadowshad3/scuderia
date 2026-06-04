<?php
if (!defined('ABSPATH')) { exit; }

function ds_scuderia_register_history_cpt() {
    register_post_type('scuderia_history', [
        'labels' => [
            'name' => 'Scuderia History',
            'singular_name' => 'History Milestone',
            'add_new_item' => 'Add History Milestone',
            'edit_item' => 'Edit History Milestone',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-backup',
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'ds_scuderia_register_history_cpt', 5);

function ds_scuderia_seed_history() {
    if (get_option('ds_scuderia_history_seeded') === '1.3.0') { return; }

    $items = [
        [
            'title' => 'The Early Years',
            'year' => '2003',
            'order' => 1,
            'content' => 'When we started our journey, we were known as a trading company called Prancing Horse Trading. We mainly sold commodities, and macro ingredients to a few customers. Despite our humble beginnings, we were able to serve some of the major integrators here in the Philippines and they are still our loyal business partners to this day.',
        ],
        [
            'title' => 'Inspiration Behind the Name',
            'year' => '2005',
            'order' => 2,
            'content' => 'The company rebranded to Scuderia as it was inspired by the sustained dominance of Scuderia Ferrari and Michael Schumacher in Formula 1.',
        ],
        [
            'title' => 'Incorporation',
            'year' => '2015',
            'order' => 3,
            'content' => 'To further enhance our company image and serve our customer’s needs even better, we decided to become a corporation. This signified a new beginning for our company as this also came on the back of multiple accomplishments in years past.',
        ],
        [
            'title' => 'Exciting Times Ahead',
            'year' => '2016',
            'order' => 4,
            'content' => 'We knew that the next step in our growth as a company was to begin exploring new opportunities internationally. As a result, we kickstarted our new business of directly importing and distributing premium products from multiple suppliers in Brazil, Germany, Peru, and Italy.',
        ],
        [
            'title' => 'New Beginnings',
            'year' => '2022',
            'order' => 5,
            'content' => 'As we always say to our customers, we want to be known as a company that is dynamic, and forward-looking. We have rebranded our company to align with this. We have also started our venture into other industries outside of the Philippine agricultural industry.',
        ],
    ];

    foreach ($items as $item) {
        $existing = get_page_by_title($item['title'], OBJECT, 'scuderia_history');
        if ($existing) {
            $post_id = $existing->ID;
            wp_update_post([
                'ID' => $post_id,
                'post_title' => $item['title'],
                'post_content' => $item['content'],
                'menu_order' => $item['order'],
            ]);
        } else {
            $post_id = wp_insert_post([
                'post_type' => 'scuderia_history',
                'post_status' => 'publish',
                'post_title' => $item['title'],
                'post_content' => $item['content'],
                'menu_order' => $item['order'],
            ]);
        }

        if (!is_wp_error($post_id) && $post_id) {
            update_post_meta($post_id, '_ds_history_year', $item['year']);
            update_post_meta($post_id, '_ds_history_order', $item['order']);
        }
    }

    update_option('ds_scuderia_history_seeded', '1.3.0');
}

function ds_scuderia_history_admin_columns($columns) {
    $columns['history_year'] = 'Year';
    $columns['featured_image'] = 'Image';
    return $columns;
}
add_filter('manage_scuderia_history_posts_columns', 'ds_scuderia_history_admin_columns');

function ds_scuderia_history_admin_column_content($column, $post_id) {
    if ($column === 'history_year') {
        echo esc_html(get_post_meta($post_id, '_ds_history_year', true));
    }
    if ($column === 'featured_image') {
        if (has_post_thumbnail($post_id)) {
            echo get_the_post_thumbnail($post_id, [70, 70]);
        } else {
            echo '<span style="color:#777">Upload Featured Image</span>';
        }
    }
}
add_action('manage_scuderia_history_posts_custom_column', 'ds_scuderia_history_admin_column_content', 10, 2);

function ds_scuderia_history_meta_box() {
    add_meta_box('ds_scuderia_history_details', 'History Details', 'ds_scuderia_history_meta_box_cb', 'scuderia_history', 'side', 'default');
}
add_action('add_meta_boxes', 'ds_scuderia_history_meta_box');

function ds_scuderia_history_meta_box_cb($post) {
    wp_nonce_field('ds_scuderia_save_history', 'ds_scuderia_history_nonce');
    $year = get_post_meta($post->ID, '_ds_history_year', true);
    echo '<p><label><strong>Year</strong></label></p>';
    echo '<input type="text" name="ds_history_year" value="' . esc_attr($year) . '" style="width:100%" placeholder="2003">';
    echo '<p style="color:#666">Upload the story image using the Featured Image panel.</p>';
}

function ds_scuderia_save_history_meta($post_id) {
    if (!isset($_POST['ds_scuderia_history_nonce']) || !wp_verify_nonce($_POST['ds_scuderia_history_nonce'], 'ds_scuderia_save_history')) { return; }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    if (isset($_POST['ds_history_year'])) {
        update_post_meta($post_id, '_ds_history_year', sanitize_text_field($_POST['ds_history_year']));
    }
}
add_action('save_post_scuderia_history', 'ds_scuderia_save_history_meta');

add_shortcode('ds_scuderia_history_timeline', function () {
    $q = new WP_Query([
        'post_type' => 'scuderia_history',
        'posts_per_page' => -1,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);

    if (!$q->have_posts()) { return ''; }

    ob_start();
    echo '<section class="scuderia-history-section">';
    echo '<div class="history-heading"><p class="eyebrow red">Our Journey</p><h2>History</h2><p>From humble beginnings to a wider agricultural solutions portfolio, Scuderia continues to grow with a passion for excellence.</p></div>';
    echo '<div class="scuderia-timeline">';
    while ($q->have_posts()) {
        $q->the_post();
        $year = get_post_meta(get_the_ID(), '_ds_history_year', true);
        $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        echo '<article class="timeline-item">';
        echo '<div class="timeline-marker"><span>' . esc_html($year) . '</span></div>';
        echo '<div class="timeline-card timeline-story"><p class="timeline-year">' . esc_html($year) . '</p><h3>' . esc_html(get_the_title()) . '</h3><div class="timeline-copy">' . wpautop(wp_kses_post(get_the_content())) . '</div></div>';
        if ($image) {
            echo '<div class="timeline-card timeline-image-card">';
            echo '<img src="' . esc_url($image) . '" alt="' . esc_attr(get_the_title()) . '">';
            echo '</div>';
        }
        echo '</article>';
    }
    wp_reset_postdata();
    echo '</div>';
    echo '</section>';
    return ob_get_clean();
});
