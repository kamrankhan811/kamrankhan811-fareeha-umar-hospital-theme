<?php
/**
 * Leadership + building photo.
 *
 * @package FUH
 */

$fuh_leaders = fuh_get_doctors( true );
?>
<section class="section leadership-section" aria-labelledby="leadership-title">
	<div class="container leadership-grid">
		<div class="leadership-main">
		<div class="leadership-panel">
			<h2 id="leadership-title" class="section-title left"><?php esc_html_e( 'Our Leadership', 'fuh' ); ?></h2>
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
					<h3><?php esc_html_e( 'OPD Timing', 'fuh' ); ?></h3>
					<p class="pill-pink"><?php echo fuh_opd_hours_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per slot. ?></p>
					<p class="muted"><?php echo esc_html( implode( ' · ', array_filter( array( fuh_mod( 'opd_days' ), fuh_mod( 'opd_closed' ) ) ) ) ); ?></p>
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
		</div>
		</div>
		<figure class="building reveal">
			<?php
			echo fuh_img( // phpcs:ignore
				(int) fuh_mod( 'building_image' ),
				'hospital-building-placeholder.webp',
				array(
					'alt'    => fuh_name() . ', Lodhran',
					'width'  => 520,
					'height' => 468,
				)
			);
			?>
		</figure>
	</div>
</section>
