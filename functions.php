<?php
/**
 * Asha Shop theme.
 *
 * @package AshaShop
 */
defined( 'ABSPATH' ) || exit;

define( 'ASHA_SHOP_VERSION', '1.0.0' );
define( 'ASHA_SHOP_DIR', get_template_directory() );
define( 'ASHA_SHOP_URI', get_template_directory_uri() );

foreach ( array( 'helpers', 'setup', 'assets', 'customizer', 'content', 'shortcodes', 'contact', 'security', 'woocommerce', 'admin' ) as $asha_shop_file ) {
	require_once ASHA_SHOP_DIR . '/inc/' . $asha_shop_file . '.php';
}
