<?php
/** Halaman umum / halaman buatan Elementor. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( smp_built_with_elementor() ) {
		echo '<main id="konten" class="smp-main smp-main--elementor">';
		the_content();
		echo '</main>';
	} else {
		$smp_sb = smp_render_sidebar();
		?>
<main id="konten" class="smp-main">
	<div class="smp-wrap<?php echo $smp_sb ? ' smp-layout' . esc_attr( smp_layout_class() ) : ''; ?>">
		<div class="smp-page<?php echo $smp_sb ? ' smp-layout__main' : ''; ?>"><h1><?php the_title(); ?></h1><div class="smp-page__content"><?php the_content(); ?></div></div>
		<?php echo $smp_sb; // phpcs:ignore ?>
	</div>
</main>
		<?php
	}
endwhile;
get_footer();
