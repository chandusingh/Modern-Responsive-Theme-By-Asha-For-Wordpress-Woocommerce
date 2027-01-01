<?php
defined( 'ABSPATH' ) || exit;

/** [asha_shop_contact]: contact cards, form and map. Cards without details are hidden. */
add_shortcode( 'asha_shop_contact', function () {
	$phone    = asha_shop_opt( 'phone' );
	$whatsapp = preg_replace( '/\D/', '', asha_shop_opt( 'whatsapp' ) );
	$email    = asha_shop_opt( 'email' );
	$address  = asha_shop_opt( 'address' );
	$map      = rawurlencode( $address );
	$card     = function ( $icon, $title, $text, $url, $link, $new = false ) {
		printf( '<a class="reach" href="%s"%s><span class="disc">%s</span><b>%s</b><span>%s</span><em>%s</em></a>', esc_url( $url, array( 'https', 'http', 'tel', 'mailto' ) ), $new ? ' target="_blank" rel="noopener"' : '', asha_shop_icon( $icon ), esc_html( $title ), esc_html( $text ), esc_html( $link ) ); // phpcs:ignore
	};
	ob_start();
	if ( $phone || $whatsapp || $email || $address ) {
		echo '<div class="ways-to-reach">';
		if ( $phone ) {
			$card( 'phone', 'Call us', $phone, 'tel:' . preg_replace( '/[^\d+]/', '', $phone ), 'Call now' );
		}
		if ( $whatsapp ) {
			$card( 'chat', 'WhatsApp', '+' . $whatsapp, 'https://wa.me/' . $whatsapp, 'Start a chat', true );
		}
		if ( $email ) {
			$card( 'mail', 'Email us', $email, 'mailto:' . $email, 'Write an email' );
		}
		if ( $address ) {
			$card( 'pin', 'Visit us', $address, 'https://www.google.com/maps/search/?api=1&query=' . $map, 'Get directions', true );
		}
		echo '</div>';
	}
	echo '<div class="contact"><div class="panel"><h2>Send us a message</h2><p>Tell us what you need. If it is about an order, please add the order number.</p>' . asha_shop_contact_form() . '</div><div class="contact-side">'; // phpcs:ignore
	if ( $address ) {
		printf( '<iframe class="map" src="https://www.google.com/maps?q=%s&amp;output=embed" title="Map of our address" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>', esc_attr( $map ) );
	}
	echo '<div class="panel quick"><h2>Quick answers</h2><ul>';
	asha_shop_page_links( array( 'track' => 'Where is my order?', 'shipping' => 'How does delivery work?', 'refund' => 'How do I return an item?', 'faqs' => 'See all FAQs' ) );
	printf( '<li><a href="%s">Go to the shop</a></li>', esc_url( asha_shop_shop_url() ) );
	echo '</ul></div></div></div>';
	return ob_get_clean();
} );

/** [asha_shop_wishlist]: products saved in this browser. */
add_shortcode( 'asha_shop_wishlist', fn() => '<div id="wishlist" class="wishlist" aria-live="polite"><p>Loading your saved products…</p><noscript>Please turn on JavaScript to see your wishlist.</noscript></div>' );
