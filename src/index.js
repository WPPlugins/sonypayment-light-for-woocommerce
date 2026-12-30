/**
 * Registers a new block provided a unique name and an object defining its behavior.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-registration/
 */
import {
	registerPaymentMethod,
	registerExpressPaymentMethod,
} from '@woocommerce/blocks-registry';


/**
 * Internal dependencies
 */
import spfwcLightPaymentMethod from './blocks/credit-card';
import spfwcLightCvsMethod from './blocks/cvs';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * All files containing `style` keyword are bundled together. The code used
 * gets applied both to the front of your site and to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './style.scss';
import {getBlocksConfiguration, getBlocksConfigurationCvs} from "./blocks/utils";


if (getBlocksConfiguration() !== null) {
	registerPaymentMethod(spfwcLightPaymentMethod);
}
if (getBlocksConfigurationCvs() !== null) {
	registerPaymentMethod(spfwcLightCvsMethod);
}
