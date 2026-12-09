<section class="welcome" aria-labelledby="welcome-title">
	<h2 id="welcome-title" class="section-title"><?php echo esc_html( smp_mod( 'smp_welcome_title' ) ); ?></h2>
	<div class="welcome__grid">
		<div class="welcome__photo">
			<?php echo smp_image( 'smp_welcome_photo', 'avatar-placeholder.svg', 'large', array( 'alt' => 'Foto kepala sekolah' ) ); ?>
		</div>
		<div class="welcome__text">
			<?php echo wp_kses_post( wpautop( esc_html( smp_mod( 'smp_welcome_text' ) ) ) ); ?>
		</div>
	</div>
</section>
