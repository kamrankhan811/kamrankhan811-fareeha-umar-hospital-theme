<?php
/**
 * Four trust indicators under the hero.
 *
 * @package FUH
 */

?>
<section class="trust" aria-label="<?php esc_attr_e( 'Why patients trust us', 'fuh' ); ?>">
	<div class="container">
		<ul class="trust-bar">
			<?php for ( $fuh_i = 1; $fuh_i <= 4; $fuh_i++ ) : ?>
				<?php
				$fuh_t = fuh_mod( "trust{$fuh_i}_title" );
				if ( ! $fuh_t ) {
					continue;
				}
				?>
			<li class="trust-item reveal">
				<span class="trust-icon"><?php echo fuh_icon( fuh_mod( "trust{$fuh_i}_icon" ), 30 ); // phpcs:ignore ?></span>
				<span>
					<strong><?php echo esc_html( $fuh_t ); ?></strong>
					<small><?php echo esc_html( fuh_mod( "trust{$fuh_i}_text" ) ); ?></small>
				</span>
			</li>
			<?php endfor; ?>
		</ul>
	</div>
</section>
