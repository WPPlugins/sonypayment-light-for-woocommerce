import { useState } from '@wordpress/element';
import { useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { InlineCard, ThreeDSecure, ThreeDSecureResponse } from './elements';
import { getBlocksConfiguration } from '../utils';
import { PAYMENT_METHOD_NAME } from './constants';
import parse from 'html-react-parser';


/**
 * Stripe Credit Card component
 *
 * @param {RegisteredPaymentMethodProps} props Incoming props
 */
const CreditCardComponent = ( {
	billing,
	eventRegistration,
	emitResponse,
	components,
	tokenCodeRef
} ) => {
	const config = getBlocksConfiguration();
	const description = config?.description || '';
	return (
		<>
			<div id="sonypayment-payment-data">
				<fieldset id="sonypayment-payment-card-form" className="wc-payment-form">
					{/* Do not set the value here, because it is cleared each time the component is rendered. */}
					<input type="hidden" name="sonypayment_token_code" id="sonypayment-token-code" data-isblock="1" ref={tokenCodeRef} />
					<input type="hidden" name="sonypayment_billing_name" id="sonypayment-billing-name" value="" />
					{ parse(description) }
					<InlineCard/>
					<ThreeDSecure/>
					<ThreeDSecureResponse/>
				</fieldset>
			</div>
		</>
	);
};

export const SpfwcLightCreditCard = (props) => {
	return (
		<CreditCardComponent {...props} />
	);
};
