<?php
/**
 * Shop and category pages.
 *
 * @version 8.6.0
 */
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
$term  = is_product_category() ? get_queried_object() : null;
$title = $term ? asha_shop_short_name( $term->name ) : ( is_search() ? 'Results for “' . get_search_query( false ) . '”' : ( is_shop() ? 'Shop' : woocommerce_page_title( false ) ) );
get_template_part( 'template-parts/page-head', null, array( 'title' => $title, 'intro' => $term ? asha_shop_cat_intro( $term ) : '' ) );
?>
<div class="wrap shop">
	<aside class="shop-side" aria-label="Filters"><?php asha_shop_shop_filters(); ?></aside>
	<div class="shop-main">
	<?php
	do_action( 'woocommerce_before_main_content' );
	if ( woocommerce_product_loop() ) {
		echo '<div class="shop-bar"><button class="btn-filter" type="button" data-open="filter">' . asha_shop_icon( 'filter' ) . 'Filters</button>'; // phpcs:ignore
		do_action( 'woocommerce_before_shop_loop' );
		echo '</div><ul class="products">';
		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
		}
		echo '</ul>';
		do_action( 'woocommerce_after_shop_loop' );
	} else {
		echo '<div class="panel empty"><h2>No products found</h2><p>Remove a filter, or see everything in the shop.</p><p><a class="btn" href="' . esc_url( asha_shop_shop_url() ) . '">See all products</a></p></div>';
	}
	do_action( 'woocommerce_after_main_content' );
	if ( $term && $term->description && ! asha_shop_cat_intro( $term ) ) {
		echo '<div class="panel prose">' . wp_kses_post( wpautop( $term->description ) ) . '</div>';
	}
	?>
	</div>
</div>
<dialog class="drawer left" id="dlg-filter" aria-label="Filters">
	<div class="drawer-top"><h2>Filters</h2><button class="hbtn" type="button" data-close aria-label="Close filters"><?php echo asha_shop_icon( 'close' ); // phpcs:ignore ?></button></div>
	<div class="drawer-scroll"><?php asha_shop_shop_filters(); ?></div>
</dialog>
<?php
get_footer( 'shop' );
