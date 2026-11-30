<?php
/**
 * Uninstall cleanup for Gabriele Viola AI Language Switcher.
 *
 * @package GVAIALS_Plugin
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('gvaials_options');

global $wpdb;

$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_gvaials_%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_gvaials_%'");
