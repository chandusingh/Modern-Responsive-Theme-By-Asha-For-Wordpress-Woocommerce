<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'intro' => get_the_date() ) );
	?>
	<article <?php post_class( 'wrap prose' ); ?>>
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'large', array( 'loading' => 'eager' ) );
		}
		the_content();
		wp_link_pages();
		?>
	</article>
	<div class="wrap prose"><?php the_post_navigation( array( 'prev_text' => 'Older: %title', 'next_text' => 'Newer: %title' ) ); ?></div>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="wrap prose">';
		comments_template();
		echo '</div>';
	}
endwhile;
get_footer();
