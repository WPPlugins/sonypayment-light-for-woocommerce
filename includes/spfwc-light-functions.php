<?php
/**
 * Functions
 *
 * @package Sony Payment Services light for WooCommerce
 * @since 1.0.0
 */

/**
 * Transaction code.
 * 
 * @param int $digit
 * @return string
 */
function spfwc_get_transaction_code( $digit = 12 ) {
	$num = str_repeat( '9', $digit );
	$transaction_code = apply_filters( 'spfwc_transaction_code', sprintf( '%0'.$digit.'d', mt_rand( 1, (int)$num ) ), $num );
	return $transaction_code;
}

/**
 * Inittial transaction code.
 * 
 * @param int $digit
 * @return string
 */
function spfwc_init_transaction_code( $digit = 12 ) {
	$transaction_code = apply_filters( 'spfwc_init_transaction_code', str_repeat( '9', $digit ) );
	return $transaction_code;
}

/**
 * Transaction date.
 *
 * @return 'yyyymmdd'
 */
function spfwc_get_transaction_date() {
	$transaction_date = date_i18n( 'Ymd', current_time( 'timestamp' ) );
	return $transaction_date;
}

/**
 * Date format.
 *
 */
function spfwc_get_formatted_date( $date, $localize = true ) {
	if( strlen( $date ) == 14 ) {
		$formatted_date = substr( $date, 0, 4 ).'-'.substr( $date, 4, 2 ).'-'.substr( $date, 6, 2 ).' '.substr( $date, 8, 2 ).':'.substr( $date, 10, 2 ).':'.substr( $date, 12, 2 );
		if( $localize ) {
			$formatted_date = date_i18n( __( 'M j, Y @ G:i:s', 'spfwc-light' ), strtotime( $formatted_date ) );
		}
	} elseif( strlen( $date ) == 12 ) {
		$formatted_date = substr( $date, 0, 4 ).'-'.substr( $date, 4, 2 ).'-'.substr( $date, 6, 2 ).' '.substr( $date, 8, 2 ).':'.substr( $date, 10, 2 );
		if( $localize ) {
			$formatted_date = date_i18n( __( 'M j, Y @ G:i', 'spfwc-light' ), strtotime( $formatted_date ) );
		}
	} elseif( strlen( $date ) == 8 ) {
		$formatted_date = substr( $date, 0, 4 ).'-'.substr( $date, 4, 2 ).'-'.substr( $date, 6, 2 );
		if( $localize ) {
			$formatted_date = date_i18n( __( 'M j, Y', 'spfwc-light' ), strtotime( $formatted_date ) );
		}
	} else {
		$formatted_date = $date;
	}
	return $formatted_date;
}

/**
 * Get order property with compatibility for WC lt 3.0.
 *
 * @param WC_Order $order Order object.
 * @param string   $key   Order property.
 * @return mixed Value of order property.
 */
function spfwc_get_order_prop( $order, $key ) {
	$getter = array( $order, 'get_'.$key );
	return is_callable( $getter ) ? call_user_func( $getter ) : $order->{ $key };
}

if( !function_exists( 'is_edit_cardmember_page' ) ) {

	/**
	 * Checks if is an edit card member page.
	 * 
	 * @return bool
	 */
	function is_edit_cardmember_page() {
		global $wp;

		return ( is_page( wc_get_page_id( 'myaccount' ) ) && isset( $wp->query_vars['edit-cardmember'] ) );
	}
}

/**
 * Operation name.
 *
 * @param $OperateId
 * @return string
 */
function spfwc_get_operation_name( $OperateId ) {
	$operation_name = '';
	switch( $OperateId ) {
	case '1Check':
		$operation_name = __( 'Card check', 'spfwc-light' );
		break;
	case '1Auth':
		$operation_name = __( 'Credit', 'spfwc-light' );
		break;
	case '1Capture':
		$operation_name = __( 'Sales recorded', 'spfwc-light' );
		break;
	case '1Gathering':
		$operation_name = __( 'Credit sales recorded', 'spfwc-light' );
		break;
	case '1Change':
		$operation_name = __( 'Amount change', 'spfwc-light' );
		break;
	case '1Delete':
		$operation_name = __( 'Cancel', 'spfwc-light' );
		break;
	case '1Search':
		$operation_name = __( 'Transaction reference', 'spfwc-light' );
		break;
	case '1ReAuth':
		$operation_name = __( 'Re-authorization', 'spfwc-light' );
		break;
	case '2Add':
		$operation_name = __( 'Register', 'spfwc-light' );
		break;
	case '2Chg':
		$operation_name = __( 'Change', 'spfwc-light' );
		break;
	case '2Del':
		$operation_name = __( 'Delete', 'spfwc-light' );
		break;
	case '4MemRef':
	case '4MemRefM':
	case '4MemRefMulti':
	case '4MemRefToken':
		$operation_name = __( 'Member reference', 'spfwc-light' );
		break;
	case '4MemUnInval':
		$operation_name = __( 'Cancellation of member', 'spfwc-light' );
		break;
	case '4MemDel':
		$operation_name = __( 'Delete member', 'spfwc-light' );
		break;
	case '5Auth':
		$operation_name = __( 'Foreign currency credit', 'spfwc-light' );
		break;
	case '5Gathering':
		$operation_name = __( 'Foreign currency credit sales settled', 'spfwc-light' );
		break;
	case '5Capture':
		$operation_name = __( 'Foreign currency sales settled', 'spfwc-light' );
		break;
	case '5Delete':
		$operation_name = __( 'Foreign currency cancellation', 'spfwc-light' );
		break;
	case '5OpeUnInval':
		$operation_name = __( 'Resume of foreign currency transactions', 'spfwc-light' );
		break;
	case 'paid':
		$operation_name = __( 'Payment', 'spfwc-light' );
		break;
	case 'expired':
		$operation_name = __( 'Expired', 'spfwc-light' );
		break;
	}
	return $operation_name;
}

/**
 * Storage agency name.
 *
 * @param  $CvsCd
 * @return string
 */
function spfwc_get_cvs_name( $CvsCd ) {
	switch( trim( $CvsCd ) ) {
	case 'LSN':
		$cvs_name = __( 'Lawson', 'spfwc-light' );
		break;
	case 'FAM':
		$cvs_name = __( 'Family Mart', 'spfwc-light' );
		break;
	case 'SAK':
		$cvs_name = __( 'Thanks', 'spfwc-light' );
		break;
	case 'CCK':
		$cvs_name = __( 'Circle K', 'spfwc-light' );
		break;
	case 'ATM':
		$cvs_name = __( 'Pay-easy (ATM)', 'spfwc-light' );
		break;
	case 'ONL':
		$cvs_name = __( 'Pay-easy (online)', 'spfwc-light' );
		break;
	case 'LNK':
		$cvs_name = __( 'Pay-easy (information link)', 'spfwc-light' );
		break;
	case 'SEV':
		$cvs_name = __( 'Seven-Eleven', 'spfwc-light' );
		break;
	case 'MNS':
		$cvs_name = __( 'Ministop', 'spfwc-light' );
		break;
	case 'DAY':
		$cvs_name = __( 'Daily Yamazaki', 'spfwc-light' );
		break;
	case 'EBK':
		$cvs_name = __( 'Rakuten Bank', 'spfwc-light' );
		break;
	case 'JNB':
		$cvs_name = __( 'Japan Net Bank', 'spfwc-light' );
		break;
	case 'EDY':
		$cvs_name = __( 'Edy', 'spfwc-light' );
		break;
	case 'SUI':
		$cvs_name = __( 'Suica', 'spfwc-light' );
		break;
	case 'FFF':
		$cvs_name = __( 'Three F', 'spfwc-light' );
		break;
	case 'JIB':
		$cvs_name = __( 'Jibun Bank', 'spfwc-light' );
		break;
	case 'SNB':
		$cvs_name = __( 'Shumishin SBI Net Bank', 'spfwc-light' );
		break;
	case 'SCM':
		$cvs_name = __( 'Seico Mart', 'spfwc-light' );
		break;
	case 'JPM':
		$cvs_name = __( 'JCB Premo', 'spfwc-light' );
		break;
	default:
		$cvs_name = $CvsCd;
	}
	return $cvs_name;
}

/**
 * The number of installments.
 *
 * @param  $PayType
 * @return string
 */
function spfwc_get_paytype( $PayType ) {
	switch( $PayType ) {
	case '01':
		$paytype_name = __( 'Lump-sum payment', 'spfwc-light' );
		break;
	case '02':
	case '03':
	case '05':
	case '06':
	case '10':
	case '12':
	case '15':
	case '18':
	case '20':
	case '24':
		$times = (int)$PayType;
		$paytype_name = $times.__( '-installments', 'spfwc-light' );
		break;
	case '80':
		$paytype_name = __( 'Pay for it out of a bonus', 'spfwc-light' );
		break;
	case '88':
		$paytype_name = __( 'Revolving payment', 'spfwc-light' );
		break;
	}
	return $paytype_name;
}

/**
 * Card members have active orders.
 *
 * @param  $customer_id
 * @return bool
 */
function spfwc_get_customer_active_card_orders( $customer_id ) {

	$active = false;
	$active_order_statuses = apply_filters( 'spfwc_active_order_statuses', 
		array(
			'wc-pending',
			'wc-processing',
			'wc-on-hold',
			'wc-refunded',
		)
	);

	$customer = get_user_by( 'id', absint( $customer_id ) );
	$customer_orders = wc_get_orders(
		array(
			'limit'    => -1,
			'customer' => array( array( 0, $customer->user_email ) ),
			'return'   => 'ids',
		)
	);

	if( !empty( $customer_orders ) ) {
		foreach( $customer_orders as $order_id ) {
			$order = wc_get_order( $order_id );
			if( !$order ) {
				continue;
			}
			$payment_method = $order->get_payment_method();
			$order_status = get_post_status( $order_id );
			if( 'sonypayment-light' === $payment_method && in_array( $order_status, $active_order_statuses, true ) ) {
				$active = true;
				break;
			}
		}
	}

	return $active;
}
