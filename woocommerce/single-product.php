<?php
/**
 * Product page.
 *
 * @version 1.6.4
 */
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
while ( have_posts() ) :
	the_post();
	global $product;
	?>
	<div class="wrap"><?php do_action( 'woocommerce_before_single_product' ); ?></div>
	<?php
	if ( post_password_required() ) {
		echo '<div class="wrap prose">' . get_the_password_form() . '</div>'; // phpcs:ignore
		continue;
	}
	?>
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'wrap pdp', $product ); ?>>
		<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
		<div class="summary entry-summary"><?php do_action( 'woocommerce_single_product_summary' ); ?></div>
	</div>
	<?php
	do_action( 'woocommerce_after_single_product_summary' );
	do_action( 'woocommerce_after_single_product' );
	if ( $product->is_type( 'simple' ) && $product->is_in_stock() ) :
		?>
	<div class="sticky-buy" hidden><span><b><?php echo esc_html( asha_shop_short_name( $product->get_name() ) ); ?></b><span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></span>
		<a class="btn" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-add="<?php the_ID(); ?>" rel="nofollow">Add to cart</a></div>
		<?php
	endif;
endwhile;
get_footer( 'shop' );
