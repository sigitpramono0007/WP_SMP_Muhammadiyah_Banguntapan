<section class="hero">
	<?php
	echo smp_image(
		'smp_hero_image',
		'demo/hero.jpg',
		'full',
		array(
			'class'         => 'hero__image',
			'alt'           => '',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'sizes'         => '100vw',
		)
	);
	?>
	<div class="hero__inner">
		<p class="hero__kicker"><?php echo esc_html( smp_mod( 'smp_hero_kicker' ) ); ?></p>
		<h1 class="hero__title"><?php echo esc_html( smp_mod( 'smp_hero_title' ) ); ?></h1>
		<p class="hero__text"><?php echo esc_html( smp_mod( 'smp_hero_text' ) ); ?></p>
	</div>
</section>
