<?php
/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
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
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/includes
 * @author     abunawim <abunawimsocial@gmail.com>
 */
class Ip_And_Country_Block_i18n {

	/**
	 * For plugins hosted on WordPress.org, the text domain is automatically loaded.
	 * No need to manually load the text domain since WordPress 4.6.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {
		// Text domain is automatically loaded for WordPress.org hosted plugins
		// since WordPress 4.6. No manual loading required.
	}
}
