<?php
/**
 * OPD timings, availability, address and map.
 *
 * @package FUH
 */

$fuh_show_map   = isset( $args['map'] ) ? $args['map'] : true;
$fuh_show_cards = isset( $args['cards'] ) ? $args['cards'] : true;
?>
<section class="section info-section" aria-label="<?php esc_attr_e( 'OPD timings and location', 'fuh' ); ?>">
	<div class="container">
		<?php if ( $fuh_show_cards ) : ?>
		<div class="info-cards">
			<div class="info-card reveal">
				<span class="info-icon"><?php echo fuh_icon( 'heart-pulse', 34 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php echo esc_html( sprintf( /* translators: %s: availability, e.g. 24/7 */ __( 'Emergency %s', 'fuh' ), fuh_mod( 'availability' ) ) ); ?></h3>
					<p><a class="pill-pink" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a></p>
					<p class="muted"><?php esc_html_e( 'Ambulance in Punjab: Rescue 1122', 'fuh' ); ?></p>
				</div>
			</div>
			<div class="info-card reveal">
				<span class="info-icon blue"><?php echo fuh_icon( 'clock', 34 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php echo esc_html( __( 'OPD Timings', 'fuh' ) . ( fuh_mod( 'opd_days' ) ? ' (' . fuh_mod( 'opd_days' ) . ')' : '' ) ); ?></h3>
					<p class="pill-blue"><?php echo fuh_opd_hours_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per slot. ?></p>
					<?php if ( fuh_mod( 'opd_closed' ) ) : ?><p class="muted"><?php echo esc_html( fuh_mod( 'opd_closed' ) ); ?></p><?php endif; ?>
				</div>
			</div>
			<div class="info-card reveal">
				<span class="info-icon"><?php echo fuh_icon( 'map-pin', 34 ); // phpcs:ignore ?></span>
				<div>
					<h3><?php esc_html_e( 'Address', 'fuh' ); ?></h3>
					<address><?php echo esc_html( fuh_mod( 'address' ) ); ?></address>
					<a class="text-link" href="<?php echo esc_url( fuh_mod( 'directions_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get Directions', 'fuh' ); ?> <?php echo fuh_icon( 'arrow-right', 16 ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>
		<?php endif; ?>
		<?php if ( $fuh_show_map && fuh_mod( 'map_embed' ) ) : ?>
		<h2 class="section-title map-title reveal"><?php esc_html_e( 'Find Us On Google Maps', 'fuh' ); ?></h2>
		<div class="map-wrap reveal">
			<iframe title="<?php echo esc_attr( fuh_name() . ' – ' . __( 'map', 'fuh' ) ); ?>" src="<?php echo esc_url( fuh_mod( 'map_embed' ) ); ?>" width="1200" height="380" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
		<?php endif; ?>
	</div>
</section>
