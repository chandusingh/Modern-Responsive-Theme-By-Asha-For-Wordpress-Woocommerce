<?php
defined( 'ABSPATH' ) || exit;

/** Name for cards and menus. Use the filter to show shorter names there. */
function asha_shop_short_name( $name ) {
	return apply_filters( 'asha_shop_short_name', html_entity_decode( $name, ENT_QUOTES, 'UTF-8' ) );
}

function asha_shop_cat_image( $term ) {
	$id  = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	$url = $id ? wp_get_attachment_image_url( $id, 'woocommerce_thumbnail' ) : '';
	if ( $url ) {
		return $url;
	}
	// No category photo: use the photo of its most popular product.
	foreach ( asha_shop_products( array( 'category' => array( $term->slug ), 'limit' => 5, 'orderby' => 'popularity', 'order' => 'DESC' ) ) as $p ) {
		if ( $p->get_image_id() ) {
			return wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
		}
	}
	return asha_shop_img( 'placeholder.svg' );
}

/** A short category description goes under the page title. A long one goes below the products. */
function asha_shop_cat_intro( $term ) {
	$d = trim( wp_strip_all_tags( $term->description ) );
	return mb_strlen( $d ) <= 160 ? $d : '';
}

/** Categories that have products, with the biggest first. */
function asha_shop_cats() {
	static $c = null;
	if ( null === $c ) {
		$c = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) ) : array();
		// Skip only a real "Uncategorized". The default category can be a normal one.
		$c = is_wp_error( $c ) ? array() : array_values( array_filter( $c, fn( $t ) => 'uncategorized' !== $t->slug ) );
	}
	return $c;
}

/** Published products, with safe defaults. */
function asha_shop_products( $args ) {
	return function_exists( 'wc_get_products' ) ? wc_get_products( $args + array( 'status' => 'publish', 'visibility' => 'catalog', 'limit' => 8 ) ) : array();
}

/** Products with a photo and in stock come first. $price sorts low to high inside each group. */
function asha_shop_sort( $products, $price = false ) {
	$r = fn( $p ) => ( $p->is_in_stock() ? 0 : 2 ) + ( $p->get_image_id() ? 0 : 1 );
	usort( $products, fn( $a, $b ) => $r( $a ) <=> $r( $b ) ?: ( $price ? (float) $a->get_price() <=> (float) $b->get_price() : 0 ) );
	return $products;
}

function asha_shop_product_grid( $products, $class = '' ) {
	if ( ! $products ) {
		return;
	}
	update_meta_cache( 'post', array_filter( array_map( fn( $p ) => (int) $p->get_image_id(), $products ) ) );
	echo '<ul class="products ' . esc_attr( $class ) . '">';
	foreach ( $products as $p ) {
		asha_shop_product_card( $p );
	}
	echo '</ul>';
}

function asha_shop_product_card( $product ) {
	$id     = $product->get_id();
	$url    = $product->get_permalink();
	$img    = $product->get_image_id();
	$name   = asha_shop_short_name( $product->get_name() );
	$simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	$cats   = get_the_terms( $id, 'product_cat' );
	$off    = 0;
	if ( $product->is_on_sale() && $product->is_type( 'simple' ) && (float) $product->get_regular_price() > 0 ) {
		$off = round( 100 - 100 * (float) $product->get_sale_price() / (float) $product->get_regular_price() );
	}
	?>
	<li <?php wc_product_class( 'card', $product ); ?>>
		<a class="shot" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( $img ) {
				echo wp_get_attachment_image( $img, 'woocommerce_thumbnail', false, array( 'sizes' => '(max-width:700px) 46vw, (max-width:1000px) 31vw, 300px', 'alt' => '' ) );
			} else {
				echo '<span class="noshot"><img src="' . esc_url( asha_shop_img( 'placeholder.svg' ) ) . '" width="120" height="120" alt="" loading="lazy"><em>Photo coming soon</em></span>';
			}
			?>
		</a>
		<?php if ( ! $product->is_in_stock() ) : ?><span class="badge badge-out">Sold out</span><?php elseif ( $off > 0 ) : ?><span class="badge"><?php echo (int) $off; ?>% off</span><?php endif; ?>
		<button class="wish" type="button" data-wish="<?php echo (int) $id; ?>" aria-pressed="false" aria-label="<?php echo esc_attr( 'Save ' . $name ); ?>"><?php echo asha_shop_icon( 'heart' ); // phpcs:ignore ?></button>
		<div class="card-body">
			<?php if ( $cats && ! is_wp_error( $cats ) ) : ?><span class="card-cat"><?php echo esc_html( asha_shop_short_name( $cats[0]->name ) ); ?></span><?php endif; ?>
			<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></h3>
			<?php echo $product->get_review_count() ? wc_get_rating_html( $product->get_average_rating() ) : ''; // phpcs:ignore ?>
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $simple ) : ?>
				<a class="add" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-add="<?php echo (int) $id; ?>" rel="nofollow" aria-label="<?php echo esc_attr( 'Add ' . $name . ' to cart' ); ?>"><?php echo asha_shop_icon( 'cart' ); // phpcs:ignore ?>Add to cart</a>
			<?php else : ?>
				<a class="add add-view" href="<?php echo esc_url( $url ); ?>"><?php echo $product->is_in_stock() ? 'Choose options' : 'View product'; ?></a>
			<?php endif; ?>
		</div>
	</li>
	<?php
}

/* ---------- Shop list ---------- */

add_filter( 'woocommerce_get_image_size_thumbnail', fn( $s ) => array( 'width' => 600, 'height' => '', 'crop' => 0 ) );
add_filter( 'loop_shop_per_page', fn() => 24 );
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_filter( 'woocommerce_breadcrumb_defaults', fn( $d ) => array( 'delimiter' => ' <span aria-hidden="true">/</span> ', 'wrap_before' => '<nav class="crumbs" aria-label="Breadcrumb">', 'wrap_after' => '</nav>' ) + $d );
add_filter( 'woocommerce_get_breadcrumb', function ( $c ) {
	return array_map( function ( $x ) {
		$x[0] = asha_shop_short_name( $x[0] );
		return $x;
	}, $c );
} );

/** Links in the shop side menu. Works without JavaScript and with page cache. */
function asha_shop_shop_filters() {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only filters.
	$term = is_product_category() ? get_queried_object() : null;
	$base = $term ? get_term_link( $term ) : asha_shop_shop_url();
	$get  = array();
	foreach ( array( 'min_price', 'max_price', 'offer', 'instock' ) as $k ) {
		if ( isset( $_GET[ $k ] ) && is_scalar( $_GET[ $k ] ) && '' !== $_GET[ $k ] ) {
			$get[ $k ] = absint( $_GET[ $k ] );
		}
	}
	if ( isset( $_GET['orderby'] ) && is_scalar( $_GET['orderby'] ) ) {
		$get['orderby'] = sanitize_key( $_GET['orderby'] );
	}
	// phpcs:enable
	$filters = array_diff_key( $get, array( 'orderby' => 1 ) );
	$row     = function ( $url, $label, $on, $count = '' ) {
		printf( '<li><a href="%s"%s rel="nofollow"><span>%s</span>%s</a></li>', esc_url( $url ), $on ? ' aria-current="true"' : '', esc_html( $label ), '' !== $count ? '<small>' . (int) $count . '</small>' : '' );
	};
	echo '<div class="filters">';
	if ( $filters ) {
		printf( '<a class="clear" href="%s">Clear filters</a>', esc_url( isset( $get['orderby'] ) ? add_query_arg( 'orderby', $get['orderby'], $base ) : $base ) );
	}
	echo '<h2>Categories</h2><ul>';
	$row( asha_shop_shop_url(), 'All products', ! $term );
	foreach ( asha_shop_cats() as $c ) {
		$row( get_term_link( $c ), asha_shop_short_name( $c->name ), $term && $term->term_id === $c->term_id, $c->count );
	}
	echo '</ul><h2>Price</h2><ul>';
	$money = fn( $n ) => html_entity_decode( wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
	// Price groups as array( from, to ). 0 as "to" means no limit.
	foreach ( apply_filters( 'asha_shop_price_ranges', array( array( 0, 500 ), array( 500, 1000 ), array( 1000, 2500 ), array( 2500, 0 ) ) ) as $p ) {
		$p[2] = ! $p[0] ? 'Up to ' . $money( $p[1] ) : ( $p[1] ? $money( $p[0] ) . ' to ' . $money( $p[1] ) : 'Above ' . $money( $p[0] ) );
		$on  = ( isset( $get['min_price'] ) ? $get['min_price'] : 0 ) === $p[0] && ( isset( $get['max_price'] ) ? $get['max_price'] : 0 ) === $p[1] && ( $p[0] || $p[1] );
		$new = array_diff_key( $get, array( 'min_price' => 1, 'max_price' => 1 ) );
		if ( ! $on ) {
			$new += array_filter( array( 'min_price' => $p[0], 'max_price' => $p[1] ) );
		}
		$row( add_query_arg( $new, $base ), $p[2], $on );
	}
	echo '</ul><h2>Show only</h2><ul>';
	foreach ( array( 'instock' => 'In stock', 'offer' => 'On offer' ) as $k => $l ) {
		$on = ! empty( $get[ $k ] );
		$row( add_query_arg( $on ? array_diff_key( $get, array( $k => 1 ) ) : $get + array( $k => 1 ), $base ), $l, $on );
	}
	echo '</ul></div>';
}

add_action( 'woocommerce_product_query', function ( $q ) {
	if ( ! empty( $_GET['instock'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$t   = (array) $q->get( 'tax_query' );
		$t[] = array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'outofstock', 'operator' => 'NOT IN' );
		$q->set( 'tax_query', $t );
	}
} );

/** "On offer" filter. */
add_action( 'woocommerce_product_query', function ( $q ) {
	if ( ! empty( $_GET['offer'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
} );

/* ---------- Product page ---------- */

remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );

add_action( 'woocommerce_single_product_summary', function () {
	woocommerce_breadcrumb();
	the_title( '<h1 class="p-title">', '</h1>' );
}, 5 );
add_action( 'woocommerce_after_add_to_cart_button', function () {
	global $product;
	if ( $product->is_type( 'simple' ) ) {
		printf( '<button type="submit" class="btn btn-line" name="add-to-cart" value="%d" formaction="%s">Buy now</button>', (int) $product->get_id(), esc_url( wc_get_checkout_url() ) );
	}
	printf( '<button class="wish" type="button" data-wish="%d" aria-pressed="false" aria-label="Save to wishlist">%s</button>', (int) $product->get_id(), asha_shop_icon( 'heart' ) ); // phpcs:ignore
} );
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	echo '<ul class="promises"><li>' . asha_shop_icon( 'lock' ) . 'Secure checkout</li><li>' . asha_shop_icon( 'truck' ) . esc_html( asha_shop_opt( 'ship_note' ) ) . '</li>'; // phpcs:ignore
	if ( asha_shop_page_url( 'refund' ) ) {
		echo '<li>' . asha_shop_icon( 'back' ) . '<a href="' . esc_url( asha_shop_page_url( 'refund' ) ) . '">Returns</a></li>'; // phpcs:ignore
	}
	echo '</ul>';
	$x = $product->get_short_description();
	if ( $x ) {
		echo '<div class="about prose"><h2>About ' . esc_html( asha_shop_short_name( $product->get_name() ) ) . '</h2>' . apply_filters( 'woocommerce_short_description', $x ) . '</div>'; // phpcs:ignore -- WooCommerce content.
	}
	woocommerce_output_product_data_tabs();
}, 35 );

/** Tabs: drop the empty one and keep custom tabs from the plugin. */
add_filter( 'woocommerce_product_tabs', function ( $t ) {
	global $product;
	$links = array_filter( array( 'Shipping' => asha_shop_page_url( 'shipping' ), 'Returns and refunds' => asha_shop_page_url( 'refund' ) ) );
	if ( $links ) {
		$t['asha_shop_help'] = array(
			'title'    => 'Delivery and returns',
			'priority' => 40,
			'callback' => function () use ( $links ) {
				echo '<ul>';
				foreach ( $links as $label => $url ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
				}
				echo '</ul>';
			},
		);
	}
	if ( $product && $product->get_sku() ) {
		$t['asha_shop_sku'] = array(
			'title'    => 'Product details',
			'priority' => 30,
			'callback' => 'woocommerce_template_single_meta',
		);
	}
	return $t;
}, 50 );
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );

/** Star rating without jQuery. */
add_filter( 'woocommerce_product_review_comment_form_args', function ( $a ) {
	if ( wc_review_ratings_enabled() ) {
		$s = '<fieldset class="rate"><legend>Your rating</legend>';
		for ( $i = 5; $i; $i-- ) {
			$s .= sprintf( '<input type="radio" id="r%1$d" name="rating" value="%1$d" required><label for="r%1$d" title="%1$d of 5"><span class="sr">%1$d stars</span>★</label>', $i );
		}
		$a['comment_field'] = $s . '</fieldset><p><label for="comment">Your review</label><textarea id="comment" name="comment" rows="5" required></textarea></p>';
	}
	return $a;
} );

/** Below a product: upsells first, then related products. */
add_action( 'woocommerce_after_single_product', function () {
	global $product;
	$lists = array(
		'Goes well with'    => array_slice( $product->get_upsell_ids(), 0, 4 ),
		'You may also like' => wc_get_related_products( $product->get_id(), 4, $product->get_upsell_ids() ),
	);
	foreach ( $lists as $title => $ids ) {
		$list = array_filter( array_map( 'wc_get_product', $ids ), fn( $p ) => $p && $p->is_visible() );
		if ( $list ) {
			echo '<section class="wrap band"><h2>' . esc_html( $title ) . '</h2>';
			asha_shop_product_grid( $list );
			echo '</section>';
		}
	}
} );

/* ---------- Cart and checkout ---------- */

add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

add_filter( 'woocommerce_checkout_fields', function ( $f ) {
	unset( $f['billing']['billing_company'], $f['shipping']['shipping_company'] );
	if ( isset( $f['billing']['billing_phone'] ) ) {
		$f['billing']['billing_phone']['priority'] = 25;
		$f['billing']['billing_phone']['required'] = true;
	}
	if ( isset( $f['billing']['billing_email'] ) ) {
		$f['billing']['billing_email']['priority'] = 26;
	}
	return $f;
} );
/* Couriers need a phone number. */
add_filter( 'pre_option_woocommerce_checkout_phone_field', fn() => 'required' );
add_filter( 'woocommerce_enable_order_notes_field', '__return_true' );

add_filter( 'woocommerce_default_address_fields', function ( $f ) {
	foreach ( array( 'city' => 'form-row-first', 'state' => 'form-row-last' ) as $k => $c ) {
		if ( isset( $f[ $k ] ) ) {
			$f[ $k ]['class'] = array_merge( array_diff( (array) $f[ $k ]['class'], array( 'form-row-wide' ) ), array( $c ) );
		}
	}
	return $f;
} );

/** Small photo next to each product in the checkout summary. */
add_filter( 'woocommerce_cart_item_name', function ( $name, $item ) {
	return is_checkout() && ! is_cart() && isset( $item['data'] ) ? '<span class="mini">' . $item['data']->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) . '</span><span class="mini-name">' . $name . '</span>' : $name;
}, 10, 2 );

function asha_shop_buy_notes() {
	echo '<ul class="buy-notes"><li>' . asha_shop_icon( 'lock' ) . 'Secure checkout</li><li>' . asha_shop_icon( 'truck' ) . esc_html( asha_shop_opt( 'ship_note' ) ) . '</li>'; // phpcs:ignore
	if ( asha_shop_page_url( 'refund' ) ) {
		echo '<li>' . asha_shop_icon( 'back' ) . '<a href="' . esc_url( asha_shop_page_url( 'refund' ) ) . '">Read our refund policy</a></li>'; // phpcs:ignore
	}
	echo '</ul>';
}
add_action( 'woocommerce_after_cart_totals', 'asha_shop_buy_notes' );
add_action( 'woocommerce_review_order_after_submit', 'asha_shop_buy_notes' );
add_action( 'woocommerce_proceed_to_checkout', function () {
	echo '<a class="go-on" href="' . esc_url( asha_shop_shop_url() ) . '">Continue shopping</a>';
}, 30 );

/** Cart > Details > Done. */
function asha_shop_steps( $now ) {
	echo '<ol class="flow">';
	foreach ( array( 1 => 'Cart', 2 => 'Details and payment', 3 => 'Done' ) as $i => $t ) {
		printf( '<li class="%s"%s><span>%d</span>%s</li>', esc_attr( $i < $now ? 'past' : ( $i === $now ? 'now' : '' ) ), $i === $now ? ' aria-current="step"' : '', (int) $i, 1 === $i && 2 === $now ? '<a href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( $t ) . '</a>' : esc_html( $t ) );
	}
	echo '</ol>';
}

/** Cart, checkout and account use the classic WooCommerce pages, because this theme styles those and every payment plugin works with them. */
function asha_shop_core_page_content() {
	if ( ! function_exists( 'is_cart' ) ) {
		return '';
	}
	if ( is_cart() ) {
		return do_shortcode( '[woocommerce_cart]' );
	}
	if ( is_checkout() ) {
		return do_shortcode( '[woocommerce_checkout]' );
	}
	if ( is_account_page() ) {
		return do_shortcode( '[woocommerce_my_account]' );
	}
	return '';
}
add_filter( 'body_class', function ( $c ) {
	if ( function_exists( 'is_cart' ) && is_cart() && WC()->cart && WC()->cart->is_empty() ) {
		$c[] = 'cart-empty-page';
	}
	return $c;
} );
