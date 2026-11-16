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
		if ( $this->is_block_checkout() ) {
			return;
		}

		$notice = self::get_checkout_notice();
		if ( '' !== $notice ) {
			wc_add_notice( $notice, 'error' );
		}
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
				$settings = get_option( 'woocommerce_sonypayment-light_cvs_settings', array() );
				if ( $settings['merchant_id'] === wp_unslash( $_REQUEST['MerchantId'] ) ) {
					$response_data = wp_unslash( $_REQUEST );

					$order_id = absint( $response_data['MerchantFree2'] );
					$order    = wc_get_order( $order_id );

					if ( isset( $response_data['CvsCd'] ) ) {
						$cvs_name = spfwc_get_cvs_name( $response_data['CvsCd'] );
						$message  = sprintf( __( 'Payment completed in %s.', 'sonypayment-light-for-woocommerce' ), $cvs_name );
					} else {
						$message = __( 'Payment is completed.', 'sonypayment-light-for-woocommerce' );
					}

					if ( 'completed' === $settings['order_status'] ) {
						$only_virtual = false;
						$order_items  = $order->get_items();
						if ( 0 < count( $order_items ) ) {
							$only_virtual = true;
							foreach ( $order->get_items() as $item ) {
								$product = $item->get_product();
								if ( ! $product->is_virtual() ) {
									$only_virtual = false;
									break;
								}
							}
						}
						$order_status = ( $only_virtual ) ? 'completed' : 'processing';
						$order->update_status( $order_status, $message );
					} else {
						$order->update_status( 'processing', $message );
					}
					// wp_update_post(
					// 	array(
					// 		'ID'          => $order_id,
					// 		'post_status' => 'wc-processing',
					// 	)
					// );
					// $order->add_order_note( $message );

					$trans_code                 = $response_data['MerchantFree1'];
					$response_data['OperateId'] = 'paid';
					SPFWC_Payment_Logger::add_log( $response_data, $order_id, $trans_code );
				}

				header( 'HTTP/1.1 200 OK' );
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

						// Redirect to error page when authentication fails on (1) (8) (9).
						if ( 1 === (int) $response_data['SecureResultCode'] || 8 === (int) $response_data['SecureResultCode'] || 9 === (int) $response_data['SecureResultCode'] ) {
							$responsecd = explode( '|', $response_data['ResponseCd'] );
							foreach ( (array) $responsecd as $cd ) {
								$response_data[ $cd ] = SPFWC_Payment_Message::response_message( $cd );
							}
							SPFWC_Logger::add_log( '[3Secure] Error: ' . print_r( $response_data, true ) );
							$localized_message = __( '3D Secure authentication failed.', 'sonypayment-light-for-woocommerce' );
							$trans_code        = ( isset( $response_data['MerchantFree1'] ) ) ? $response_data['MerchantFree1'] : '';
							$this->redirect_with_notice( $localized_message, $trans_code, wc_get_checkout_url() );
						}

						$post3d = SPFWC_Payment_Logger::get_post_log( $response_data['MerchantFree1'] );
						if ( $post3d ) :
							SPFWC_Payment_Logger::clear_post_log( $response_data['MerchantFree1'] );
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
								$meta_value = array_merge( $meta_value, $response_data );
								$key        = uniqid( mt_rand() );

								$order = wc_get_order( $post3d['order_id'] );
								$order->update_meta_data( 'wc_sonypayment-light_block_process_payment_retransfer_' . $key, $meta_value );
								$order->save();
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
									$order_customer_id = $ajax_order->get_customer_id();
									if ( $order_customer_id && ! is_user_logged_in() ) {
										wp_set_current_user( $order_customer_id );
									}

									$_POST           = $post3d;
									$_POST['done3d'] = '1';
									foreach ( $response_data as $rkey => $rval ) {
										$_POST[ $rkey ] = $rval;
									}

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
											$this->redirect_with_notice( $localized_message, $response_data['MerchantFree1'], wc_get_checkout_url() );
										}
									}
								}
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
							foreach ( (array) $post3d as $key => $value ) {
								if ( is_array( $value ) ) {
									foreach ( (array) $value as $k => $v ) {
										echo '<input type="hidden" name="' . $key . '[' . $k . ']" value="' . $v . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
								} else {
									echo '<input type="hidden" name="' . $key . '" value="' . $value . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
							}

							// Send 3D Secure Authentication results.
							if ( isset( $response_data['EncodeXId3D'] ) ) {
								echo '<input type="hidden" name="EncodeXId3D" value="' . $response_data['EncodeXId3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['MessageVersionNo3D'] ) ) {
								echo '<input type="hidden" name="MessageVersionNo3D" value="' . $response_data['MessageVersionNo3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['TransactionStatus3D'] ) ) {
								echo '<input type="hidden" name="TransactionStatus3D" value="' . $response_data['TransactionStatus3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['CAVVAlgorithm3D'] ) ) {
								echo '<input type="hidden" name="CAVVAlgorithm3D" value="' . $response_data['CAVVAlgorithm3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['ECI3D'] ) ) {
								echo '<input type="hidden" name="ECI3D" value="' . $response_data['ECI3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['CAVV3D'] ) ) {
								echo '<input type="hidden" name="CAVV3D" value="' . $response_data['CAVV3D'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['SecureResultCode'] ) ) {
								echo '<input type="hidden" name="SecureResultCode" value="' . $response_data['SecureResultCode'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['DSTransactionId'] ) ) {
								echo '<input type="hidden" name="DSTransactionId" value="' . $response_data['DSTransactionId'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							if ( isset( $response_data['ThreeDSServerTransactionId'] ) ) {
								echo '<input type="hidden" name="ThreeDSServerTransactionId" value="' . $response_data['ThreeDSServerTransactionId'] . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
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
							$trans_code        = ( isset( $response_data['MerchantFree1'] ) ) ? $response_data['MerchantFree1'] : '';
							$this->redirect_with_notice( $localized_message, $trans_code, wc_get_checkout_url() );
						endif;
						exit;

					// From myaccount page.
					} elseif ( '4MemAdd' === $response_data['OperateId'] || '4MemChg' === $response_data['OperateId'] ) {

						$redirect_url = wc_get_endpoint_url( 'edit-cardmember', '', wc_get_page_permalink( 'myaccount' ) );

						// Redirect to error page when authentication fails on (1) (8) (9).
						if ( 1 === (int) $response_data['SecureResultCode'] || 8 === (int) $response_data['SecureResultCode'] || 9 === (int) $response_data['SecureResultCode'] ) {
							if ( '4MemAdd' === $response_data['OperateId'] && isset( $response_data['MerchantFree3'] ) ) {
								delete_user_meta( $response_data['MerchantFree3'], '_spfwc_member_id' );
								delete_user_meta( $response_data['MerchantFree3'], '_spfwc_member_pass' );
							}
							$responsecd = explode( '|', $response_data['ResponseCd'] );
							foreach ( (array) $responsecd as $cd ) {
								$response_data[ $cd ] = SPFWC_Payment_Message::response_message( $cd );
							}
							SPFWC_Logger::add_log( '[' . $response_data['OperateId'] . '] Error: ' . print_r( $response_data, true ) );
							$localized_message = __( '3D Secure authentication failed.', 'sonypayment-light-for-woocommerce' );
							SPFWC_Payment_Logger::add_notice_log( $localized_message, $response_data['MerchantFree1'] );
							wp_safe_redirect( add_query_arg( 'transaction_code', $response_data['MerchantFree1'], $redirect_url ) );
							exit;
						}

						$post3d = SPFWC_Payment_Logger::get_post_log( $response_data['MerchantFree1'] );
						if ( $post3d ) :
							SPFWC_Payment_Logger::clear_post_log( $response_data['MerchantFree1'] );
							?>
							<!DOCTYPE html>
							<html lang="ja">
							<head>
							<title></title>
							</head>
							<body onload="javascript:document.forms['redirectForm'].submit();">
							<form action="<?php echo esc_url( $redirect_url ); ?>" method="post" id="redirectForm">
							<?php
							// Revert POST values.
							foreach ( (array) $post3d as $key => $value ) {
								if ( is_array( $value ) ) {
									foreach ( (array) $value as $k => $v ) {
										echo '<input type="hidden" name="' . $key . '[' . $k . ']" value="' . $v . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
								} else {
									echo '<input type="hidden" name="' . $key . '" value="' . $value . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
							}

							// Send 3D Secure Authentication results.
							if ( isset( $response_data['SecureResultCode'] ) ) {
								echo '<input type="hidden" name="SecureResultCode" value="' . esc_attr( $response_data['SecureResultCode'] ) . '" />' . "\n";
							}
							if ( isset( $response_data['ResponseCd'] ) ) {
								echo '<input type="hidden" name="ResponseCd" value="' . esc_attr( $response_data['ResponseCd'] ) . '" />' . "\n";
							}
							// 3D Secure Authentication complete.
							?>
							<input type="hidden" name="done3d_myaccount" value="1" />
							<div class="wait_message" style="text-align: center; margin-top: 100px;"><?php esc_html_e( 'Please wait a moment.', 'sonypayment-light-for-woocommerce' ); ?></div>
							</form>
							</body>
							</html>
							<?php
						else :
							SPFWC_Logger::add_log( '[' . $response_data['OperateId'] . '] Error: ' . print_r( $response_data, true ) );
							$localized_message = __( 'Failed to return from 3D Secure authentication.', 'sonypayment-light-for-woocommerce' );
							SPFWC_Payment_Logger::add_notice_log( $localized_message, $response_data['MerchantFree1'] );
							wp_safe_redirect( add_query_arg( 'transaction_code', $response_data['MerchantFree1'], $redirect_url ) );
						endif;
						exit;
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
	 * Checks if required items are set.
	 *
	 * @return bool
	 */
	public function is_valid_payment_notification() {

		if ( ! isset( $_REQUEST['MerchantId'] ) ||
			! isset( $_REQUEST['TransactionId'] ) ||
			! isset( $_REQUEST['RecvNum'] ) ||
			! isset( $_REQUEST['NyukinDate'] ) ||
			! isset( $_REQUEST['MerchantFree1'] ) ||
			! isset( $_REQUEST['MerchantFree2'] ) ) {
			return false;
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

		$order         = wc_get_order( $order_id );
		$redirect_form = $order->get_meta( 'wc_sonypayment-light_block_process_payment_transfer_' . $key, true );
		if ( empty( $redirect_form ) ) {
			wc_add_notice( __( 'Invalid parameter.', 'sonypayment-light-for-woocommerce' ), 'error' ); // todo not working.
			$checkout_page_id = get_option( 'woocommerce_checkout_page_id' );
			wp_safe_redirect( get_page_link( $checkout_page_id ) );
			die();
		}
		$order->delete_meta_data( 'wc_sonypayment-light_block_process_payment_transfer_' . $key );
		$order->save();
		echo $redirect_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
}

new SPFWC_Payment_Response_Handler();
