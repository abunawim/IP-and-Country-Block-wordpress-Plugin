<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://github.com/abunawim
 * @since      1.0.0
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/admin
 */

// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/admin
 * @author     abunawim <abunawimsocial@gmail.com> 
 */
class Ip_And_Country_Block_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;

		add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/ip-and-country-block.php' ), array( $this, 'add_action_links' ) );
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, IP_AND_COUNTRY_BLOCK_PLUGIN_URL . 'admin/css/ip-and-country-block-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name, IP_AND_COUNTRY_BLOCK_PLUGIN_URL . 'admin/js/ip-and-country-block-admin.js', array( 'jquery' ), $this->version, false );
	}

	/**
	 * Add an options page under the Settings submenu
	 *
	 * @since  1.0.0
	 */
	public function add_plugin_admin_menu() {
		add_options_page(
			__( 'IP and Country Block Settings', 'ip-and-country-block' ),
			__( 'IP & Country Block', 'ip-and-country-block' ),
			'manage_options',
			$this->plugin_name,
			array( $this, 'display_plugin_setup_page' )
		);
	}

	/**
	 * Add settings action link to the plugins page.
	 *
	 * @since    1.0.0
	 */
	public function add_action_links( $links ) {
		$settings_link = array(
			'<a href="' . admin_url( 'options-general.php?page=' . $this->plugin_name ) . '">' . __( 'Settings', 'ip-and-country-block' ) . '</a>',
		);
		return array_merge( $settings_link, $links );
	}

	/**
	 * Render the settings page for this plugin.
	 *
	 * @since    1.0.0
	 */
	public function display_plugin_setup_page() {
		include_once( 'partials/ip-and-country-block-admin-display.php' );
	}

	/**
	 * Update all settings
	 *
	 * @since  1.0.0
	 */
	public function options_update() {
		register_setting( $this->plugin_name, $this->plugin_name, array( $this, 'validate' ) );

		// Add settings sections
		add_settings_section(
			$this->plugin_name . '_general',
			__( 'General Settings', 'ip-and-country-block' ),
			array( $this, 'general_section_callback' ),
			$this->plugin_name
		);

		add_settings_section(
			$this->plugin_name . '_ip_blocking',
			__( 'IP Blocking Settings', 'ip-and-country-block' ),
			array( $this, 'ip_blocking_section_callback' ),
			$this->plugin_name
		);

		add_settings_section(
			$this->plugin_name . '_country_blocking',
			__( 'Country Blocking Settings', 'ip-and-country-block' ),
			array( $this, 'country_blocking_section_callback' ),
			$this->plugin_name
		);
	}

	/**
	 * General section callback
	 *
	 * @since  1.0.0
	 */
	public function general_section_callback() {
		echo '<p>' . esc_html__( 'Configure general blocking settings.', 'ip-and-country-block' ) . '</p>';
	}

	/**
	 * IP blocking section callback
	 *
	 * @since  1.0.0
	 */
	public function ip_blocking_section_callback() {
		echo '<p>' . esc_html__( 'Configure IP address blocking settings.', 'ip-and-country-block' ) . '</p>';
	}

	/**
	 * Country blocking section callback
	 *
	 * @since  1.0.0
	 */
	public function country_blocking_section_callback() {
		echo '<p>' . esc_html__( 'Configure country-based blocking settings.', 'ip-and-country-block' ) . '</p>';
	}

	/**
	 * Validate all options fields
	 *
	 * @since  1.0.0
	 */
	public function validate( $input ) {
		// Verify nonce
		if ( ! isset( $_POST['ip-and-country-block_nonce'] ) ||
		     ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['ip-and-country-block_nonce'] ) ), 'ip-and-country-block_settings_verify' ) ) {
			add_settings_error( $this->plugin_name, 'nonce_error', __( 'Security check failed.', 'ip-and-country-block' ) );
			return get_option( $this->plugin_name );
		}

		$valid = array();

		// Validate blocked IPs
		if ( isset( $input['blocked_ips'] ) ) {
			$ips = explode( "\n", sanitize_textarea_field( $input['blocked_ips'] ) );
			$valid_ips = array();
			foreach ( $ips as $ip ) {
				$ip = trim( $ip );
				if ( ! empty( $ip ) && ( filter_var( $ip, FILTER_VALIDATE_IP ) || $this->validate_ip_range( $ip ) ) ) {
					$valid_ips[] = $ip;
				}
			}
			$valid['blocked_ips'] = $valid_ips;
		}

		// Validate whitelist IPs
		if ( isset( $input['whitelist_ips'] ) ) {
			$ips = explode( "\n", sanitize_textarea_field( $input['whitelist_ips'] ) );
			$valid_ips = array();
			foreach ( $ips as $ip ) {
				$ip = trim( $ip );
				if ( ! empty( $ip ) && ( filter_var( $ip, FILTER_VALIDATE_IP ) || $this->validate_ip_range( $ip ) ) ) {
					$valid_ips[] = $ip;
				}
			}
			$valid['whitelist_ips'] = $valid_ips;
		}

		// Validate blocked countries
		if ( isset( $input['blocked_countries'] ) ) {
			$countries = array_map( 'sanitize_text_field', $input['blocked_countries'] );
			$valid['blocked_countries'] = array_filter( $countries );
		}

		// Validate checkboxes
		$valid['enable_ip_blocking'] = isset( $input['enable_ip_blocking'] ) ? true : false;
		$valid['enable_country_blocking'] = isset( $input['enable_country_blocking'] ) ? true : false;

		// Validate block message
		$valid['block_message'] = sanitize_textarea_field( $input['block_message'] );

		return $valid;
	}

	/**
	 * Validate IP range (CIDR notation)
	 *
	 * @since  1.0.0
	 * @param  string $ip_range
	 * @return bool
	 */
	private function validate_ip_range( $ip_range ) {
		if ( strpos( $ip_range, '/' ) === false ) {
			return false;
		}

		list( $ip, $mask ) = explode( '/', $ip_range );

		if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			return false;
		}

		$mask = intval( $mask );
		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
			return $mask >= 0 && $mask <= 32;
		} elseif ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
			return $mask >= 0 && $mask <= 128;
		}

		return false;
	}
}
