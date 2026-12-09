<?php
defined( 'ABSPATH' ) || exit;
get_header();
echo '<main id="konten" class="smp-main">' . smp_render_berita_wrap( wp_strip_all_tags( get_the_archive_title() ) ) . '</main>'; // phpcs:ignore
get_footer();
