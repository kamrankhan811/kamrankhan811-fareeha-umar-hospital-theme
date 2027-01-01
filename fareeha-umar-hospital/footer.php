<?php
/**
 * Site footer.
 *
 * @package FUH
 */

$fuh_email = fuh_mod( 'email' );
$fuh_host  = wp_parse_url( home_url(), PHP_URL_HOST );
?>
</main>

<footer class="site-footer">
	<svg class="footer-wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40c240-40 480-40 720-10s480 30 720-10v40H0z" fill="currentColor"/></svg>
	<div class="container footer-grid">
		<div class="footer-brand">
			<a class="brand brand-light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo fuh_logo_mark( 60 ); // phpcs:ignore ?>
				<span class="brand-text">
					<span class="brand-l1"><?php echo esc_html( fuh_mod( 'name_line1' ) ); ?></span>
					<span class="brand-l2"><?php echo esc_html( fuh_mod( 'name_line2' ) ); ?></span>
					<span class="brand-l3"><?php echo esc_html( fuh_mod( 'name_line3' ) ); ?></span>
				</span>
			</a>
			<?php if ( fuh_mod( 'map_embed' ) ) : ?>
			<div class="footer-map">
				<iframe title="<?php echo esc_attr( fuh_name() . ' – ' . __( 'location map', 'fuh' ) ); ?>" src="<?php echo esc_url( fuh_mod( 'map_embed' ) ); ?>" width="400" height="170" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
			<?php endif; ?>
			<p><?php echo esc_html( fuh_mod( 'footer_about' ) ); ?></p>
			<?php if ( fuh_mod( 'phc_licence' ) ) : ?>
			<p class="footer-licence"><?php echo fuh_icon( 'shield-check', 18 ); // phpcs:ignore ?> <?php echo esc_html( sprintf( /* translators: %s: licence number */ __( 'PHC Licence: %s', 'fuh' ), fuh_mod( 'phc_licence' ) ) ); ?></p>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Quick Links', 'fuh' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'footer' ) ? 'footer' : 'primary',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => 'fuh_fallback_menu',
				)
			);
			?>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Contact Us', 'fuh' ); ?></h2>
			<ul class="footer-contact">
				<li><?php echo fuh_icon( 'phone', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a></li>
				<?php if ( fuh_mod( 'phone_secondary' ) ) : ?>
				<li><?php echo fuh_icon( 'phone', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_secondary' ) ) ); ?>"><?php echo esc_html( fuh_mod( 'phone_secondary' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( fuh_mod( 'whatsapp' ) ) : ?>
				<li><?php echo fuh_icon( 'whatsapp', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( fuh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( fuh_mod( 'whatsapp' ) ); ?> (WhatsApp)</a></li>
				<?php endif; ?>
				<?php if ( $fuh_email ) : ?>
				<li><?php echo fuh_icon( 'mail', 18 ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( $fuh_email ) ); ?>"><?php echo esc_html( antispambot( $fuh_email ) ); ?></a></li>
				<?php endif; ?>
				<li><?php echo fuh_icon( 'globe', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( preg_replace( '/^www\./', '', $fuh_host ) ); ?></a></li>
				<li><?php echo fuh_icon( 'map-pin', 18 ); // phpcs:ignore ?><span><?php echo esc_html( fuh_mod( 'address' ) ); ?></span></li>
			</ul>
		</div>

		<div>
			<h2 class="footer-title"><?php esc_html_e( 'Follow Us', 'fuh' ); ?></h2>
			<?php $fuh_socials = fuh_socials(); ?>
			<?php if ( $fuh_socials ) : ?>
			<ul class="social-links">
				<?php foreach ( $fuh_socials as $fuh_key => $fuh_s ) : ?>
				<li><a href="<?php echo esc_url( $fuh_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $fuh_s['label'] ); ?>"><?php echo fuh_icon( $fuh_key, 20 ); // phpcs:ignore ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<div class="footer-hours">
				<p><strong><?php esc_html_e( 'OPD', 'fuh' ); ?> (<?php echo esc_html( fuh_mod( 'opd_days' ) ); ?>):</strong><br><?php echo fuh_opd_hours_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per slot. ?></p>
				<p><strong><?php esc_html_e( 'Emergency', 'fuh' ); ?>:</strong> <?php echo esc_html( fuh_mod( 'availability' ) ); ?></p>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<p class="copyright"><?php echo esc_html( fuh_copyright() ); ?>
			<?php
			$fuh_privacy = get_privacy_policy_url();
			if ( $fuh_privacy ) {
				echo ' · <a href="' . esc_url( $fuh_privacy ) . '">' . esc_html__( 'Privacy Policy', 'fuh' ) . '</a>';
			}
			?>
			</p>
		</div>
	</div>
</footer>

<?php if ( fuh_mod( 'show_whatsapp' ) && fuh_mod( 'whatsapp' ) ) : ?>
<a class="whatsapp-float" href="<?php echo esc_url( fuh_whatsapp_url( __( 'Assalam o Alaikum, I would like information about an appointment.', 'fuh' ) ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'fuh' ); ?>">
	<?php echo fuh_icon( 'whatsapp', 30 ); // phpcs:ignore ?>
</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
