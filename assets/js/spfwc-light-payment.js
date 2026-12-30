jQuery( function($) {

	const isNumberString = n => typeof n === 'string' && n !== '' && ! isNaN( n );

	var spfwc_payment = {

		init: function() {

			if ( $( 'form.woocommerce-checkout' ).length ) {
				this.form = $( 'form.woocommerce-checkout' );
			}

			// Control token retrieval via checkout_place_order event
			// (standard WooCommerce tokenized payment pattern)
			if ( this.form ) {
				this.form.on( 'checkout_place_order_sonypayment-light', spfwc_payment.placeOrder );
			} else if ( $( 'form#order_review' ).length ) {
				// Order pay page.
				this.form = $( 'form#order_review' );
				this.form.on( 'submit', function( e ) {
					// WooCommerce blocks this form on submit, so stop its handler too when the form is not sent.
					if ( spfwc_payment.isSonyPaymentChosen() && ! spfwc_payment.placeOrder() ) {
						e.preventDefault();
						e.stopImmediatePropagation();
					}
				});
			}
		},

		placeOrder: function() {
			if ( spfwc_payment.hasToken() ) {
				// Token already acquired - proceed with WooCommerce AJAX submission
				return true;
			}

			// 3D Secure agreement check
			if ( sonypayment_params.is_3d_secure && ! $( '#sonypayment_agree' ).prop( 'checked' ) ) {
				spfwc_payment.submit_error( '<div class="woocommerce-error">' + sonypayment_params.message.error_agree + '</div>' );
				return false;
			}

			if ( sonypayment_params.is_user_logged_in && sonypayment_params.cardmember && sonypayment_params.is_card_member ) {
				var card_member = spfwc_payment.getCardMemberOption();
				if ( 'saved' === card_member ) {
					// Pay with saved card - no token needed, proceed
					return true;
				} else if ( 'unsaved' === card_member || 'change' === card_member ) {
					spfwc_payment.getToken();
					return false;
				} else {
					spfwc_payment.submit_error( '<div class="woocommerce-error">' + sonypayment_params.message.error_card_member_option + '</div>' );
					return false;
				}
			}

			// No token yet - start token retrieval, halt submission
			spfwc_payment.getToken();
			return false;
		},

		hasToken: function() {
			var token = $( '#sonypayment-token-code' ).val();
			return ( typeof token === 'string' && token.length > 0 );
		},

		isSonyPaymentChosen: function() {
			return $( '#payment_method_sonypayment-light' ).prop( 'checked' );
		},

		isSonyPaymentCvsChosen: function() {
			return $( '#payment_method_sonypayment-light_cvs' ).prop( 'checked' );
		},

		getCardMemberOption: function() {
			return $( 'input[name="sonypayment-light_card_member_option"]:checked' ).val();
		},

		block: function() {
			if ( spfwc_payment.form ) {
				spfwc_payment.form.block( {
					message: null,
					overlayCSS: {
						background: '#fff',
						opacity: 0.6
					}
				});
			}
		},

		unblock: function() {
			if ( spfwc_payment.form ) {
				spfwc_payment.form.unblock();
			}
			$( 'form.woocommerce-checkout, #order_review, .processing' ).removeClass( 'processing' ).unblock();
			$( '.blockUI, .blockOverlay, .blockMsg' ).remove();
			$.unblockUI();
		},

		reset: function() {
			$( '.sonypayment-error' ).remove();
		},

		getPayType: function() {
			var paytype = '01';
			if ( ! $( '#sonypayment-light-card-paytype-default' ).prop( 'disabled' ) ) {
				paytype = $( '#sonypayment-light-card-paytype-default option:selected' ).val();
			} else if ( ! $( '#sonypayment-light-card-paytype-4535' ).prop( 'disabled' ) ) {
				paytype = $( '#sonypayment-light-card-paytype-4535 option:selected' ).val();
			} else if ( ! $( '#sonypayment-light-card-paytype-37' ).prop( 'disabled' ) ) {
				paytype = $( '#sonypayment-light-card-paytype-37 option:selected' ).val();
			} else if ( ! $( '#sonypayment-light-card-paytype-36' ).prop( 'disabled' ) ) {
				paytype = $( '#sonypayment-light-card-paytype-36 option:selected' ).val();
			}
			return paytype;
		},

		getToken: function() {
			spfwc_payment.block();

			var check = true;
			if ( ! isNumberString( $( '#sonypayment-light-card-number' ).val() ) ) {
				check = false;
			}
			if ( ! isNumberString( $( '#sonypayment-light-card-expmm' ).val() ) ) {
				check = false;
			}
			if ( ! isNumberString( $( '#sonypayment-light-card-expyy' ).val() ) ) {
				check = false;
			}
			if ( $( '#sonypayment-light-card-seccd' ).val() != undefined ) {
				if ( ! isNumberString( $( '#sonypayment-light-card-seccd' ).val() ) ) {
					check = false;
				}
			}
			if ( ! isValidInput( $( '#sonypayment-light-card-name' ).val() ) ) {
				check = false;
			}
			if ( ! check ) {
				spfwc_payment.submit_error( '<div class="woocommerce-error"><li>' + sonypayment_params.message.error_card + '</li></div>' );
				return false;
			}

			spfwc_payment.reset();

			var cardno = $( '#sonypayment-light-card-number' ).val();
			var expmm = $( '#sonypayment-light-card-expmm' ).val();
			var expyy = $( '#sonypayment-light-card-expyy' ).val();
			var seccd = ( $( '#sonypayment-light-card-seccd' ).val() != undefined ) ? $( '#sonypayment-light-card-seccd' ).val() : '';
			var paytype = ( '1' == spfwc_payment.howtopay ) ? '01' : spfwc_payment.getPayType();
			SpsvApi.spsvCreateToken( cardno, expyy, expmm, seccd, '', '', '', '', '' );
		},

		submit_error: function( error_message ) {
			$( '.woocommerce-NoticeGroup-checkout, .woocommerce-error, .woocommerce-message' ).remove();
			spfwc_payment.form.prepend( '<div class="woocommerce-NoticeGroup woocommerce-NoticeGroup-checkout">' + error_message + '</div>' );
			spfwc_payment.form.removeClass( 'processing' ).unblock();
			spfwc_payment.form.find( '.input-text, select, input:checkbox' ).trigger( 'validate' ).trigger( 'blur' );
			spfwc_payment.scroll_to_notices();
			$( document.body ).trigger( 'checkout_error' );
			spfwc_payment.unblock();
		},

		scroll_to_notices: function() {
			var scrollElement = $( '.woocommerce-NoticeGroup-updateOrderReview, .woocommerce-NoticeGroup-checkout' ),
				isSmoothScrollSupported = 'scrollBehavior' in document.documentElement.style;

			if ( ! scrollElement.length ) {
				scrollElement = $( 'form.woocommerce-checkout' );
			}

			if ( scrollElement.length ) {
				if ( isSmoothScrollSupported ) {
					scrollElement[0].scrollIntoView({
						behavior: 'smooth'
					});
				} else {
					$( 'html, body' ).animate( {
						scrollTop: ( scrollElement.offset().top - 100 )
					}, 1000 );
				}
			}
		}
	};

	spfwc_payment.init();

	// Clear token on payment failure so it will be re-acquired on the next attempt
	$( document.body ).on( 'checkout_error', function() {
		$( '#sonypayment-token-code' ).val( '' );
	});

	$( document ).ajaxComplete( function( event, xhr, settings ) {
		if ( settings.url.indexOf( 'wc-ajax' ) > -1 ) {
			setTimeout( function() {
				spfwc_payment.unblock();
			}, 100 );
		}
	});
});

let spfwc_light_payment_block_page = false;
function setToken( token, card ) {
	document.getElementById( "sonypayment-token-code" ).value = token;
	document.getElementById( "sonypayment-billing-name" ).value = document.getElementById( "sonypayment-light-card-name" ).value;
	if ( spfwc_light_payment_block_page ) {
		return;
	}

	// Re-submit the form with the token set.
	// Since hasToken() now returns true, the checkout_place_order handler
	// will return true, allowing WooCommerce's normal AJAX checkout to proceed.
	jQuery( 'form.woocommerce-checkout, form#order_review' ).submit();
}

function isValidInput( input ) {
	for ( let i = 0; i < input.length; i++ ) {
		let char = input.charAt(i);
		if ( !( char >= 'A' && char <= 'Z' ) && !( char >= 'a' && char <= 'z' ) && char !== ' ' ) {
			return false;
		}
	}
	return true;
}
