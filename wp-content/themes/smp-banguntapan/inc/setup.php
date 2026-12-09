<?php
defined( 'ABSPATH' ) || exit;

/** Fitur theme, menu, ukuran gambar. */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'smp-banguntapan', SMP_DIR . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'menus' ); // memunculkan Appearance → Menus pada block theme
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'smp-hero', 1920, 800, true );
	register_nav_menus( array( 'primary' => 'Menu Utama' ) );
	add_editor_style( 'assets/css/main.css' );
} );

function smp_fonts_url(): string {
	return 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&family=Open+Sans:wght@600&display=swap';
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'smp-fonts', smp_fonts_url(), array(), null );
	wp_enqueue_style( 'smp-main', SMP_URI . '/assets/css/main.css', array(), SMP_VERSION );
	wp_enqueue_script( 'smp-main', SMP_URI . '/assets/js/main.js', array(), SMP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '…' );

/** Penanda menu aktif: "Berita" aktif juga saat membuka artikel/kategori. */
add_filter( 'nav_menu_css_class', function ( $classes, $item ) {
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page && (int) $item->object_id === $posts_page && ( is_singular( 'post' ) || is_category() ) ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}, 10, 2 );
add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}, 10, 2 );

/** Tautan menu cadangan bila Menu Utama belum dibuat. */
function smp_default_links(): array {
	return array(
		array( 'Beranda', home_url( '/' ), is_front_page() ),
		array( 'Profil', home_url( '/profil/' ), is_page( 'profil' ) ),
		array( 'Galeri', home_url( '/galeri/' ), is_page( 'galeri' ) ),
		array( 'Berita', home_url( '/berita/' ), is_home() || is_singular( 'post' ) || is_category() ),
		array( 'Kontak', home_url( '/kontak/' ), is_page( 'kontak' ) ),
	);
}
function smp_nav_fallback( $args = array() ) {
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'smp-menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( smp_default_links() as $l ) {
		printf(
			'<li class="menu-item%s"><a href="%s"%s>%s</a></li>',
			$l[2] ? ' current-menu-item' : '',
			esc_url( $l[1] ),
			$l[2] ? ' aria-current="page"' : '',
			esc_html( $l[0] )
		);
	}
	echo '</ul>';
}

/** Performa & keamanan dasar. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );

function smp_ip(): string {
	return sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '0' );
}
/** Batasi login: 5 kali gagal → kunci 15 menit per alamat IP. */
add_action( 'wp_login_failed', function () {
	$k = 'smp_lf_' . md5( smp_ip() );
	set_transient( $k, (int) get_transient( $k ) + 1, 15 * MINUTE_IN_SECONDS );
} );
add_filter( 'authenticate', function ( $user ) {
	if ( (int) get_transient( 'smp_lf_' . md5( smp_ip() ) ) >= 5 ) {
		return new WP_Error( 'smp_locked', 'Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.' );
	}
	return $user;
}, 99 );
add_filter( 'login_errors', fn( $e ) => 'Nama pengguna atau kata sandi salah.' );
