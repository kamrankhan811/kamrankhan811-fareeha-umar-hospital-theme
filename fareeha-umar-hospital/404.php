<?php
/**
 * Not found.
 *
 * @package FUH
 */

get_header();
get_template_part( 'template-parts/page-hero', null, array( 'title' => __( 'Page not found', 'fuh' ) ) );
?>
<div class="section">
	<div class="container empty-state narrow">
		<p><?php esc_html_e( 'The page you are looking for may have moved. Try one of these:', 'fuh' ); ?></p>
		<p class="btn-row center">
			<a class="btn btn-pink" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'fuh' ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'fuh' ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php esc_html_e( 'Call the hospital', 'fuh' ); ?></a>
		</p>
		<?php get_search_form(); ?>
	</div>
</div>
<?php
get_footer();
