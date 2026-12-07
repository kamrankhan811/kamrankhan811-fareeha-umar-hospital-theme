<?php
/**
 * Pink banner with title and breadcrumbs for inner pages.
 * $args['title'] overrides the title, $args['intro'] adds a line under it.
 *
 * @package FUH
 */

$fuh_title = isset( $args['title'] ) ? $args['title'] : ( is_singular() ? single_post_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) );
?>
<section class="page-hero">
	<div class="container">
		<?php fuh_breadcrumbs(); ?>
		<h1 class="page-title"><?php echo esc_html( $fuh_title ); ?></h1>
		<?php if ( ! empty( $args['intro'] ) ) : ?>
		<p class="page-intro"><?php echo esc_html( $args['intro'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
