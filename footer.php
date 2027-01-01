<?php
defined( 'ABSPATH' ) || exit;
$asha_phone   = asha_shop_opt( 'phone' );
$asha_email   = asha_shop_opt( 'email' );
$asha_address = asha_shop_opt( 'address' );
?>
</main>
<footer class="foot">
	<div class="wrap foot-grid">
		<div class="foot-brand">
			<?php asha_shop_logo(); ?>
			<?php if ( asha_shop_opt( 'foot_p' ) ) : ?><p><?php echo esc_html( asha_shop_opt( 'foot_p' ) ); ?></p><?php endif; ?>
			<?php if ( $asha_phone || $asha_email || $asha_address ) : ?>
			<address>
				<?php if ( $asha_address ) : ?><?php echo esc_html( $asha_address ); ?><br><?php endif; ?>
				<?php if ( $asha_phone ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $asha_phone ) ); ?>"><?php echo esc_html( $asha_phone ); ?></a><br><?php endif; ?>
				<?php if ( $asha_email ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $asha_email ) ); ?>"><?php echo esc_html( antispambot( $asha_email ) ); ?></a><?php endif; ?>
			</address>
			<?php endif; ?>
		</div>
		<?php if ( asha_shop_cats() ) : ?>
		<nav aria-label="Shop"><h2>Shop</h2><ul>
			<?php foreach ( array_slice( asha_shop_cats(), 0, 8 ) as $c ) : ?>
			<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( asha_shop_short_name( $c->name ) ); ?></a></li>
			<?php endforeach; ?>
		</ul></nav>
		<?php endif; ?>
		<nav aria-label="Help"><h2>Help</h2><ul>
			<?php asha_shop_page_links( array( 'faqs' => 'FAQs', 'track' => 'Track your order', 'shipping' => 'Shipping', 'payment' => 'Payment methods', 'refund' => 'Returns and refunds', 'contact' => 'Contact us' ) ); ?>
		</ul></nav>
		<nav aria-label="More"><h2>More</h2><ul>
			<li><a href="<?php echo esc_url( asha_shop_shop_url() ); ?>">All products</a></li>
			<?php asha_shop_page_links( array( 'about' => 'About us', 'privacy' => 'Privacy policy', 'terms' => 'Terms' ) ); ?>
			<?php if ( asha_shop_journal_url() ) : ?><li><a href="<?php echo esc_url( asha_shop_journal_url() ); ?>">Blog</a></li><?php endif; ?>
		</ul></nav>
	</div>
	<div class="wrap foot-end">
		<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. <?php echo wp_kses_post( apply_filters( 'asha_shop_credit', 'Designed &amp; developed by <a href="https://ashawebtechitsolutions.com/" rel="nofollow noopener">Asha WebTech IT Solution Private Limited</a>' ) ); ?></p>
		<ul class="social">
			<?php
			foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'pinterest' => 'Pinterest', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' ) as $k => $l ) {
				if ( asha_shop_opt( $k ) ) {
					printf( '<li><a href="%s" rel="noopener" target="_blank">%s</a></li>', esc_url( asha_shop_opt( $k ) ), esc_html( $l ) );
				}
			}
			?>
		</ul>
	</div>
</footer>

<dialog class="drawer left" id="dlg-menu" aria-label="Menu">
	<div class="drawer-top"><h2>Menu</h2><button class="hbtn" type="button" data-close aria-label="Close menu"><?php echo asha_shop_icon( 'close' ); // phpcs:ignore ?></button></div>
	<nav aria-label="Mobile"><?php get_template_part( 'template-parts/nav' ); ?>
		<ul class="small">
			<?php
			if ( function_exists( 'wc_get_page_permalink' ) ) {
				printf( '<li><a href="%s">My account</a></li>', esc_url( wc_get_page_permalink( 'myaccount' ) ) );
			}
			asha_shop_page_links( array( 'wishlist' => 'Wishlist', 'track' => 'Track your order', 'faqs' => 'FAQs' ) );
			?>
		</ul>
	</nav>
</dialog>

<dialog class="searchbox" id="dlg-search" aria-label="Search">
	<form action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
		<label class="sr" for="q">Search products</label>
		<?php echo asha_shop_icon( 'search' ); // phpcs:ignore ?>
		<input id="q" type="search" name="s" placeholder="Search products…" autocomplete="off" required>
		<?php if ( function_exists( 'WC' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
		<button class="btn" type="submit">Search</button>
		<button class="hbtn" type="button" data-close aria-label="Close search"><?php echo asha_shop_icon( 'close' ); // phpcs:ignore ?></button>
	</form>
	<ul id="q-out" aria-live="polite"></ul>
</dialog>

<?php if ( function_exists( 'WC' ) ) : ?>
<dialog class="drawer right" id="dlg-cart" aria-label="Your cart">
	<div class="drawer-top"><h2>Your cart <small id="cart-n"></small></h2><button class="hbtn" type="button" data-close aria-label="Close cart"><?php echo asha_shop_icon( 'close' ); // phpcs:ignore ?></button></div>
	<div id="cart-body" class="cart-body" aria-live="polite"></div>
</dialog>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
