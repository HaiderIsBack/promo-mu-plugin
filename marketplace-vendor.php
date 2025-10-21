<?php
/**
 * Plugin Name: Marketplace Vendor
 * Description: An All-in-One plugin for marketplace vendor functionality
 * Version: 1.0.0
 * Author: Syed Zulqarnain Haider
 * Author URI: https://syedzulqarnainhaider.vercel.app/
 */

if (! defined('ABSPATH') ) {
    exit;
}

function create_merchant_role() {
    $shop_manager = get_role('shop_manager');

    if (! $shop_manager) {
        return;
    }

    if (! get_role('merchant')) {
        add_role('merchant', 'Merchant', $shop_manager->capabilities);
    }
}
add_action('init', 'create_merchant_role');

function restrict_merchant_products_to_own($query) {
    global $pagenow, $typenow;

    if (is_admin() && $pagenow === "edit.php" && $typenow === "product") {
        $current_user = wp_get_current_user();

        if (in_array('merchant', (array) $current_user->roles)) {
            $query->set( 'author', $current_user->ID );
        }
    }
}
add_action('pre_get_posts', 'restrict_merchant_products_to_own');