import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';
import { dispatch } from '@wordpress/data';
import '@wordpress/notices';
import { SpfwcLightCreditCard } from './payment-method';
import { PAYMENT_METHOD_NAME } from './constants';
import { getBlocksConfiguration } from '../utils';
import { getToken } from './api';

// 決済エラーでチェックアウトに戻されたときのエラーメッセージを表示する.
// ブロックのチェックアウトでは wc_add_notice() の通知が描画されないため、ここで表示する.
const cardErrorMessage = getBlocksConfiguration()?.card_error_message;
if ( cardErrorMessage ) {
	dispatch( 'core/notices' ).createErrorNotice( cardErrorMessage, {
		context: 'wc/checkout',
	} );
}

async function onBlockRenderedFor3dsForm() {
	await new Promise( ( resolve ) => {
		const interval = setInterval( () => {
			const radio = document.getElementById( 'radio-control-wc-payment-method-options-sonypayment-light' );
			if ( radio ) {
				clearInterval( interval );
				radio.click();
				resolve( true );
			}
		}, 200 );
		setTimeout( () => {
			clearInterval( interval );
			resolve( false );
		}, 10000 );
	} );
	await onBlockRenderedFor3dsSubmit();
}

function onBlockRenderedFor3dsSubmit() {

	return new Promise(resolve => {
		let count = 0;

		const id = setInterval(() => {
			if (count > 60 * 10) {
				clearInterval(id);
				resolve(false);
			}
			if (document.querySelector('.wc-block-components-checkout-place-order-button')) {
				clearInterval(id);
				document.querySelector('.wc-block-components-checkout-place-order-button').click();
				resolve(true);
			}
			count++;
		}, 1000)
	})
}

// Listen for block rendering
document.addEventListener('DOMContentLoaded', function () {
	const config = getBlocksConfiguration();
	if (config && config.response_data_3d) {
		const response_data_3d = config.response_data_3d;
		if (Object.keys(response_data_3d).length !== 0) {
			// Select the block you want to target
			const paymentBlock = document.querySelector('.wp-block-woocommerce-checkout-payment-block')
			if (paymentBlock) {
				onBlockRenderedFor3dsForm();
			}

			// Optionally, observe for new blocks being added dynamically
			const observer = new MutationObserver(function (mutations) {
				mutations.forEach(function (mutation) {
					if (mutation.addedNodes.length > 0) {
						mutation.addedNodes.forEach(function (node) {
							if (node.nodeType === 1 && node.matches('.wp-block-woocommerce-checkout-payment-block')) {
								onBlockRenderedFor3dsForm();
								onBlockRenderedFor3dsSubmit();
							}
						});
					}
				});
			});

			observer.observe(document.body, {childList: true, subtree: true});
		}
	}
});

const SpfwcLightComponent = ( { RenderedComponent, ...props } ) => {

	const [ errorMessage, setErrorMessage ] = useState( '' );

	useEffect( () => {
		// Promise.resolve( stripePromise ).then( ( { error } ) => {
		// 	if ( error ) {
		// 		setErrorMessage( error.message );
		// 	}
		// } );
	}, [ setErrorMessage ] );

	useEffect( () => {
		if ( errorMessage ) {
			throw new Error( errorMessage );
		}
	}, [ errorMessage ] );

	const { eventRegistration, emitResponse } = props;
	const { onPaymentSetup } = eventRegistration;
	const tokenCodeRef = React.useRef(null);
	props.tokenCodeRef = tokenCodeRef;

	const errorMassage = {
		type: emitResponse.responseTypes.ERROR,
		message: sonypayment_params.message.error_card,
	}

	const errorMassageAgree = {
		type: emitResponse.responseTypes.ERROR,
		message: sonypayment_params.message.error_agree,
	}

	// Get the payment method value for the credit card.
	const getPayWayValue = () => {
		let selectedPayWayValue = '01';
		const allPayWaySelects = document.querySelectorAll('select[name=sonypayment-light_card_paytype]');

		// Filter out disabled select elements.
		const enabledSelectsPayWay = Array.from(allPayWaySelects).filter(select => !select.disabled);

		// Get the selected value from each enabled select element.
		enabledSelectsPayWay.forEach(select => {
			selectedPayWayValue = select.options[select.selectedIndex].value;
		});

		return selectedPayWayValue;
	}

	useEffect( () => {
		const unsubscribe = onPaymentSetup( async () => {
			const config = getBlocksConfiguration();
			let paymentMethodData = {
				is_block: true
			};
			if (config.response_data_3d) { // When returning from 3D Secure.
				const response_data_3d = config.response_data_3d;
				if (Object.keys(response_data_3d).length !== 0) {

					paymentMethodData = Object.assign(paymentMethodData, {done3d: 1})
					paymentMethodData = Object.assign(paymentMethodData, response_data_3d)

					return {
						type: emitResponse.responseTypes.SUCCESS,
						meta: {
							paymentMethodData: paymentMethodData,
						},
					};
				}
			}
			if (sonypayment_params.is_3d_secure && !document.getElementById('sonypayment_agree').checked) {
				return errorMassageAgree;
			}
			if (sonypayment_params.is_user_logged_in && sonypayment_params.cardmember && sonypayment_params.is_card_member) { // Purchase with registered card.
				const card_member = document.querySelector("input:checked[name=sonypayment-light_card_member_option]")
				if (card_member && card_member.value === 'saved') {
					paymentMethodData = Object.assign(paymentMethodData, {woocommerce_checkout_place_order: ''})
					paymentMethodData = Object.assign(paymentMethodData, {'sonypayment-light_card_member_option': card_member.value})
					paymentMethodData = Object.assign(paymentMethodData, {'sonypayment-light_card_paytype': getPayWayValue()})

					return {
						type: emitResponse.responseTypes.SUCCESS,
						meta: {
							paymentMethodData: paymentMethodData,
						},
					};
				}
			}

			// Discard the token of the previous attempt.
			tokenCodeRef.current.value = '';

			const res = await getToken(props);
			if (!res) {
				return errorMassage;
			}
			const checkTokenCode = () => {
				return new Promise(resolve => {
					let code = '';
					let count = 0;

					const id = setInterval(() => {
						if (count > 60) {
							clearInterval(id);
							resolve(false);
							return;
						}
						if (code !== tokenCodeRef.current.value) {
							code = tokenCodeRef.current.value
							clearInterval(id);
							resolve(code);
						}
						count++;
					}, 1000)
				})
			}

			const res2 = await checkTokenCode()
			if (res2) {
				const selectedPayWayValue = getPayWayValue()
				paymentMethodData = Object.assign(paymentMethodData, {sonypayment_token_code: res2})
				paymentMethodData = Object.assign(paymentMethodData, {'sonypayment-light_card_paytype': selectedPayWayValue})

				const savePaymentMethodHidden = document.querySelector("input[type=hidden][name=sonypayment-light_save_payment_method]")
				const savePaymentMethodCheck = document.querySelector("input:checked[name=sonypayment-light_save_payment_method]")
				if (savePaymentMethodCheck !== null) {
					paymentMethodData = Object.assign(paymentMethodData, {'sonypayment-light_save_payment_method': savePaymentMethodCheck.value})
				} else {
					if (savePaymentMethodHidden !== null) {
						paymentMethodData = Object.assign(paymentMethodData, {'sonypayment-light_save_payment_method': savePaymentMethodHidden.value})
					}
				}

				return {
					type: emitResponse.responseTypes.SUCCESS,
					meta: {
						paymentMethodData: paymentMethodData,
					},
				};
			} else {
				return errorMassage;
			}
		} );
		// Unsubscribes when this component is unmounted.
		return () => {
			unsubscribe();
		};
	}, [
		emitResponse.responseTypes.ERROR,
		emitResponse.responseTypes.SUCCESS,
		onPaymentSetup,
	] );

	return <RenderedComponent { ...props } />;
};

const SpfwcLightLabel = (props) => {
	const {PaymentMethodLabel} = props.components;

	const labelText =
		getBlocksConfiguration()?.title ??
		__( 'e-SCOTT Credit Card Payment', 'sonypayment-light-for-woocommerce' );

	return <PaymentMethodLabel text={labelText}/>;
};

const spfwcLightPaymentMethod = {
	name: PAYMENT_METHOD_NAME,
	label: <SpfwcLightLabel/>,
	content: <SpfwcLightComponent RenderedComponent={ SpfwcLightCreditCard } />,
	edit: <SpfwcLightComponent RenderedComponent={ SpfwcLightCreditCard } />,
	canMakePayment: () => getBlocksConfiguration() !== null,
	ariaLabel: __( 'e-SCOTT Credit Card Payment', 'sonypayment-light-for-woocommerce' ),
	supports: {
		// Use `false` as fallback values in case server provided configuration is missing.
		showSavedCards: getBlocksConfiguration()?.showSavedCards ?? false,
		showSaveOption: getBlocksConfiguration()?.showSaveOption ?? false,
		features: getBlocksConfiguration()?.supports ?? [],
	},
};

export default spfwcLightPaymentMethod;
