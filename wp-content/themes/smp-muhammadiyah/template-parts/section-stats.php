<section class="stats" aria-label="Sekilas sekolah">
	<ul class="stats__list">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<?php
			$number = smp_mod( "smp_stat_{$i}_number" );
			$label  = smp_mod( "smp_stat_{$i}_label" );
			if ( '' === $number && '' === $label ) {
				continue;
			}
			?>
			<li class="stats__item">
				<span class="stats__number"><?php echo esc_html( $number ); ?></span>
				<span class="stats__label"><?php echo esc_html( $label ); ?></span>
			</li>
		<?php endfor; ?>
	</ul>
</section>
