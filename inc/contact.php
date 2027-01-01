<?php
defined( 'ABSPATH' ) || exit;

function asha_shop_contact_topics() {
	return array( 'Help choosing a product', 'My order', 'Return or damaged item', 'Bulk order', 'Something else' );
}

function asha_shop_contact_form() {
	$msg = array(
		'sent'  => array( 'ok', __( 'Thank you. Your message has been sent.', 'asha-shop' ) ),
		'check' => array( 'bad', __( 'Please fill in your name, a correct email and your message.', 'asha-shop' ) ),
		'wait'  => array( 'bad', __( 'You have sent several messages. Please wait one hour and try again.', 'asha-shop' ) ),
		'fail'  => array( 'bad', __( 'The message could not be sent. Please try again later.', 'asha-shop' ) ),
	);
	$s = isset( $_GET['asha_shop_msg'] ) ? sanitize_key( wp_unslash( $_GET['asha_shop_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();
	?>
	<form class="asha-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( isset( $msg[ $s ] ) ) : ?>
			<p class="note note-<?php echo esc_attr( $msg[ $s ][0] ); ?>" role="status"><?php echo esc_html( $msg[ $s ][1] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="asha_shop_contact">
		<?php // No nonce: cached pages would send an old one. The bot checks and the hourly limit protect this form. ?>
		<input type="hidden" name="asha_shop_ok" value="">
		<input type="hidden" name="asha_shop_back" value="<?php echo esc_url( get_permalink() ); ?>">
		<p class="asha-hp" aria-hidden="true"><label>Website <input type="text" name="asha_shop_site" tabindex="-1" autocomplete="off"></label></p>
		<p class="half"><label for="asha-n">Your name</label><input id="asha-n" name="asha_shop_name" required maxlength="80" autocomplete="name"></p>
		<p class="half"><label for="asha-p">Phone (optional)</label><input id="asha-p" name="asha_shop_phone" type="tel" maxlength="20" autocomplete="tel"></p>
		<p><label for="asha-t">What is it about?</label><select id="asha-t" name="asha_shop_topic"><?php foreach ( asha_shop_contact_topics() as $t ) { echo '<option>' . esc_html( $t ) . '</option>'; } ?></select></p>
		<p><label for="asha-e">Email</label><input id="asha-e" name="asha_shop_email" type="email" required maxlength="120" autocomplete="email"></p>
		<p><label for="asha-m">Message</label><textarea id="asha-m" name="asha_shop_message" rows="6" required maxlength="3000"></textarea></p>
		<p><button class="btn" type="submit">Send message</button></p>
	</form>
	<?php
	return ob_get_clean();
}

function asha_shop_contact_submit() {
	// phpcs:disable WordPress.Security.NonceVerification -- see the note in the form.
	$get  = fn( $k ) => isset( $_POST[ $k ] ) && is_string( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '';
	$back = wp_validate_redirect( esc_url_raw( $get( 'asha_shop_back' ) ), home_url( '/' ) );
	$back = $back ? $back : home_url( '/' );
	$go   = function ( $s ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'asha_shop_msg', $s, $back ) . '#contact-form' );
		exit;
	};
	if ( '' !== $get( 'asha_shop_site' ) || '' === $get( 'asha_shop_ok' ) ) {
		$go( 'fail' );
	}
	$name  = mb_substr( sanitize_text_field( $get( 'asha_shop_name' ) ), 0, 80 );
	$phone = mb_substr( sanitize_text_field( $get( 'asha_shop_phone' ) ), 0, 20 );
	$email = sanitize_email( $get( 'asha_shop_email' ) );
	$topic = sanitize_text_field( $get( 'asha_shop_topic' ) );
	$topic = in_array( $topic, asha_shop_contact_topics(), true ) ? $topic : 'Something else';
	$text  = mb_substr( sanitize_textarea_field( $get( 'asha_shop_message' ) ), 0, 3000 );
	// phpcs:enable
	if ( '' === $name || '' === $text || ! is_email( $email ) ) {
		$go( 'check' );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'asha_shop_c_' . md5( $ip . '|' . strtolower( $email ) );
	$n   = (int) get_transient( $key );
	if ( $n >= 4 ) {
		$go( 'wait' );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	$ok = wp_mail(
		asha_shop_opt( 'email' ) ? asha_shop_opt( 'email' ) : get_option( 'admin_email' ),
		'Website message: ' . $topic . ' (' . $name . ')',
		"Topic: $topic\nName: $name\nEmail: $email\nPhone: $phone\n\n$text\n",
		array( 'Reply-To: ' . $email )
	);
	$go( $ok ? 'sent' : 'fail' );
}
add_action( 'admin_post_asha_shop_contact', 'asha_shop_contact_submit' );
add_action( 'admin_post_nopriv_asha_shop_contact', 'asha_shop_contact_submit' );
