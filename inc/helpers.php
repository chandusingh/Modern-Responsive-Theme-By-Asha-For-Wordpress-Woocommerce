<?php
defined( 'ABSPATH' ) || exit;

/** Site logo: your image, or the site name as text. */
function asha_shop_logo( $class = 'logo' ) {
	$src = get_theme_mod( 'asha_shop_logo' );
	printf(
		'<a class="%s" href="%s">%s</a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		$src ? '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">' : esc_html( get_bloginfo( 'name' ) ) // phpcs:ignore -- escaped above.
	);
}

/** Theme option with a default. */
function asha_shop_opt( $key ) {
	$d = asha_shop_defaults();
	return get_theme_mod( 'asha_shop_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function asha_shop_defaults() {
	return array(
		'announce'  => '',
		'hero_h'    => get_bloginfo( 'name' ),
		'hero_p'    => 'Good products, fair prices and friendly help. See what is new in the shop.',
		'hero_btn'  => 'Shop now',
		'hero_img'  => '',
		'about_h'   => 'About our shop',
		'about_p'   => 'Tell your visitors who you are and why you started. You can change this text in Appearance > Customize > Asha Shop.',
		'about_img' => '',
		'foot_p'    => get_bloginfo( 'description' ),
		'ship_note' => 'Delivery to your address',
		'phone'     => '',
		'whatsapp'  => '',
		'email'     => '',
		'address'   => '',
		'facebook'  => '',
		'instagram' => '',
		'pinterest' => '',
		'linkedin'  => '',
		'youtube'   => '',
	);
}

function asha_shop_img( $file ) {
	return ASHA_SHOP_URI . '/assets/img/' . $file;
}

function asha_shop_icon( $n ) {
	$p = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>',
		'heart'    => '<path d="M12 20S3.5 15 3.5 8.8A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.500 2.400C20.500 15 12 20 12 20z"/>',
		'cart'     => '<path d="M5 9h14l-1.300 10.500a1.500 1.500 0 0 1-1.500 1.500H7.800a1.500 1.500 0 0 1-1.500-1.500z"/><path d="M8.500 9V7a3.500 3.500 0 0 1 7 0v2"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="m6 6 12 12M18 6 6 18"/>',
		'down'     => '<path d="m6 9 6 6 6-6"/>',
		'arrow'    => '<path d="M5 12h14m-5-5 5 5-5 5"/>',
		'phone'    => '<path d="M6 3h3l2 5-2.500 1.500a12 12 0 0 0 6 6L16 13l5 2v3a3 3 0 0 1-3 3A15 15 0 0 1 3 6a3 3 0 0 1 3-3z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'shield'   => '<path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
		'leaf'     => '<path d="M5 19C4 10 10 4 20 4c0 10-6 16-15 15z"/><path d="M5 19c3-5 6-8 10-10"/>',
		'back'     => '<path d="M4 9h11a5 5 0 0 1 0 10H8"/><path d="M8 5 4 9l4 4"/>',
		'card'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',
		'lock'     => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'doc'      => '<path d="M6 3h8l4 4v14H6z"/><path d="M9 12h6M9 16h6"/>',
		'help'     => '<circle cx="12" cy="12" r="9"/><path d="M9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.300-1 .8-1 1.700M12 17h.01"/>',
		'box'      => '<path d="m4 8 8-4 8 4v8l-8 4-8-4z"/><path d="m4 8 8 4 8-4M12 12v8"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'chat'     => '<path d="M4 5h16v11H10l-5 4v-4H4z"/>',
		'pin'      => '<path d="M12 21s7-6 7-11.500A7 7 0 0 0 5 9.500C5 15 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>',
	);
	if ( ! isset( $p[ $n ] ) ) {
		return '';
	}
	return '<svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $n ] . '</svg>';
}

/** Pages the theme links to. Each key lists the page slugs it looks for, best one first. */
function asha_shop_page_slugs() {
	return apply_filters( 'asha_shop_page_slugs', array(
		'about'     => array( 'about-us', 'about', 'our-story' ),
		'contact'   => array( 'contact-us', 'contact' ),
		'faqs'      => array( 'faqs', 'faq' ),
		'shipping'  => array( 'shipping-guide', 'shipping', 'shipping-policy' ),
		'payment'   => array( 'payment-methods' ),
		'refund'    => array( 'refund_returns', 'return-refund-policy', 'refund-policy' ),
		'privacy'   => array( 'privacy-policy' ),
		'terms'     => array( 'terms-conditions', 'terms-and-conditions', 'terms' ),
		'track'     => array( 'track-your-order', 'track-order' ),
		'wishlist'  => array( 'wishlist' ),
	) );
}

/** Published page id for a key, or 0. One query for all pages, cached. */
function asha_shop_page_id( $key ) {
	static $map = null;
	if ( '__reset' === $key ) {
		$map = null;
		wp_cache_delete( 'asha_shop_pages', 'asha-shop' );
		return 0;
	}
	if ( null === $map ) {
		$map = wp_cache_get( 'asha_shop_pages', 'asha-shop' );
		if ( ! is_array( $map ) ) {
			$map   = array();
			$all   = asha_shop_page_slugs();
			$found = array();
			$pages = get_posts(
				array(
					'post_type'        => 'page',
					'post_status'      => 'publish',
					'post_name__in'    => array_merge( ...array_values( $all ) ),
					'posts_per_page'   => 50,
					'no_found_rows'    => true,
					'suppress_filters' => false,
				)
			);
			foreach ( $pages as $p ) {
				$found[ $p->post_name ] = $p->ID;
			}
			foreach ( $all as $k => $slugs ) {
				foreach ( $slugs as $s ) {
					if ( isset( $found[ $s ] ) ) {
						$map[ $k ] = $found[ $s ];
						break;
					}
				}
			}
			wp_cache_set( 'asha_shop_pages', $map, 'asha-shop', 600 );
		}
	}
	return isset( $map[ $key ] ) ? (int) $map[ $key ] : 0;
}

function asha_shop_page_url( $key ) {
	$id = asha_shop_page_id( $key );
	return $id ? get_permalink( $id ) : '';
}

function asha_shop_page_key( $slug ) {
	foreach ( asha_shop_page_slugs() as $k => $slugs ) {
		if ( in_array( $slug, $slugs, true ) ) {
			return $k;
		}
	}
	return '';
}

/** List items for a set of page keys. Pages that do not exist are skipped. */
function asha_shop_page_links( $items ) {
	foreach ( $items as $key => $label ) {
		$u = asha_shop_page_url( $key );
		if ( $u ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $u ), esc_html( $label ) );
		}
	}
}

function asha_shop_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/** Newest blog posts. */
function asha_shop_journal_posts( $n = 3 ) {
	return get_posts( array( 'posts_per_page' => $n, 'no_found_rows' => true ) );
}

function asha_shop_journal_url() {
	$id = (int) get_option( 'page_for_posts' );
	if ( $id ) {
		return get_permalink( $id );
	}
	$p = get_page_by_path( 'blog' );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

/** Help pages shown in the side menu: key => label, icon. */
function asha_shop_help_pages() {
	return array(
		'faqs'     => array( 'FAQs', 'help' ),
		'track'    => array( 'Track your order', 'box' ),
		'shipping' => array( 'Shipping', 'truck' ),
		'payment'  => array( 'Payment methods', 'card' ),
		'refund'   => array( 'Returns and refunds', 'back' ),
		'privacy'  => array( 'Privacy policy', 'lock' ),
		'terms'    => array( 'Terms', 'doc' ),
	);
}

/**
 * Splits page content at every h2 and puts each part in its own card.
 * Returns the html and the list of headings for "On this page".
 */
function asha_shop_sections( $html ) {
	$parts = preg_split( '~(?=<h2[\s>])~i', $html );
	$out   = '';
	$toc   = array();
	foreach ( $parts as $i => $p ) {
		if ( '' === trim( $p ) ) {
			continue;
		}
		if ( preg_match( '~^<h2[^>]*>(.*?)</h2>~is', $p, $m ) ) {
			$t         = trim( wp_strip_all_tags( $m[1] ) );
			$id        = 's-' . ( sanitize_title( $t ) ? sanitize_title( $t ) : $i );
			$toc[ $id ] = $t;
			$out      .= '<section class="panel" id="' . esc_attr( $id ) . '">' . $p . '</section>';
		} else {
			$out .= '<div class="lead">' . $p . '</div>';
		}
	}
	return array( $out, $toc );
}

function asha_shop_help_card() {
	if ( ! asha_shop_opt( 'phone' ) && ! asha_shop_page_url( 'contact' ) ) {
		return;
	}
	echo '<div class="help-card"><b>Need help?</b><p>Talk to a real person.</p>';
	if ( asha_shop_opt( 'phone' ) ) {
		printf( '<a href="tel:%s">%s %s</a>', esc_attr( preg_replace( '/[^\d+]/', '', asha_shop_opt( 'phone' ) ) ), asha_shop_icon( 'phone' ), esc_html( asha_shop_opt( 'phone' ) ) ); // phpcs:ignore
	}
	if ( asha_shop_page_url( 'contact' ) ) {
		printf( '<a href="%s">%s Send a message</a>', esc_url( asha_shop_page_url( 'contact' ) ), asha_shop_icon( 'mail' ) ); // phpcs:ignore
	}
	echo '</div>';
}
