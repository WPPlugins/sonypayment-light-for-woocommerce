<?php
/**
 * SPFWC_Payment_Message class.
 *
 * @package Sony Payment Services light for WooCommerce
 * @since 1.0.0
 */

if( !defined( 'ABSPATH' ) ) {
	exit;
}

class SPFWC_Payment_Message {

	/**
	 * Response code message.
	 *
	 * @param  $ResponseCd
	 * @return string
	 */
	public static function response_message( $ResponseCd ) {

		switch( $ResponseCd ) {
		case 'K01':
			$message = __( 'Online trading message scrutiny error', 'spfwc-light' );
			break;
		case 'K02':
			$message = __( '\'MerchantId\' scrutiny error', 'spfwc-light' );
			break;
		case 'K03':
			$message = __( '\'MerchantPass\' scrutiny error', 'spfwc-light' );
			break;
		case 'K04':
			$message = __( '\'TenantId\' scrutiny error', 'spfwc-light' );
			break;
		case 'K05':
			$message = __( '\'TransactionDate\' scrutiny error', 'spfwc-light' );
			break;
		case 'K06':
			$message = __( '\'OperateId\' scrutiny error', 'spfwc-light' );
			break;
		case 'K07':
			$message = __( '\'MerchantFree1\' scrutiny error', 'spfwc-light' );
			break;
		case 'K08':
			$message = __( '\'MerchantFree2\' scrutiny error', 'spfwc-light' );
			break;
		case 'K09':
			$message = __( '\'MerchantFree3\' scrutiny error', 'spfwc-light' );
			break;
		case 'K10':
			$message = __( '\'ProcessId\' scrutiny error', 'spfwc-light' );
			break;
		case 'K11':
			$message = __( '\'ProcessPass\' scrutiny error', 'spfwc-light' );
			break;
		case 'K12':
			$message = __( '\'ProcessId\' or \'ProcessPass\' inconsistency error', 'spfwc-light' );
			break;
		case 'K14':
			$message = __( 'Transition inconsistency of OperateId status', 'spfwc-light' );
			break;
		case 'K15':
			$message = __( 'Error of the numbers of members subject to return on membership reference (same card number return)', 'spfwc-light' );
			break;
		case 'K20':
			$message = __( '\'CardNo\' scrutiny error', 'spfwc-light' );
			break;
		case 'K21':
			$message = __( '\'CardExp\' scrutiny error', 'spfwc-light' );
			break;
		case 'K22':
			$message = __( '\'PayType\' scrutiny error', 'spfwc-light' );
			break;
		case 'K23':
			$message = __( '\'Amount\' scrutiny error', 'spfwc-light' );
			break;
		case 'K24':
			$message = __( '\'SecCd\' scrutiny error', 'spfwc-light' );
			break;
		case 'K28':
			$message = __( '\'TelNo\' scrutiny error', 'spfwc-light' );
			break;
		case 'K30':
			$message = __( '\'MessageVersionNo3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K31':
			$message = __( '\'TransactionId3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K32':
			$message = __( '\'EncordXId3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K33':
			$message = __( '\'TransactionStatus3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K34':
			$message = __( '\'CAVVAlgorithm3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K35':
			$message = __( '\'CAVV3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K36':
			$message = __( '\'ECI3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K37':
			$message = __( '\'PANCard3D\' scrutiny error', 'spfwc-light' );
			break;
		case 'K39':
			$message = __( '\'SalesDate\' scrutiny error', 'spfwc-light' );
			break;
		case 'K40':
			$message = __( 'Security code error', 'spfwc-light' );
			break;
		case 'K45':
			$message = __( '\'KaiinId\' scrutiny error', 'spfwc-light' );
			break;
		case 'K46':
			$message = __( '\'KaiinPass\' scrutiny error', 'spfwc-light' );
			break;
		case 'K47':
			$message = __( '\'NewKaiinPass\' scrutiny error', 'spfwc-light' );
			break;
		case 'K48':
			$message = __( '\'EnableCheckUseKbn\' scrutiny error', 'spfwc-light' );
			break;
		case 'K50':
			$message = __( '\'PayLimit\' scrutiny error', 'spfwc-light' );
			break;
		case 'K51':
			$message = __( '\'NameKanji\' scrutiny error', 'spfwc-light' );
			break;
		case 'K52':
			$message = __( '\'NameKana\' scrutiny error', 'spfwc-light' );
			break;
		case 'K53':
			$message = __( '\'ShouhinName\' scrutiny error', 'spfwc-light' );
			break;
		case 'K54':
			$message = __( '\'Free1 to 7\' scrutiny error', 'spfwc-light' );
			break;
		case 'K55':
			$message = __( '\'Comment\' scrutiny error', 'spfwc-light' );
			break;
		case 'K60':
			$message = __( '\'Return URL: ReturnURL\' scrutiny error', 'spfwc-light' );
			break;
		case 'K68':
			$message = __( 'Member registration function is unavailabe.', 'spfwc-light' );
			break;
		case 'K69':
			$message = __( 'Duplicate error of member ID', 'spfwc-light' );
			break;
		case 'K70':
			$message = __( 'Member is not in invalid state.', 'spfwc-light' );
			break;
		case 'K71':
			$message = __( 'Member ID authentication error', 'spfwc-light' );
			break;
		case 'K73':
			$message = __( 'The member is already active.', 'spfwc-light' );
			break;
		case 'K74':
			$message = __( 'Member authentication failed consecutively and was locked out.', 'spfwc-light' );
			break;
		case 'K75':
			$message = __( 'The member is not valid.', 'spfwc-light' );
			break;
		case 'K79':
			$message = __( 'Member determination error (Login invalid or Member invalid)', 'spfwc-light' );
			break;
		case 'K80':
			$message = __( 'Mismatch of Member ID setting (required the setting)', 'spfwc-light' );
			break;
		case 'K81':
			$message = __( 'Mismatch of Member ID setting (required the setting)', 'spfwc-light' );
			break;
		case 'K82':
			$message = __( 'Invalid input contents of card number', 'spfwc-light' );
			break;
		case 'K83':
			$message = __( 'Invalid input contents of card expiration', 'spfwc-light' );
			break;
		case 'K84':
			$message = __( 'Invalid input contents of member ID', 'spfwc-light' );
			break;
		case 'K85':
			$message = __( 'Invalid input contents of member password', 'spfwc-light' );
			break;
		case 'K86':
			$message = __( '\'Processing number: ProcNo\' scrutiny error', 'spfwc-light' );
			break;
		case 'K87':
			$message = __( '\'POST URL: PostUrl\' scrutiny error', 'spfwc-light' );
			break;
		case 'K88':
			$message = __( 'Original deal duplication error', 'spfwc-light' );
			break;
		case 'K89':
			$message = __( 'Duplicate error of processing number', 'spfwc-light' );
			break;
		case 'K96':
			$message = __( 'Communication failure occurred in the system (timeout)', 'spfwc-light' );
			break;
		case 'K98':
			$message = __( 'Minor failure occurred in the system inside', 'spfwc-light' );
			break;
		case 'K99':
			$message = __( 'Other exception error', 'spfwc-light' );
			break;
		case 'KA1':
			$message = __( '\'Currency code: CurrencyId\' scrutiny error', 'spfwc-light' );
			break;
		case 'KBX':
			$message = __( 'Double transaction error', 'spfwc-light' );
			break;
		case 'KBY':
			$message = __( 'Processing incomplete error', 'spfwc-light' );
			break;
		case 'KBZ':
			$message = __( 'No original transaction error', 'spfwc-light' );
			break;
		case 'KG8':
			$message = __( 'Failed operator authentication consecutively and was locked out.', 'spfwc-light' );
			break;
		case 'KGH':
			$message = __( 'Member reference message usage setting error', 'spfwc-light' );
			break;
		case 'KH0':
			$message = __( 'Unknown response', 'spfwc-light' );
			break;
		case 'KH4':
			$message = __( '\'PageLanguage\' scrutiny error', 'spfwc-light' );
			break;
		case 'KHS':
			$message = __( '\'SuccessURL\' scrutiny error', 'spfwc-light' );
			break;
		case 'KHT':
			$message = __( '\'ErrorURL\' scrutiny error', 'spfwc-light' );
			break;
		case 'KHU':
			$message = __( '\'StatusNoticeURL\' scrutiny error', 'spfwc-light' );
			break;
		case 'KHV':
			$message = __( 'Auto-cancel has been executed, please try again.', 'spfwc-light' );
			break;
		case 'KHX':
			$message = __( '\'Token\' scrutiny error', 'spfwc-light' );
			break;
		case 'KHZ':
			$message = __( 'No token available error', 'spfwc-light' );
			break;
		case 'KI0':
			$message = __( 'Credit sales canceled (details unknown)', 'spfwc-light' );
			break;
		case 'KI1':
			$message = __( '\'k_TokenNinsyoCode\' scrutiny error', 'spfwc-light' );
			break;
		case 'KI2':
			$message = __( 'Used token error', 'spfwc-light' );
			break;
		case 'KI3':
			$message = __( 'Token expiration error', 'spfwc-light' );
			break;
		case 'KI4':
			$message = __( '\'Terminal information\' scrutiny error', 'spfwc-light' );
			break;
		case 'KI5':
			$message = __( 'It is locked by continuous input of the same card number.', 'spfwc-light' );
			break;
		case 'KI6':
			$message = __( 'The terminal is locked by continuous input from the same terminal.', 'spfwc-light' );
			break;
		case 'KI8':
			$message = __( 'There are two or more transaction targets.', 'spfwc-light' );
			break;
		case 'KIE':
			$message = __( '\'signature\' scrutiny error', 'spfwc-light' );
			break;
		case 'KIF':
			$message = __( 'signature Error, object identifier isn\'t included.', 'spfwc-light' );
			break;
		case 'KIH':
			$message = __( 'signature Error, signature time exceeds the allowable time.', 'spfwc-light' );
			break;
		case 'KIJ':
			$message = __( 'Token payment, ApplePay transaction authorization error', 'spfwc-light' );
			break;
		case 'KIK':
			$message = __( 'Apple Pay membership transaction mismatch error', 'spfwc-light' );
			break;
		case 'KIL':
			$message = __( 'Normal member transaction mismatch error', 'spfwc-light' );
			break;
		case 'KIW':
			$message = __( '\'KaiinIdAutoRiyoFlg\' scrutiny error', 'spfwc-light' );
			break;
		case 'C01':
			$message = __( 'Error related to e-SCOTT setting', 'spfwc-light' );
			break;
		case 'C02':
			$message = __( 'e-SCOTT system error', 'spfwc-light' );
			break;
		case 'C03':
			$message = __( 'e-SCOTT communication error', 'spfwc-light' );
			break;
		case 'C10':
			$message = __( 'Payment indicator error', 'spfwc-light' );
			break;
		case 'C11':
			$message = __( 'Bonus overtime period error', 'spfwc-light' );
			break;
		case 'C12':
			$message = __( 'Number of installments error', 'spfwc-light' );
			break;
		case 'C13':
			$message = __( 'Expired error', 'spfwc-light' );
			break;
		case 'C14':
			$message = __( 'Canceled error', 'spfwc-light' );
			break;
		case 'C15':
			$message = __( 'Bonus amount lower limit error', 'spfwc-light' );
			break;
		case 'C16':
			$message = __( 'Card number error', 'spfwc-light' );
			break;
		case 'C17':
			$message = __( 'Card number system error', 'spfwc-light' );
			break;
		case 'C18':
			$message = __( 'Card number system error subject to authorization exclusion', 'spfwc-light' );
			break;
		case 'C70':
			$message = __( 'Our company setting information error', 'spfwc-light' );
			break;
		case 'C71':
			$message = __( 'Our company setting information error', 'spfwc-light' );
			break;
		case 'C80':
			$message = __( 'Credit card company center closed', 'spfwc-light' );
			break;
		case 'C98':
			$message = __( 'Other exception error', 'spfwc-light' );
			break;
		case 'C99':
			$message = __( 'Other exception error', 'spfwc-light' );
			break;
		case 'G12':
			$message = __( 'Card unavailable', 'spfwc-light' );
			break;
		case 'G22':
			$message = __( 'Prohibit payment permanently', 'spfwc-light' );
			break;
		case 'G30':
			$message = __( 'Transaction decision pending', 'spfwc-light' );
			break;
		case 'G42':
			$message = __( 'PIN error', 'spfwc-light' );
			break;
		case 'G44':
			$message = __( 'Security code error', 'spfwc-light' );
			break;
		case 'G45':
			$message = __( 'Security code input is none', 'spfwc-light' );
			break;
		case 'G54':
			$message = __( 'Error of the number of available use', 'spfwc-light' );
			break;
		case 'G55':
			$message = __( 'Over limit amount', 'spfwc-light' );
			break;
		case 'G56':
			$message = __( 'Invalid card', 'spfwc-light' );
			break;
		case 'G60':
			$message = __( 'Accident card', 'spfwc-light' );
			break;
		case 'G61':
			$message = __( 'Invalid card', 'spfwc-light' );
			break;
		case 'G65':
			$message = __( 'Card number error', 'spfwc-light' );
			break;
		case 'G68':
			$message = __( 'Amount error', 'spfwc-light' );
			break;
		case 'G72':
			$message = __( 'Bonus amount error', 'spfwc-light' );
			break;
		case 'G74':
			$message = __( 'Number of installments error', 'spfwc-light' );
			break;
		case 'G75':
			$message = __( 'Amount of installments error', 'spfwc-light' );
			break;
		case 'G78':
			$message = __( 'Payment indicator error', 'spfwc-light' );
			break;
		case 'G83':
			$message = __( 'Expiration date error', 'spfwc-light' );
			break;
		case 'G84':
			$message = __( 'Authorization number error', 'spfwc-light' );
			break;
		case 'G85':
			$message = __( 'CAFIS substitution error', 'spfwc-light' );
			break;
		case 'G92':
			$message = __( 'Card company arbitrary error', 'spfwc-light' );
			break;
		case 'G94':
			$message = __( 'Cycle sequence number error', 'spfwc-light' );
			break;
		case 'G95':
			$message = __( 'The business online termination', 'spfwc-light' );
			break;
		case 'G96':
			$message = __( 'Accident card data error', 'spfwc-light' );
			break;
		case 'G97':
			$message = __( 'The request rejection', 'spfwc-light' );
			break;
		case 'G98':
			$message = __( 'The company-specific task error', 'spfwc-light' );
			break;
		case 'G99':
			$message = __( 'Connection request refused acceptance of company', 'spfwc-light' );
			break;
		case 'R01':
			$message = __( 'The system is not booting or is temporarily down. Please try again later.', 'spfwc-light' );
			break;
		case 'R02':
			$message = __( 'Message format error', 'spfwc-light' );
			break;
		case 'R03':
			$message = __( 'Check for signature error.', 'spfwc-light' );
			break;
		case 'R04':
			$message = __( 'Missing message transaction key element.', 'spfwc-light' );
			break;
		case 'R05':
			$message = __( 'Transaction unsuccessful. Please use another UnionPay card.', 'spfwc-light' );
			break;
		case 'R06':
			$message = __( 'Incorrect merchant status.', 'spfwc-light' );
			break;
		case 'R07':
			$message = __( 'You are not entitled to this transaction.', 'spfwc-light' );
			break;
		case 'R08':
			$message = __( 'Transaction amount exceeds the limit.', 'spfwc-light' );
			break;
		case 'R09':
			$message = __( 'Original transaction does not exist or is in an incorrect state.', 'spfwc-light' );
			break;
		case 'R10':
			$message = __( 'Not match with original transaction information.', 'spfwc-light' );
			break;
		case 'R11':
			$message = __( 'The number of queries exceeds the limit or the frequency of operations is excessive.', 'spfwc-light' );
			break;
		case 'R12':
			$message = __( 'UnionPay risk limit', 'spfwc-light' );
			break;
		case 'R13':
			$message = __( 'Out of transaction available hours.', 'spfwc-light' );
			break;
		case 'R14':
			$message = __( 'You can deduct from your balance, but the payment available time has passed.', 'spfwc-light' );
			break;
		case 'R15':
			$message = __( 'The card number is invalid. Please check and input again.', 'spfwc-light' );
			break;
		case 'R16':
			$message = __( 'Transaction unsuccessful. The issuing company does not support this merchant. Please change to a different bank card.', 'spfwc-light' );
			break;
		case 'R17':
			$message = __( 'Incorrect card status', 'spfwc-light' );
			break;
		case 'R18':
			$message = __( 'Insufficient card balance', 'spfwc-light' );
			break;
		case 'R19':
			$message = __( 'Eroor of PIN or expiration date or CVN2, transaction failed.', 'spfwc-light' );
			break;
		case 'R20':
			$message = __( 'The entered cardholder ID information or mobile phone number is incorrect, verification failed.', 'spfwc-light' );
			break;
		case 'R21':
			$message = __( 'The number of input limit of PIN exceeded.', 'spfwc-light' );
			break;
		case 'R22':
			$message = __( 'Your bank card is currently unavailable this transaction.', 'spfwc-light' );
			break;
		case 'R23':
			$message = __( 'Trial time limit exceeded, transaction failed.', 'spfwc-light' );
			break;
		case 'R24':
			$message = __( 'The transaction has been redirected. Please wait until the cardholder entry screen appears.', 'spfwc-light' );
			break;
		case 'R25':
			$message = __( 'The dynamic password or SMS authentication code cannot be verified.', 'spfwc-light' );
			break;
		case 'R26':
			$message = __( 'You have not signed up for UnionPay payment service at a bank counter or online bank.', 'spfwc-light' );
			break;
		case 'R27':
			$message = __( 'Payment card has expired.', 'spfwc-light' );
			break;
		case 'R28':
			$message = __( 'Validation require an encryption verification.', 'spfwc-light' );
			break;
		case 'R29':
			$message = __( 'This bank card is not activated for verified payments.', 'spfwc-light' );
			break;
		case 'R30':
			$message = __( 'An issuing company\'s trading rights are restricted. Please contact the issuing company.', 'spfwc-light' );
			break;
		case 'R31':
			$message = __( 'The bank card is valid, but the issuing company does not support SMS authentication.', 'spfwc-light' );
			break;
		case 'R32':
			$message = __( 'File doesn\'t exist.', 'spfwc-light' );
			break;
		case 'R33':
			$message = __( 'General error', 'spfwc-light' );
			break;
		case 'R34':
			$message = __( 'Please contact SLN.', 'spfwc-light' );
			break;
		case 'R35':
			$message = __( 'Please contact SLN.', 'spfwc-light' );
			break;
		case 'R36':
			$message = __( 'This transaction doesn\'t exist.', 'spfwc-light' );
			break;
		case 'R37':
			$message = __( 'Transaction failed. Please contact the issuing company for details.', 'spfwc-light' );
			break;
		case 'U01':
			$message = __( 'The end user\'s 3D secure password is not set.', 'spfwc-light' );
			break;
		case 'U02':
			$message = __( 'This card company doesn\'t conpliant with 3D Secure.', 'spfwc-light' );
			break;
		case 'U03':
			$message = __( 'The brand server or issuer server failed and could not be authenticated.', 'spfwc-light' );
			break;
		case 'U04':
			$message = __( '3D secure authentication couldn\'t be executed. Depending on the standards of card companies, it may be NG without displaying the 3D secure authentication screen.', 'spfwc-light' );
			break;
		case 'U05':
			$message = __( 'The authentication system checked for tampering and 3D secure authentication failed.', 'spfwc-light' );
			break;
		case 'U06':
			$message = __( 'A timeout (over 40 minutes) occurred by end-user operation.', 'spfwc-light' );
			break;
		case 'U07':
			$message = __( 'The same message was received during message processing in the authentication system.', 'spfwc-light' );
			break;
		case 'U08':
			$message = __( 'A duplicate message was received after the session information was deleted.', 'spfwc-light' );
			break;
		case 'U09':
			$message = __( 'This brand doesn\'t conpliant with 3D Secure.', 'spfwc-light' );
			break;
		case 'U10':
			$message = __( 'The 3D secure authentication couldn\'t be executed because the branded server stopped or failed connection.', 'spfwc-light' );
			break;
		case 'U11':
			$message = __( 'Authentication system scrutiny error', 'spfwc-light' );
			break;
		case 'U12':
			$message = __( 'Merchant authentication error', 'spfwc-light' );
			break;
		case 'U13':
			$message = __( 'Authentication system item error', 'spfwc-light' );
			break;
		case 'U14':
			$message = __( 'If a planned stoppage guidance has been notified, wait for the planned stoppage to end and reprocess.', 'spfwc-light' );
			break;
		case 'U95':
			$message = __( 'Failed the process temporarily. Please retry.', 'spfwc-light' );
			break;
		case 'U96':
			$message = __( 'If a failure report has been notified, wait for the recovery report and reprocess.', 'spfwc-light' );
			break;
		case 'U99':
			$message = __( 'Unexpected error', 'spfwc-light' );
			break;
		case 'W01':
			$message = __( 'Online Payment Collection Agency Service setting error', 'spfwc-light' );
			break;
		case 'W02':
			$message = __( 'Setting value error', 'spfwc-light' );
			break;
		case 'W03':
			$message = __( 'Online Payment Collection Agency Service internal error (Web type)', 'spfwc-light' );
			break;
		case 'W04':
			$message = __( 'System setting error', 'spfwc-light' );
			break;
		case 'W05':
			$message = __( 'Item setting error', 'spfwc-light' );
			break;
		case 'W06':
			$message = __( 'Online Payment Collection Agency Service internal error (DB type)', 'spfwc-light' );
			break;
		case 'W99':
			$message = __( 'Other exception error', 'spfwc-light' );
			break;
		default:
			$message = $ResponseCd;
		}
		return $message;
	}

	/**
	 * Error code message.
	 *
	 * @param  $ResponseCd
	 * @return string
	 */
	public static function error_message( $ResponseCd ) {

		switch( $ResponseCd ) {
		case 'K01':
		case 'K02':
		case 'K03':
		case 'K04':
		case 'K05':
		case 'K06':
		case 'K07':
		case 'K08':
		case 'K09':
		case 'K10':
		case 'K11':
		case 'K12':
		case 'K14':
		case 'K15':
		case 'K22':
		case 'K23':
		case 'K39':
		case 'K50':
		case 'K53':
		case 'K54':
		case 'K55':
		case 'K60':
		case 'K68':
		case 'K69':
		case 'K70':
		case 'K71':
		case 'K73':
		case 'K74':
		case 'K75':
		case 'K79':
		case 'K80':
		case 'K81':
		case 'K84':
		case 'K85':
		case 'K86':
		case 'K87':
		case 'K88':
		case 'K89':
		case 'K96':
		case 'K98':
		case 'K99':
		case 'KA1':
		case 'KBX':
		case 'KBY':
		case 'KBZ':
		case 'KG8':
		case 'KGH':
		case 'KH0':
		case 'KH4':
		case 'KHS':
		case 'KHT':
		case 'KHU':
		case 'KHV':
		case 'KHX':
		case 'KHZ':
		case 'KI0':
		case 'KI1':
		case 'KI2':
		case 'KI3':
		case 'KI4':
		case 'KI5':
		case 'KI6':
		case 'KI8':
		case 'KIE':
		case 'KIF':
		case 'KIH':
		case 'KIJ':
		case 'KIK':
		case 'KIL':
		case 'KIW':
		case 'C01':
		case 'C02':
		case 'C03':
		case 'C10':
		case 'C11':
		case 'C12':
		case 'C14':
		case 'C18':
		case 'C70':
		case 'C71':
		case 'C80':
		case 'C98':
		case 'C99':
		case 'G74':
		case 'G78':
		case 'G85':
		case 'G92':
		case 'G94':
		case 'G95':
		case 'G98':
		case 'G99':
		case 'R01':
		case 'R02':
		case 'R03':
		case 'R04':
		case 'R05':
		case 'R06':
		case 'R07':
		case 'R08':
		case 'R09':
		case 'R10':
		case 'R11':
		case 'R12':
		case 'R13':
		case 'R14':
		case 'R15':
		case 'R16':
		case 'R17':
		case 'R18':
		case 'R19':
		case 'R20':
		case 'R21':
		case 'R22':
		case 'R23':
		case 'R24':
		case 'R25':
		case 'R26':
		case 'R27':
		case 'R28':
		case 'R29':
		case 'R30':
		case 'R31':
		case 'R32':
		case 'R33':
		case 'R34':
		case 'R35':
		case 'R36':
		case 'R37':
		case 'W01':
		case 'W02':
		case 'W03':
		case 'W04':
		case 'W05':
		case 'W06':
		case 'W99':
			$message = __( 'Sorry, please contact the administrator from the inquiry form.', 'spfwc-light' );
			break;
		case 'K20':
		case 'K82':
		case 'C16':
		case 'C17':
		case 'G65':
			$message = __( 'Credit card number is not appropriate.', 'spfwc-light' );
			break;
		case 'K21':
		case 'K83':
		case 'C13':
		case 'G83':
			$message = __( 'Card expiration date is not appropriate.', 'spfwc-light' );
			break;
		case 'K24':
		case 'G44':
		case 'G45':
			$message = __( 'Security code is not appropriate.', 'spfwc-light' );
			break;
		case 'K40':
		case 'K45':
		case 'K46':
		case 'K47':
		case 'K48':
		case 'KHX':
		case 'G42':
		case 'G84':
			$message = __( 'Credit card information is not appropriate.', 'spfwc-light' );
			break;
		case 'C15':
			$message = __( 'Please change the payment method and error due to less than the minimum amount of bonus payment.', 'spfwc-light' );
			break;
		case 'G12':
		case 'G22':
		case 'G30':
		case 'G56':
		case 'G60':
		case 'G61':
		case 'G96':
		case 'G97':
			$message = __( 'Credit card is unusable.', 'spfwc-light' );
			break;
		case 'G54':
			$message = __( 'It is over 1 day usage or over amount.', 'spfwc-light' );
			break;
		case 'G55':
			$message = __( 'It is over limit for 1 day use.', 'spfwc-light' );
			break;
		case 'G68':
		case 'G72':
			$message = __( 'Amount is not appropriate.', 'spfwc-light' );
			break;
		case 'G75':
			$message = __( 'It is lower than the lower limit of installment payment.', 'spfwc-light' );
			break;
		case 'K28':
			$message = __( 'Customer telephone number is not appropriate.', 'spfwc-light' );
			break;
		case 'K51':
			$message = __( 'Customer name is not entered properly.', 'spfwc-light' );
			break;
		case 'K52':
			$message = __( 'Customer kana name is not entered properly.', 'spfwc-light' );
			break;
		case 'K30':
		case 'K31':
		case 'K32':
		case 'K33':
		case 'K34':
		case 'K35':
		case 'K36':
		case 'K37':
		case 'U01':
		case 'U02':
		case 'U03':
		case 'U04':
		case 'U05':
		case 'U06':
		case 'U07':
		case 'U08':
		case 'U09':
		case 'U10':
		case 'U11':
		case 'U12':
		case 'U13':
		case 'U14':
		case 'U95':
		case 'U96':
		case 'U99':
			$message = __( '3D secure authentication failed.', 'spfwc-light' );
			break;
		default:
			//$message = __( 'Sorry, please contact the administrator via the inquiry form.', 'spfwc-light' );
			$message = '';
		}
		return $message;
	}
}
