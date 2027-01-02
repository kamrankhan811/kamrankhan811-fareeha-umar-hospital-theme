<?php
/**
 * Achievement: PHC Regular (final) licence. Shown on the About page.
 *
 * @package FUH
 */

$fuh_lic = fuh_mod( 'phc_licence' );
if ( ! $fuh_lic ) {
	return;
}
?>
<section class="section achievement-section" aria-labelledby="achievement-title">
	<div class="container">
		<div class="achievement reveal">
			<figure class="achievement-cert">
				<a href="<?php echo esc_url( fuh_asset( 'images/phc-regular-licence.webp' ) ); ?>" target="_blank" rel="noopener">
					<img src="<?php echo esc_url( fuh_asset( 'images/phc-regular-licence-560.webp' ) ); ?>" srcset="<?php echo esc_url( fuh_asset( 'images/phc-regular-licence-560.webp' ) ); ?> 560w, <?php echo esc_url( fuh_asset( 'images/phc-regular-licence.webp' ) ); ?> 1000w" sizes="(max-width: 768px) 80vw, 360px" width="560" height="848" loading="lazy" alt="<?php echo esc_attr( sprintf( /* translators: %s: licence number */ __( 'Punjab Healthcare Commission Regular License certificate, RL No. %s', 'fuh' ), preg_replace( '/^RL No\.?\s*/i', '', $fuh_lic ) ) ); ?>">
				</a>
				<figcaption><?php esc_html_e( 'Tap to view the full certificate', 'fuh' ); ?></figcaption>
			</figure>
			<div class="achievement-body">
				<span class="achievement-eyebrow"><?php echo fuh_icon( 'award', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Our Proud Achievement', 'fuh' ); ?></span>
				<h2 id="achievement-title"><?php esc_html_e( 'First Private Hospital in District Lodhran With a PHC Final License', 'fuh' ); ?></h2>
				<p class="achievement-lead"><?php esc_html_e( 'Fareeha Umar Hospital & Maternity Home is the first private hospital in District Lodhran to receive the Regular (final) License from the Punjab Healthcare Commission.', 'fuh' ); ?></p>
				<p><?php esc_html_e( 'The Commission licenses us as a Private Healthcare Establishment to provide services as a Hospital. For our patients, it means care in a hospital that is registered, inspected and licensed by the Punjab Healthcare Commission.', 'fuh' ); ?></p>
				<ul class="achievement-facts">
					<li><span><?php esc_html_e( 'License', 'fuh' ); ?></span><strong><?php esc_html_e( 'Regular License', 'fuh' ); ?></strong></li>
					<li><span><?php esc_html_e( 'RL No.', 'fuh' ); ?></span><strong><?php echo esc_html( preg_replace( '/^RL No\.?\s*/i', '', $fuh_lic ) ); ?></strong></li>
					<li><span><?php esc_html_e( 'Issued under', 'fuh' ); ?></span><strong><?php esc_html_e( 'Section 16, PHC Act 2010', 'fuh' ); ?></strong></li>
					<li><span><?php esc_html_e( 'Valid up to', 'fuh' ); ?></span><strong><?php esc_html_e( '19 March 2029', 'fuh' ); ?></strong></li>
				</ul>
			</div>
		</div>
	</div>
</section>
