<?php
/**
 * Pages. Cart, checkout and account first, then help pages with a side menu, then all other pages.
 *
 * @package AshaShop
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$asha_core = asha_shop_core_page_content();

	if ( '' !== $asha_core ) :
		$asha_done = is_wc_endpoint_url( 'order-received' );
		?>
		<div class="core-head"><div class="wrap">
			<?php if ( ! $asha_done ) : ?><h1><?php the_title(); ?></h1><?php endif; ?>
			<?php
			if ( is_cart() || is_checkout() ) {
				asha_shop_steps( is_cart() ? 1 : ( $asha_done ? 3 : 2 ) );
			}
			?>
		</div></div>
		<div class="wrap core"><?php echo $asha_core; // phpcs:ignore -- WooCommerce output. ?></div>
		<?php
		continue;
	endif;

	$asha_key  = asha_shop_page_key( get_post()->post_name );
	$asha_help = asha_shop_help_pages();
	$asha_law  = in_array( $asha_key, array( 'shipping', 'payment', 'refund', 'privacy', 'terms' ), true );

	get_template_part( 'template-parts/page-head', null, array(
		'title' => get_the_title(),
		'intro' => has_excerpt() ? get_the_excerpt() : '',
		'date'  => $asha_law ? get_the_modified_date() : '',
	) );

	if ( post_password_required() ) :
		echo '<div class="wrap prose stack"><div class="panel">' . get_the_password_form() . '</div></div>'; // phpcs:ignore -- WordPress form.
	elseif ( isset( $asha_help[ $asha_key ] ) ) :
		list( $asha_body, $asha_toc ) = asha_shop_sections( apply_filters( 'the_content', get_the_content() ) );
		if ( $asha_law && count( $asha_toc ) > 3 ) {
			$asha_nav = '<nav class="toc" aria-label="On this page"><b>On this page</b><ol>';
			foreach ( $asha_toc as $id => $t ) {
				$asha_nav .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $t ) . '</a></li>';
			}
			$asha_body = substr_replace( $asha_body, $asha_nav . '</ol></nav>', strpos( $asha_body, '<section class="panel"' ), 0 );
		}
		?>
		<div class="wrap info">
			<aside class="side">
				<nav aria-label="Help pages"><ul>
				<?php
				foreach ( $asha_help as $k => $i ) {
					if ( asha_shop_page_url( $k ) ) {
						printf( '<li><a href="%s"%s>%s<span>%s</span></a></li>', esc_url( asha_shop_page_url( $k ) ), $k === $asha_key ? ' aria-current="page"' : '', asha_shop_icon( $i[1] ), esc_html( $i[0] ) ); // phpcs:ignore
					}
				}
				?>
				</ul></nav>
				<?php asha_shop_help_card(); ?>
			</aside>
			<div class="info-main prose"><?php echo $asha_body; // phpcs:ignore -- page content. ?></div>
		</div>
	<?php elseif ( in_array( $asha_key, array( 'contact', 'wishlist' ), true ) ) : ?>
		<div class="wrap prose stack"><?php the_content(); ?></div>
	<?php else : ?>
		<div class="wrap prose stack"><div class="panel"><?php the_content(); ?></div></div>
		<?php
	endif;
	wp_link_pages();
endwhile;
get_footer();
