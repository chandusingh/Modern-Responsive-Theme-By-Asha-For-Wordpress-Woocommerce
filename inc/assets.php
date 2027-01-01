<?php
defined( 'ABSPATH' ) || exit;

function asha_shop_needs_woo_js() {
	return function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
}

add_action( 'wp_enqueue_scripts', function () {
	$v = fn( $f ) => ASHA_SHOP_VERSION . '.' . filemtime( ASHA_SHOP_DIR . '/assets/' . $f );
	wp_enqueue_style( 'asha-main', ASHA_SHOP_URI . '/assets/css/main.css', array(), $v( 'css/main.css' ) );
	if ( function_exists( 'is_woocommerce' ) && ( asha_shop_needs_woo_js() || is_product() || asha_shop_page_id( 'track' ) === get_queried_object_id() ) ) {
		wp_enqueue_style( 'asha-shop', ASHA_SHOP_URI . '/assets/css/shop.css', array( 'asha-main' ), $v( 'css/shop.css' ) );
	}
	wp_enqueue_script( 'asha-main', ASHA_SHOP_URI . '/assets/js/main.js', array(), $v( 'js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_add_inline_script( 'asha-main', 'window.AshaShop=' . wp_json_encode( array(
		'api'      => esc_url_raw( rest_url( 'wc/store/v1/' ) ),
		'cart'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'checkout' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
		'shop'     => asha_shop_shop_url(),
	) ) . ';', 'before' );
	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}, 20 );

/** Remove everything the shop does not need. */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}
	if ( ! is_singular( array( 'post', 'page' ) ) || is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
	}
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'brands-styles' );
	if ( function_exists( 'is_product' ) && ! asha_shop_needs_woo_js() ) {
		foreach ( array( 'wc-cart-fragments', 'wc-add-to-cart', 'woocommerce', 'wc-single-product', 'wc-jquery-blockui', 'jquery-blockui' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
}, 100 );
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	add_filter( 'should_load_separate_core_block_assets', '__return_true' );
} );

add_action( 'wp_default_scripts', function ( $s ) {
	if ( ! is_admin() && isset( $s->registered['jquery'] ) ) {
		$s->registered['jquery']->deps = array_diff( $s->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
} );

add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ASHA_SHOP_URI . '/assets/fonts/marcellus.woff2' ) );
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ASHA_SHOP_URI . '/assets/fonts/figtree.woff2' ) );
	echo '<meta name="theme-color" content="#0f2a2e">' . "\n";
}, 2 );
