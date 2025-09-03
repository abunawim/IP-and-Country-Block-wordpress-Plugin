<?php
/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://github.com/abunawim
 * @since      1.0.0
 *
 * @package    Ip_And_Country_Block
 * @subpackage Ip_And_Country_Block/admin/partials
 */

// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Get current options
$options = get_option( 'ip_and_country_block_options', array() );
$blocked_ips = isset( $options['blocked_ips'] ) ? implode( "\n", $options['blocked_ips'] ) : '';
$whitelist_ips = isset( $options['whitelist_ips'] ) ? implode( "\n", $options['whitelist_ips'] ) : '';
$blocked_countries = isset( $options['blocked_countries'] ) ? $options['blocked_countries'] : array();
$enable_ip_blocking = isset( $options['enable_ip_blocking'] ) ? $options['enable_ip_blocking'] : false;
$enable_country_blocking = isset( $options['enable_country_blocking'] ) ? $options['enable_country_blocking'] : false;
$block_message = isset( $options['block_message'] ) ? $options['block_message'] : __( 'Access denied. Your IP or country has been blocked.', 'ip-and-country-block' );

// Country list for dropdown
$countries = array(
	'AF' => 'Afghanistan', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AS' => 'American Samoa',
	'AD' => 'Andorra', 'AO' => 'Angola', 'AI' => 'Anguilla', 'AQ' => 'Antarctica',
	'AG' => 'Antigua and Barbuda', 'AR' => 'Argentina', 'AM' => 'Armenia', 'AW' => 'Aruba',
	'AU' => 'Australia', 'AT' => 'Austria', 'AZ' => 'Azerbaijan', 'BS' => 'Bahamas',
	'BH' => 'Bahrain', 'BD' => 'Bangladesh', 'BB' => 'Barbados', 'BY' => 'Belarus',
	'BE' => 'Belgium', 'BZ' => 'Belize', 'BJ' => 'Benin', 'BM' => 'Bermuda',
	'BT' => 'Bhutan', 'BO' => 'Bolivia', 'BA' => 'Bosnia and Herzegovina', 'BW' => 'Botswana',
	'BR' => 'Brazil', 'BN' => 'Brunei', 'BG' => 'Bulgaria', 'BF' => 'Burkina Faso',
	'BI' => 'Burundi', 'KH' => 'Cambodia', 'CM' => 'Cameroon', 'CA' => 'Canada',
	'CV' => 'Cape Verde', 'KY' => 'Cayman Islands', 'CF' => 'Central African Republic',
	'TD' => 'Chad', 'CL' => 'Chile', 'CN' => 'China', 'CO' => 'Colombia',
	'KM' => 'Comoros', 'CG' => 'Congo', 'CD' => 'Congo (DRC)', 'CK' => 'Cook Islands',
	'CR' => 'Costa Rica', 'CI' => 'Côte d\'Ivoire', 'HR' => 'Croatia', 'CU' => 'Cuba',
	'CY' => 'Cyprus', 'CZ' => 'Czech Republic', 'DK' => 'Denmark', 'DJ' => 'Djibouti',
	'DM' => 'Dominica', 'DO' => 'Dominican Republic', 'EC' => 'Ecuador', 'EG' => 'Egypt',
	'SV' => 'El Salvador', 'GQ' => 'Equatorial Guinea', 'ER' => 'Eritrea', 'EE' => 'Estonia',
	'ET' => 'Ethiopia', 'FJ' => 'Fiji', 'FI' => 'Finland', 'FR' => 'France',
	'GA' => 'Gabon', 'GM' => 'Gambia', 'GE' => 'Georgia', 'DE' => 'Germany',
	'GH' => 'Ghana', 'GR' => 'Greece', 'GD' => 'Grenada', 'GT' => 'Guatemala',
	'GN' => 'Guinea', 'GW' => 'Guinea-Bissau', 'GY' => 'Guyana', 'HT' => 'Haiti',
	'HN' => 'Honduras', 'HK' => 'Hong Kong', 'HU' => 'Hungary', 'IS' => 'Iceland',
	'IN' => 'India', 'ID' => 'Indonesia', 'IR' => 'Iran', 'IQ' => 'Iraq',
	'IE' => 'Ireland', 'IL' => 'Israel', 'IT' => 'Italy', 'JM' => 'Jamaica',
	'JP' => 'Japan', 'JO' => 'Jordan', 'KZ' => 'Kazakhstan', 'KE' => 'Kenya',
	'KI' => 'Kiribati', 'KP' => 'North Korea', 'KR' => 'South Korea', 'KW' => 'Kuwait',
	'KG' => 'Kyrgyzstan', 'LA' => 'Laos', 'LV' => 'Latvia', 'LB' => 'Lebanon',
	'LS' => 'Lesotho', 'LR' => 'Liberia', 'LY' => 'Libya', 'LI' => 'Liechtenstein',
	'LT' => 'Lithuania', 'LU' => 'Luxembourg', 'MO' => 'Macau', 'MK' => 'Macedonia',
	'MG' => 'Madagascar', 'MW' => 'Malawi', 'MY' => 'Malaysia', 'MV' => 'Maldives',
	'ML' => 'Mali', 'MT' => 'Malta', 'MH' => 'Marshall Islands', 'MR' => 'Mauritania',
	'MU' => 'Mauritius', 'MX' => 'Mexico', 'FM' => 'Micronesia', 'MD' => 'Moldova',
	'MC' => 'Monaco', 'MN' => 'Mongolia', 'ME' => 'Montenegro', 'MA' => 'Morocco',
	'MZ' => 'Mozambique', 'MM' => 'Myanmar', 'NA' => 'Namibia', 'NR' => 'Nauru',
	'NP' => 'Nepal', 'NL' => 'Netherlands', 'NZ' => 'New Zealand', 'NI' => 'Nicaragua',
	'NE' => 'Niger', 'NG' => 'Nigeria', 'NO' => 'Norway', 'OM' => 'Oman',
	'PK' => 'Pakistan', 'PW' => 'Palau', 'PS' => 'Palestine', 'PA' => 'Panama',
	'PG' => 'Papua New Guinea', 'PY' => 'Paraguay', 'PE' => 'Peru', 'PH' => 'Philippines',
	'PL' => 'Poland', 'PT' => 'Portugal', 'PR' => 'Puerto Rico', 'QA' => 'Qatar',
	'RO' => 'Romania', 'RU' => 'Russia', 'RW' => 'Rwanda', 'WS' => 'Samoa',
	'SM' => 'San Marino', 'ST' => 'São Tomé and Príncipe', 'SA' => 'Saudi Arabia',
	'SN' => 'Senegal', 'RS' => 'Serbia', 'SC' => 'Seychelles', 'SL' => 'Sierra Leone',
	'SG' => 'Singapore', 'SK' => 'Slovakia', 'SI' => 'Slovenia', 'SB' => 'Solomon Islands',
	'SO' => 'Somalia', 'ZA' => 'South Africa', 'SS' => 'South Sudan', 'ES' => 'Spain',
	'LK' => 'Sri Lanka', 'SD' => 'Sudan', 'SR' => 'Suriname', 'SZ' => 'Swaziland',
	'SE' => 'Sweden', 'CH' => 'Switzerland', 'SY' => 'Syria', 'TW' => 'Taiwan',
	'TJ' => 'Tajikistan', 'TZ' => 'Tanzania', 'TH' => 'Thailand', 'TL' => 'Timor-Leste',
	'TG' => 'Togo', 'TO' => 'Tonga', 'TT' => 'Trinidad and Tobago', 'TN' => 'Tunisia',
	'TR' => 'Turkey', 'TM' => 'Turkmenistan', 'TV' => 'Tuvalu', 'UG' => 'Uganda',
	'UA' => 'Ukraine', 'AE' => 'United Arab Emirates', 'GB' => 'United Kingdom',
	'US' => 'United States', 'UY' => 'Uruguay', 'UZ' => 'Uzbekistan', 'VU' => 'Vanuatu',
	'VA' => 'Vatican City', 'VE' => 'Venezuela', 'VN' => 'Vietnam', 'YE' => 'Yemen',
	'ZM' => 'Zambia', 'ZW' => 'Zimbabwe'
);
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
	
	<form action="options.php" method="post">
		<?php
		settings_fields( $this->plugin_name );
		do_settings_sections( $this->plugin_name );
		wp_nonce_field( 'ip-and-country-block_settings_verify', 'ip-and-country-block_nonce' );
		?>
		
		<table class="form-table">
			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-enable_ip_blocking"><?php esc_html_e( 'Enable IP Blocking', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<input type="checkbox" id="<?php echo esc_attr( $this->plugin_name ); ?>-enable_ip_blocking" name="<?php echo esc_attr( $this->plugin_name ); ?>[enable_ip_blocking]" value="1" <?php checked( $enable_ip_blocking, true ); ?> />
					<p class="description"><?php esc_html_e( 'Enable blocking based on IP addresses', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-blocked_ips"><?php esc_html_e( 'Blocked IP Addresses', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<textarea id="<?php echo esc_attr( $this->plugin_name ); ?>-blocked_ips" name="<?php echo esc_attr( $this->plugin_name ); ?>[blocked_ips]" rows="10" cols="50" class="large-text"><?php echo esc_textarea( $blocked_ips ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Enter one IP address or IP range (CIDR notation) per line. Example: 192.168.1.1 or 192.168.1.0/24', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-whitelist_ips"><?php esc_html_e( 'Whitelist IP Addresses', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<textarea id="<?php echo esc_attr( $this->plugin_name ); ?>-whitelist_ips" name="<?php echo esc_attr( $this->plugin_name ); ?>[whitelist_ips]" rows="5" cols="50" class="large-text"><?php echo esc_textarea( $whitelist_ips ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Enter IP addresses that should never be blocked, one per line.', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-enable_country_blocking"><?php esc_html_e( 'Enable Country Blocking', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<input type="checkbox" id="<?php echo esc_attr( $this->plugin_name ); ?>-enable_country_blocking" name="<?php echo esc_attr( $this->plugin_name ); ?>[enable_country_blocking]" value="1" <?php checked( $enable_country_blocking, true ); ?> />
					<p class="description"><?php esc_html_e( 'Enable blocking based on countries', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-blocked_countries"><?php esc_html_e( 'Blocked Countries', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<select id="<?php echo esc_attr( $this->plugin_name ); ?>-blocked_countries" name="<?php echo esc_attr( $this->plugin_name ); ?>[blocked_countries][]" multiple="multiple" size="10" style="width: 300px;">
						<?php foreach ( $countries as $code => $name ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php selected( in_array( $code, $blocked_countries ), true ); ?>>
								<?php echo esc_html( $name . ' (' . $code . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php esc_html_e( 'Hold Ctrl (Cmd on Mac) to select multiple countries.', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $this->plugin_name ); ?>-block_message"><?php esc_html_e( 'Block Message', 'ip-and-country-block' ); ?></label>
				</th>
				<td>
					<textarea id="<?php echo esc_attr( $this->plugin_name ); ?>-block_message" name="<?php echo esc_attr( $this->plugin_name ); ?>[block_message]" rows="3" cols="50" class="large-text"><?php echo esc_textarea( $block_message ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Message displayed to blocked users.', 'ip-and-country-block' ); ?></p>
				</td>
			</tr>
		</table>
		
		<?php submit_button( __( 'Save Settings', 'ip-and-country-block' ), 'primary', 'submit', true ); ?>
	</form>
</div>
