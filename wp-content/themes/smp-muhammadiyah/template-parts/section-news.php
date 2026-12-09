<?php
$news_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 7,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section class="latest-news" aria-labelledby="latest-news-title">
	<div class="latest-news__inner">
		<h2 id="latest-news-title" class="section-title"><?php echo esc_html( smp_mod( 'smp_news_title' ) ); ?></h2>

		<?php if ( $news_query->have_posts() ) : ?>
			<?php
			$n = 0;
			while ( $news_query->have_posts() ) :
				$news_query->the_post();
				++$n;

				if ( 1 === $n ) {
					echo '<div class="news-top">';
				}
				if ( 6 === $n ) {
					echo '<div class="news-bottom">';
				}

				$size = 'small';
				if ( 1 === $n ) {
					$size = 'featured';
				} elseif ( $n > 5 ) {
					$size = 'wide';
				}

				get_template_part( 'template-parts/news-card', 'overlay', array( 'size' => $size ) );

				if ( 5 === $n ) {
					echo '</div>';
				}
			endwhile;

			if ( 5 !== $n ) {
				echo '</div>';
			}
			wp_reset_postdata();
			?>

			<p class="latest-news__more">
				<a class="button" href="<?php echo esc_url( smp_news_url() ); ?>"><?php echo esc_html( smp_mod( 'smp_news_button' ) ); ?></a>
			</p>
		<?php else : ?>
			<p class="empty-note">Belum ada berita. Tambahkan lewat menu Posts di Dashboard.</p>
		<?php endif; ?>
	</div>
</section>
