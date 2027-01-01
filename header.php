<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if ( asha_shop_opt( 'announce' ) ) : ?>
<div class="topbar"><div class="wrap"><span><?php echo esc_html( asha_shop_opt( 'announce' ) ); ?></span>
	<?php if ( asha_shop_opt( 'phone' ) ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', asha_shop_opt( 'phone' ) ) ); ?>"><?php echo esc_html( asha_shop_opt( 'phone' ) ); ?></a><?php endif; ?>
</div></div>
<?php endif; ?>
<header class="head">
	<div class="wrap">
		<button class="hbtn only-m" type="button" data-open="menu" aria-label="Open menu"><?php echo asha_shop_icon( 'menu' ); // phpcs:ignore ?></button>
		<?php asha_shop_logo(); ?>
		<nav class="nav only-d" aria-label="Main"><?php get_template_part( 'template-parts/nav' ); ?></nav>
		<div class="tools">
			<button class="hbtn" type="button" data-open="search" aria-label="Search"><?php echo asha_shop_icon( 'search' ); // phpcs:ignore ?></button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<a class="hbtn only-d" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="My account"><?php echo asha_shop_icon( 'user' ); // phpcs:ignore ?></a>
				<?php if ( asha_shop_page_url( 'wishlist' ) ) : ?>
			<a class="hbtn only-d" href="<?php echo esc_url( asha_shop_page_url( 'wishlist' ) ); ?>" aria-label="Wishlist"><?php echo asha_shop_icon( 'heart' ); // phpcs:ignore ?><span class="dot" data-wish-count hidden></span></a>
				<?php endif; ?>
			<a class="hbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-open="cart" aria-label="Cart"><?php echo asha_shop_icon( 'cart' ); // phpcs:ignore ?><span class="dot" data-cart-count hidden></span></a>
			<?php endif; ?>
		</div>
	</div>
</header>
<main id="main">
