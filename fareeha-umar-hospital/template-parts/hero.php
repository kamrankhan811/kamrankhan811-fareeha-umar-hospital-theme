<?php
/**
 * Homepage hero slider.
 * Slide 1 = "Hero banner" settings (holds the page H1). Slides 2–3 = "Hero slider" settings.
 *
 * @package FUH
 */

$fuh_points = array_filter( array_map( 'trim', explode( "\n", (string) fuh_mod( 'hero_points' ) ) ) );
$fuh_extra  = array();
foreach ( array( 2 => 'consultation.webp', 3 => 'dr-fareeha-umar.webp' ) as $fuh_n => $fuh_fallback ) {
	if ( fuh_mod( "slide{$fuh_n}_title" ) ) {
		$fuh_extra[ $fuh_n ] = $fuh_fallback;
	}
}
$fuh_total = 1 + count( $fuh_extra );
$fuh_btn2  = '<a class="btn btn-outline btn-lg" href="' . esc_url( fuh_url( fuh_mod( 'hero_btn2_url' ) ) ) . '">' . fuh_icon( 'phone', 20 ) . ' ' . esc_html( fuh_mod( 'hero_btn2_label' ) ) . '</a>';
?>
<section class="hero" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'fuh' ); ?>">
	<div class="container hero-slides" data-slider>
		<div class="slide is-active" role="group" aria-roledescription="slide" aria-label="1 / <?php echo (int) $fuh_total; ?>">
			<div class="hero-grid">
				<div class="hero-copy">
					<p class="eyebrow"><?php echo esc_html( fuh_mod( 'hero_eyebrow' ) ); ?></p>
					<h1 class="hero-title">
						<span class="hero-name"><?php echo esc_html( fuh_mod( 'name_line1' ) ); ?></span>
						<span class="hero-sub"><?php echo esc_html( fuh_mod( 'name_line2' ) ); ?></span>
						<span class="hero-city"><?php echo esc_html( fuh_mod( 'name_line3' ) ); ?></span>
					</h1>
					<p class="hero-heading"><?php echo fuh_kses_inline( fuh_mod( 'hero_heading' ) ); // phpcs:ignore ?></p>
					<?php if ( $fuh_points ) : ?>
					<ul class="hero-points">
						<?php foreach ( $fuh_points as $fuh_p ) : ?>
						<li><?php echo fuh_icon( 'check', 20 ); // phpcs:ignore ?><span><?php echo esc_html( $fuh_p ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php else : ?>
					<p class="hero-text"><?php echo esc_html( fuh_mod( 'hero_text' ) ); ?></p>
					<?php endif; ?>
					<div class="btn-row">
						<a class="btn btn-pink btn-lg" href="<?php echo esc_url( fuh_url( fuh_mod( 'hero_btn1_url' ) ) ); ?>"><?php echo fuh_icon( 'calendar-check', 20 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'hero_btn1_label' ) ); ?></a>
						<?php echo $fuh_btn2; // phpcs:ignore -- escaped above ?>
					</div>
				</div>
				<div class="hero-media">
					<?php
					echo fuh_img( // phpcs:ignore
						(int) fuh_mod( 'hero_image' ),
						'hero-maternity-care.webp',
						array(
							'alt'           => __( 'Consultant gynecologist performing a pregnancy ultrasound at Fareeha Umar Hospital, Lodhran', 'fuh' ),
							'width'         => 1200,
							'height'        => 675,
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'class'         => 'hero-img',
						)
					);
					?>
				</div>
			</div>
		</div>

		<?php
		$fuh_i = 1;
		foreach ( $fuh_extra as $fuh_n => $fuh_fallback ) :
			$fuh_i++;
			?>
		<div class="slide" role="group" aria-roledescription="slide" aria-label="<?php echo (int) $fuh_i . ' / ' . (int) $fuh_total; ?>" aria-hidden="true" inert>
			<div class="hero-grid">
				<div class="hero-copy">
					<?php if ( fuh_mod( "slide{$fuh_n}_eyebrow" ) ) : ?>
					<p class="eyebrow"><?php echo esc_html( fuh_mod( "slide{$fuh_n}_eyebrow" ) ); ?></p>
					<?php endif; ?>
					<h2 class="hero-title slide-title"><?php echo esc_html( fuh_mod( "slide{$fuh_n}_title" ) ); ?></h2>
					<p class="hero-text"><?php echo esc_html( fuh_mod( "slide{$fuh_n}_text" ) ); ?></p>
					<div class="btn-row">
						<?php if ( fuh_mod( "slide{$fuh_n}_btn_label" ) ) : ?>
						<a class="btn btn-pink btn-lg" href="<?php echo esc_url( fuh_url( fuh_mod( "slide{$fuh_n}_btn_url" ) ) ); ?>"><?php echo fuh_icon( 'calendar-check', 20 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( "slide{$fuh_n}_btn_label" ) ); ?></a>
						<?php endif; ?>
						<?php echo $fuh_btn2; // phpcs:ignore -- escaped above ?>
					</div>
				</div>
				<div class="hero-media">
					<?php
					echo fuh_img( // phpcs:ignore
						(int) fuh_mod( "slide{$fuh_n}_image" ),
						$fuh_fallback,
						array(
							'alt'    => fuh_mod( "slide{$fuh_n}_title" ),
							'width'  => 3 === $fuh_n ? 600 : 1200,
							'height' => 3 === $fuh_n ? 800 : 675,
							'class'  => 3 === $fuh_n ? 'hero-img hero-img-top' : 'hero-img',
						)
					);
					?>
				</div>
			</div>
		</div>
		<?php endforeach; ?>

		<?php if ( $fuh_total > 1 ) : ?>
		<div class="slider-controls">
			<button class="slider-arrow" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous slide', 'fuh' ); ?>"><?php echo fuh_icon( 'chevron-right', 22, 'flip' ); // phpcs:ignore ?></button>
			<div class="slider-dots">
				<?php for ( $fuh_d = 1; $fuh_d <= $fuh_total; $fuh_d++ ) : ?>
				<button type="button" data-dot="<?php echo (int) ( $fuh_d - 1 ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d slide number */ __( 'Go to slide %d', 'fuh' ), $fuh_d ) ); ?>" <?php echo 1 === $fuh_d ? 'aria-current="true"' : ''; ?>></button>
				<?php endfor; ?>
			</div>
			<button class="slider-arrow" type="button" data-next aria-label="<?php esc_attr_e( 'Next slide', 'fuh' ); ?>"><?php echo fuh_icon( 'chevron-right', 22 ); // phpcs:ignore ?></button>
		</div>
		<?php endif; ?>
	</div>
</section>
