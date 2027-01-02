<?php
/**
 * Template Name: Contact
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero' );
	?>
	<div class="section">
		<div class="container">
			<div class="contact-cards">
				<a class="contact-card" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo fuh_icon( 'phone', 30 ); // phpcs:ignore ?><span class="contact-card-text"><strong><?php esc_html_e( 'Call / Emergency', 'fuh' ); ?></strong><span><?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></span></span></a>
				<?php if ( fuh_mod( 'phone_secondary' ) ) : ?>
				<a class="contact-card" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_secondary' ) ) ); ?>"><?php echo fuh_icon( 'phone', 30 ); // phpcs:ignore ?><span class="contact-card-text"><strong><?php esc_html_e( 'Additional phone', 'fuh' ); ?></strong><span><?php echo esc_html( fuh_mod( 'phone_secondary' ) ); ?></span></span></a>
				<?php endif; ?>
				<?php if ( fuh_mod( 'whatsapp' ) ) : ?>
				<a class="contact-card" href="<?php echo esc_url( fuh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo fuh_icon( 'whatsapp', 30 ); // phpcs:ignore ?><span class="contact-card-text"><strong>WhatsApp</strong><span><?php echo esc_html( fuh_mod( 'whatsapp' ) ); ?></span></span></a>
				<?php endif; ?>
				<?php if ( fuh_mod( 'email' ) ) : ?>
				<a class="contact-card" href="mailto:<?php echo esc_attr( antispambot( fuh_mod( 'email' ) ) ); ?>"><?php echo fuh_icon( 'mail', 30 ); // phpcs:ignore ?><span class="contact-card-text"><strong><?php esc_html_e( 'Email', 'fuh' ); ?></strong><span><?php echo esc_html( antispambot( fuh_mod( 'email' ) ) ); ?></span></span></a>
				<?php endif; ?>
			</div>
			<div class="appt-grid">
				<div class="entry-content"><?php the_content(); ?></div>
				<div><?php get_template_part( 'template-parts/appointment-form' ); ?></div>
			</div>
		</div>
	</div>
	<?php
	get_template_part( 'template-parts/hospital-info' );
endwhile;
get_footer();
