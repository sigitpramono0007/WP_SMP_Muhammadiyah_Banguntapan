<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMP_VERSION', '1.0.0' );

$smp_includes = array(
	'template-tags',
	'setup',
	'customizer',
	'post-types',
	'meta-boxes',
	'contact-form',
	'starter-content',
);

foreach ( $smp_includes as $smp_include ) {
	require_once get_template_directory() . '/inc/' . $smp_include . '.php';
}

unset( $smp_includes, $smp_include );
