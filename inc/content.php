<?php
/**
 * Starter text for the pages made by Appearance > Asha Shop.
 * It is sample text, not legal advice. Drafts must be checked before they are published.
 *
 * @package AshaShop
 */
defined( 'ABSPATH' ) || exit;

function asha_shop_bundled_pages() {
	return array(
		'about' => array(
			'slug'    => 'about-us',
			'title'   => 'About Us',
			'intro'   => 'Who we are and what we sell',
			'status'  => 'draft',
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Our story</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Write here who you are, where you work and why you started this shop.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What we sell</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Describe your products in two or three simple sentences. Say what makes them good.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Talk to us</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Do you have a question before you buy? Write to us from our <a href="/contact-us/">Contact page</a>.</p>
<!-- /wp:paragraph -->',
		),
		'contact' => array(
			'slug'    => 'contact-us',
			'title'   => 'Contact Us',
			'intro'   => 'Ask about a product or an order. We are happy to help.',
			'status'  => 'publish',
			'content' => '<!-- wp:shortcode -->
[asha_shop_contact]
<!-- /wp:shortcode -->',
		),
		'faqs' => array(
			'slug'    => 'faqs',
			'title'   => 'FAQs',
			'intro'   => 'Quick answers about orders, delivery and returns',
			'status'  => 'draft',
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Orders and delivery</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How do I know my order is confirmed?</summary><!-- wp:paragraph -->
<p>We send an email after you place your order. You can also see your orders in My Account.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Where do you deliver?</summary><!-- wp:paragraph -->
<p>Write here the cities or countries you deliver to.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>My order is late. What should I do?</summary><!-- wp:paragraph -->
<p>Check your email and messages first. If there is no update, contact us with your order number.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Can I order in bulk?</summary><!-- wp:paragraph -->
<p>Yes. Send us the products and quantity from the Contact page.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Payment and returns</h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How can I pay?</summary><!-- wp:paragraph -->
<p>You can see all payment options at checkout.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>How do I return something?</summary><!-- wp:paragraph -->
<p>Contact us with your order number and the reason. Please read our <a href="/refund_returns/">refund policy</a> first.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->',
		),
		'shipping' => array(
			'slug'    => 'shipping-guide',
			'title'   => 'Shipping Guide',
			'intro'   => 'How your order reaches you',
			'status'  => 'draft',
			'content' => '<!-- wp:list {"className":"asha-short"} -->
<ul class="wp-block-list asha-short"><!-- wp:list-item -->
<li>We deliver to: [write your area]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>You see the shipping cost before you pay</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>You can check your order status online</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Where we ship</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Write here where you deliver. Please enter a full address and a phone number the courier can call.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Shipping cost and tax</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The shipping cost and any tax are shown in the cart or at checkout before you pay.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">After you order</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li>You get an order email.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>We pack your order and give it to the courier.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>You can check the status on the <a href="/track-your-order/">Track Your Order</a> page or in My Account.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">If something arrives broken</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Keep the box and the packing, take clear photos, and write to us from our <a href="/contact-us/">Contact page</a> with your order number.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Wrong address</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>If you typed a wrong address, contact us at once. We can change it only before the order is shipped.</p>
<!-- /wp:paragraph -->',
		),
		'payment' => array(
			'slug'    => 'payment-methods',
			'title'   => 'Payment Methods',
			'intro'   => 'Safe and simple ways to pay',
			'status'  => 'draft',
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">How you can pay</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>All payment options for your order are shown at checkout. Write here which ones you accept.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Taxes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>If tax applies, it is shown in the cart and at checkout before you pay.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">If a payment fails</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li>Wait a few minutes and check your email for an order message.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Look in My Account to see if the order is there.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>If money left your account but there is no order, write to us from our <a href="/contact-us/">Contact page</a> with the time and amount of the payment.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Stay safe from fraud</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Never share your card number, CVV, PIN or OTP with anyone. We will never ask you for them by phone, email or message.</p>
<!-- /wp:paragraph -->',
		),
		'refund' => array(
			'slug'    => 'refund_returns',
			'title'   => 'Refund and Returns Policy',
			'intro'   => 'What you can return, and how',
			'status'  => 'draft',
			'content' => '<!-- wp:list {"className":"asha-short"} -->
<ul class="wp-block-list asha-short"><!-- wp:list-item -->
<li>Ask within [number] days</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Items must be unused and in the original packing</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Damaged or wrong item? Contact us</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">When you can return an item</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>You can ask for a return within [number] days. The item must be unused and in its original packing. We need your order number.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Items we cannot take back</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>[Write the items you do not take back]</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Items damaged after delivery</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">How to ask for a return</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li>Write to us from our <a href="/contact-us/">Contact page</a> with your order number, the reason and photos.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Wait for our reply before you send anything back.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>We check the item and email you about your refund or replacement.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Refunds</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>If the refund is approved, the money goes back to your original payment method. Your bank may need some more days to show it.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Return shipping cost</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Write here who pays for return shipping.</p>
<!-- /wp:paragraph -->',
		),
		'privacy' => array(
			'slug'    => 'privacy-policy',
			'title'   => 'Privacy Policy',
			'intro'   => 'What we collect, why, and your choices',
			'status'  => 'draft',
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">What we collect</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Order details: name, address, phone, email and what you bought.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Account details, if you create an account.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Messages you send from our contact form.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>[Add analytics or other tools you use]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Why we use it</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>To deliver your order and help you.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>To keep the website safe.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>To keep records that the law needs.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Who we share it with</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Write here who gets the data, for example your payment partner, courier and hosting company.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cookies</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cookies keep your cart and login working. Your wishlist is saved only in your own browser.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Your choices</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>You can ask us to show, correct or delete your information. Write to us from our <a href="/contact-us/">Contact page</a>.</p>
<!-- /wp:paragraph -->',
		),
		'terms' => array(
			'slug'    => 'terms-conditions',
			'title'   => 'Terms and Conditions',
			'intro'   => 'The simple rules for using our website',
			'status'  => 'draft',
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Using this website</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>By using this website or placing an order, you agree to these terms. If you create an account, keep your password safe.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Prices and orders</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Shipping and tax are shown before you pay. We may cancel an order if an item is out of stock or a price was shown wrongly. If you have paid, we will refund you.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Photos and text</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The photos and text on this website belong to us. Please ask before you use them.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Returns</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Please read our <a href="/refund_returns/">Refund and Returns Policy</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Law</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Write here which country or state law applies.</p>
<!-- /wp:paragraph -->',
		),
		'track' => array(
			'slug'    => 'track-your-order',
			'title'   => 'Track Your Order',
			'intro'   => 'Enter your order number and the email you used at checkout',
			'status'  => 'publish',
			'content' => '<!-- wp:shortcode -->
[woocommerce_order_tracking]
<!-- /wp:shortcode -->',
		),
		'wishlist' => array(
			'slug'    => 'wishlist',
			'title'   => 'Wishlist',
			'intro'   => 'Your saved products, kept in this browser',
			'status'  => 'publish',
			'content' => '<!-- wp:shortcode -->
[asha_shop_wishlist]
<!-- /wp:shortcode -->',
		),
	);
}

/** Page text with links that point to the right page on this site. */
function asha_shop_bundled_content( $key ) {
	$p = asha_shop_bundled_pages();
	return isset( $p[ $key ] ) ? preg_replace_callback(
		'~href="/([a-z0-9_-]+)/"~',
		function ( $m ) {
			$u = asha_shop_page_url( asha_shop_page_key( $m[1] ) );
			return 'href="' . esc_url( $u ? $u : home_url( '/' . $m[1] . '/' ) ) . '"';
		},
		$p[ $key ]['content']
	) : '';
}
