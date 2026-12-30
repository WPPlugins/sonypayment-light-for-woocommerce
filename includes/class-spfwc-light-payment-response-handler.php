<?php
/**
 * SPFWC_Payment_Response_Handler class.
 *
 * @package e-SCOTT Smart light for WooCommerce
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SPFWC_Payment_Response_Handler class.
 *
 * @since 1.0.0
 */
class SPFWC_Payment_Response_Handler {

	/**
	 * Constructor.
	 */
	public function __construct() {

		add_action( 'woocommerce_api_wc_sonypayment', array( $this, 'response_handler' ) );
		add_action( 'woocommerce_api_wc_sonypayment-light_transfer', array( $this, 'block_process_payment_transfer' ) );
		add_action( 'template_redirect', array( $this, 'checkout_notice' ) );
	}

	/**
	 * The error notice saved on returning from 3D Secure authentication.
	 *
	 * @var string|null
	 */
	private static $checkout_notice = null;

	/**
	 * Get the error notice saved on returning from 3D Secure authentication.
	 *
	 * The log is read only once and cached, because the block checkout reads the
	 * message when the payment method data is built, after 'template_redirect'.
	 *
	 * @return string Empty string when there is no notice.
	 * @since 2.0.9
	 */
	public static function get_checkout_notice() {

		if ( null !== self::$checkout_notice ) {
			return self::$checkout_notice;
		}

		self::$checkout_notice = '';

		if ( isset( $_GET['transaction_code'] ) ) {
			$trans_code = sanitize_text_field( wp_unslash( $_GET['transaction_code'] ) );
			$notice     = SPFWC_Payment_Logger::get_notice_log( $trans_code );
			if ( $notice ) {
				self::$checkout_notice = $notice;
				SPFWC_Payment_Logger::clear_notice_log( $trans_code );
			}
		}

		return self::$checkout_notice;
	}

	/**
	 * Whether the checkout page is built with the checkout block.
	 *
	 * @return bool
	 * @since 2.0.9
	 */
	private function is_block_checkout() {

		if ( ! class_exists( 'WC_Blocks_Utils' ) ) {
			return false;
		}

		// has_block() treats a string as the content itself, so the page ID must be an integer.
		return WC_Blocks_Utils::has_block_in_page( (int) get_option( 'woocommerce_checkout_page_id' ), 'woocommerce/checkout' );
	}

	/**
	 * Display the error notice saved on returning from 3D Secure authentication.
	 *
	 * @since 2.0.9
	 */
	public function checkout_notice() {

		if ( ! is_checkout() ) {
			return;
		}

		// The block checkout does not render notices added by wc_add_notice().
		// There the message is passed to the script in SPFWC_Blocks_Support instead.
		if ( $this->is_block_checkout() && ! is_wc_endpoint_url( 'order-pay' ) ) {
			return;
		}

		$notice = self::get_checkout_notice();
		if ( '' !== $notice ) {
			wc_add_notice( $notice, 'error' );
		}
	}

	/**
	 * Get the URL of the page where the payment was started.
	 *
	 * @param  array|null $post3d Data saved before moving to the authentication page.
	 * @return string
	 * @since 2.0.10
	 */
	private function get_payment_page_url( $post3d ) {

		if ( ! empty( $post3d['is_order_pay'] ) && ! empty( $post3d['order_id'] ) ) {
			$order = wc_get_order( absint( $post3d['order_id'] ) );
			if ( $order instanceof WC_Order ) {
				return $order->get_checkout_payment_url();
			}
		}
		return wc_get_checkout_url();
	}

	/**
	 * Redirect with an error notice.
	 *
	 * The response from the 3D Secure authentication page is a cross site request,
	 * so the session cookie is not sent and WooCommerce discards the notice added by
	 * wc_add_notice(). Pass the message through the log table instead.
	 *
	 * @param string $message Error message.
	 * @param string $trans_code Transaction code.
	 * @param string $redirect_url Redirect URL.
	 * @since 2.0.9
	 */
	private function redirect_with_notice( $message, $trans_code, $redirect_url ) {

		if ( ! empty( $trans_code ) ) {
			SPFWC_Payment_Logger::add_notice_log( $message, $trans_code );
			$redirect_url = add_query_arg( 'transaction_code', $trans_code, $redirect_url );
		} else {
			wc_add_notice( $message, 'error' );
		}
		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Response handler.
	 *
	 * @throws SPFWC_Exception Failed to return from 3D Secure authentication.
	 */
	public function response_handler() {

		if ( ! isset( $_GET['wc-api'] ) || ( 'wc_sonypayment' !== wp_unslash( $_GET['wc-api'] ) ) ) {
			return;
		}

		try {
			// Payment response.
			if ( $this->is_valid_payment_notification() ) {
				$this->process_payment_notification( wp_unslash( $_REQUEST ) );
				exit;

			} elseif ( isset( $_REQUEST['EncryptValue'] ) ) {
				$settings = get_option( 'woocommerce_sonypayment-light_settings', array() );

				// 3D Secure Authentication response.
				if ( 'yes' === $settings['three_d_secure'] ) {
					$encrypt_value = SPFWC_SLN_Connection::get_decrypt_value_3dsecure( wp_unslash( $_REQUEST['EncryptValue'] ) );
					if ( ! $encrypt_value ) {
						throw new SPFWC_Exception( 'EncryptValue is empty.' );
					}

					parse_str( $encrypt_value, $response_data );
					if ( ! $this->is_valid_3dsecure_response( $response_data ) ) {
						throw new SPFWC_Exception( 'EncryptValue is invalid.' );
					}

					// From checkout page.
					if ( '3Secure' === $response_data['OperateId'] ) {

						$trans_code = ( isset( $response_data['MerchantFree1'] ) ) ? $response_data['MerchantFree1'] : '';
						$post3d     = SPFWC_Payment_Logger::get_post_log( $trans_code );
						if ( $post3d ) {
							SPFWC_Payment_Logger::clear_post_log( $trans_code );
						}

						// Redirect to error page when authentication fails.
						if ( ! $this->is_3dsecure_success( $response_data ) ) {
							$responsecd = explode( '|', $response_data['ResponseCd'] );
							foreach ( (array) $responsecd as $cd ) {
								$response_data[ $cd ] = SPFWC_Payment_Message::response_message( $cd );
							}
							SPFWC_Logger::add_log( '[3Secure] Error: ' . print_r( $response_data, true ) );
							$localized_message = __( '3D Secure authentication failed.', 'sonypayment-light-for-woocommerce' );
							$this->redirect_with_notice( $localized_message, $trans_code, $this->get_payment_page_url( $post3d ) );
						}

						if ( $post3d && $this->save_3dsecure_result( $post3d, $response_data ) ) :
							unset( $post3d['spfwc_auth'] );
							if ( isset( $post3d['is_block'] ) && $post3d['is_block'] ) {
								$meta_value                                     = array();
								$meta_value['woocommerce_checkout_place_order'] = $post3d['woocommerce_checkout_place_order'];
								if ( isset( $post3d['sonypayment_token_code'] ) ) {
									$meta_value['sonypayment_token_code'] = $post3d['sonypayment_token_code'];
								}
								if ( isset( $post3d['sonypayment-light_card_paytype'] ) ) {
									$meta_value['sonypayment-light_card_paytype'] = $post3d['sonypayment-light_card_paytype'];
								}
								if ( isset( $post3d['sonypayment-light_card_member_option'] ) ) {
									$meta_value['sonypayment-light_card_member_option'] = $post3d['sonypayment-light_card_member_option'];
								}
								if ( isset( $post3d['sonypayment-light_save_payment_method'] ) ) {
									$meta_value['sonypayment-light_save_payment_method'] = $post3d['sonypayment-light_save_payment_method'];
								}
								$key = bin2hex( random_bytes( 10 ) );
								SPFWC_Payment_Logger::add_post_log(
									array(
										'order_id'   => $post3d['order_id'],
										'retransfer' => $meta_value,
									),
									$key
								);
								wp_safe_redirect(
									add_query_arg(
										array(
											'order_id' => $post3d['order_id'],
											'key'      => $key,
										),
										wc_get_checkout_url()
									)
								);
								exit;
							}

							// AJAX checkout: process payment directly without re-running process_checkout().
							if ( isset( $post3d['order_id'] ) && ! empty( $post3d['order_id'] ) ) {
								$ajax_order_id = absint( $post3d['order_id'] );
								$ajax_order    = wc_get_order( $ajax_order_id );
								if ( $ajax_order ) {
									// Set $_POST for process_payment done3d branch.
									// Ensure user is logged in for card member processing.
									$payer_id = $ajax_order->get_customer_id();
									if ( ! empty( $post3d['is_order_pay'] ) ) {
										// The order may have been paid or cancelled while authenticating.
										if ( ! $ajax_order->needs_payment() ) {
											wp_safe_redirect( $ajax_order->get_checkout_payment_url() );
											exit;
										}
										// An order without a customer can be paid by a logged-in user.
										$payer_id = absint( $post3d['payer_id'] );
									}
									if ( $payer_id && ! is_user_logged_in() ) {
										wp_set_current_user( $payer_id );
									}

									$_POST           = $post3d;
									$_POST['done3d'] = '1';

									$gateways = WC()->payment_gateways->get_available_payment_gateways();
									if ( isset( $gateways['sonypayment-light'] ) ) {
										$result = $gateways['sonypayment-light']->process_payment( $ajax_order_id );
										if ( isset( $result['result'] ) && 'success' === $result['result'] ) {
											wp_safe_redirect( $result['redirect'] );
											exit;
										} else {
											// Take over the notice added by process_payment().
											$localized_message = __( 'Payment processing failed. Please retry.', 'sonypayment-light-for-woocommerce' );
											$notices           = wc_get_notices( 'error' );
											if ( ! empty( $notices ) ) {
												$notice            = end( $notices );
												$localized_message = ( is_array( $notice ) && isset( $notice['notice'] ) ) ? $notice['notice'] : $notice;
											}
											wc_clear_notices();
											$this->redirect_with_notice( $localized_message, $trans_code, $this->get_payment_page_url( $post3d ) );
										}
									}
								}
								$this->redirect_with_notice( __( 'Failed to return from 3D Secure authentication.', 'sonypayment-light-for-woocommerce' ), $trans_code, $this->get_payment_page_url( $post3d ) );
							}
							?>
							<!DOCTYPE html>
							<html lang="ja">
							<head>
							<title></title>
							</head>
							<body onload="javascript:document.forms['redirectForm'].submit();">
							<form action="<?php echo esc_url( wc_get_checkout_url() ); ?>" method="post" id="redirectForm">
							<?php
							// Revert POST values.
							$this->output_hidden_fields( $post3d );

							// 3D Secure Authentication complete.
							?>
							<input type="hidden" name="done3d" value="1" />
							<div class="wait_message" style="text-align: center; margin-top: 100px;"><?php esc_html_e( 'Please wait a moment.', 'sonypayment-light-for-woocommerce' ); ?></div>
							</form>
							</body>
							</html>
							<?php
						else :
							SPFWC_Logger::add_log( '[3Secure] Error: ' . print_r( $response_data, true ) );
							$localized_message = __( 'Failed to return from 3D Secure authentication.', 'sonypayment-light-for-woocommerce' );
							$this->redirect_with_notice( $localized_message, $trans_code, $this->get_payment_page_url( $post3d ) );
						endif;
						exit;

					// From myaccount page.
					} elseif ( '4MemAdd' === $response_data['OperateId'] || '4MemChg' === $response_data['OperateId'] ) {

						$this->process_cardmember_response( $response_data );
					}
				}
			}
		} catch ( Exception $e ) {
			SPFWC_Logger::add_log( 'Response Error: ' . $e->getMessage() );
			wc_add_notice( $e->getLocalizedMessage(), 'error' );

			wp_die(
				$e->getMessage(),
				'Bad request',
				array(
					'response' => 400,
				)
			);
		}
	}

	/**
	 * Whether the 3D Secure authentication is successful.
	 *
	 * 0: Authenticated, 4: Attempted.
	 *
	 * @param  array $response_data 3D Secure response.
	 * @return bool
	 * @since 2.0.10
	 */
	private function is_3dsecure_success( $response_data ) {

		return ( 'OK' === $response_data['ResponseCd'] && in_array( $response_data['SecureResultCode'], array( '0', '4' ), true ) );
	}

	/**
	 * Save the 3D Secure authentication result to the order.
	 *
	 * @param  array $post3d Data saved before moving to the authentication page.
	 * @param  array $response_data 3D Secure response.
	 * @return bool False when the response does not belong to the order.
	 * @since 2.0.10
	 */
	private function save_3dsecure_result( $post3d, $response_data ) {

		if ( empty( $post3d['spfwc_auth']['order_id'] ) || ! isset( $response_data['MerchantFree2'] ) ||
			absint( $post3d['spfwc_auth']['order_id'] ) !== absint( $response_data['MerchantFree2'] ) ) {
			return false;
		}
		$order = wc_get_order( absint( $post3d['spfwc_auth']['order_id'] ) );
		if ( ! $order instanceof WC_Order ) {
			return false;
		}

		$keys   = array( 'EncodeXId3D', 'MessageVersionNo3D', 'TransactionStatus3D', 'CAVVAlgorithm3D', 'ECI3D', 'CAVV3D', 'SecureResultCode', 'DSTransactionId', 'ThreeDSServerTransactionId' );
		$result = array_map( 'sanitize_text_field', array_intersect_key( $response_data, array_flip( $keys ) ) );
		$order->update_meta_data(
			'_spfwc_3dsecure_result',
			array(
				'total'  => $post3d['spfwc_auth']['total'],
				'card'   => $post3d['spfwc_auth']['card'],
				'result' => $result,
			)
		);
		$order->save();
		return true;
	}

	/**
	 * Output the values as hidden fields.
	 *
	 * @param array $values Values.
	 * @since 2.0.10
	 */
	private function output_hidden_fields( $values ) {

		foreach ( (array) $values as $key => $value ) {
			if ( is_array( $value ) ) {
				foreach ( $value as $k => $v ) {
					if ( is_scalar( $v ) ) {
						echo '<input type="hidden" name="' . esc_attr( $key . '[' . $k . ']' ) . '" value="' . esc_attr( $v ) . '" />' . "\n";
					}
				}
			} else {
				echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" />' . "\n";
			}
		}
	}

	/**
	 * Process the response of the card member registration on My Account.
	 *
	 * @param array $response_data 3D Secure response.
	 * @since 2.0.10
	 */
	private function process_cardmember_response( $response_data ) {

		$redirect_url = wc_get_endpoint_url( 'edit-cardmember', '', wc_get_page_permalink( 'myaccount' ) );
		$trans_code   = ( isset( $response_data['MerchantFree1'] ) ) ? $response_data['MerchantFree1'] : '';
		$post3d       = SPFWC_Payment_Logger::get_post_log( $trans_code );
		if ( empty( $post3d['spfwc_customer_id'] ) ) {
			$post3d = array();
		} else {
			SPFWC_Payment_Logger::clear_post_log( $trans_code );
		}

		// Redirect to error page when authentication fails.
		if ( ! $this->is_3dsecure_success( $response_data ) ) {
			// Delete the member ID only when it is the one of this registration.
			if ( $post3d && '0' === $post3d['spfwc_is_cardmember'] && isset( $post3d['spfwc_member_id'] ) &&
				get_user_meta( $post3d['spfwc_customer_id'], '_spfwc_member_id', true ) === $post3d['spfwc_member_id'] ) {
				delete_user_meta( $post3d['spfwc_customer_id'], '_spfwc_member_id' );
				delete_user_meta( $post3d['spfwc_customer_id'], '_spfwc_member_pass' );
			}
			$responsecd = explode( '|', $response_data['ResponseCd'] );
			foreach ( (array) $responsecd as $cd ) {
				$response_data[ $cd ] = SPFWC_Payment_Message::response_message( $cd );
			}
			SPFWC_Logger::add_log( '[' . $response_data['OperateId'] . '] Error: ' . print_r( $response_data, true ) );
			$this->redirect_with_notice( __( '3D Secure authentication failed.', 'sonypayment-light-for-woocommerce' ), $trans_code, $redirect_url );
		}

		if ( ! $post3d ) {
			SPFWC_Logger::add_log( '[' . $response_data['OperateId'] . '] Error: ' . print_r( $response_data, true ) );
			$this->redirect_with_notice( __( 'Failed to return from 3D Secure authentication.', 'sonypayment-light-for-woocommerce' ), $trans_code, $redirect_url );
		}

		unset( $post3d['spfwc_customer_id'], $post3d['spfwc_member_id'] );
		$post3d['SecureResultCode'] = $response_data['SecureResultCode'];
		$post3d['ResponseCd']       = $response_data['ResponseCd'];
		$post3d['done3d_myaccount'] = '1';
		?>
		<!DOCTYPE html>
		<html lang="ja">
		<head>
		<title></title>
		</head>
		<body onload="javascript:document.forms['redirectForm'].submit();">
		<form action="<?php echo esc_url( $redirect_url ); ?>" method="post" id="redirectForm">
		<?php $this->output_hidden_fields( $post3d ); ?>
		<div class="wait_message" style="text-align: center; margin-top: 100px;"><?php esc_html_e( 'Please wait a moment.', 'sonypayment-light-for-woocommerce' ); ?></div>
		</form>
		</body>
		</html>
		<?php
		exit;
	}

	/**
	 * Process the payment notification of the online storage agency.
	 *
	 * Anyone can post to this URL, so the notification is accepted only when it matches
	 * the transaction registered in advance. The status code tells SLN the result:
	 * SLN resends the notification and contacts the merchant unless it is 2xx.
	 *
	 * @param array $response_data Notification data.
	 * @since 2.0.10
	 */
	private function process_payment_notification( $response_data ) {

		$settings = get_option( 'woocommerce_sonypayment-light_cvs_settings', array() );
		if ( empty( $settings['merchant_id'] ) || $settings['merchant_id'] !== $response_data['MerchantId'] ) {
			status_header( 200 );
			return;
		}

		$order_id   = absint( $response_data['MerchantFree2'] );
		$trans_code = $response_data['MerchantFree1'];
		$order      = wc_get_order( $order_id );
		if ( ! $order instanceof WC_Order ) {
			SPFWC_Logger::add_log( '[Payment notification] Refused: The order does not exist. Order ID: ' . $order_id, 'warning' );
			status_header( 403 );
			return;
		}

		$registered = SPFWC_Payment_Logger::get_registered_cvs_data( $order_id, $trans_code );
		$error      = $this->get_payment_notification_error( $response_data, $registered );
		if ( '' !== $error ) {
			SPFWC_Logger::add_log( '[Payment notification] Refused: ' . $error . ' Order ID: ' . $order_id, 'warning' );
			$this->add_refused_notification_note( $order, $trans_code, $registered );
			status_header( 403 );
			return;
		}

		// Do not put back an order that has already been paid or refunded.
		$settled_statuses = array_merge( wc_get_is_paid_statuses(), array( 'refunded' ) );
		if ( ! $order->has_status( $settled_statuses ) ) {
			if ( isset( $response_data['CvsCd'] ) ) {
				$cvs_name = spfwc_get_cvs_name( $response_data['CvsCd'] );
				$message  = sprintf( __( 'Payment completed in %s.', 'sonypayment-light-for-woocommerce' ), $cvs_name );
			} else {
				$message = __( 'Payment is completed.', 'sonypayment-light-for-woocommerce' );
			}

			$order_status = 'processing';
			if ( isset( $settings['order_status'] ) && 'completed' === $settings['order_status'] && $this->is_only_virtual( $order ) ) {
				$order_status = 'completed';
			}
			$order->update_status( $order_status, $message );
		}

		if ( ! SPFWC_Payment_Logger::has_paid_log( $order_id, $trans_code, $registered['ProcessPass'] ) ) {
			unset( $response_data['MerchantPass'] );
			$response_data['OperateId'] = 'paid';
			SPFWC_Payment_Logger::add_log( $response_data, $order_id, $trans_code );
		}

		status_header( 200 );
	}

	/**
	 * Get the reason why the payment notification is refused.
	 *
	 * ProcessPass is issued by SLN for each transaction and is never shown to customers.
	 *
	 * @param array $response_data Notification data.
	 * @param array $registered    Registered transaction data.
	 * @return string Empty string when the notification is genuine.
	 * @since 2.0.10
	 */
	private function get_payment_notification_error( $response_data, $registered ) {

		if ( empty( $registered['ProcessPass'] ) ) {
			return 'The registered transaction is not found.';
		}

		if ( ! isset( $response_data['ProcessPass'] ) || ! is_string( $response_data['ProcessPass'] ) ||
			! hash_equals( $registered['ProcessPass'], $response_data['ProcessPass'] ) ) {
			return 'ProcessPass does not match.';
		}

		if ( ! isset( $response_data['Amount'] ) || ! is_numeric( $response_data['Amount'] ) || ! is_numeric( $registered['Amount'] ) ||
			(float) $registered['Amount'] !== (float) $response_data['Amount'] ) {
			return 'Amount does not match.';
		}

		return '';
	}

	/**
	 * Leave a note on the order when the payment notification is refused.
	 *
	 * The note is added only once for each transaction, and only when the transaction
	 * belongs to the order, so that forged notifications cannot flood the order notes.
	 *
	 * @param WC_Order $order      Order object.
	 * @param string   $trans_code Transaction code.
	 * @param array    $registered Registered transaction data.
	 * @since 2.0.10
	 */
	private function add_refused_notification_note( $order, $trans_code, $registered ) {

		if ( empty( $registered['ProcessPass'] ) && $order->get_meta( '_spfwc_trans_code', true ) !== $trans_code ) {
			return;
		}
		if ( $order->get_meta( '_spfwc_cvs_refused_trans_code', true ) === $trans_code ) {
			return;
		}

		$order->update_meta_data( '_spfwc_cvs_refused_trans_code', $trans_code );
		$order->save();
		$order->add_order_note( __( 'A payment notification was refused because it did not match the registered transaction. Please check the payment status on the e-SCOTT management screen.', 'sonypayment-light-for-woocommerce' ) );
	}

	/**
	 * Whether the order contains only virtual products.
	 *
	 * @param WC_Order $order Order object.
	 * @return bool
	 * @since 2.0.10
	 */
	private function is_only_virtual( $order ) {

		$order_items = $order->get_items();
		if ( empty( $order_items ) ) {
			return false;
		}

		foreach ( $order_items as $item ) {
			$product = $item->get_product();
			if ( ! $product || ! $product->is_virtual() ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Checks if required items are set.
	 *
	 * @return bool
	 */
	public function is_valid_payment_notification() {

		foreach ( array( 'MerchantId', 'TransactionId', 'RecvNum', 'NyukinDate', 'MerchantFree1', 'MerchantFree2' ) as $key ) {
			if ( ! isset( $_REQUEST[ $key ] ) || ! is_string( $_REQUEST[ $key ] ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Checks if required items are set.
	 *
	 * @param  array $response_data 3D Secure response.
	 * @return bool
	 */
	public function is_valid_3dsecure_response( $response_data = null ) {

		if ( null === $response_data ) {
			return false;
		}

		if ( ! isset( $response_data['SecureResultCode'] ) ||
			! isset( $response_data['ResponseCd'] ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Payment processing in blocks.
	 *
	 * @return void
	 */
	public function block_process_payment_transfer() {

		$key      = ( isset( $_GET['key'] ) ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : '';
		$order_id = ( isset( $_GET['order_id'] ) ) ? (int) wc_clean( wp_unslash( $_GET['order_id'] ) ) : 0;
		if ( empty( $key ) || empty( $order_id ) ) {
			wc_add_notice( __( 'Invalid parameter.', 'sonypayment-light-for-woocommerce' ), 'error' ); // todo not working.
			$checkout_page_id = get_option( 'woocommerce_checkout_page_id' );
			wp_safe_redirect( get_page_link( $checkout_page_id ) );
			die();
		}

		$order    = wc_get_order( $order_id );
		$transfer = SPFWC_Payment_Logger::get_post_log( $key );
		if ( ! $order instanceof WC_Order || empty( $transfer['transfer'] ) || empty( $transfer['order_id'] ) || absint( $transfer['order_id'] ) !== $order_id ) {
			wc_add_notice( __( 'Invalid parameter.', 'sonypayment-light-for-woocommerce' ), 'error' ); // todo not working.
			$checkout_page_id = get_option( 'woocommerce_checkout_page_id' );
			wp_safe_redirect( get_page_link( $checkout_page_id ) );
			die();
		}
		SPFWC_Payment_Logger::clear_post_log( $key );

		// Keep the order in the session so that the block checkout resumes it after 3D Secure authentication.
		if ( WC()->session && 'store-api' === $order->get_created_via() && is_user_logged_in() && get_current_user_id() === $order->get_customer_id() ) {
			WC()->session->set( 'store_api_draft_order', $order_id );
		}

		echo $transfer['transfer']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
}

new SPFWC_Payment_Response_Handler();
