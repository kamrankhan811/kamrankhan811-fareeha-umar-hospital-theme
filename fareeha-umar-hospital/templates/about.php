<?php
/**
 * Template Name: About
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'intro' => fuh_mod( 'tagline' ) ) );
	?>
	<div class="section">
		<div class="container split">
			<article class="entry-content"><?php the_content(); ?></article>
			<aside class="split-media">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large', array( 'class' => 'rounded-img' ) );
				} else {
					echo fuh_img( 0, 'consultation.webp', array( 'alt' => __( 'Consultation with a patient at Fareeha Umar Hospital', 'fuh' ), 'width' => 1200, 'height' => 675, 'class' => 'rounded-img' ) ); // phpcs:ignore
				}
				?>
				<div class="side-card">
					<h2><?php esc_html_e( 'At a glance', 'fuh' ); ?></h2>
					<ul class="check-list">
						<?php
						for ( $fuh_i = 1; $fuh_i <= 4; $fuh_i++ ) :
							if ( '' === trim( fuh_mod( "trust{$fuh_i}_title" ) ) ) {
								continue;
							}
							?>
						<li><?php echo fuh_icon( 'check', 18 ); // phpcs:ignore ?> <span><strong><?php echo esc_html( fuh_mod( "trust{$fuh_i}_title" ) ); ?></strong> – <?php echo esc_html( fuh_mod( "trust{$fuh_i}_text" ) ); ?></span></li>
						<?php endfor; ?>
					</ul>
				</div>
			</aside>
		</div>
	</div>
	<?php
	get_template_part( 'template-parts/achievement' );
	get_template_part( 'template-parts/leadership' );
endwhile;
get_footer();
