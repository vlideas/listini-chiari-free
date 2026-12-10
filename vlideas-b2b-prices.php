<?php
/**
 * Plugin Name: VLideas B2B Prices
 * Description: One wholesale role with fixed product and variation prices. Local-only; no tracking.
 * Plugin URI: https://vlideas.com/listini-b2b/
 * Version: 0.1.1
 * Author: VLideas
 * License: GPL-2.0-or-later
 * Text Domain: vlideas-b2b-prices
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 */
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/includes/price-engine.php';
require_once __DIR__ . '/includes/woo-adapter.php';
require_once __DIR__ . '/includes/admin.php';
add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) { return; }
    VLideas_B2B_Woo::boot();
    add_action('admin_menu', function () {
        add_submenu_page('woocommerce', 'B2B Prices', 'B2B Prices', 'manage_woocommerce', 'vlideas-b2b-prices', 'vlideas_b2b_admin');
    });
});
add_action('before_woocommerce_init', function () {
    if (class_exists('Automattic\\WooCommerce\\Utilities\\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

add_action('admin_enqueue_scripts', function () {
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if (in_array($page, ['vlideas-b2b-prices','vlideas-b2b-prices-pro'], true)) {
        wp_enqueue_style('vlideas-b2b-admin', plugins_url('admin.css', __FILE__), [], '0.1.0');
    }
});
