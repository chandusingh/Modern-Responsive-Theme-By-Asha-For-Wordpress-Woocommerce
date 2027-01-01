<?php
/**
 * Home page. Every section hides itself when it has nothing to show.
 *
 * @package AshaShop
 */
defined( 'ABSPATH' ) || exit;
get_header();

$asha_popular = asha_shop_sort( asha_shop_products( array( 'limit' => 20, 'orderby' => 'popularity', 'order' => 'DESC', 'stock_status' => 'instock' ) ) );
$asha_picks   = array_slice( array_values( array_filter( $asha_popular, fn( $p ) => $p->get_image_id() ) ), 0, 4 );
$asha_cats    = asha_shop_cats();
$asha_contact = asha_shop_page_url( 'contact' );
?>
<section class="hero">
	<div class="wrap">
		<div class="hero-text">
			<h1><?php echo esc_html( asha_shop_opt( 'hero_h' ) ); ?></h1>
			<p><?php echo esc_html( asha_shop_opt( 'hero_p' ) ); ?></p>
			<p class="acts"><a class="btn" href="<?php echo esc_url( asha_shop_shop_url() ); ?>"><?php echo esc_html( asha_shop_opt( 'hero_btn' ) ); ?></a>
			<?php if ( $asha_contact ) : ?><a class="btn btn-line" href="<?php echo esc_url( $asha_contact ); ?>">Contact us</a><?php endif; ?></p>
		</div>
		<?php if ( asha_shop_opt( 'hero_img' ) ) : ?>
			<img class="hero-img" src="<?php echo esc_url( asha_shop_opt( 'hero_img' ) ); ?>" alt="" fetchpriority="high">
		<?php elseif ( 4 === count( $asha_picks ) ) : ?>
			<ul class="picks">
				<?php foreach ( $asha_picks as $p ) : ?>
				<li><a href="<?php echo esc_url( $p->get_permalink() ); ?>">
					<?php echo wp_get_attachment_image( $p->get_image_id(), 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'eager', 'sizes' => '(max-width:900px) 46vw, 300px' ) ); ?>
					<span class="pick-tag"><b><?php echo esc_html( asha_shop_short_name( $p->get_name() ) ); ?></b><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
				</a></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<img class="hero-img" src="<?php echo esc_url( asha_shop_img( 'shop.svg' ) ); ?>" width="600" height="400" alt="">
		<?php endif; ?>
	</div>
</section>

<?php if ( $asha_cats ) : ?>
<section class="wrap band">
	<h2>Shop by category</h2>
	<ul class="cats">
		<?php foreach ( array_slice( $asha_cats, 0, 8 ) as $c ) : ?>
		<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>">
			<img src="<?php echo esc_url( asha_shop_cat_image( $c ) ); ?>" alt="" width="600" height="600" loading="lazy" decoding="async">
			<b><?php echo esc_html( asha_shop_short_name( $c->name ) ); ?></b><small><?php echo (int) $c->count . ( 1 === (int) $c->count ? ' product' : ' products' ); ?></small>
		</a></li>
		<?php endforeach; ?>
	</ul>
</section>
<?php endif; ?>

<?php if ( $asha_popular ) : ?>
<section class="wrap band">
	<div class="band-top"><h2>Popular products</h2><a class="more" href="<?php echo esc_url( asha_shop_shop_url() ); ?>">See all products</a></div>
	<?php asha_shop_product_grid( array_slice( $asha_popular, 0, 8 ) ); ?>
</section>
<?php endif; ?>

<section class="wrap band">
	<h2>How it works</h2>
	<ol class="how">
		<?php
		$asha_steps = apply_filters( 'asha_shop_steps', array(
			array( 'search', 'Choose', 'Look around the shop, or search by name.' ),
			array( 'lock', 'Order', 'Check your cart, add your address and choose how to pay.' ),
			array( 'truck', 'Receive', 'You get an email about your order. You can see its status in My Account.' ),
		) );
		foreach ( $asha_steps as $s ) {
			printf( '<li class="panel"><span class="disc">%s</span><h3>%s</h3><p>%s</p></li>', asha_shop_icon( $s[0] ), esc_html( $s[1] ), esc_html( $s[2] ) ); // phpcs:ignore -- icon is fixed SVG.
		}
		?>
	</ol>
</section>

<?php
/* The newest product with a star (Products > star icon). */
$asha_star = asha_shop_products( array( 'featured' => true, 'limit' => 1, 'stock_status' => 'instock' ) );
if ( $asha_star && $asha_star[0]->get_image_id() ) :
	$p = $asha_star[0];
	?>
<section class="combo">
	<div class="wrap"><?php echo wp_get_attachment_image( $p->get_image_id(), 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width:900px) 92vw, 640px' ) ); ?><div>
		<h2><?php echo esc_html( $p->get_name() ); ?></h2>
		<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $p->get_short_description() ? $p->get_short_description() : $p->get_description() ), 32 ) ); ?></p>
		<p class="combo-price"><?php echo wp_kses_post( $p->get_price_html() ); ?></p>
		<p class="acts"><?php if ( $p->is_type( 'simple' ) && $p->is_purchasable() ) : ?><a class="btn" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-add="<?php echo (int) $p->get_id(); ?>" rel="nofollow">Add to cart</a><?php endif; ?>
		<a class="btn btn-line" href="<?php echo esc_url( $p->get_permalink() ); ?>">See details</a></p>
	</div></div>
</section>
<?php endif; ?>

<?php
$asha_ids  = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();
$asha_sale = $asha_ids ? asha_shop_products( array( 'include' => $asha_ids, 'limit' => 4, 'stock_status' => 'instock' ) ) : array();
if ( $asha_sale ) :
	?>
<section class="wrap band">
	<div class="band-top"><h2>On offer now</h2><a class="more" href="<?php echo esc_url( add_query_arg( 'offer', 1, asha_shop_shop_url() ) ); ?>">See all offers</a></div>
	<?php asha_shop_product_grid( $asha_sale ); ?>
</section>
<?php endif; ?>

<section class="wrap band story">
	<img src="<?php echo esc_url( asha_shop_opt( 'about_img' ) ? asha_shop_opt( 'about_img' ) : asha_shop_img( 'shop.svg' ) ); ?>" alt="" width="600" height="400" loading="lazy">
	<div>
		<h2><?php echo esc_html( asha_shop_opt( 'about_h' ) ); ?></h2>
		<p><?php echo esc_html( asha_shop_opt( 'about_p' ) ); ?></p>
		<?php if ( asha_shop_page_url( 'about' ) ) : ?><p><a class="more" href="<?php echo esc_url( asha_shop_page_url( 'about' ) ); ?>">Read more about us</a></p><?php endif; ?>
	</div>
</section>

<?php $asha_posts = asha_shop_journal_posts( 3 ); ?>
<?php if ( $asha_posts ) : ?>
<section class="wrap band">
	<h2>From the blog</h2>
	<div class="posts"><?php foreach ( $asha_posts as $post ) { setup_postdata( $post ); get_template_part( 'template-parts/post-card' ); } wp_reset_postdata(); // phpcs:ignore ?></div>
</section>
<?php endif; ?>
<?php
get_footer();
