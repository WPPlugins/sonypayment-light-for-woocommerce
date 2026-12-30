<?php
/**
 * SPFWC_Logger class.
 *
 * @package e-SCOTT Smart light for WooCommerce
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SPFWC_Logger class.
 *
 * @since 1.0.0
 */
class SPFWC_Logger {

	/**
	 * Logger instance.
	 *
	 * @var array
	 */
	public static $logger;

	/**
	 * Logging method.
	 *
	 * @param string $message Log message.
	 * @param string $level   Optional. Default 'info'.
	 *     emergency|alert|critical|error|warning|notice|info|debug.
	 */
	public static function add_log( $message, $level = 'info' ) {

		$settings     = get_option( 'woocommerce_sonypayment-light_settings', array() );
		$cvs_settings = get_option( 'woocommerce_sonypayment-light_cvs_settings', array() );

		$logging_enabled = ( ! empty( $settings ) && isset( $settings['logging'] ) && 'yes' === $settings['logging'] )
			|| ( ! empty( $cvs_settings ) && isset( $cvs_settings['logging'] ) && 'yes' === $cvs_settings['logging'] );

		if ( ! $logging_enabled ) {
			return;
		}

		// Mask the passwords in the output of print_r().
		$message = preg_replace( '/^(\s*\[(?:MerchantPass|KaiinPass|ProcessPass)\] => ).+$/m', '$1***', $message );

		if ( version_compare( WC_VERSION, '3.0', '<' ) ) {
			if ( empty( self::$logger ) ) {
				self::$logger = new WC_Logger();
			}
			self::$logger->add( 'escott-light', $message );

		} else {
			if ( empty( self::$logger ) ) {
				self::$logger = wc_get_logger();
			}
			self::$logger->log( $level, $message, array( 'source' => 'escott-light' ) );
		}
	}
}
