<?php defined( 'ABSPATH' ) || exit; ?>
<article <?php post_class( 'post-card' ); ?>>
	<a href="<?php the_permalink(); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
		} else {
			echo '<img src="' . esc_url( asha_shop_img( 'shop.svg' ) ) . '" width="600" height="400" alt="" loading="lazy">';
		}
		?>
		<h3><?php the_title(); ?></h3>
	</a>
	<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
</article>
