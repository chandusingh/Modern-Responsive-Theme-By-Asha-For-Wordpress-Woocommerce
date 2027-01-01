<?php
/** Appearance > Asha Shop: creates the missing pages. Pages that exist are never changed. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', fn() => add_theme_page( 'Asha Shop', 'Asha Shop', 'manage_options', 'asha-shop', 'asha_shop_admin_page' ) );

add_action( 'admin_notices', function () {
	$s = get_current_screen();
	if ( ! $s || ! current_user_can( 'manage_options' ) || ! in_array( $s->id, array( 'themes', 'dashboard' ), true ) ) {
		return;
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<div class="notice notice-warning"><p><b>Asha Shop theme:</b> please install and activate WooCommerce.</p></div>';
	} elseif ( ! get_option( 'asha_shop_setup_done' ) ) {
		printf( '<div class="notice notice-info"><p><b>Asha Shop theme:</b> create your shop pages in one click. <a class="button button-primary" href="%s">Open setup</a></p></div>', esc_url( admin_url( 'themes.php?page=asha-shop' ) ) );
	}
} );

/** Any page for a key, in any status except trash. */
function asha_shop_any_page( $key ) {
	$slugs = asha_shop_page_slugs();
	foreach ( isset( $slugs[ $key ] ) ? $slugs[ $key ] : array() as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p && 'trash' !== $p->post_status ) {
			return $p;
		}
	}
	return null;
}

add_action( 'admin_post_asha_shop_setup', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.', 403 );
	}
	check_admin_referer( 'asha_shop_setup' );
	$log = array();
	foreach ( asha_shop_bundled_pages() as $key => $p ) {
		if ( asha_shop_any_page( $key ) ) {
			continue;
		}
		$id = wp_insert_post( wp_slash( array(
			'post_type'      => 'page',
			'post_status'    => $p['status'],
			'post_title'     => $p['title'],
			'post_name'      => $p['slug'],
			'post_excerpt'   => $p['intro'],
			'post_content'   => asha_shop_bundled_content( $key ),
			'comment_status' => 'closed',
		) ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$log[] = $p['title'] . ': ' . ( 'draft' === $p['status'] ? 'saved as draft. Read it, change it, then publish' : 'created' );
		}
	}
	update_option( 'asha_shop_setup_done', 1, false );
	asha_shop_page_id( '__reset' );
	set_transient( 'asha_shop_log', $log ? $log : array( 'You already have all pages. Nothing was changed.' ), 120 );
	wp_safe_redirect( admin_url( 'themes.php?page=asha-shop' ) );
	exit;
} );

function asha_shop_admin_page() {
	$log = get_transient( 'asha_shop_log' );
	delete_transient( 'asha_shop_log' );
	echo '<div class="wrap"><h1>Asha Shop</h1>';
	if ( $log ) {
		echo '<div class="notice notice-success"><p>' . implode( '<br>', array_map( 'esc_html', $log ) ) . '</p></div>';
	}
	echo '<h2>1. Pages</h2><p>This button creates only the missing pages. It never changes a page you already have. About, FAQs and policy pages are saved as <b>drafts</b>, because you must check the text for your own shop first.</p>';
	printf( '<form method="post" action="%s"><input type="hidden" name="action" value="asha_shop_setup">%s<p><button class="button button-primary">Create missing pages</button></p></form>', esc_url( admin_url( 'admin-post.php' ) ), wp_nonce_field( 'asha_shop_setup', '_wpnonce', true, false ) ); // phpcs:ignore
	echo '<table class="widefat striped" style="max-width:800px"><thead><tr><th>Page</th><th>Status</th><th></th></tr></thead><tbody>';
	foreach ( asha_shop_bundled_pages() as $key => $p ) {
		$page   = asha_shop_any_page( $key );
		$status = $page ? get_post_status_object( $page->post_status ) : null;
		printf(
			'<tr><td>%s</td><td>%s</td><td>%s</td></tr>',
			esc_html( $page ? $page->post_title : $p['title'] ),
			esc_html( $page ? ( $status ? $status->label : $page->post_status ) : 'Missing' ),
			$page ? '<a class="button button-small" href="' . esc_url( get_edit_post_link( $page->ID ) ) . '">Edit</a>' : ''
		); // phpcs:ignore
	}
	echo '</tbody></table>';
	printf( '<h2>2. Text, photos, phone and logo</h2><p>Change the home page text, contact details, social links and logo.</p><p><a class="button" href="%s">Open settings</a></p>', esc_url( admin_url( 'customize.php?autofocus[panel]=asha_shop' ) ) );
	echo '<h2>3. Featured product</h2><p>Open <b>Products</b> and click the star next to a product. The newest one gets a big place on the home page.</p>';
	echo '<p style="margin-top:32px;color:#646970">Designed &amp; developed by <a href="https://ashawebtechitsolutions.com/" target="_blank" rel="noopener">Asha WebTech IT Solution Private Limited</a></p></div>';
}
