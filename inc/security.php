<?php
/**
 * Small, safe hardening.
 * Turn all of it off from a child theme: add_filter( 'asha_shop_hardening', '__return_false' );
 */
defined( 'ABSPATH' ) || exit;

if ( ! apply_filters( 'asha_shop_hardening', true ) ) {
	return;
}

/* Hackers use the file editor in wp-admin to plant code. Switch it off. */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_action( 'init', fn() => remove_action( 'wp_head', 'wc_generator_tag' ) );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', function ( $m ) {
	unset( $m['pingback.ping'], $m['pingback.extensions.getPingbacks'] );
	return $m;
} );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	$h['X-Content-Type-Options'] = 'nosniff';
	$h['X-Frame-Options']        = 'SAMEORIGIN';
	$h['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	$h['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=()';
	return $h;
} );

/* Hide usernames from strangers. */
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $e ) as $r ) {
			if ( 0 === strpos( $r, '/wp/v2/users' ) ) {
				unset( $e[ $r ] );
			}
		}
	}
	return $e;
} );
add_action( 'template_redirect', function () {
	if ( ! is_user_logged_in() && ( is_author() || isset( $_GET['author'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 1 );
add_filter( 'wp_sitemaps_add_provider', fn( $p, $n ) => 'users' === $n ? false : $p, 10, 2 );
add_filter( 'login_errors', fn() => __( 'The login details are not correct.', 'asha-shop' ) );

/* Stop bot signups on the My Account form. Real browsers fill asha_shop_ok by script and leave asha_shop_site empty. */
add_action( 'woocommerce_register_form', function () {
	echo '<p class="asha-hp" aria-hidden="true"><label>Website <input type="text" name="asha_shop_site" tabindex="-1" autocomplete="off"></label></p><input type="hidden" name="asha_shop_ok" value="">';
} );
add_filter( 'woocommerce_process_registration_errors', function ( $err ) {
	// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce checks its own nonce first.
	$name = isset( $_POST['username'] ) ? sanitize_text_field( wp_unslash( $_POST['username'] ) ) : '';
	if ( ! empty( $_POST['asha_shop_site'] ) || empty( $_POST['asha_shop_ok'] ) ) {
		$err->add( 'asha_shop_bot', __( 'We could not check this signup. Please turn on JavaScript and try again.', 'asha-shop' ) );
	} elseif ( preg_match( '/https?:|www\.|promo\s?code|\busd\b|\bbtc\b|bingx/i', $name ) ) {
		$err->add( 'asha_shop_name', __( 'Please choose a different username.', 'asha-shop' ) );
	}
	// phpcs:enable
	return $err;
} );
