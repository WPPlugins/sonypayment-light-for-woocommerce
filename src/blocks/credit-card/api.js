import {getBlocksConfiguration} from "../utils";

export const getToken = (...props) => {
	const { tokenCode, setTokenCode } = props;
	const isNumberString = n => typeof n === 'string' && n !== '' && ! isNaN( n );

	return new Promise((resolve) => {
		const config = getBlocksConfiguration();

		const card_number_elem = document.getElementById('sonypayment-light-card-number');
		const card_expmm_elem = document.getElementById('sonypayment-light-card-expmm');
		const card_expyy_elem = document.getElementById('sonypayment-light-card-expyy');
		const card_seccd_elem = document.getElementById('sonypayment-light-card-seccd');
		const card_name_elem = document.getElementById('sonypayment-light-card-name');

		let check = true;

		if ( ! isNumberString( card_number_elem.value ) ) {
			check = false;
		}
		if ( ! isNumberString( card_expmm_elem.value ) ) {
			check = false;
		}
		if ( ! isNumberString( card_expyy_elem.value ) ) {
			check = false;
		}
		if ( card_seccd_elem !== null ) {
			if ( ! isNumberString( card_seccd_elem.value ) ) {
				check = false;
			}
		}
		if ( ! isValidInput( card_name_elem.value ) ) {
			check = false;
		}
		if ( ! check ) {
			resolve(false);
			return;
		}

		const cardno = card_number_elem.value;
		const expmm = card_expmm_elem.value;
		const expyy = card_expyy_elem.value;
		const seccd = ( card_seccd_elem !== null ) ? card_seccd_elem.value : '';
		SpsvApi.spsvCreateToken( cardno, expyy, expmm, seccd, '', '', '', '', '' );
		spfwc_light_payment_block_page = true;
		resolve(true);

	});
}
