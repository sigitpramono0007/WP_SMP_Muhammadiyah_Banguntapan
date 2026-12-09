<?php
get_header();
?>
<section class="news-archive">
	<h1 class="screen-reader-text"><?php echo esc_html( single_post_title( '', false ) ? single_post_title( '', false ) : 'Berita' ); ?></h1>
	<?php get_template_part( 'template-parts/news-list' ); ?>
</section>
<?php
get_footer();
