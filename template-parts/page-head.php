<?php
defined( 'ABSPATH' ) || exit;
$asha_shop_t = html_entity_decode( isset( $args['title'] ) ? $args['title'] : get_the_title(), ENT_QUOTES, 'UTF-8' );
?>
<header class="phead"><div class="wrap">
	<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span aria-hidden="true">/</span> <?php echo esc_html( $asha_shop_t ); ?></nav>
	<h1><?php echo esc_html( $asha_shop_t ); ?></h1>
	<?php if ( ! empty( $args['intro'] ) ) : ?><p><?php echo esc_html( $args['intro'] ); ?></p><?php endif; ?>
	<?php if ( ! empty( $args['date'] ) ) : ?><p class="updated">Last updated: <?php echo esc_html( $args['date'] ); ?></p><?php endif; ?>
</div></header>
