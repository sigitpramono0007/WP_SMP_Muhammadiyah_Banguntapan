<?php
/**
 * Helper tata letak: template PHP + deteksi halaman yang didesain dengan Elementor.
 *
 * Aturan: bila sebuah halaman sudah diedit memakai Elementor, isinya (the_content) yang
 * ditampilkan. Bila belum, template menampilkan bagian-bagian bawaan sekolah.
 */
defined( 'ABSPATH' ) || exit;

function smp_built_with_elementor( int $post_id = 0 ): bool {
	$post_id = $post_id ?: (int) get_queried_object_id();
	return $post_id && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Tampilkan satu halaman penuh.
 *
 * @param callable[] $sections Fungsi render bawaan (dipakai bila halaman belum memakai Elementor).
 * @param string     $wrap     Kelas tambahan untuk <main>.
 */
function smp_page( array $sections, string $wrap = '' ): void {
	get_header();
	echo '<main id="konten" class="smp-main ' . esc_attr( $wrap ) . '">';
	if ( is_singular() && smp_built_with_elementor() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		foreach ( $sections as $fn ) {
			echo call_user_func( $fn ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	echo '</main>';
	get_footer();
}

/** Grid kartu berita dari query utama + paginasi bernomor. */
function smp_render_loop(): string {
	ob_start();
	if ( have_posts() ) {
		echo '<div class="smp-cards">';
		while ( have_posts() ) {
			the_post();
			echo smp_card( get_the_ID() ); // phpcs:ignore
		}
		echo '</div>';
		$links = paginate_links( array( 'type' => 'array', 'prev_text' => 'Sebelumnya', 'next_text' => 'Berikutnya', 'mid_size' => 2 ) );
		if ( $links ) {
			echo '<nav class="smp-pagination" aria-label="Halaman berita">' . implode( '', $links ) . '</nav>'; // phpcs:ignore
		}
	} else {
		echo '<p>Belum ada berita.</p>';
	}
	return ob_get_clean();
}

function smp_render_berita_wrap( string $title = '' ): string {
	$h     = $title ? '<h1 class="smp-archive-title">' . esc_html( $title ) . '</h1>' : '<h1 class="screen-reader-text">Berita</h1>';
	$inner = $h . smp_render_kategori_filter() . smp_render_loop();
	$sb    = smp_render_sidebar();
	if ( $sb ) {
		return '<div class="smp-wrap smp-berita smp-layout' . smp_layout_class() . '"><div class="smp-layout__main">' . $inner . '</div>' . $sb . '</div>';
	}
	return '<div class="smp-wrap smp-berita">' . $inner . '</div>';
}

function smp_render_galeri_page(): string {
	return '<div class="smp-wrap smp-galeri-wrap"><div class="smp-galeri-box"><h1>Galeri Sekolah</h1>' . smp_render_galeri() . '</div></div>';
}
