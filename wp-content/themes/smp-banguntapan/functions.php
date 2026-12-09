<?php
/**
 * SMP Muhammadiyah Banguntapan – block theme.
 */
defined( 'ABSPATH' ) || exit;

define( 'SMP_VERSION', '1.0.0' );
define( 'SMP_DIR', get_template_directory() );
define( 'SMP_URI', get_template_directory_uri() );

foreach ( array( 'setup', 'settings', 'cpt', 'blocks', 'contact', 'seo', 'seed' ) as $smp_file ) {
	require_once SMP_DIR . '/inc/' . $smp_file . '.php';
}
