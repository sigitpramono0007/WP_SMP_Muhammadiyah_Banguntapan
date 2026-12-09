<?php if ( have_posts() ) : ?>
	<div class="news-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/news-card' );
		endwhile;
		?>
	</div>
	<?php
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => '&larr;<span class="screen-reader-text"> Sebelumnya</span>',
			'next_text'          => '<span class="screen-reader-text">Berikutnya </span>&rarr;',
			'screen_reader_text' => 'Navigasi halaman berita',
		)
	);
	?>
<?php else : ?>
	<p class="empty-note">Belum ada berita yang dapat ditampilkan.</p>
<?php endif; ?>
