import {getBlocksConfiguration, getBlocksConfigurationCvs} from '../utils';
import parse from 'html-react-parser';


/**
 * Stripe Credit Card component
 *
 * @param {RegisteredPaymentMethodProps} props Incoming props
 */
const SpfwcLightCvsComponent = ( {
	billing,
	eventRegistration,
	emitResponse,
	components,
} ) => {

	const config = getBlocksConfigurationCvs();
	const description = config?.description || '';
	const fee_text = config?.fee_text || '';
	return (
		<>
			<div id="sonypayment-cvs-payment-data" name="charge_form">
				{ parse(description) }
				{ parse(fee_text) }
			</div>
		</>
	);
};

export const SpfwcLightCvs = (props) => {
	return (
		<SpfwcLightCvsComponent {...props} />
	);
};
