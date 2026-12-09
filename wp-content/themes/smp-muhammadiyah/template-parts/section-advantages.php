<?php
$extra_tags = smp_split_list( smp_mod( 'smp_extra_tags' ) );
$faith_tags = smp_split_list( smp_mod( 'smp_faith_tags' ) );
?>
<section class="advantages" aria-labelledby="advantages-title">
	<p class="eyebrow"><?php echo esc_html( smp_mod( 'smp_adv_eyebrow' ) ); ?></p>
	<h2 id="advantages-title" class="advantages__title"><?php echo nl2br( esc_html( smp_mod( 'smp_adv_title' ) ) ); ?></h2>

	<div class="advantages__grid">
		<article class="adv-card adv-card--curriculum">
			<?php
			echo smp_image(
				'smp_curriculum_image',
				'demo/kurikulum.jpg',
				'large',
				array(
					'class' => 'adv-card__bg',
					'alt'   => '',
				)
			);
			?>
			<div class="adv-card__content">
				<h3><?php echo esc_html( smp_mod( 'smp_curriculum_title' ) ); ?></h3>
				<p><?php echo esc_html( smp_mod( 'smp_curriculum_text' ) ); ?></p>
			</div>
		</article>

		<div class="advantages__side">
			<article class="adv-card adv-card--extra">
				<div class="adv-card__text">
					<h3><?php echo esc_html( smp_mod( 'smp_extra_title' ) ); ?></h3>
					<?php if ( $extra_tags ) : ?>
						<ul class="pill-list">
							<?php foreach ( $extra_tags as $tag ) : ?>
								<li><?php echo esc_html( $tag ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<div class="adv-card__photos">
					<?php echo smp_image( 'smp_extra_image_1', 'demo/ekskul-1.jpg', 'medium_large', array( 'alt' => '' ) ); ?>
					<?php echo smp_image( 'smp_extra_image_2', 'demo/ekskul-2.jpg', 'medium_large', array( 'alt' => '' ) ); ?>
				</div>
			</article>

			<article class="faith">
				<h3><?php echo esc_html( smp_mod( 'smp_faith_title' ) ); ?></h3>
				<p><?php echo esc_html( smp_mod( 'smp_faith_text' ) ); ?></p>
				<?php if ( $faith_tags ) : ?>
					<ul class="dot-list">
						<?php foreach ( $faith_tags as $tag ) : ?>
							<li><?php echo esc_html( $tag ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>
