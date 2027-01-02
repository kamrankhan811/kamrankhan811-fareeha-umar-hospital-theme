<?php
/**
 * Contact form. Posts to admin-post.php (see inc/contact-form.php).
 *
 * @package FUH
 */

$fuh_sent    = isset( $_GET['msg'] ) && 'sent' === $_GET['msg']; // phpcs:ignore WordPress.Security.NonceVerification
$fuh_error   = isset( $_GET['msg_error'] ) ? sanitize_key( $_GET['msg_error'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$fuh_privacy = get_privacy_policy_url();
?>
<div class="appt-card" id="contact-form">
	<h2 class="appt-title"><?php echo fuh_icon( 'mail', 28 ); // phpcs:ignore ?> <?php esc_html_e( 'Send Us A Message', 'fuh' ); ?></h2>

	<?php if ( $fuh_sent ) : ?>
	<div class="notice notice-success" role="status"><?php echo fuh_icon( 'check-circle', 22 ); // phpcs:ignore ?> <span><?php esc_html_e( 'Thank you. Your message has been sent and our team will reply soon.', 'fuh' ); ?></span></div>
	<?php elseif ( $fuh_error ) : ?>
	<div class="notice notice-error" role="alert"><?php echo fuh_icon( 'alert', 22 ); // phpcs:ignore ?> <span><?php echo esc_html( fuh_contact_error_text( $fuh_error ) ); ?></span></div>
	<?php endif; ?>

	<form class="appt-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="fuh_contact">
		<input type="hidden" name="fuh_ts" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'fuh_contact', 'fuh_contact_nonce' ); ?>
		<p class="hp" aria-hidden="true"><label>Website <input type="text" name="fuh_website" tabindex="-1" autocomplete="off"></label></p>

		<div class="field">
			<label for="fuh_c_name"><?php esc_html_e( 'Your name', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<input id="fuh_c_name" name="fuh_c_name" type="text" required minlength="2" maxlength="80" autocomplete="name">
		</div>
		<div class="field">
			<label for="fuh_c_phone"><?php esc_html_e( 'Mobile number', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<input id="fuh_c_phone" name="fuh_c_phone" type="tel" required inputmode="tel" pattern="[0-9+\-\s]{10,16}" placeholder="03XX XXXXXXX" autocomplete="tel">
		</div>
		<div class="field">
			<label for="fuh_c_email"><?php esc_html_e( 'Email (optional)', 'fuh' ); ?></label>
			<input id="fuh_c_email" name="fuh_c_email" type="email" maxlength="120" autocomplete="email">
		</div>
		<div class="field">
			<label for="fuh_c_subject"><?php esc_html_e( 'Subject', 'fuh' ); ?></label>
			<input id="fuh_c_subject" name="fuh_c_subject" type="text" maxlength="120" placeholder="<?php esc_attr_e( 'e.g. Services, fees, directions', 'fuh' ); ?>">
		</div>
		<div class="field field-full">
			<label for="fuh_c_message"><?php esc_html_e( 'Message', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="fuh_c_message" name="fuh_c_message" rows="5" required maxlength="1500" placeholder="<?php esc_attr_e( 'How can we help? Please do not share detailed medical history or CNIC here.', 'fuh' ); ?>"></textarea>
		</div>
		<div class="field field-full consent">
			<label><input type="checkbox" name="fuh_c_consent" value="1" required>
				<?php esc_html_e( 'I agree that the hospital may call, WhatsApp or email me about this message.', 'fuh' ); ?>
				<?php if ( $fuh_privacy ) : ?>
					<a href="<?php echo esc_url( $fuh_privacy ); ?>"><?php esc_html_e( 'Privacy Policy', 'fuh' ); ?></a>
				<?php endif; ?>
			</label>
		</div>
		<?php if ( fuh_recaptcha_on() ) : ?>
		<?php fuh_recaptcha_script(); ?>
		<div class="field field-full captcha">
			<div class="g-recaptcha" data-sitekey="<?php echo esc_attr( fuh_mod( 'recaptcha_site' ) ); ?>"></div>
		</div>
		<?php endif; ?>
		<div class="field-full">
			<button class="btn btn-pink btn-lg btn-block" type="submit"><?php echo fuh_icon( 'send', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Send Message', 'fuh' ); ?></button>
			<p class="form-note"><?php echo fuh_icon( 'alert', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'For emergencies do not wait for a reply. Call the hospital directly or Rescue 1122.', 'fuh' ); ?></p>
		</div>
	</form>
</div>
