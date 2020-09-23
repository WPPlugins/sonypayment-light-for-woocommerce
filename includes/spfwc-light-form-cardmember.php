<?php
/**
 * Edit cardmember form.
 *
 * @package Sony Payment Services light for WooCommerce
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'spfwc_before_edit_cardmember_form' );
?>
<form name="sonypayment_cardmember" class="spfwc-edit-cardmember-form" action="" method="post">

	<?php do_action( 'spfwc_edit_cardmember_form_start' ); ?>

	<fieldset id="sonypayment-card-form" class="wc-payment-form" style="background:transparent;">
		<?php if ( ! empty( $cardlast4 ) ) : ?>
		<p class="form-row form-row-wide">
			<label for="sonypayment-card-member-cardlast4" style="display:inline;"><?php echo esc_html__( 'Last 4 digits of the saved card number: ', 'sonypayment-light-for-woocommerce' ); ?></label>
			<span id="sonypayment-card-member-cardlast4"><?php echo esc_html( $cardlast4 ); ?></span>
		</p>
		<?php endif; ?>
		<p class="form-row form-row-wide">
			<label for="sonypayment-card-number"><?php echo esc_html__( 'Card number', 'sonypayment-light-for-woocommerce' ); ?> <span class="required">*</span></label>
			<input id="sonypayment-card-number" name="sonypayment_card_number" class="input-text" inputmode="numeric" autocomplete="off" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" />
		</p>
		<p class="form-row form-row-wide">
			<label><?php echo esc_html__( 'Expiry (MM/YY)', 'sonypayment-light-for-woocommerce' ); ?> <span class="required">*</span></label>
			<input id="sonypayment-card-expmm" name="sonypayment_card_expmm" class="input-text" inputmode="numeric" autocomplete="off" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" maxlength="2" style="width:60px" placeholder="<?php echo esc_html__( 'MM', 'sonypayment-light-for-woocommerce' ); ?>" />&nbsp;/&nbsp;
			<input id="sonypayment-card-expyy" name="sonypayment_card_expyy" class="input-text" inputmode="numeric" autocomplete="off" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" maxlength="2" style="width:60px" placeholder="<?php echo esc_html__( 'YY', 'sonypayment-light-for-woocommerce' ); ?>" />
		</p>
		<?php if ( ! empty( $settings['seccd'] ) && 'yes' === $settings['seccd'] ) : ?>
		<p class="form-row form-row-wide">
			<label for="sonypayment-card-seccd"><?php echo esc_html__( 'Card code', 'sonypayment-light-for-woocommerce' ); ?> <span class="required">*</span></label>
			<input id="sonypayment-card-seccd" name="sonypayment_card_seccd" class="input-text" inputmode="numeric" autocomplete="off" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" maxlength="4" style="width:80px" />
		</p>
		<?php endif; ?>
		<div class="clear"></div>
	</fieldset>

	<?php do_action( 'spfwc_edit_cardmember_form' ); ?>
	<p>
		<?php wp_nonce_field( 'spfwc_edit_cardmember' ); ?>
		<button type="submit" class="woocommerce-Button button" id="save-cardmember" value="save"><?php echo esc_html__( 'Save changes', 'sonypayment-light-for-woocommerce' ); ?></button>
		<?php if ( ! empty( $cardlast4 ) && $deletable ) : ?>
		<button type="submit" class="woocommerce-Button button" id="delete-cardmember" value="delete"><?php echo esc_html__( 'Delete the saved card member', 'sonypayment-light-for-woocommerce' ); ?></button>
		<?php endif; ?>
		<input type="hidden" id="edit-cardmember-action" name="action" value="" />
		<input type="hidden" id="sonypayment-token-code" name="sonypayment_token_code" value="" />
	</p>

	<?php do_action( 'spfwc_edit_cardmember_form_end' ); ?>
</form>
<?php do_action( 'spfwc_after_edit_cardmember_form' ); ?>
