<?php
defined( 'ABSPATH' ) || exit;

/** Fitur theme, menu, ukuran gambar. */
add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'smp-banguntapan', SMP_DIR . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'smp-hero', 1920, 800, true );
	register_nav_menus( array( 'primary' => 'Menu Utama' ) );
} );

function smp_fonts_url(): string {
	return 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&family=Open+Sans:wght@600&display=swap';
}

/** CSS bawaan Hello Elementor dimatikan agar tidak bentrok dengan gaya sekolah (Elementor tetap memakai CSS-nya sendiri). */
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
add_filter( 'hello_elementor_add_theme_support', '__return_false' );

/** Versi berkas aset = waktu ubah berkas, supaya browser otomatis memuat CSS/JS terbaru setelah diganti. */
function smp_asset_ver( string $rel ): string {
	$f = SMP_DIR . '/' . ltrim( $rel, '/' );
	return SMP_VERSION . '.' . ( file_exists( $f ) ? (string) filemtime( $f ) : '0' );
}

/** CSS & JS tema hanya dimuat di sisi pengunjung (frontend); tidak pernah di /wp-admin. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'smp-fonts', smp_fonts_url(), array(), null );
	wp_enqueue_style( 'smp-main', SMP_URI . '/assets/css/main.css', array(), smp_asset_ver( 'assets/css/main.css' ) );
	wp_enqueue_script( 'smp-main', SMP_URI . '/assets/js/main.js', array(), smp_asset_ver( 'assets/js/main.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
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

/** Tautan menu cadangan bila Menu Utama belum dibuat (Profil punya 4 submenu). */
function smp_default_links(): array {
	$kids = array();
	foreach ( smp_profil_children() as $slug => $title ) {
		$kids[] = array( $title, home_url( '/profil/' . $slug . '/' ), is_page( $slug ) );
	}
	return array(
		array( 'Beranda', home_url( '/' ), is_front_page() ),
		array( 'Profil', home_url( '/profil/' ), is_page( 'profil' ), $kids ),
		array( 'Galeri', home_url( '/galeri/' ), is_page( 'galeri' ) ),
		array( 'Berita', home_url( '/berita/' ), is_home() || is_singular( 'post' ) || is_category() ),
		array( 'Kontak', home_url( '/kontak/' ), is_page( 'kontak' ) ),
	);
}
function smp_nav_fallback( $args = array() ) {
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'smp-menu';
	$depth = isset( $args['depth'] ) ? (int) $args['depth'] : 2;
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( smp_default_links() as $l ) {
		$kids = ( $depth > 1 && ! empty( $l[3] ) ) ? $l[3] : array();
		$open = $kids ? ' menu-item-has-children' : '';
		foreach ( $kids as $k ) {
			if ( $k[2] ) {
				$open .= ' current-menu-ancestor';
				break;
			}
		}
		printf(
			'<li class="menu-item%s%s"><a href="%s"%s>%s</a>',
			$l[2] ? ' current-menu-item' : '',
			$open,
			$kids ? '#' : esc_url( $l[1] ),
			( $l[2] && ! $kids ) ? ' aria-current="page"' : '',
			esc_html( $l[0] )
		);
		if ( $kids ) {
			echo '<ul class="sub-menu">';
			foreach ( $kids as $k ) {
				printf( '<li class="menu-item%s"><a href="%s"%s>%s</a></li>', $k[2] ? ' current-menu-item' : '', esc_url( $k[1] ), $k[2] ? ' aria-current="page"' : '', esc_html( $k[0] ) );
			}
			echo '</ul>';
		}
		echo '</li>';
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
/** Batasi login: 5 kali gagal → kunci 15 menit per alamat IP (dilewati bila Wordfence aktif, agar tidak ganda). */
if ( ! defined( 'WORDFENCE_VERSION' ) ) {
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
}
