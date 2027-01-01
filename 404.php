<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/page-head', null, array( 'title' => 'We could not find this page', 'intro' => 'The address is wrong or the page was removed.' ) );
echo '<div class="wrap band"><p class="acts"><a class="btn" href="' . esc_url( asha_shop_shop_url() ) . '">Go to the shop</a> <button class="btn btn-line dark" type="button" data-open="search">Search</button></p></div>';
$asha_list = asha_shop_products( array( 'limit' => 4, 'orderby' => 'popularity', 'order' => 'DESC', 'stock_status' => 'instock' ) );
if ( $asha_list ) {
	echo '<div class="wrap band"><h2>Popular products</h2>';
	asha_shop_product_grid( $asha_list );
	echo '</div>';
}
get_footer();
