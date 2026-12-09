<?php
/** Hasil pencarian. */
defined( 'ABSPATH' ) || exit;
get_header();
echo '<main id="konten" class="smp-main">' . smp_render_berita_wrap( 'Hasil pencarian: ' . get_search_query() ) . '</main>'; // phpcs:ignore
get_footer();
