<?php
/**
 * Plugin Name: Disable WP Revisions
 * Plugin URI: https://carlosmr.com/disable-wp-revisions
 * Description: Disable ordinary post revisions while preserving WordPress autosaves.
 * Version: 1.0.1
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: disable-wp-revisions
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_drev_load_textdomain', 0 );
add_action( 'plugins_loaded', 'cmr_drev_execute', 1 );
add_action( 'admin_notices', 'cmr_drev_notice' );

function cmr_drev_load_textdomain() {
    load_plugin_textdomain( 'disable-wp-revisions', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function cmr_drev_execute() {
    if ( ! defined( 'WP_POST_REVISIONS' ) ) {
        define( 'WP_POST_REVISIONS', 0 );
    }
}

function cmr_drev_notice() {
    global $pagenow;
    if ( ! current_user_can( 'manage_options' ) || ! in_array( $pagenow, array( 'plugins.php', 'options-general.php' ), true ) ) {
        return;
    }
    if ( defined( 'WP_POST_REVISIONS' ) && 0 !== (int) constant( 'WP_POST_REVISIONS' ) ) {
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Disable WP Revisions is overridden by an existing WordPress configuration. Review wp-config.php or the plugin defining this setting.', 'disable-wp-revisions' ) . '</p></div>';
    }
}
