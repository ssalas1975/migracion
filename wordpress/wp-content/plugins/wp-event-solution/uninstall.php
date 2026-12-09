<?php
/**
 * Eventin uninstall handler.
 *
 * Runs when the plugin is deleted from the WordPress Plugins screen.
 * Clears the onboarding flag so the setup wizard re-appears on reinstall.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'etn_wizard' );

delete_option( 'etn_custom_endpoints_flushed' );

// AI app connections: tokens, app records, pending previews and the on/off switch.
global $wpdb;
$etn_mcp_rows = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'etn_mcp_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
foreach ( $etn_mcp_rows as $etn_mcp_row ) {
    delete_option( $etn_mcp_row );
}
wp_clear_scheduled_hook( 'etn_mcp_oauth_cleanup' );
