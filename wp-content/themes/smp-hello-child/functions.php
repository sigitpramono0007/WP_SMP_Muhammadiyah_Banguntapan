<?php
/**
 * SMP Muhammadiyah Banguntapan – child theme Hello Elementor.
 */
defined( 'ABSPATH' ) || exit;

define( 'SMP_VERSION', '2.2.2' );
define( 'SMP_DIR', get_stylesheet_directory() );
define( 'SMP_URI', get_stylesheet_directory_uri() );

foreach ( array( 'setup', 'settings', 'cpt', 'blocks', 'layout', 'contact', 'seo', 'seed', 'features' ) as $smp_file ) {
	require_once SMP_DIR . '/inc/' . $smp_file . '.php';
}
