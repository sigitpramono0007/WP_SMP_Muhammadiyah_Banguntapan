<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 320,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'Menu Utama',
			'footer'  => 'Menu Footer (Jelajahi)',
		)
	);

	add_image_size( 'smp-card', 820, 666, true );
	add_image_size( 'smp-staff', 640, 524, true );

	add_theme_support( 'starter-content', smp_starter_content() );
}
add_action( 'after_setup_theme', 'smp_setup' );

function smp_content_width() {
	$GLOBALS['content_width'] = 1180;
}
add_action( 'after_setup_theme', 'smp_content_width', 0 );

function smp_google_fonts_url() {
	if ( ! apply_filters( 'smp_use_google_fonts', true ) ) {
		return '';
	}

	return 'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,600;0,700;1,400&family=Open+Sans:wght@600;700&display=swap';
}

function smp_enqueue_assets() {
	$fonts = smp_google_fonts_url();
	$deps  = array();

	if ( $fonts ) {
		wp_enqueue_style( 'smp-google-fonts', $fonts, array(), null );
		$deps[] = 'smp-google-fonts';
	}

	wp_enqueue_style( 'smp-main', get_theme_file_uri( 'assets/css/main.css' ), $deps, SMP_VERSION );

	wp_enqueue_script(
		'smp-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		SMP_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'smp_enqueue_assets' );

function smp_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && smp_google_fonts_url() ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'smp_resource_hints', 10, 2 );

function smp_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() || $query->is_archive() || $query->is_search() ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'smp_posts_per_page' );

function smp_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'smp_excerpt_more' );

function smp_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'smp_excerpt_length' );

function smp_meta_description() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$description = '';

	if ( is_singular() ) {
		$description = wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) );
	}

	if ( '' === $description ) {
		$description = get_bloginfo( 'description' );
	}

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'smp_meta_description', 1 );
