<?php
/**
 * Plugin Name: HiTechPAY Payment Gateway for WooCommerce
 * Plugin URI: https://github.com/hitechcloudvn/woo-hitechpay-gateway
 * Description: Tích hợp cổng thanh toán HiTechPAY với WooCommerce.
 * Version: 1.0.0
 * Author: HiTechPAY by Pho Tue SoftWare Solutions JSC
 * Author URI: https://hitechpay.vn/
 * License: GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: woo-hitechpay-gateway
 * Domain Path: /languages
 */


if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define constants
define('WC_HITECHPAY_GATEWAY_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Check if WooCommerce is active
add_action('plugins_loaded', 'wc_hitechpay_gateway_init', 11);

function wc_hitechpay_gateway_init() {
    if (!class_exists('WC_Payment_Gateway')) {
        return;
    }

    // Include necessary files
    require_once WC_HITECHPAY_GATEWAY_PLUGIN_DIR . 'includes/class-wc-gateway-hitechpay.php';

    // Add the gateway to WooCommerce
    function wc_add_hitechpay_gateway($methods) {
        $methods[] = 'WC_Gateway_HITECHPAY';
        return $methods;
    }
    add_filter('woocommerce_payment_gateways', 'wc_add_hitechpay_gateway');

    // Load text domain
    function wc_hitechpay_gateway_load_textdomain() {
        load_plugin_textdomain('woo-hitechpay', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    add_action('init', 'wc_hitechpay_gateway_load_textdomain');

    // Activation and deactivation hooks
    register_activation_hook(__FILE__, 'wc_hitechpay_gateway_activate');
    register_deactivation_hook(__FILE__, 'wc_hitechpay_gateway_deactivate');

    function wc_hitechpay_gateway_activate() {
        // Update plugin version in the database
        update_option('wc_hitechpay_version', '1.0');
    }

    function wc_hitechpay_gateway_deactivate() {
        // Clean up if necessary
    }

    add_action('plugins_loaded', 'wc_hitechpay_check_update');

    function wc_hitechpay_check_update() {
        $current_version = get_option('wc_hitechpay_version', '1.0');

        if (version_compare($current_version, '1.0', '<')) {
            // Perform necessary updates for version 1.0
            update_option('wc_hitechpay_version', '1.0');
        }
    }
    
    require_once plugin_dir_path(__FILE__) . 'includes/plugin-update-checker/plugin-update-checker.php';
	
  	if (class_exists('Puc_v5p4_Factory')) {
    $myUpdateChecker = Puc_v5p4_Factory::buildUpdateChecker(
        'https://package.hitechpay.vn/woocommerce/license/?action=get_metadata&slug=woo-hitechpay',
        __FILE__,
        'woo-hitechpay'
    );
	}
}

// WooCommerce is not active
add_action('admin_notices', 'wc_hitechpay_gateway_woocommerce_notice');

function wc_hitechpay_gateway_woocommerce_notice() {
    if (!class_exists('WooCommerce')) {
        echo '<div class="error"><p>' . __('WooCommerce HiTechPAY Gateway requires WooCommerce to be active.', 'woo-hitechpay') . '</p></div>';
    }
}

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $actionLinks = [
        'more_info' => sprintf('<a href="https://hitechpay.vn" target="_blank" style="color: #e64a19; font-weight: bold; font-size: 108%%;" title="%s">%s</a>', __('More info'), __('More info')),
        'settings' => sprintf('<a href="%s" title="%s">%s</a>', admin_url('admin.php?page=wc-settings&tab=checkout&section=hitechpay'), __('Thiết lập'), __('Thiết lập')),
    ];

    return array_merge($actionLinks, $links);
});
