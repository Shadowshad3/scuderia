<?php
/**
 * Plugin Name: Date Solutions Scuderia Core
 * Plugin URI: https://datesolutions.com.ph/
 * Description: Proprietary Scuderia.ph core plugin by Date Solutions. Registers product CPT, classification tabs, careers form, and starter content.
 * Version: 1.6.0
 * Author: Date Solutions
 * Author URI: https://datesolutions.com.ph/
 * Text Domain: date-solutions-scuderia-core
 */
if (!defined('ABSPATH')) { exit; }

define('DS_SCUDERIA_CORE_VERSION', '1.6.0');
define('DS_SCUDERIA_CORE_PATH', plugin_dir_path(__FILE__));

require_once DS_SCUDERIA_CORE_PATH . 'includes/products.php';
require_once DS_SCUDERIA_CORE_PATH . 'includes/shortcodes.php';
require_once DS_SCUDERIA_CORE_PATH . 'includes/history.php';
require_once DS_SCUDERIA_CORE_PATH . 'includes/starter-content.php';

// Runs product data upgrades even when files are copied over an already-active plugin.
add_action('init', function () {
    if (post_type_exists('scuderia_product')) {
        ds_scuderia_install_terms();
        ds_scuderia_seed_products();
        ds_scuderia_seed_history();
    }
}, 30);


register_activation_hook(__FILE__, 'ds_scuderia_core_activate');
function ds_scuderia_core_activate() {
    ds_scuderia_register_product_cpt();
    ds_scuderia_install_terms();
    ds_scuderia_seed_products();
    ds_scuderia_seed_history();
    ds_scuderia_seed_pages();
    ds_scuderia_update_who_we_are_layout();
    ds_scuderia_update_home_editable_layout();
    ds_scuderia_update_contact_company_details();
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, function () { flush_rewrite_rules(); });

add_action('init', 'ds_scuderia_update_who_we_are_layout');
add_action('init', 'ds_scuderia_update_home_editable_layout');
add_action('init', 'ds_scuderia_update_contact_company_details');
