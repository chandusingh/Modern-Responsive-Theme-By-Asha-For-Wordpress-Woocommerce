<?php
/**
 * Product photos. Plain HTML and CSS, no slider library.
 *
 * @version 11.1.0
 */
defined( 'ABSPATH' ) || exit;
global $product;
$ids = array_values( array_unique( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) ) );
?>
<div class="gallery woocommerce-product-gallery images">
	<?php if ( ! $ids ) : ?>
		<div class="g-main"><span class="noshot"><img src="<?php echo esc_url( asha_shop_img( 'placeholder.svg' ) ); ?>" width="240" height="240" alt=""><em>Photo coming soon</em></span></div>
	<?php else : ?>
		<div class="g-main" tabindex="0" aria-label="Product photos">
			<?php
			foreach ( $ids as $i => $id ) {
				$full = wp_get_attachment_image_url( $id, 'full' );
				echo '<a class="woocommerce-product-gallery__image" id="shot-' . (int) $i . '" href="' . esc_url( $full ) . '">';
				echo wp_get_attachment_image( $id, 'woocommerce_single', false, array(
					'sizes'         => '(max-width:900px) 100vw, 600px',
					'class'         => 0 === $i ? 'wp-post-image' : '',
					'loading'       => 0 === $i ? 'eager' : 'lazy',
					'fetchpriority' => 0 === $i ? 'high' : 'auto',
					'alt'           => $product->get_name() . ( $i ? ', photo ' . ( $i + 1 ) : '' ),
				) );
				echo '</a>';
			}
			?>
		</div>
		<?php if ( count( $ids ) > 1 ) : ?>
		<div class="g-thumbs">
			<?php foreach ( $ids as $i => $id ) : ?>
			<button type="button" data-shot="<?php echo (int) $i; ?>" aria-label="Photo <?php echo (int) $i + 1; ?>" <?php echo $i ? '' : 'aria-current="true"'; ?>><?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
