<?php
/**
 * Site header.
 *
 * @package FUH
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#D81159">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'fuh' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( fuh_name() . ' – ' . __( 'Home', 'fuh' ) ); ?>">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo', 'alt' => fuh_name(), 'loading' => 'eager' ) );
			} else {
				echo fuh_logo_mark( 64 ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
				<span class="brand-text">
					<span class="brand-l1"><?php echo esc_html( fuh_mod( 'name_line1' ) ); ?></span>
					<span class="brand-l2"><?php echo esc_html( fuh_mod( 'name_line2' ) ); ?></span>
					<span class="brand-l3"><?php echo esc_html( fuh_mod( 'name_line3' ) ); ?></span>
				</span>
			<?php } ?>
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main menu', 'fuh' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'fuh_fallback_menu',
				)
			);
			?>
			<a class="btn btn-blue nav-cta" href="<?php echo esc_url( fuh_url( fuh_mod( 'hero_btn1_url' ) ) ); ?>"><?php echo fuh_icon( 'calendar-check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Book An Appointment', 'fuh' ); ?></a>
		</nav>

		<div class="header-actions">
			<a class="icon-btn call-btn" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Call the hospital', 'fuh' ); ?>"><?php echo fuh_icon( 'phone', 20 ); // phpcs:ignore ?></a>
			<button class="icon-btn nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'fuh' ); ?>">
				<?php echo fuh_icon( 'menu', 24, 'i-open' ) . fuh_icon( 'close', 24, 'i-close' ); // phpcs:ignore ?>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
