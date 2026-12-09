<?php
/** Halaman Berita (arsip): grid 3 kolom + paginasi. */
defined( 'ABSPATH' ) || exit;
get_header();
echo '<main id="konten" class="smp-main">' . smp_render_berita_wrap() . '</main>'; // phpcs:ignore
get_footer();
