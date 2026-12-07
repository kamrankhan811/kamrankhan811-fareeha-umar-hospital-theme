<?php
/**
 * Homepage. Sections are template parts; the page's own block content
 * (editable in Gutenberg) appears after the hospital information.
 *
 * @package FUH
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/trust-indicators' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/leadership' );
get_template_part( 'template-parts/hospital-info', null, array( 'cards' => false ) );

if ( 'page' === get_option( 'show_on_front' ) ) {
	while ( have_posts() ) {
		the_post();
		if ( trim( get_the_content() ) ) {
			echo '<section class="section home-content"><div class="container entry-content narrow">';
			the_content();
			echo '</div></section>';
		}
	}
}

get_template_part( 'template-parts/appointment-band' );

get_footer();
