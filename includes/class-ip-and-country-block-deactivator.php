<?php
/**
 * Fired during plugin deactivation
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
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/includes
 * @author     abunawim <abunawimsocial@gmail.com>
 */
class Ip_And_Country_Block_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Clean up any temporary data if needed
		// Note: We don't delete options or database tables on deactivation
		// as users might want to reactivate the plugin later
	}
}
