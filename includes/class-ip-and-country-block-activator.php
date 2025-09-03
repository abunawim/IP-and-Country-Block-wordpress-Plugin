<?php
/**
 * Fired during plugin activation
 *
 * @link       https://github.com/abunawim
 * @since      1.0.0
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/includes
 */

// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/includes
 * @author     abunawim <abunawimsocial@gmail.com>
 */
class Ip_And_Country_Block_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		// Create default options
		$default_options = array(
			'blocked_ips' => array(),
			'blocked_countries' => array(),
			'enable_ip_blocking' => false,
			'enable_country_blocking' => false,
			'block_message' => __( 'Access denied. Your IP or country has been blocked.', 'ip-and-country-block' ),
			'whitelist_ips' => array(),
		);

		add_option( 'ip_and_country_block_options', $default_options );

		// Create database table for logs if needed
		global $wpdb;
		$table_name = $wpdb->prefix . 'ip_country_block_logs';

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			ip_address varchar(45) NOT NULL,
			country varchar(2) DEFAULT '',
			blocked_reason varchar(20) NOT NULL,
			blocked_time datetime DEFAULT CURRENT_TIMESTAMP,
			user_agent text,
			PRIMARY KEY (id),
			KEY ip_address (ip_address),
			KEY blocked_time (blocked_time)
		) $charset_collate;";

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( $sql );

		// Add version option for future upgrades
		add_option( 'ip_and_country_block_version', '1.0.0' );
	}
}
