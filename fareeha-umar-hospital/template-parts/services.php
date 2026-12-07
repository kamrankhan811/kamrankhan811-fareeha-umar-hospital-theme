<?php
/**
 * Homepage services row.
 *
 * @package FUH
 */

$fuh_services = fuh_get_services( true );
if ( ! $fuh_services ) {
	$fuh_services = array_slice( fuh_get_services(), 0, 6 );
}
if ( ! $fuh_services ) {
	return;
}
$fuh_services_page = get_page_by_path( 'services' );
?>
<section class="section services-section" aria-labelledby="services-title">
	<div class="container">
		<header class="section-head reveal">
			<h2 id="services-title" class="section-title"><?php esc_html_e( 'Our Services', 'fuh' ); ?></h2>
			<p><?php esc_html_e( 'Comprehensive and specialized healthcare for women, children and the entire family.', 'fuh' ); ?></p>
		</header>
		<ul class="services-grid">
			<?php
			foreach ( $fuh_services as $fuh_i => $fuh_s ) {
				get_template_part( 'template-parts/service-card', null, array( 'post' => $fuh_s, 'index' => $fuh_i ) );
			}
			?>
		</ul>
		<?php if ( $fuh_services_page ) : ?>
		<p class="center"><a class="btn btn-outline" href="<?php echo esc_url( get_permalink( $fuh_services_page ) ); ?>"><?php esc_html_e( 'View all services', 'fuh' ); ?> <?php echo fuh_icon( 'arrow-right', 18 ); // phpcs:ignore ?></a></p>
		<?php endif; ?>
	</div>
</section>
