<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://github.com/abunawim
 * @since             1.0.0
 * @package           Ip_And_Country_Block
 *
 * @wordpress-plugin
 * Plugin Name:       IP and Country Block
 * Plugin URI:        https://github.com/abunawim/ip-and-country-block
 * Description:       Block users based on their IP addresses and countries to enhance website security and control access.
 * Version:           1.0.0
 * Author:            abunawim
 * Author URI:        https://github.com/abunawim
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ip-and-country-block
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'IP_AND_COUNTRY_BLOCK_VERSION', '1.0.0' );

/**
 * Define plugin constants
 */
define( 'IP_AND_COUNTRY_BLOCK_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'IP_AND_COUNTRY_BLOCK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'IP_AND_COUNTRY_BLOCK_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-ip-and-country-block-activator.php
 */
function activate_ip_and_country_block() {
	require_once IP_AND_COUNTRY_BLOCK_PLUGIN_DIR . 'includes/class-ip-and-country-block-activator.php';
	Ip_And_Country_Block_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-ip-and-country-block-deactivator.php
 */
function deactivate_ip_and_country_block() {
	require_once IP_AND_COUNTRY_BLOCK_PLUGIN_DIR . 'includes/class-ip-and-country-block-deactivator.php';
	Ip_And_Country_Block_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ip_and_country_block' );
register_deactivation_hook( __FILE__, 'deactivate_ip_and_country_block' );



/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require IP_AND_COUNTRY_BLOCK_PLUGIN_DIR . 'includes/class-ip-and-country-block.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_ip_and_country_block() {
	$plugin = new Ip_And_Country_Block();
	$plugin->run();
}
run_ip_and_country_block();
