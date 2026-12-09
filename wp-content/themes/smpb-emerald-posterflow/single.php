<?php
/** Isi berita (dengan sidebar bila diaktifkan). */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$smp_sb = smp_render_sidebar();
	?>
<main id="konten" class="smp-main">
	<?php if ( $smp_sb ) : ?><div class="smp-wrap smp-layout<?php echo esc_attr( smp_layout_class() ); ?>"><?php endif; ?>
	<article <?php post_class( $smp_sb ? 'smp-single smp-layout__main' : 'smp-wrap smp-single' ); ?>>
		<?php echo smp_render_back(); // phpcs:ignore ?>
		<h1 class="smp-single__title"><?php the_title(); ?></h1>
		<time class="smp-single__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
		<?php
		if ( has_post_thumbnail() ) :
			$smp_meta     = wp_get_attachment_metadata( get_post_thumbnail_id() );
			$smp_portrait = ! empty( $smp_meta['height'] ) && ! empty( $smp_meta['width'] ) && $smp_meta['height'] > $smp_meta['width'] * 1.05;
			?>
			<figure class="smp-single__img<?php echo $smp_portrait ? ' is-portrait' : ''; ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
		<?php endif; ?>
		<div class="smp-single__content"><?php the_content(); ?></div>
		<?php echo smp_render_share(); // phpcs:ignore ?>
	</article>
	<?php if ( $smp_sb ) : echo $smp_sb; ?></div><?php endif; // phpcs:ignore ?>
	<?php echo smp_render_related(); // phpcs:ignore ?>
</main>
	<?php
endwhile;
get_footer();
