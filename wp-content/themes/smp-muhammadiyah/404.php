<?php
get_header();
?>
<section class="page-wrap page-wrap--center">
	<h1 class="page-title">Halaman tidak ditemukan</h1>
	<p>Alamat yang Anda buka tidak tersedia atau sudah dipindahkan. Coba cari dengan kata kunci lain.</p>
	<?php get_search_form(); ?>
	<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a></p>
</section>
<?php
get_footer();
