<?php
get_header();
?>
<section class="news-archive">
	<header class="archive-header">
		<h1 class="archive-title">Hasil pencarian: <?php echo esc_html( get_search_query() ); ?></h1>
		<?php get_search_form(); ?>
	</header>
	<?php get_template_part( 'template-parts/news-list' ); ?>
</section>
<?php
get_footer();
