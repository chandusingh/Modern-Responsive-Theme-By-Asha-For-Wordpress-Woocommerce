<?php
defined( 'ABSPATH' ) || exit;
if ( has_nav_menu( 'asha_shop_header' ) ) {
	wp_nav_menu( array( 'theme_location' => 'asha_shop_header', 'container' => false, 'depth' => 2 ) );
	return;
}
?>
<ul>
	<li class="menu-item-has-children"><a href="<?php echo esc_url( asha_shop_shop_url() ); ?>">Shop</a>
		<ul class="sub-menu">
			<?php foreach ( asha_shop_cats() as $c ) : ?>
			<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( asha_shop_short_name( $c->name ) ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( asha_shop_shop_url() ); ?>">See everything</a></li>
		</ul>
	</li>
	<?php
	asha_shop_page_links( array( 'about' => 'About' ) );
	if ( asha_shop_journal_url() && asha_shop_journal_posts( 1 ) ) {
		echo '<li><a href="' . esc_url( asha_shop_journal_url() ) . '">Blog</a></li>';
	}
	asha_shop_page_links( array( 'contact' => 'Contact' ) );
	?>
</ul>
