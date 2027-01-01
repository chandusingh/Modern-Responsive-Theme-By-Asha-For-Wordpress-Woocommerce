<?php
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( $c ) {
	$c->add_panel( 'asha_shop', array( 'title' => 'Asha Shop', 'priority' => 5 ) );
	$sections = array(
		'top'     => array( 'Top bar and home page', array(
			'announce'  => array( 'Top bar text (empty = hide)', 'text' ),
			'hero_h'    => array( 'Home banner heading', 'text' ),
			'hero_p'    => array( 'Home banner text', 'textarea' ),
			'hero_btn'  => array( 'Home banner button', 'text' ),
			'hero_img'  => array( 'Home banner photo (empty = 4 popular products)', 'image' ),
			'about_h'   => array( 'About heading', 'text' ),
			'about_p'   => array( 'About text', 'textarea' ),
			'about_img' => array( 'About photo', 'image' ),
			'ship_note' => array( 'Delivery note on product and cart pages', 'text' ),
			'foot_p'    => array( 'Footer text', 'textarea' ),
		) ),
		'contact' => array( 'Contact details (empty = hide)', array(
			'phone'    => array( 'Phone', 'text' ),
			'whatsapp' => array( 'WhatsApp number with country code', 'text' ),
			'email'    => array( 'Email (contact form goes here)', 'email' ),
			'address'  => array( 'Address', 'textarea' ),
		) ),
		'social'  => array( 'Social links (empty = hide)', array(
			'facebook'  => array( 'Facebook', 'url' ),
			'instagram' => array( 'Instagram', 'url' ),
			'pinterest' => array( 'Pinterest', 'url' ),
			'linkedin'  => array( 'LinkedIn', 'url' ),
			'youtube'   => array( 'YouTube', 'url' ),
		) ),
	);
	$san = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'email' => 'sanitize_email', 'url' => 'esc_url_raw', 'image' => 'esc_url_raw' );
	$def = asha_shop_defaults();
	foreach ( $sections as $id => $s ) {
		$c->add_section( "asha_shop_$id", array( 'title' => $s[0], 'panel' => 'asha_shop' ) );
		foreach ( $s[1] as $k => $f ) {
			$c->add_setting( "asha_shop_$k", array( 'default' => $def[ $k ], 'sanitize_callback' => $san[ $f[1] ] ) );
			$args = array( 'label' => $f[0], 'section' => "asha_shop_$id" );
			if ( 'image' === $f[1] ) {
				$c->add_control( new WP_Customize_Image_Control( $c, "asha_shop_$k", $args ) );
			} else {
				$c->add_control( "asha_shop_$k", $args + array( 'type' => $f[1] ) );
			}
		}
	}
	$c->add_setting( 'asha_shop_logo', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$c->add_control( new WP_Customize_Image_Control( $c, 'asha_shop_logo', array( 'label' => 'Logo for the dark header (empty = site name)', 'section' => 'title_tagline' ) ) );
} );
