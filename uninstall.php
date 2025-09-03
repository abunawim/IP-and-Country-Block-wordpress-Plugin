<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET['action'] so it is the plugin name
 * - Do a nonce check to verify that the user is who they say they are
 * - Make sure the user has the proper permissions
 * - Make sure the user intended to do this
 * - Make sure the user is sure
 *
 * @link       https://github.com/abunawim
 * @since      1.0.0
 *
 * @package    Ip_And_Country_Block
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete plugin options
 */
delete_option( 'ip_and_country_block_options' );

/**
 * Delete plugin database table
 *
 * Note: Direct database call and schema change are necessary during plugin uninstall
 * to properly clean up the plugin's database table. These warnings are expected and
 * acceptable in the uninstall context where cleanup operations are required.
 */
global $wpdb;
$table_name = $wpdb->prefix . 'ip_country_block_logs';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
$wpdb->query( $wpdb->prepare( "DROP TABLE IF EXISTS %s", $table_name ) );

/**
 * Clear any cached data
 */
wp_cache_flush();
