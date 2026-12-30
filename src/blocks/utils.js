import { getSetting } from '@woocommerce/settings';

export const getBlocksConfiguration = () => {
	const spfwcLightServerData = getSetting( 'sonypayment-light_data', null );

	// if ( ! spfwcLightServerData ) {
	// 	throw new Error( 'Sony Payment Services initialization data is not available' );
	// }

	return spfwcLightServerData;
};

export const getBlocksConfigurationCvs = () => {
	const spfwcLightServerCvsData = getSetting( 'sonypayment-light_cvs_data', null );

	// if ( ! spfwcLightServerCvsData ) {
	// 	throw new Error( 'Sony Payment Services initialization data is not available' );
	// }

	return spfwcLightServerCvsData;
};
