<?php
defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
if ( have_comments() ) {
	echo '<h2>Comments</h2><ol class="comments">';
	wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 0 ) );
	echo '</ol>';
	the_comments_navigation();
}
comment_form();
