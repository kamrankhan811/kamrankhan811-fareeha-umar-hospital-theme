<?php
/**
 * Leadership, OPD timing, address and PHC licence.
 *
 * @package FUH
 */

$fuh_leaders = fuh_get_doctors( true );
?>
<section class="section leadership-section" aria-labelledby="leadership-title">
	<div class="container leadership-grid">
		<div class="leadership-main">
		<div class="leadership-panel">
			<h2 id="leadership-title" class="section-title"><?php esc_html_e( 'Our Leadership', 'fuh' ); ?></h2>
			<?php if ( $fuh_leaders ) : ?>
			<div class="leaders">
				<?php
				foreach ( $fuh_leaders as $fuh_l ) {
					get_template_part( 'template-parts/doctor-card', null, array( 'post' => $fuh_l ) );
				}
				?>
			</div>
			<?php else : ?>
			<p><?php esc_html_e( 'Add doctors under Doctors and tick “Show in Our Leadership”.', 'fuh' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="mini-cards">
			<div class="mini-card reveal">
				<span class="mini-icon"><?php echo fuh_icon( 'clock', 30 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php esc_html_e( 'OPD Timing', 'fuh' ); ?><?php echo fuh_mod( 'opd_days' ) ? ' (' . esc_html( fuh_mod( 'opd_days' ) ) . ')' : ''; ?></h3>
					<p class="pill-pink"><?php echo fuh_opd_hours_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per slot. ?></p>
					<?php if ( fuh_mod( 'opd_closed' ) ) : ?>
					<p class="muted"><?php echo esc_html( fuh_mod( 'opd_closed' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="mini-card reveal">
				<span class="mini-icon"><?php echo fuh_icon( 'map-pin', 30 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php esc_html_e( 'Address', 'fuh' ); ?></h3>
					<address><?php echo esc_html( fuh_mod( 'address' ) ); ?></address>
					<a class="text-link" href="<?php echo esc_url( fuh_mod( 'directions_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get Directions', 'fuh' ); ?> <?php echo fuh_icon( 'arrow-right', 16 ); // phpcs:ignore ?></a>
				</div>
			</div>
			<?php if ( fuh_mod( 'phc_licence' ) ) : ?>
			<div class="mini-card reveal">
				<span class="mini-icon"><?php echo fuh_icon( 'shield-check', 30 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php esc_html_e( 'PHC Licensed', 'fuh' ); ?></h3>
					<p><?php esc_html_e( 'Punjab Healthcare Commission', 'fuh' ); ?></p>
					<p><?php esc_html_e( 'Licence number:', 'fuh' ); ?> <strong><?php echo esc_html( fuh_mod( 'phc_licence' ) ); ?></strong></p>
				</div>
			</div>
			<?php endif; ?>
		</div>
		</div>
	</div>
</section>
