<?php
/**
 * SPFWC_Payment_Logger class.
 *
 * @package e-SCOTT Smart light for WooCommerce
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SPFWC_Payment_Logger class.
 *
 * @since 1.0.0
 */
class SPFWC_Payment_Logger {

	/**
	 * Constructor.
	 */
	public function __construct() {

		add_action( 'woocommerce_deleted_order_items', array( $this, 'clear_log' ) );
		add_action( 'woocommerce_cleanup_sessions', array( $this, 'clear_unused_log' ) );
	}

	/**
	 * Add log data.
	 *
	 * @param array  $response Log message.
	 * @param int    $order_id Order ID.
	 * @param string $trans_code Transaction code.
	 * @param string $timestamp Timestamp.
	 */
	public static function add_log( $response, $order_id, $trans_code, $timestamp = '' ) {
		global $wpdb;

		if ( ! isset( $response['OperateId'] ) ) {
			return;
		}

		if ( empty( $timestamp ) ) {
			$timestamp = current_time( 'mysql' );
		}

		$payment_type = '';
		if ( in_array( $response['OperateId'], array( '1Check', '1Auth', '1Capture', '1Gathering', '1Change', '1Delete', '1Search', '1ReAuth' ) ) ) {
			$payment_type = 'card';
		} elseif ( in_array( $response['OperateId'], array( '2Add', '2Chg', '2Del', 'paid', 'expired' ) ) ) {
			$payment_type = 'cvs';
		}

		$query = $wpdb->prepare(
			"INSERT INTO {$wpdb->prefix}spfwc_log ( `timestamp`, `trans_code`, `operate_id`, `response`, `order_id`, `payment_type` ) VALUES ( %s, %s, %s, %s, %d, %s )",
			$timestamp,
			$trans_code,
			$response['OperateId'],
			json_encode( $response ),
			$order_id,
			$payment_type
		);
		$res   = $wpdb->query( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get log data.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @return array
	 */
	public static function get_log( $order_id, $trans_code ) {
		global $wpdb;

		$query    = $wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}spfwc_log WHERE `order_id` = %d AND `trans_code` = %s ORDER BY `timestamp` DESC",
			$order_id,
			$trans_code
		);
		$log_data = $wpdb->get_results( $query, ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $log_data;
	}

	/**
	 * Get the latest log data.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @param  bool   $all All|Normal data only.
	 * @return array
	 */
	public static function get_latest_log( $order_id, $trans_code, $all = false ) {
		global $wpdb;

		$latest_log = array();
		$log_data   = self::get_log( $order_id, $trans_code );
		if ( $log_data ) {
			if ( $all ) {
				$latest_log = $log_data[0];
			} else {
				$latest_status    = array( '1Auth', '1Capture', '1Gathering', '1Delete', '2Add', '2Chg', '2Del', '5Auth', '5Gathering', '5Capture', '5Delete', 'paid' );
				$primarily_status = array( '1Auth', '1Gathering', '2Add', '5Auth', '5Gathering', '5Capture', 'paid' );
				$reauth_status    = array( '1ReAuth' );
				$reauth           = false;
				foreach ( (array) $log_data as $data ) {
					$response = json_decode( $data['response'], true );
					if ( isset( $response['ResponseCd'] ) ) {
						if ( 'OK' === $response['ResponseCd'] && in_array( $response['OperateId'], $reauth_status ) ) {
							$reauth = true;
						} else {
							if ( $reauth ) {
								if ( 'OK' === $response['ResponseCd'] && in_array( $response['OperateId'], $primarily_status ) ) {
									$latest_log = $data;
									break;
								}
							} else {
								if ( 'OK' === $response['ResponseCd'] && in_array( $response['OperateId'], $latest_status ) ) {
									$latest_log = $data;
									break;
								}
							}
						}
					}
				}
			}
		}
		return $latest_log;
	}

	/**
	 * Get the ProcessPass and the latest amount of the registered online storage agency transaction.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @return array Empty strings when the transaction is not registered.
	 * @since 2.0.10
	 */
	public static function get_registered_cvs_data( $order_id, $trans_code ) {

		$registered = array(
			'ProcessPass' => '',
			'Amount'      => '',
		);

		// The log is sorted from newest to oldest.
		foreach ( (array) self::get_log( $order_id, $trans_code ) as $data ) {
			if ( ! in_array( $data['operate_id'], array( '2Add', '2Chg' ), true ) ) {
				continue;
			}
			$response = json_decode( $data['response'], true );
			if ( ! isset( $response['ResponseCd'] ) || 'OK' !== $response['ResponseCd'] ) {
				continue;
			}
			foreach ( array_keys( $registered ) as $key ) {
				if ( '' === $registered[ $key ] && isset( $response[ $key ] ) ) {
					$registered[ $key ] = (string) $response[ $key ];
				}
			}
		}

		return $registered;
	}

	/**
	 * Whether the payment of the registered transaction has already been recorded.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @param  string $process_pass ProcessPass of the registered transaction.
	 * @return bool
	 * @since 2.0.10
	 */
	public static function has_paid_log( $order_id, $trans_code, $process_pass ) {

		foreach ( (array) self::get_log( $order_id, $trans_code ) as $data ) {
			if ( 'paid' !== $data['operate_id'] ) {
				continue;
			}
			$response = json_decode( $data['response'], true );
			if ( isset( $response['ProcessPass'] ) && $process_pass === $response['ProcessPass'] ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * The first response data.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @return array
	 */
	public function get_first_log( $order_id, $trans_code ) {
		global $wpdb;

		$query     = $wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}spfwc_log WHERE `order_id` = %d AND `trans_code` = %s ORDER BY `timestamp` ASC LIMIT 1",
			$order_id,
			$trans_code
		);
		$first_log = $wpdb->get_row( $query, ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $first_log;
	}

	/**
	 * The first operation.
	 *
	 * @param  int    $order_id Order ID.
	 * @param  string $trans_code Transaction code.
	 * @return string
	 */
	public static function get_first_operation( $order_id, $trans_code ) {
		global $wpdb;

		$query    = $wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}spfwc_log WHERE `order_id` = %d AND `trans_code` = %s ORDER BY `timestamp` ASC LIMIT 1",
			$order_id,
			$trans_code
		);
		$log_data = $wpdb->get_row( $query, ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		if ( $log_data ) {
			$response  = json_decode( $log_data['response'], true );
			$operateid = ( isset( $response['OperateId'] ) ) ? $response['OperateId'] : '';
		} else {
			$operateid = '';
		}
		return $operateid;
	}

	/**
	 * Clear log data.
	 *
	 * @param int $order_id Order ID.
	 */
	public function clear_log( $order_id ) {
		global $wpdb;

		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}spfwc_log WHERE `order_id` = %d", $order_id ) );
	}

	/**
	 * Add post log data.
	 *
	 * @param array  $log Log data.
	 * @param string $trans_code Transaction code.
	 * @since 1.0.0
	 */
	public static function add_post_log( $log, $trans_code ) {
		global $wpdb;

		// These values are not used after returning to the store.
		unset(
			$log['sonypayment_card_number'],
			$log['sonypayment_card_expmm'],
			$log['sonypayment_card_expyy'],
			$log['sonypayment_card_seccd'],
			$log['sonypayment_card_name'],
			$log['sonypayment_billing_name'],
			$log['account_password']
		);

		$query = $wpdb->prepare(
			"INSERT INTO {$wpdb->prefix}spfwc_log ( `timestamp`, `trans_code`, `operate_id`, `response`, `log_type` ) VALUES ( %s, %s, %s, %s, %s )",
			current_time( 'mysql' ),
			$trans_code,
			'post',
			json_encode( $log ),
			'post'
		);
		$res   = $wpdb->query( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get post log data.
	 *
	 * @param  string $trans_code Transaction code.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_post_log( $trans_code ) {
		global $wpdb;

		$query = $wpdb->prepare(
			"SELECT `response` FROM {$wpdb->prefix}spfwc_log WHERE `trans_code` = %s AND `log_type` = %s",
			$trans_code,
			'post'
		);
		$log   = $wpdb->get_var( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return ( null !== $log ) ? json_decode( $log, true ) : null;
	}

	/**
	 * Clear post log data.
	 *
	 * @param string $trans_code Transaction code.
	 * @since 1.0.0
	 */
	public static function clear_post_log( $trans_code ) {
		global $wpdb;

		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}spfwc_log WHERE `trans_code` = %s AND `log_type` = %s", $trans_code, 'post' ) );
	}

	/**
	 * Clear the temporary data left by the previous versions. This runs only once.
	 *
	 * @since 2.0.10
	 */
	public static function clear_left_post_log() {
		global $wpdb;

		if ( get_option( 'spfwc_light_card_log_cleared' ) ) {
			return;
		}

		$table = $wpdb->prefix . 'spfwc_log';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) === $table ) {
			$res = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$wpdb->prefix}spfwc_log WHERE `log_type` = %s AND ( `response` LIKE %s OR `timestamp` < %s )",
					'post',
					'%' . $wpdb->esc_like( '"sonypayment_card_number"' ) . '%',
					self::get_post_log_expiry()
				)
			);
			if ( false === $res ) {
				return;
			}
		}

		// The values saved to the orders by the previous versions.
		foreach ( array( $wpdb->postmeta, $wpdb->prefix . 'wc_orders_meta' ) as $table ) {
			if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) {
				continue;
			}
			$res = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$table} WHERE `meta_key` LIKE %s OR `meta_key` LIKE %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$wpdb->esc_like( 'wc_sonypayment-light_block_process_payment_transfer_' ) . '%',
					$wpdb->esc_like( 'wc_sonypayment-light_block_process_payment_retransfer_' ) . '%'
				)
			);
			if ( false === $res ) {
				return;
			}
		}

		update_option( 'spfwc_light_card_log_cleared', '1' );
	}

	/**
	 * Clear the log data that is no longer used.
	 *
	 * @since 2.0.10
	 */
	public function clear_unused_log() {
		global $wpdb;

		// The customer did not return from the 3D Secure authentication page.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}spfwc_log WHERE `log_type` = %s AND `timestamp` < %s", 'post', self::get_post_log_expiry() ) );
	}

	/**
	 * The date and time before which the post log data is no longer used.
	 *
	 * @return string
	 * @since 2.0.10
	 */
	private static function get_post_log_expiry() {

		return gmdate( 'Y-m-d H:i:s', strtotime( current_time( 'mysql' ) . ' UTC' ) - DAY_IN_SECONDS );
	}

	/**
	 * Add notice log data.
	 *
	 * @param array  $log Log data.
	 * @param string $trans_code Transaction code.
	 * @since 1.1.0
	 */
	public static function add_notice_log( $log, $trans_code ) {
		global $wpdb;

		$query = $wpdb->prepare(
			"INSERT INTO {$wpdb->prefix}spfwc_log ( `timestamp`, `trans_code`, `operate_id`, `response`, `log_type` ) VALUES ( %s, %s, %s, %s, %s )",
			current_time( 'mysql' ),
			$trans_code,
			'notice',
			json_encode( $log ),
			'notice'
		);
		$res   = $wpdb->query( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get notice log data.
	 *
	 * @param  string $trans_code Transaction code.
	 * @return array|null Null when the data does not exist.
	 * @since 1.1.0
	 */
	public static function get_notice_log( $trans_code ) {
		global $wpdb;

		$query = $wpdb->prepare(
			"SELECT `response` FROM {$wpdb->prefix}spfwc_log WHERE `trans_code` = %s AND `log_type` = %s",
			$trans_code,
			'notice'
		);
		$log   = $wpdb->get_var( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return json_decode( $log, true );
	}

	/**
	 * Clear notice log data.
	 *
	 * @param string $trans_code Transaction code.
	 * @since 1.1.0
	 */
	public static function clear_notice_log( $trans_code ) {
		global $wpdb;

		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}spfwc_log WHERE `trans_code` = %s AND `log_type` = %s", $trans_code, 'notice' ) );
	}
}

new SPFWC_Payment_Logger();
