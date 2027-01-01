<?php
defined( 'ABSPATH' ) || exit;
get_header();
$title = is_search() ? 'Results for “' . get_search_query( false ) . '”' : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : 'Blog' );
get_template_part( 'template-parts/page-head', null, array( 'title' => $title ) );
echo '<div class="wrap band">';
if ( have_posts() ) {
	echo '<div class="posts">';
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/post-card' );
	}
	echo '</div>';
	the_posts_pagination( array( 'prev_text' => 'Back', 'next_text' => 'Next' ) );
} else {
	echo '<p>Nothing here yet.</p><p><a class="btn" href="' . esc_url( asha_shop_shop_url() ) . '">Go to the shop</a></p>';
}
echo '</div>';
get_footer();
