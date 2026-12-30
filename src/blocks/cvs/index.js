import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';
import { SpfwcLightCvs } from './payment-method';
import { PAYMENT_METHOD_NAME } from './constants';
import { getBlocksConfigurationCvs } from '../utils';


const SpfwcLightCvsComponent = ( { RenderedComponent, ...props } ) => {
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

	useEffect( () => {
		const unsubscribe = onPaymentSetup( async () => {
			const res = true;

			if(res){
				return {
					type: emitResponse.responseTypes.SUCCESS,
					meta: {
						paymentMethodData: {
							is_block: true,
						},
					},
				};
			} else {
				return {
					type: emitResponse.responseTypes.ERROR,
					message: 'There was an error',
				};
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

const SpfwcLightCvsLabel = (props) => {
	const {PaymentMethodLabel} = props.components;

	const labelText =
		getBlocksConfigurationCvs()?.title ??
		__('e-SCOTT Online Payment Collection Agency Service', 'sonypayment-light-for-woocommerce');

	return <PaymentMethodLabel text={labelText}/>;
};

const spfwcLightCvsMethod = {
	name: PAYMENT_METHOD_NAME,
	label: <SpfwcLightCvsLabel/>,
	content: <SpfwcLightCvsComponent RenderedComponent={ SpfwcLightCvs } />,
	edit: <SpfwcLightCvsComponent RenderedComponent={ SpfwcLightCvs } />,
	canMakePayment: () =>  getBlocksConfigurationCvs() !== null,
	ariaLabel: __('e-SCOTT Online Payment Collection Agency Service', 'sonypayment-light-for-woocommerce'),
	supports: {
		// Use `false` as fallback values in case server provided configuration is missing.
		features: getBlocksConfigurationCvs()?.supports ?? [],
	},
};
export default spfwcLightCvsMethod;
