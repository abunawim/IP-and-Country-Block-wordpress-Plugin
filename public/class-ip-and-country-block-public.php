<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://github.com/abunawim
 * @since      1.0.0
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/public
 */

// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/public
 * @author     abunawim <abunawimsocial@gmail.com>
 */
class Ip_And_Country_Block_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, IP_AND_COUNTRY_BLOCK_PLUGIN_URL . 'public/css/ip-and-country-block-public.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name, IP_AND_COUNTRY_BLOCK_PLUGIN_URL . 'public/js/ip-and-country-block-public.js', array( 'jquery' ), $this->version, false );
	}

	/**
	 * Check if the current user should be blocked
	 *
	 * @since    1.0.0
	 */
	public function check_blocked_access() {
		// Skip blocking for admin users, admin pages, and AJAX requests
		if ( is_admin() || current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
			return;
		}

		$options = get_option( 'ip_and_country_block_options', array() );
		$user_ip = $this->get_user_ip();

		// Check whitelist first
		if ( $this->is_ip_whitelisted( $user_ip, $options ) ) {
			return;
		}

		$blocked = false;
		$block_reason = '';

		// Check IP blocking
		if ( isset( $options['enable_ip_blocking'] ) && $options['enable_ip_blocking'] ) {
			if ( $this->is_ip_blocked( $user_ip, $options ) ) {
				$blocked = true;
				$block_reason = 'ip';
			}
		}

		// Check country blocking
		if ( ! $blocked && isset( $options['enable_country_blocking'] ) && $options['enable_country_blocking'] ) {
			$user_country = $this->get_user_country( $user_ip );
			if ( $this->is_country_blocked( $user_country, $options ) ) {
				$blocked = true;
				$block_reason = 'country';
			}
		}

		if ( $blocked ) {
			$this->log_blocked_access( $user_ip, $block_reason );
			$this->display_blocked_message( $options );
		}
	}

	/**
	 * Get the user's IP address
	 *
	 * @since    1.0.0
	 * @return   string
	 */
	private function get_user_ip() {
		$ip_keys = array(
			'HTTP_CF_CONNECTING_IP',     // Cloudflare
			'HTTP_CLIENT_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_FORWARDED',
			'HTTP_X_CLUSTER_CLIENT_IP',
			'HTTP_FORWARDED_FOR',
			'HTTP_FORWARDED',
			'REMOTE_ADDR'
		);

		foreach ( $ip_keys as $key ) {
			if ( array_key_exists( $key, $_SERVER ) === true ) {
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
				if ( strpos( $ip, ',' ) !== false ) {
					$ip = explode( ',', $ip )[0];
				}
				$ip = trim( $ip );
				if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
					return $ip;
				}
			}
		}

		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	/**
	 * Check if IP is whitelisted
	 *
	 * @since    1.0.0
	 * @param    string $user_ip
	 * @param    array  $options
	 * @return   bool
	 */
	private function is_ip_whitelisted( $user_ip, $options ) {
		if ( empty( $options['whitelist_ips'] ) ) {
			return false;
		}

		foreach ( $options['whitelist_ips'] as $ip ) {
			if ( $this->ip_matches( $user_ip, $ip ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Check if IP is blocked
	 *
	 * @since    1.0.0
	 * @param    string $user_ip
	 * @param    array  $options
	 * @return   bool
	 */
	private function is_ip_blocked( $user_ip, $options ) {
		if ( empty( $options['blocked_ips'] ) ) {
			return false;
		}

		foreach ( $options['blocked_ips'] as $blocked_ip ) {
			if ( $this->ip_matches( $user_ip, $blocked_ip ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Check if IP matches a pattern (supports CIDR notation)
	 *
	 * @since    1.0.0
	 * @param    string $user_ip
	 * @param    string $pattern
	 * @return   bool
	 */
	private function ip_matches( $user_ip, $pattern ) {
		if ( $user_ip === $pattern ) {
			return true;
		}

		// Check CIDR notation
		if ( strpos( $pattern, '/' ) !== false ) {
			list( $subnet, $mask ) = explode( '/', $pattern );
			
			if ( filter_var( $user_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) && filter_var( $subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
				$user_ip_long = ip2long( $user_ip );
				$subnet_long = ip2long( $subnet );
				$mask_long = -1 << ( 32 - (int) $mask );
				
				return ( $user_ip_long & $mask_long ) === ( $subnet_long & $mask_long );
			}
		}

		return false;
	}

	/**
	 * Get user's country based on IP
	 *
	 * @since    1.0.0
	 * @param    string $ip
	 * @return   string
	 */
	private function get_user_country( $ip ) {
		// This is a simplified implementation
		// In a production environment, you would use a GeoIP service or database
		// For now, we'll use a free API service
		
		$country = get_transient( 'ip_country_' . md5( $ip ) );
		
		if ( false === $country ) {
			$response = wp_remote_get( 'https://ip-api.com/json/' . $ip . '?fields=countryCode', array(
				'timeout' => 5,
				'user-agent' => 'WordPress IP and Country Block Plugin'
			) );

			if ( ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200 ) {
				$body = wp_remote_retrieve_body( $response );
				$data = json_decode( $body, true );

				if ( isset( $data['countryCode'] ) && ! empty( $data['countryCode'] ) ) {
					$country = $data['countryCode'];
					set_transient( 'ip_country_' . md5( $ip ), $country, HOUR_IN_SECONDS );
				} else {
					// API returned invalid data, set transient to prevent repeated calls
					set_transient( 'ip_country_' . md5( $ip ), '', HOUR_IN_SECONDS );
				}
			} else {
				// API call failed, set transient to prevent repeated calls
				set_transient( 'ip_country_' . md5( $ip ), '', HOUR_IN_SECONDS );
			}
		}

		return $country ? $country : '';
	}

	/**
	 * Check if country is blocked
	 *
	 * @since    1.0.0
	 * @param    string $country
	 * @param    array  $options
	 * @return   bool
	 */
	private function is_country_blocked( $country, $options ) {
		if ( empty( $country ) || empty( $options['blocked_countries'] ) ) {
			return false;
		}

		return in_array( $country, $options['blocked_countries'], true );
	}

	/**
	 * Log blocked access attempt
	 *
	 * @since    1.0.0
	 * @param    string $ip
	 * @param    string $reason
	 */
	private function log_blocked_access( $ip, $reason ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'ip_country_block_logs';

		// Check if table exists with caching
		$table_exists = wp_cache_get( 'ip_country_block_table_exists', 'ip_country_block' );
		if ( false === $table_exists ) {
			$table_exists = $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) ) === $table_name;
			wp_cache_set( 'ip_country_block_table_exists', $table_exists, 'ip_country_block', HOUR_IN_SECONDS );
		}

		if ( ! $table_exists ) {
			return; // Table doesn't exist, skip logging
		}

		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

		$wpdb->insert(
			$table_name,
			array(
				'ip_address' => $ip,
				'country' => $reason === 'country' ? $this->get_user_country( $ip ) : '',
				'blocked_reason' => $reason,
				'blocked_time' => current_time( 'mysql' ),
				'user_agent' => $user_agent
			),
			array( '%s', '%s', '%s', '%s', '%s' )
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
	}

	/**
	 * Display blocked message and exit
	 *
	 * @since    1.0.0
	 * @param    array $options
	 */
	private function display_blocked_message( $options ) {
		$message = isset( $options['block_message'] ) ? $options['block_message'] : __( 'Access denied. Your IP or country has been blocked.', 'ip-and-country-block' );
		
		wp_die(
			esc_html( $message ),
			esc_html__( 'Access Denied', 'ip-and-country-block' ),
			array( 'response' => 403 )
		);
	}
}
