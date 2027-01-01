<?php
/**
 * Product card.
 *
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( $product instanceof WC_Product && $product->is_visible() ) {
	asha_shop_product_card( $product );
}
