<?php
/**
 * Fitur v2.2
 *  1. Struktur menu Profil (4 submenu) + halaman anak otomatis
 *  2. Program Unggulan & Ekstrakurikuler (render)
 *  3. Pop-up informasi saat website dibuka
 *  4. Tombol chat WhatsApp mengambang
 *  5. Sidebar (widget area + isi bawaan)
 *  6. Login, peran "Pengelola Konten", dan halaman Panel Sekolah
 *
 * Semua keluaran bersifat statis (aman untuk LiteSpeed Cache); perilaku dinamis memakai JavaScript.
 */
defined( 'ABSPATH' ) || exit;

/* =====================================================================
 * 1. STRUKTUR HALAMAN, MENU, DAN PEMBARUAN OTOMATIS
 * ===================================================================== */

function smp_profil_children(): array {
	return array(
		'sejarah-visi-misi' => 'Sejarah & Visi Misi',
		'guru-karyawan'     => 'Guru & Karyawan',
		'program-unggulan'  => 'Program Unggulan',
		'ekstrakurikuler'   => 'Ekstrakurikuler',
	);
}

/** Buat halaman anak Profil dan sisipkan ke Menu Utama bila belum ada (tidak menimpa yang sudah ada). */
function smp_ensure_structure(): void {
	$parent = get_page_by_path( 'profil' );
	$pid    = $parent ? (int) $parent->ID : (int) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Profil', 'post_name' => 'profil' ) );
	if ( ! $pid ) {
		return;
	}

	$child_ids = array();
	$order     = 1;
	foreach ( smp_profil_children() as $slug => $title ) {
		$ex = get_page_by_path( 'profil/' . $slug );
		if ( $ex ) {
			$child_ids[ $slug ] = (int) $ex->ID;
		} else {
			$new = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_parent' => $pid, 'menu_order' => $order ) );
			if ( $new && ! is_wp_error( $new ) ) {
				$child_ids[ $slug ] = (int) $new;
			}
		}
		++$order;
	}

	$loc = get_nav_menu_locations();
	$mid = isset( $loc['primary'] ) ? (int) $loc['primary'] : 0;
	if ( ! $mid ) {
		return;
	}
	$items       = wp_get_nav_menu_items( $mid );
	$items       = is_array( $items ) ? $items : array();
	$parent_item = 0;
	$have        = array();
	foreach ( $items as $it ) {
		if ( 'page' === $it->object ) {
			$have[ (int) $it->object_id ] = true;
			if ( (int) $it->object_id === $pid ) {
				$parent_item = (int) $it->ID;
			}
		}
	}
	if ( ! $parent_item ) {
		$parent_item = (int) wp_update_nav_menu_item( $mid, 0, array( 'menu-item-title' => 'Profil', 'menu-item-object' => 'page', 'menu-item-object-id' => $pid, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	}
	if ( ! $parent_item || is_wp_error( $parent_item ) ) {
		return;
	}
	$pos = 1;
	foreach ( smp_profil_children() as $slug => $title ) {
		if ( empty( $child_ids[ $slug ] ) || isset( $have[ $child_ids[ $slug ] ] ) ) {
			++$pos;
			continue;
		}
		wp_update_nav_menu_item( $mid, 0, array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $child_ids[ $slug ],
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent_item,
			'menu-item-position'  => $pos,
		) );
		++$pos;
	}
}

/** Contoh isi Program Unggulan & Ekstrakurikuler (hanya bila masih kosong; silakan diganti). */
function smp_seed_items(): void {
	if ( get_option( 'smp_items_seeded' ) ) {
		return;
	}
	$data = array(
		'program' => array(
			array( 'Kurikulum ISMUBA', 'Al-Islam, Kemuhammadiyahan, dan Bahasa Arab hadir dalam keseharian siswa, bukan hanya di dalam kelas.' ),
			array( 'Pembiasaan Ibadah', 'Sholat Dhuha, tadarus, dan kajian pagi menumbuhkan kebiasaan beribadah dan akhlak mulia.' ),
			array( 'Jumat Ceria', 'Senam bersama, jalan sehat, dan gelar karya setiap Jumat untuk mewujudkan siswa yang sehat dan bahagia.' ),
			array( 'Pesantren Kilat', 'Kegiatan pendalaman nilai-nilai Islam yang diikuti seluruh siswa pada waktu tertentu.' ),
			array( 'Peringatan Hari Besar', 'Peringatan hari besar Islam dan nasional sebagai sarana pendidikan karakter dan kebangsaan.' ),
		),
		'ekskul'  => array(
			array( 'Hizbul Wathan', 'Kepanduan Muhammadiyah yang melatih kemandirian, kedisiplinan, dan kepemimpinan.' ),
			array( 'Tapak Suci', 'Seni bela diri pencak silat yang membina fisik, mental, dan akhlak.' ),
			array( 'Tahfidz', 'Pembinaan menghafal dan memahami Al-Qur\'an.' ),
			array( 'Olahraga', 'Latihan berbagai cabang olahraga untuk kebugaran dan sportivitas.' ),
			array( 'Seni', 'Wadah mengembangkan bakat seni siswa.' ),
			array( 'IPM', 'Ikatan Pelajar Muhammadiyah: organisasi pelajar untuk melatih kepemimpinan dan kepedulian sosial.' ),
		),
	);
	foreach ( $data as $type => $rows ) {
		if ( get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		foreach ( $rows as $i => $r ) {
			wp_insert_post( array(
				'post_type'    => $type,
				'post_status'  => 'publish',
				'post_title'   => $r[0],
				'post_excerpt' => $r[1],
				'menu_order'   => $i + 1,
				'meta_input'   => array( '_smp_seed' => $type . '-' . $i ),
			) );
		}
	}
	update_option( 'smp_items_seeded', 1 );
}

/** Dijalankan sekali setiap versi theme berubah (saat admin membuka dashboard). */
function smp_upgrade(): void {
	smp_ensure_role();
	smp_ensure_structure();
	smp_seed_items();
	update_option( 'smp_struct_ver', SMP_VERSION );
}
add_action( 'admin_init', function () {
	if ( get_option( 'smp_struct_ver' ) !== SMP_VERSION && current_user_can( 'manage_options' ) ) {
		smp_upgrade();
	}
} );
add_action( 'after_switch_theme', 'smp_upgrade', 20 );

/* =====================================================================
 * 2. PROGRAM UNGGULAN & EKSTRAKURIKULER
 * ===================================================================== */

function smp_item_card( WP_Post $p ): string {
	$img = has_post_thumbnail( $p )
		? get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy', 'alt' => $p->post_title ) )
		: '<span class="smp-item__ph" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $p->post_title, 0, 1 ) ) ) . '</span>';
	$meta = '';
	foreach ( array( '_smp_pembina' => 'Pembina', '_smp_jadwal' => 'Jadwal' ) as $k => $label ) {
		$v = (string) get_post_meta( $p->ID, $k, true );
		if ( '' !== $v ) {
			$meta .= '<li><b>' . esc_html( $label ) . '</b> ' . esc_html( $v ) . '</li>';
		}
	}
	return '<article class="smp-item"><div class="smp-item__img">' . $img . '</div><div class="smp-item__body"><h3>' . esc_html( $p->post_title ) . '</h3>'
		. ( $p->post_excerpt ? '<p>' . esc_html( $p->post_excerpt ) . '</p>' : '' )
		. ( $meta ? '<ul class="smp-item__meta">' . $meta . '</ul>' : '' ) . '</div></article>';
}

function smp_render_items( string $cpt, string $heading, string $intro_key, string $empty ): string {
	$items = get_posts( array( 'post_type' => $cpt, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	$o     = '<section class="smp-items"><div class="smp-wrap"><h1>' . esc_html( $heading ) . '</h1>';
	$intro = trim( (string) smp_get( $intro_key ) );
	if ( '' !== $intro ) {
		$o .= '<p class="smp-items__intro">' . esc_html( $intro ) . '</p>';
	}
	if ( $items ) {
		$o .= '<div class="smp-items__grid">';
		foreach ( $items as $p ) {
			$o .= smp_item_card( $p );
		}
		$o .= '</div>';
	} else {
		$o .= '<p>' . esc_html( $empty ) . '</p>';
	}
	return $o . '</div></section>';
}

function smp_render_program_unggulan(): string {
	return smp_render_items( 'program', 'Program Unggulan', 'program_intro', 'Belum ada data. Tambahkan lewat menu Program Unggulan.' );
}
function smp_render_ekskul(): string {
	return smp_render_items( 'ekskul', 'Ekstrakurikuler', 'ekskul_intro', 'Belum ada data. Tambahkan lewat menu Ekstrakurikuler.' );
}

/** Halaman induk /profil/: kartu tautan ke empat submenu. */
function smp_render_profil_index(): string {
	$desc = array(
		'sejarah-visi-misi' => 'Perjalanan sekolah, visi, dan misi kami.',
		'guru-karyawan'     => 'Para pendidik dan tenaga kependidikan.',
		'program-unggulan'  => 'Program yang menjadi ciri pendidikan kami.',
		'ekstrakurikuler'   => 'Wadah menyalurkan minat dan bakat siswa.',
	);
	$o = '<section class="smp-items"><div class="smp-wrap"><h1>Profil Sekolah</h1><div class="smp-items__grid smp-items__grid--index">';
	foreach ( smp_profil_children() as $slug => $title ) {
		$pg  = get_page_by_path( 'profil/' . $slug );
		$url = $pg ? get_permalink( $pg ) : '#';
		$o  .= '<a class="smp-item smp-item--link" href="' . esc_url( $url ) . '"><div class="smp-item__body"><h3>' . esc_html( $title ) . '</h3><p>' . esc_html( $desc[ $slug ] ) . '</p><span class="smp-item__more">Lihat selengkapnya →</span></div></a>';
	}
	return $o . '</div></div></section>';
}

/* =====================================================================
 * 3. POP-UP INFORMASI
 * ===================================================================== */

add_action( 'wp_footer', function () {
	if ( ! smp_get( 'popup_on' ) || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) ) { // phpcs:ignore
		return;
	}
	// Poster dipilih admin di Pengaturan Sekolah → Pop-up Informasi. Tanpa poster, pop-up tidak ditampilkan.
	$img = (int) smp_get( 'popup_gambar' );
	if ( ! $img || ! wp_attachment_is_image( $img ) ) {
		return;
	}
	$mulai   = (string) smp_get( 'popup_mulai' );
	$selesai = (string) smp_get( 'popup_selesai' );
	$today   = wp_date( 'Y-m-d' );
	if ( ( $mulai && $today < $mulai ) || ( $selesai && $today > $selesai ) ) {
		return;
	}
	$key  = substr( md5( 'poster' . $img ), 0, 10 ); // poster baru = dianggap belum pernah dilihat pengunjung
	$full = wp_get_attachment_image_src( $img, 'full' );
	$w    = $full ? (int) $full[1] : 0;
	$h    = $full ? (int) $full[2] : 0;
	$ratio = ( $w > 0 && $h > 0 ) ? round( $w / $h, 4 ) : 0.75;
	$alt   = trim( (string) get_post_meta( $img, '_wp_attachment_image_alt', true ) );
	?>
<div class="smp-popup" id="smp-popup" hidden data-key="<?php echo esc_attr( $key ); ?>" data-freq="<?php echo esc_attr( smp_get( 'popup_frek' ) ?: 'sesi' ); ?>" data-start="<?php echo esc_attr( $mulai ); ?>" data-end="<?php echo esc_attr( $selesai ); ?>" role="dialog" aria-modal="true" aria-label="Pengumuman sekolah">
	<div class="smp-popup__box" style="--smp-ratio:<?php echo esc_attr( $ratio ); ?>">
		<?php
		echo wp_get_attachment_image( $img, 'full', false, array( 'class' => 'smp-popup__poster', 'sizes' => '(max-width: 700px) 92vw, 480px', 'loading' => 'eager', 'decoding' => 'async', 'alt' => '' !== $alt ? $alt : 'Poster pengumuman sekolah' ) ); // phpcs:ignore
		?>
		<button type="button" class="smp-popup__x" aria-label="Tutup pengumuman"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
	</div>
</div>
	<?php
}, 20 );

/* =====================================================================
 * 4. CHAT WHATSAPP
 * ===================================================================== */

function smp_wa_number(): string {
	$n = preg_replace( '/\D+/', '', (string) smp_get( 'wa_nomor' ) );
	if ( '' === $n ) {
		return '';
	}
	if ( '0' === $n[0] ) {
		$n = '62' . substr( $n, 1 );
	} elseif ( '8' === $n[0] ) {
		$n = '62' . $n;
	}
	return $n;
}

function smp_wa_url( string $msg = '' ): string {
	$n = smp_wa_number();
	if ( '' === $n ) {
		return '';
	}
	$msg = '' !== $msg ? $msg : (string) smp_get( 'wa_pesan' );
	return 'https://wa.me/' . $n . ( '' !== $msg ? '?text=' . rawurlencode( $msg ) : '' );
}

function smp_wa_svg(): string {
	return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.78h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88M20.46 3.49A11.8 11.8 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.17-3.48-8.42"/></svg>';
}

add_action( 'wp_footer', function () {
	if ( ! smp_get( 'wa_on' ) || '' === smp_wa_number() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return;
	}
	$label = trim( (string) smp_get( 'wa_label' ) ) ?: 'Chat WhatsApp';
	$url   = esc_url( smp_wa_url() );
	$name  = get_bloginfo( 'name' ) ?: 'SMP Muhammadiyah Banguntapan';
	?>
<div class="smp-wa smp-wa--<?php echo 'kiri' === smp_get( 'wa_posisi' ) ? 'left' : 'right'; ?>" id="smp-wa">
	<div class="smp-wa__card" id="smp-wa-card" role="dialog" aria-label="Chat WhatsApp" aria-hidden="true">
		<div class="smp-wa__head">
			<span class="smp-wa__avatar"><?php echo smp_wa_svg(); // phpcs:ignore ?></span>
			<span class="smp-wa__who"><strong><?php echo esc_html( $name ); ?></strong><small>Layanan informasi sekolah</small></span>
			<button type="button" class="smp-wa__close" aria-label="Tutup kartu WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
		</div>
		<div class="smp-wa__body">
			<h2 class="smp-wa__title">Ada yang ingin kami bantu?</h2>
			<p class="smp-wa__bubble">Assalamu'alaikum! Punya pertanyaan seputar pendaftaran, kegiatan, atau informasi sekolah? Kami siap membantu.</p>
			<a class="smp-wa__cta" href="<?php echo $url; // phpcs:ignore ?>" target="_blank" rel="noopener"><?php echo smp_wa_svg(); // phpcs:ignore ?><span>Chat melalui WhatsApp</span></a>
			<p class="smp-wa__note"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Respon cepat dan ramah</p>
		</div>
	</div>
	<a class="smp-wa__fab" href="<?php echo $url; // phpcs:ignore ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $label ); ?> (membuka WhatsApp di tab baru)"><?php echo smp_wa_svg(); // phpcs:ignore ?><span class="smp-wa__label"><?php echo esc_html( $label ); ?></span><i class="smp-wa__dot" aria-hidden="true"></i></a>
</div>
	<?php
}, 30 );

/* =====================================================================
 * 5. SIDEBAR
 * ===================================================================== */

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => 'Sidebar Sekolah',
		'id'            => 'smp-sidebar',
		'description'   => 'Tampil di halaman Berita, isi berita, dan halaman umum. Bila kosong, isi bawaan (cari, berita terbaru, kategori, agenda, kontak) dipakai.',
		'before_widget' => '<section id="%1$s" class="smp-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="smp-widget__title">',
		'after_title'   => '</h2>',
	) );
} );

function smp_sidebar_default(): string {
	$o = '<section class="smp-widget"><h2 class="smp-widget__title">Cari</h2>' . get_search_form( array( 'echo' => false ) ) . '</section>';

	$q = new WP_Query( array( 'posts_per_page' => 5, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( $q->have_posts() ) {
		$o .= '<section class="smp-widget"><h2 class="smp-widget__title">Berita Terbaru</h2><ul class="smp-widget__list smp-widget__list--news">';
		foreach ( $q->posts as $p ) {
			$o .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a><time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'j F Y', $p ) ) . '</time></li>';
		}
		$o .= '</ul></section>';
	}
	wp_reset_postdata();

	$cats = wp_list_categories( array( 'echo' => false, 'title_li' => '', 'show_count' => 1, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	if ( $cats && false === strpos( $cats, 'cat-item-none' ) ) {
		$o .= '<section class="smp-widget"><h2 class="smp-widget__title">Kategori</h2><ul class="smp-widget__list">' . $cats . '</ul></section>';
	}

	if ( function_exists( 'tribe_get_events' ) ) {
		$ev = tribe_get_events( array( 'posts_per_page' => 4, 'start_date' => current_time( 'Y-m-d H:i:s' ) ) );
		if ( $ev ) {
			$o .= '<section class="smp-widget"><h2 class="smp-widget__title">Agenda Kegiatan</h2><ul class="smp-widget__list smp-widget__list--news">';
			foreach ( $ev as $e ) {
				$o .= '<li><a href="' . esc_url( get_permalink( $e ) ) . '">' . esc_html( get_the_title( $e ) ) . '</a><time datetime="' . esc_attr( tribe_get_start_date( $e, false, 'c' ) ) . '">' . esc_html( tribe_get_start_date( $e, false, 'j F Y' ) ) . '</time></li>';
			}
			$o .= '</ul></section>';
		}
	}

	$o .= '<section class="smp-widget smp-widget--kontak"><h2 class="smp-widget__title">Hubungi Kami</h2><p>' . nl2br( esc_html( smp_get( 'alamat' ) ) ) . '</p><p>' . esc_html( smp_get( 'telepon' ) ) . '<br>' . esc_html( smp_get( 'jam' ) ) . '</p>';
	if ( smp_wa_number() ) {
		$o .= '<p><a class="smp-btn smp-btn--block" href="' . esc_url( smp_wa_url() ) . '" target="_blank" rel="noopener">Chat WhatsApp</a></p>';
	}
	return $o . '</section>';
}

function smp_render_sidebar(): string {
	if ( ! smp_get( 'sidebar_on' ) ) {
		return '';
	}
	ob_start();
	echo '<aside class="smp-sidebar" aria-label="Sidebar">';
	if ( is_active_sidebar( 'smp-sidebar' ) ) {
		dynamic_sidebar( 'smp-sidebar' );
	} else {
		echo smp_sidebar_default(); // phpcs:ignore
	}
	echo '</aside>';
	return ob_get_clean();
}

function smp_layout_class(): string {
	return 'kiri' === smp_get( 'sidebar_pos' ) ? ' smp-layout--left' : '';
}

/* =====================================================================
 * 6. LOGIN, PERAN, DAN PANEL SEKOLAH
 * ===================================================================== */

/** Peran "Pengelola Konten": setara Editor (berita, halaman, media, pengaturan sekolah), tanpa akses plugin/tema/pengguna. */
function smp_ensure_role(): void {
	$editor = get_role( 'editor' );
	if ( ! $editor ) {
		return;
	}
	$caps = $editor->capabilities;
	unset( $caps['unfiltered_html'] );
	$role = get_role( 'pengelola_konten' );
	if ( ! $role ) {
		add_role( 'pengelola_konten', 'Pengelola Konten', $caps );
		return;
	}
	foreach ( $caps as $c => $grant ) {
		$role->add_cap( $c, $grant );
	}
}

/**
 * Tautan Login / Panel Admin di footer sengaja tidak ditampilkan lagi (v2.5).
 * Fungsi dipertahankan agar pemanggilnya tetap aman. Admin tetap masuk lewat /wp-admin/ atau /wp-login.php.
 */
function smp_login_links(): string {
	return '';
}

/* Halaman login bermerek */
add_filter( 'login_headerurl', fn() => home_url( '/' ) );
add_filter( 'login_headertext', fn() => get_bloginfo( 'name' ) );
add_action( 'login_enqueue_scripts', function () {
	$id   = (int) smp_get( 'logo' );
	$logo = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	$logo = $logo ?: SMP_URI . '/assets/img/logo-placeholder.png';
	// Gaya hanya untuk wp-login.php: foto latar dari Pengaturan Sekolah → Background Login (inc/media-settings.php).
	if ( function_exists( 'smp_login_css' ) ) {
		echo '<style id="smp-login-css">' . smp_login_css( $logo, smp_login_bg_url() ) . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	// Cadangan (gaya login versi sebelumnya) bila inc/media-settings.php tidak termuat.
	echo '<style>
body.login{background:#00762F;font-family:Poppins,system-ui,sans-serif}
.login h1 a{background:url(' . esc_url( $logo ) . ') center/contain no-repeat;width:110px;height:110px;margin-bottom:14px}
.login form{border-radius:14px;border:0;box-shadow:0 14px 34px rgba(0,0,0,.28);border-top:5px solid #F2B705}
.login label{font-weight:600;color:#1B1F4B}
.login .button-primary{background:#00762F;border-color:#005A24;width:100%;height:42px;font-weight:600;border-radius:8px;float:none;margin-top:8px}
.login .button-primary:hover{background:#005A24}
.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#fff}
.login #nav a:hover,.login #backtoblog a:hover{color:#F2B705}
.login .message,.login .success{border-left-color:#F2B705}
</style>';
} );

/* Arahkan setelah login / blokir akses dashboard untuk pengguna biasa */
add_filter( 'login_redirect', function ( $to, $req, $user ) {
	if ( $user instanceof WP_User ) {
		if ( ! user_can( $user, 'edit_posts' ) ) {
			return home_url( '/' );
		}
		if ( ( empty( $req ) || admin_url() === $req ) && user_can( $user, 'edit_others_posts' ) ) {
			return admin_url( 'admin.php?page=smp-panel' );
		}
	}
	return $to;
}, 10, 3 );
add_action( 'admin_init', function () {
	global $pagenow;
	if ( 'admin-post.php' === $pagenow ) {
		return; // formulir Kontak memakai admin-post.php.
	}
	if ( is_user_logged_in() && ! current_user_can( 'edit_posts' ) && ! wp_doing_ajax() && ! ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
}, 1 );

/* Rapikan menu & dashboard untuk Pengelola Konten */
add_action( 'admin_menu', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_menu_page( 'tools.php' );
	}
}, 999 );
add_action( 'wp_dashboard_setup', function () {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( array( 'dashboard_quick_press', 'dashboard_primary', 'dashboard_site_health', 'dashboard_right_now', 'dashboard_activity' ) as $w ) {
		remove_meta_box( $w, 'dashboard', 'normal' );
		remove_meta_box( $w, 'dashboard', 'side' );
	}
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
} );

add_action( 'admin_menu', function () {
	add_menu_page( 'Panel Sekolah', 'Panel Sekolah', 'edit_posts', 'smp-panel', 'smp_panel_page', 'dashicons-welcome-learn-more', 2 );
} );

function smp_panel_page(): void {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$u   = wp_get_current_user();
	$cnt = static function ( string $t ): int {
		$c = wp_count_posts( $t );
		return (int) ( $c->publish ?? 0 );
	};
	$stats = array(
		array( 'Berita', $cnt( 'post' ) ),
		array( 'Guru & Karyawan', $cnt( 'guru' ) ),
		array( 'Program', $cnt( 'program' ) ),
		array( 'Ekstrakurikuler', $cnt( 'ekskul' ) ),
		array( 'Pesan Masuk', $cnt( 'pesan' ) ),
	);
	$set = admin_url( 'admin.php?page=smp-settings' );
	$cards = array(
		array( 'Tambah Berita', admin_url( 'post-new.php' ), 'Tulis berita atau pengumuman baru.', 'edit', 'edit_posts' ),
		array( 'Semua Berita', admin_url( 'edit.php' ), 'Ubah atau hapus berita yang sudah terbit.', 'media-text', 'edit_posts' ),
		array( 'Pengaturan Sekolah', $set, 'Sambutan, statistik, visi-misi, kontak, media sosial.', 'building', 'edit_others_posts' ),
		array( 'Pop-up Informasi', $set . '#sec-popup', 'Ganti poster pengumuman yang muncul saat website dibuka.', 'megaphone', 'edit_others_posts' ),
		array( 'Chat WhatsApp', $set . '#sec-wa', 'Nomor dan pesan pembuka tombol WhatsApp.', 'format-chat', 'edit_others_posts' ),
		array( 'Galeri Foto', $set . '#sec-galeri', 'Tambah atau ganti foto pada slider galeri.', 'format-gallery', 'edit_others_posts' ),
		array( 'Slideshow Beranda', admin_url( 'admin.php?page=smp-hero-slides' ), 'Tambah, hapus, dan atur urutan foto slideshow Beranda.', 'images-alt2', 'edit_others_posts' ),
		array( 'Background Login', admin_url( 'admin.php?page=smp-login-bg' ), 'Ganti foto latar halaman login.', 'lock', 'edit_others_posts' ),
		array( 'Guru & Karyawan', admin_url( 'edit.php?post_type=guru' ), 'Foto, jabatan, dan urutan tampil.', 'groups', 'edit_others_posts' ),
		array( 'Program Unggulan', admin_url( 'edit.php?post_type=program' ), 'Daftar program unggulan sekolah.', 'star-filled', 'edit_others_posts' ),
		array( 'Ekstrakurikuler', admin_url( 'edit.php?post_type=ekskul' ), 'Daftar ekskul, pembina, dan jadwal.', 'awards', 'edit_others_posts' ),
		array( 'Pesan Masuk', admin_url( 'edit.php?post_type=pesan' ), 'Saran dan pesan dari formulir Kontak.', 'email-alt', 'edit_others_posts' ),
		array( 'Halaman (Elementor)', admin_url( 'edit.php?post_type=page' ), 'Edit halaman dengan Elementor.', 'layout', 'edit_pages' ),
		array( 'Pustaka Media', admin_url( 'upload.php' ), 'Unggah dan kelola foto.', 'admin-media', 'upload_files' ),
	);
	if ( ! function_exists( 'smp_hero_slides_page' ) ) { // fitur baru tidak termuat: sembunyikan kartu yang menuju halamannya.
		$cards = array_values( array_filter( $cards, static function ( $c ) {
			return ! in_array( $c[0], array( 'Slideshow Beranda', 'Background Login' ), true );
		} ) );
	}
	if ( post_type_exists( 'tribe_events' ) ) {
		$cards[] = array( 'Agenda Kegiatan', admin_url( 'edit.php?post_type=tribe_events' ), 'Kelola agenda (The Events Calendar).', 'calendar-alt', 'edit_posts' );
	}
	$cards[] = array( 'Lihat Website', home_url( '/' ), 'Buka tampilan website untuk pengunjung.', 'external', 'read' );

	echo '<div class="wrap smp-panel"><h1>Panel Sekolah</h1><p class="smp-panel__hi">Selamat datang, <strong>' . esc_html( $u->display_name ) . '</strong>. Pilih pekerjaan yang ingin Anda lakukan.</p><ul class="smp-panel__stats">';
	foreach ( $stats as $s ) {
		echo '<li><strong>' . (int) $s[1] . '</strong><span>' . esc_html( $s[0] ) . '</span></li>';
	}
	echo '</ul><div class="smp-panel__grid">';
	foreach ( $cards as $c ) {
		if ( ! current_user_can( $c[4] ) ) {
			continue;
		}
		$blank = 'external' === $c[3] ? ' target="_blank" rel="noopener"' : '';
		echo '<a class="smp-panel__card" href="' . esc_url( $c[1] ) . '"' . $blank . '><span class="dashicons dashicons-' . esc_attr( $c[3] ) . '" aria-hidden="true"></span><strong>' . esc_html( $c[0] ) . '</strong><em>' . esc_html( $c[2] ) . '</em></a>'; // phpcs:ignore
	}
	echo '</div></div>';
}

add_action( 'admin_head', function () {
	$s = get_current_screen();
	if ( ! $s || 'toplevel_page_smp-panel' !== $s->id ) {
		return;
	}
	echo '<style>
.smp-panel__hi{font-size:15px;margin-bottom:18px}
.smp-panel__stats{display:flex;flex-wrap:wrap;gap:12px;list-style:none;margin:0 0 24px;padding:0}
.smp-panel__stats li{background:#00762F;color:#fff;border-radius:12px;padding:14px 22px;min-width:130px}
.smp-panel__stats strong{display:block;font-size:30px;line-height:1.1}
.smp-panel__stats span{font-size:13px;opacity:.9}
.smp-panel__grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:16px;max-width:1100px}
.smp-panel__card{display:flex;flex-direction:column;gap:6px;background:#fff;border:1px solid #dcdcde;border-top:4px solid #F2B705;border-radius:10px;padding:18px;text-decoration:none;color:#1d2327;transition:box-shadow .15s,transform .15s}
.smp-panel__card:hover,.smp-panel__card:focus{box-shadow:0 8px 20px rgba(0,0,0,.12);transform:translateY(-2px);color:#00762F}
.smp-panel__card .dashicons{font-size:28px;width:28px;height:28px;color:#00762F}
.smp-panel__card strong{font-size:15px}
.smp-panel__card em{font-style:normal;font-size:13px;color:#50575e}
</style>';
} );

/* Isian tambahan Ekstrakurikuler: pembina & jadwal */
add_action( 'add_meta_boxes_ekskul', function () {
	add_meta_box( 'smp_ekskul', 'Keterangan Ekskul', function ( $post ) {
		wp_nonce_field( 'smp_ekskul', 'smp_ekskul_nonce' );
		echo '<p><label for="smp_pembina"><strong>Pembina</strong></label><br><input type="text" id="smp_pembina" name="smp_pembina" class="widefat" value="' . esc_attr( get_post_meta( $post->ID, '_smp_pembina', true ) ) . '"></p>';
		echo '<p><label for="smp_jadwal"><strong>Jadwal</strong></label><br><input type="text" id="smp_jadwal" name="smp_jadwal" class="widefat" placeholder="Sabtu, 07.00 – 09.00" value="' . esc_attr( get_post_meta( $post->ID, '_smp_jadwal', true ) ) . '"></p>';
		echo '<p class="description">Deskripsi singkat ditulis di kotak <strong>Kutipan</strong>; foto di <strong>Gambar Unggulan</strong>; urutan di <strong>Atribut → Urutan</strong>.</p>';
	}, 'ekskul', 'normal', 'high' );
} );
add_action( 'save_post_ekskul', function ( $id ) {
	if ( ! isset( $_POST['smp_ekskul_nonce'] ) || ! wp_verify_nonce( $_POST['smp_ekskul_nonce'], 'smp_ekskul' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id ) ) {
		return;
	}
	update_post_meta( $id, '_smp_pembina', sanitize_text_field( wp_unslash( $_POST['smp_pembina'] ?? '' ) ) );
	update_post_meta( $id, '_smp_jadwal', sanitize_text_field( wp_unslash( $_POST['smp_jadwal'] ?? '' ) ) );
} );

/* Menu induk di header (mis. Profil) hanya pembuka dropdown, bukan tautan ke halaman. */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args, $depth ) {
	if ( 0 === (int) $depth && isset( $args->menu_class ) && 'smp-menu' === $args->menu_class && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$atts['href'] = '#';
		unset( $atts['aria-current'] );
	}
	return $atts;
}, 20, 4 );

/* Alamat /profil/ tidak punya isi sendiri: arahkan ke submenu pertama. */
add_action( 'template_redirect', function () {
	if ( is_page( 'profil' ) && ! smp_built_with_elementor() ) {
		$first = get_page_by_path( 'profil/sejarah-visi-misi' );
		if ( $first ) {
			wp_safe_redirect( get_permalink( $first ), 302 );
			exit;
		}
	}
} );
