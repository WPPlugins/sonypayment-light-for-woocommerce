<?php
/**
 * Plugin Name: Sony Payment Services light for WooCommerce
 * Plugin URI: https://ja.wordpress.org/plugins/sonypayment-light-for-woocommerce/
 * Description: When using Sony Payment Services, the payment of credit card, convenience store, bank ATM, online banking will be available.
 * Author: Welcart Inc.
 * Author URI: https://www.welcart.com/
 * Version: 1.1.7
 * WC requires at least: 3.0
 * WC tested up to: 7.7
 * License: GNU General Public License v2.0
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sonypayment-light-for-woocommerce
 * Domain Path: /languages
 *
 * @package Sony Payment Services light for WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPFWC_LIGHT_VERSION', '1.1.7.2407251' );
define( 'SPFWC_LIGHT_PLUGIN_FILE', __FILE__ );
define( 'SPFWC_LIGHT_PLUGIN_DIR', untrailingslashit( dirname( __FILE__ ) ) );
define( 'SPFWC_LIGHT_PLUGIN_URL', untrailingslashit( plugin_dir_url( __FILE__ ) ) );
define( 'SPFWC_LIGHT_PLUGIN_BASENAME', untrailingslashit( plugin_basename( __FILE__ ) ) );

if ( ! class_exists( 'Woo_SonyPayment_light' ) ) {
	include_once SPFWC_LIGHT_PLUGIN_DIR . '/includes/class-spfwc-light.php';
}

global $spfwc_light;
$spfwc_light = Woo_SonyPayment_light::get_instance();
