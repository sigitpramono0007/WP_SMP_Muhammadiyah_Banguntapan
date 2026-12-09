<?php
/**
 * SMP Muhammadiyah Banguntapan – child theme Hello Elementor.
 */
defined( 'ABSPATH' ) || exit;

define( 'SMP_VERSION', '3.0.0' );
define( 'SMP_DIR', get_stylesheet_directory() );
define( 'SMP_URI', get_stylesheet_directory_uri() );

foreach ( array( 'setup', 'settings', 'cpt', 'blocks', 'layout', 'contact', 'seo', 'seed', 'features', 'popup' ) as $smp_file ) {
	require_once SMP_DIR . '/inc/' . $smp_file . '.php';
}

// Fitur slideshow & background login dimuat terpisah: bila berkas ini bermasalah, situs tetap berjalan seperti versi sebelumnya.
try {
	require_once SMP_DIR . '/inc/media-settings.php';
} catch ( \Throwable $smp_e ) {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( 'SMP media-settings gagal dimuat: ' . $smp_e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
}
