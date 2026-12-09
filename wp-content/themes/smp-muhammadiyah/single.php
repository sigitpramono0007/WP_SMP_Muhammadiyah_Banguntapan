<?php
get_header();

while ( have_posts() ) :
	the_post();

	$current_id = get_the_ID();
	?>
	<article <?php post_class( 'single' ); ?>>
		<header class="single__head">
			<a class="back-link" href="<?php echo esc_url( smp_news_url() ); ?>">&larr; Kembali ke Berita</a>
			<h1 class="single__title"><?php the_title(); ?></h1>
			<time class="single__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="single__figure">
				<?php the_post_thumbnail( 'large', array( 'class' => 'single__image' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="single__content entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
endwhile;

$related_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $current_id ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
$categories   = wp_get_post_categories( $current_id );

if ( $categories ) {
	$related_args['category__in'] = $categories;
}

$related = new WP_Query( $related_args );

if ( ! $related->have_posts() && $categories ) {
	unset( $related_args['category__in'] );
	$related = new WP_Query( $related_args );
}

if ( $related->have_posts() ) :
	?>
	<section class="related" aria-labelledby="related-title">
		<div class="related__inner">
			<h2 id="related-title" class="section-title">Berita Terkait</h2>
			<div class="news-grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					get_template_part( 'template-parts/news-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
