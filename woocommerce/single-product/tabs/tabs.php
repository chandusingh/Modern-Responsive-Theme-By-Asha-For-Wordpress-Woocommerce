<?php
/**
 * Product information as simple open/close rows. Tabs added by other plugins work too.
 *
 * @version 9.8.0
 */
defined( 'ABSPATH' ) || exit;
$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );
if ( $product_tabs ) :
	?>
<div class="info woocommerce-tabs">
	<?php foreach ( $product_tabs as $key => $tab ) : ?>
	<details id="tab-<?php echo esc_attr( $key ); ?>" class="prose">
		<summary><?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $tab['title'], $key ) ); ?></summary>
		<div><?php if ( isset( $tab['callback'] ) ) { call_user_func( $tab['callback'], $key, $tab ); } ?></div>
	</details>
	<?php endforeach; ?>
	<?php do_action( 'woocommerce_product_after_tabs' ); ?>
</div>
	<?php
endif;
