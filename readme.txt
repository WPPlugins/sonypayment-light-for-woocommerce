=== e-SCOTT Smart light for WooCommerce ===
Contributors: uscnanbu, sonypaymentservices
Tags: credit card, payment, woocommerce, e-scott
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.10
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Accept online payments for WooCommerce via e-SCOTT Smart. Powered by SP.LINKS.

== Description ==

e-SCOTT Smart light for WooCommerce plugin allows you to accept Credit Cards, Convenience Stores, Pay-easy, E-money Payments via e-SCOTT Smart system Powered by SP.LINKS.
This plugin acts as an addon to add a payment method on WooCommerce checkout page.
On the checkout page, our plugin connects to e-SCOTT Smart system.

e-SCOTT Smart light for WooCommerce is currently only available for customers having their registered office in Japan.
And available currency is only JPY.

= The difference between "e-SCOTT Smart light for WooCommerce" and "e-SCOTT Smart pro for WooCommerce" =

1. e-SCOTT Smart light doesn't support a recurring payment.
2. In e-SCOTT Smart light, you can't update the status and the amounts in the WooCommerce admin page. You must update them in each system.

= About e-SCOTT Smart system =

e-SCOTT Smart system is an online payment gateway Powered by SP.LINKS that allows both individuals and businesses to accept payments over the Internet.
The highest level of security of payments processed by e-SCOTT Smart system is verified by PCI DSS.
System guarantees convenience and instant order execution. 

Service: https://www.splinks.co.jp/
Privacy Policy: https://www.splinks.co.jp/policy/

In order to use this plugin you will need a merchant services account.
SP.LINKS offers merchant accounts. 
Please go to the signup page by clicking the link below to create a new account.

Signup page: https://registration.splinks.co.jp/input_woocommerce_light.html

= Credit Card Payment =

Credit card payment uses the token payment (non-passage) type.

= Online Payment Collection Agency Service (Convenience Stores, Pay-easy, E-money Payments) =

Online Payment Collection Agency Service is only available for legal entity.
Your customers will choose the settlement type on the checkout page provided by SP.LINKS. (External link type.)
Payment status is automatically changed to "Paid" when the customer's payment has been confirmed.

= User Manual =

https://www.collne.com/dl/woo/e-SCOTT-Smart-light-for-woocommerce.pdf

== Installation ==

= Minimum Requirements =

* WordPress 5.6 or newer.
* PHP 7.4 or newer.
* WooCommerce 3.0 or newer.
* SSL certificate required (SHA2 algorithm, TLS 1.2 only).

= Automatic installation =

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't need to leave your web browser. To do an automatic install of e-SCOTT Smart light for WooCommerce, log in to your WordPress dashboard, navigate to the Plugins menu and click Add New.

In the search field type e-SCOTT Smart light for WooCommerce and click Search Plugins. Once you've found our plugin you can view details about it such as the the rating and description. Most importantly, of course, you can install it by simply clicking Install Now.

= Manual installation =

Download page
https://ja.wordpress.org/plugins/sonypayment-light-for-woocommerce/

1.Go to WordPress Plugins > Add New
2.Click Upload Plugin Zip File
3.Upload the zipped e-SCOTT Smart light for WooCommerce file and click "Upload Now"
4.Go to Installed Plugins
5.Activate the "e-SCOTT Smart light for WooCommerce"

== Frequently Asked Questions ==

= In case of convenience store payment, payment status doesn't change to "Paid" although the customer's payment has been confirmed. =

Please apply for "Payment result notification URL" to SP.LINKS.
If you have already applied for it, please confirm that there are no mistakes.

== Source Code ==

The compressed file `build/index.js` is generated from the source files in `src/`, which are included in this plugin.
To build it, run `npm ci` and `npm run build` in the plugin folder (Node.js is required).

== Changelog ==

= 2.0.10 - 2026-12-30 =
* Security - Fixed a vulnerability in payment processing. Thanks to Priyanshu Kumar Thakur for the report.
* Security - Strengthened the processing of credit card payments, and reduced the information kept on the site. Temporary data left by earlier versions is cleared after the update.
* Update - The encryption key and the initialization vector are now required when 3D Secure is enabled. If either is empty, credit card payment is not available until both are entered in the settings.
* Update - WordPress tested up to 7.2
* Update - WC tested up to 11.4
* Fix - Fixed the bug that a pending order could not be paid by credit card on the "Pay for order" page.
* Fix - Fixed the bug that the block-based checkout page could stop responding after the order button was clicked.
* Fix - Fixed the bug that a saved card could be lost when a communication error occurred while registering or updating it on the my account page.

= 2.0.9 - 2026-11-16 =
* Fix - Fixed the bug that card information could not be registered or updated on the block-based checkout page.
* Fix - Fixed the bug that installment payments could not be selected when paying with a saved card on the block-based checkout page.
* Fix - Fixed the bug that the error message was not displayed when 3D Secure authentication failed.
* Fix - Fixed the bug that the labels of the credit card input form were not correctly associated with the input fields.
* Update - Changed to set the 3D Secure authentication result only in the settlement request.
* Update - Changed to display the number of installments in the payment information metabox for lump-sum payments as well.

= 2.0.8 - 2026-05-12 =
* Fix - Fixed the bug that the card member registration/update completion message was not displayed on the my account page when using 3D Secure.

= 2.0.7 - 2026-04-30 =
* Fix - Fixed the bug that error logs were not saved when a payment error occurred with online payment collection agency transactions.
* Update - Changed the payment information metabox title to reflect the specific payment method.
* Update - Added Short Description to readme.

= 2.0.6 - 2026-03-31 =
* Fix - Fixed the bug that unable to complete payment with saved card on block-based checkout.

= 2.0.5 - 2026-03-31 =
* Fix - Fixed the bug that the order completion page was not displayed after 3D Secure authentication on the block-based checkout page.
* Fix - Fixed the bug that credit card payments would fail on subsequent attempts after an initial failed transaction, even with valid card information.

= 2.0.4 - 2026-01-14 =
* Update - WordPress tested up to 6.9
* Update - WC tested up to 10.4

= 2.0.3 - 2025-10-01 =
* Update - Changed plugin name from "Sony Payment Services light for WooCommerce" to "e-SCOTT Smart light for WooCommerce" due to company rebranding.
* Update - Changed company name from "Sony Payment Services" to "SP.LINKS".

= 2.0.2 - 2025-03-25 =
* Feedback - Fixed the bug where the form becomes unresponsive when a credit card payment fails.
* Fix - Fixed PHP errors.
* Update - WordPress tested up to 6.7
* Update - WC tested up to 9.7

= 2.0.1 - 2025-01-08 =
* Update - Updated readme.

= 2.0.0 - 2024-09-30 =
* Added support for blocking certain payment methods.
* Added support for high-performance order storage.

For earlier versions, see the release notes on the [product page](https://www.collne.com/download/e-scott-smart-light-for-woocommerce/).

== Upgrade Notice ==

= 2.0.10 =
Includes security fixes. Please update as soon as possible. If 3D Secure is enabled, make sure that the encryption key and the initialization vector are entered in the credit card settings.
