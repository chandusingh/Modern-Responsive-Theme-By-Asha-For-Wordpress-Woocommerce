<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'asha-shop', ASHA_SHOP_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 1000,
			'product_grid'          => array( 'default_rows' => 5, 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 4 ),
		)
	);
	register_nav_menus(
		array(
			'asha_shop_header' => __( 'Header menu (leave empty for the automatic menu)', 'asha-shop' ),
		)
	);
} );

/* Pages can have a short intro. It is shown under the page title. */
add_action( 'init', fn() => add_post_type_support( 'page', 'excerpt' ) );

if ( ! isset( $content_width ) ) {
	$content_width = 760;
}

add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '…' );

foreach ( array( 'save_post_page', 'deleted_post', 'trashed_post' ) as $asha_shop_hook ) {
	add_action( $asha_shop_hook, fn() => asha_shop_page_id( '__reset' ) );
}
