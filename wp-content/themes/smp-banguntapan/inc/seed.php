<?php
/**
 * Data contoh: halaman, menu, kategori, 7 berita, 1 kepala sekolah + 9 guru, 12 foto galeri.
 * Berjalan sekali saat theme diaktifkan; aman dijalankan ulang (tidak menggandakan).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'smp_seeded' ) ) {
		smp_seed();
	}
} );

add_action( 'admin_post_smp_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Tidak diizinkan.' );
	}
	check_admin_referer( 'smp_seed' );
	smp_seed();
	wp_safe_redirect( admin_url( 'admin.php?page=smp-settings&smp_seeded=1' ) );
	exit;
} );

function smp_seed_assets(): array {
	$map = get_option( 'smp_seed_assets' );
	$map = is_array( $map ) ? $map : array();
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$files = array( 'logo' => 'logo-placeholder.png', 'hero' => 'ph-hero.jpg' );
	for ( $i = 1; $i <= 12; $i++ ) {
		$files[ 'g' . $i ] = sprintf( 'ph-%02d.jpg', $i );
	}
	foreach ( $files as $k => $f ) {
		if ( ! empty( $map[ $k ] ) && get_post( $map[ $k ] ) ) {
			continue;
		}
		$src = SMP_DIR . '/assets/img/' . $f;
		if ( ! file_exists( $src ) ) {
			continue;
		}
		$tmp = wp_tempnam( $f );
		copy( $src, $tmp );
		$id = media_handle_sideload( array( 'name' => $f, 'tmp_name' => $tmp ), 0, 'Foto contoh' );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp ); // phpcs:ignore
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', 'logo' === $k ? 'Logo sekolah (contoh)' : 'Foto contoh – ganti dengan foto asli' );
		$map[ $k ] = $id;
	}
	update_option( 'smp_seed_assets', $map );
	return $map;
}

function smp_seed_find( string $type, string $key ) {
	$p = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'meta_key' => '_smp_seed', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
	return $p ? (int) $p[0] : 0;
}

function smp_seed_blocks( array $paras ): string {
	$o = '';
	foreach ( $paras as $p ) {
		$o .= "<!-- wp:paragraph -->\n<p>" . $p . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return trim( $o );
}

function smp_seed(): void {
	$img = smp_seed_assets();
	$g   = fn( int $n ) => (int) ( $img[ 'g' . $n ] ?? 0 );

	/* Opsi umum */
	update_option( 'timezone_string', 'Asia/Jakarta' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'time_format', 'H.i' );
	update_option( 'posts_per_page', 6 );
	update_option( 'blogname', 'SMP Muhammadiyah Banguntapan' );
	update_option( 'blogdescription', 'Mencetak Generasi Unggul, Berkarakter, dan Berkemajuan' );
	update_option( 'WPLANG', 'id_ID' );
	update_option( 'permalink_structure', '/%postname%/' );

	/* Pengaturan sekolah: isi gambar yang belum ada */
	$o  = get_option( 'smp_settings' );
	$o  = is_array( $o ) ? $o : array();
	$o += array(
		'logo' => $img['logo'] ?? 0, 'hero_image' => $img['hero'] ?? 0,
		'sejarah_foto' => $g( 6 ), 'kg1_foto' => $g( 2 ), 'kg2_foto1' => $g( 1 ), 'kg2_foto2' => $g( 7 ),
		'galeri_ids' => implode( ',', array_filter( array_map( $g, range( 1, 12 ) ) ) ),
	);
	update_option( 'smp_settings', $o );

	/* Halaman */
	$pages = array( 'beranda' => 'Beranda', 'profil' => 'Profil', 'galeri' => 'Galeri', 'berita' => 'Berita', 'kontak' => 'Kontak' );
	$pid   = array();
	foreach ( $pages as $slug => $title ) {
		$ex = get_page_by_path( $slug );
		$pid[ $slug ] = $ex ? $ex->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pid['beranda'] );
	update_option( 'page_for_posts', $pid['berita'] );
	foreach ( array( array( 'hello-world', 'halo-dunia' ), array( 'sample-page', 'halaman-contoh' ) ) as $names ) {
		foreach ( $names as $n ) {
			$d = get_page_by_path( $n, OBJECT, array( 'post', 'page' ) );
			if ( $d ) {
				wp_delete_post( $d->ID, true );
			}
		}
	}

	/* Menu utama */
	$loc = get_nav_menu_locations();
	if ( empty( $loc['primary'] ) ) {
		$menu = wp_get_nav_menu_object( 'Menu Utama' );
		$mid  = $menu ? $menu->term_id : wp_create_nav_menu( 'Menu Utama' );
		if ( ! is_wp_error( $mid ) ) {
			if ( ! wp_get_nav_menu_items( $mid ) ) {
				foreach ( $pages as $slug => $title ) {
					wp_update_nav_menu_item( $mid, 0, array( 'menu-item-title' => $title, 'menu-item-object' => 'page', 'menu-item-object-id' => $pid[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			$loc['primary'] = $mid;
			set_theme_mod( 'nav_menu_locations', $loc );
		}
	}

	/* Kategori */
	$cat = array();
	foreach ( array( 'Kegiatan', 'Prestasi', 'Pengumuman', 'SPMB' ) as $c ) {
		$t = term_exists( $c, 'category' );
		$t = $t ?: wp_insert_term( $c, 'category' );
		$cat[ $c ] = is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
	}

	/* Berita */
	$note = '<em>Catatan: isi berita ini adalah contoh. Ganti dengan berita asli dari Tulisan → Semua Tulisan.</em>';
	$jumat = array(
		'<strong>BANTUL – SMP Muhammadiyah Banguntapan</strong> terus berkomitmen untuk menciptakan lingkungan sekolah yang tidak hanya berfokus pada pencapaian akademik, tetapi juga kesejahteraan fisik dan mental para siswanya. Sebagai wujud nyata dari komitmen tersebut, pihak sekolah secara rutin menggelar program unggulan bertajuk "Jumat Ceria". Program yang diadakan setiap hari Jumat ini dirancang khusus untuk memberikan ruang relaksasi dan kebersamaan bagi seluruh warga sekolah setelah sepekan penuh melaksanakan kegiatan belajar mengajar di dalam kelas.',
		"Rangkaian kegiatan 'Jumat Ceria' diisi dengan berbagai macam aktivitas yang menyehatkan sekaligus menyenangkan. Dimulai sejak pukul 07.00 WIB, seluruh siswa, guru, hingga staf sekolah berkumpul di lapangan utama untuk melaksanakan Senam Kesegaran Jasmani (SKJ) bersama. Diiringi musik yang ceria dan instruktur dari kalangan guru olahraga, para siswa tampak antusias menggerakkan badan. Setelah sesi senam selesai, acara kerap dilanjutkan dengan kegiatan jalan sehat mengelilingi lingkungan sekitar sekolah, bersepeda, hingga berbagai perlombaan permainan tradisional yang bertujuan untuk mengembangkan kekompakan dan kerja sama tim antar siswa.",
		"Tidak hanya berfokus pada aktivitas fisik, program 'Jumat Ceria' juga menyisipkan kampanye hidup sehat melalui agenda sarapan bergizi bersama. Para siswa dianjurkan untuk membawa bekal makanan empat sehat lima sempurna dari rumah, lengkap dengan sayur dan buah-buahan. Momen makan bersama yang biasanya digelar di selasar kelas atau di bawah pepohonan rindang halaman sekolah ini terbukti mampu mempererat tali persaudaraan, membangun empati, dan melatih kemandirian murid. Di sela-sela waktu istirahat, sekolah juga menyediakan panggung \"Gelar Karya\" di mana para siswa diberikan kebebasan untuk menampilkan bakat seni mereka, seperti menyanyi, membaca puisi, story telling, hingga pertunjukan drama singkat.",
		'Kepala SMP Muhammadiyah Banguntapan menyampaikan bahwa tujuan utama dari diadakannya program ini adalah untuk mereduksi tingkat kejenuhan dan stres siswa. "Kami menyadari bahwa kesehatan mental dan kebahagiaan anak-anak adalah fondasi utama bagi mereka untuk dapat menyerap ilmu dengan maksimal. Melalui program Jumat Ceria ini, kami ingin menanamkan pemikiran kepada anak-anak bahwa sekolah bukan sekadar tempat yang kaku untuk belajar teori, melainkan juga rumah kedua yang aman, ramah, nyaman, dan tentunya membahagiakan," ungkapnya.',
		"Ke depannya, pihak sekolah berencana untuk terus melakukan evaluasi dan inovasi guna menambah variasi kegiatan dalam program 'Jumat Ceria'. Beberapa wacana yang sedang dipersiapkan antara lain adalah menggelar sesi kelas inspirasi dengan mengundang alumni sukses, mengadakan lomba kreasi menu masakan sehat antar kelas, hingga sesi seminar motivasi ringan. Dengan konsistensi pelaksanaan program ini, diharapkan para lulusan SMP Muhammadiyah Banguntapan kelak tidak hanya menjadi generasi yang cerdas secara intelektual dan berakhlak mulia, tetapi juga memiliki ketahanan fisik yang tangguh serta jiwa yang sehat dan bahagia.",
	);
	$mk = fn( string $lead, string $ex ) => array( "<strong>BANTUL – $lead</strong> $ex", $note );

	$news = array(
		array( 'Selamat dan Sukses: Dinda Amira K. Terpilih Sebagai Ketua IPM SMP Muhammadiyah Banguntapan Periode 2026-2027', 'Pemilihan Ketua IPM SMP Muhammadiyah Banguntapan periode 2026–2027 telah selesai. Dinda Amira K. terpilih sebagai Ketua IPM yang baru.', 'Prestasi', '2026-09-16 10:00:00', 11, $mk( 'SMP Muhammadiyah Banguntapan', 'mengucapkan selamat kepada Dinda Amira K. yang terpilih sebagai Ketua IPM periode 2026–2027.' ) ),
		array( 'Telah dibuka! Sistem penerimaan Murid Baru Tahun Ajaran 2027/2028', 'SMP Muhammadiyah Banguntapan telah resmi membuka pendaftaran Sistem Penerimaan Murid Baru (SPMB) untuk tahun ajaran 2027/2028.', 'SPMB', '2026-09-16 09:00:00', 3, $mk( 'SMP Muhammadiyah Banguntapan', 'telah resmi membuka pendaftaran Sistem Penerimaan Murid Baru (SPMB) untuk tahun ajaran 2027/2028.' ) ),
		array( 'Tingkatkan Kualitas Pembelajaran, SMP Muhammadiyah Banguntapan Gelar Workshop Pengelolaan Kelas', 'Sebagai upaya untuk meningkatkan kualitas pembelajaran, sekolah menyelenggarakan Workshop Pengelolaan Kelas pada hari Senin, 21 September 2026.', 'Kegiatan', '2026-09-14 12:00:00', 5, $mk( 'SMP Muhammadiyah Banguntapan', 'menyelenggarakan Workshop Pengelolaan Kelas pada hari Senin, 21 September 2026 untuk meningkatkan kualitas pembelajaran.' ) ),
		array( 'SMP Muhammadiyah Banguntapan mengadakan sosialisasi untuk meningkatkan wawasan dan kedisiplinan siswa.', "Melalui program 'Police Goes to School', SMP Muhammadiyah Banguntapan bekerja sama dengan jajaran kepolisian setempat untuk menyelenggarakan kegiatan sosialisasi.", 'Kegiatan', '2026-09-10 10:00:00', 7, $mk( 'SMP Muhammadiyah Banguntapan', "bekerja sama dengan jajaran kepolisian setempat melalui program 'Police Goes to School'." ) ),
		array( 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua IPM sebagai ajang regenerasi kepemimpinan siswa.', 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua Ikatan Pelajar Muhammadiyah (IPM) sebagai ajang regenerasi kepemimpinan siswa.', 'Kegiatan', '2026-09-02 09:00:00', 10, $mk( 'SMP Muhammadiyah Banguntapan', 'menggelar pemilihan Ketua Ikatan Pelajar Muhammadiyah (IPM) pada Rabu, 2 September 2026.' ) ),
		array( 'Penyerahan Uang Saku kepada Finalis OlympicAD VIII Makassar dari PCM Banguntapan Utara', 'Pimpinan Cabang Muhammadiyah (PCM) Banguntapan Utara memberikan dukungan langsung melalui acara penyerahan uang saku kepada para siswa berprestasi.', 'Prestasi', '2026-08-20 10:00:00', 9, $mk( 'Pimpinan Cabang Muhammadiyah (PCM) Banguntapan Utara', 'menyerahkan uang saku kepada para finalis OlympicAD VIII Makassar dari SMP Muhammadiyah Banguntapan.' ) ),
		array( "Wujudkan Siswa Sehat dan Bahagia, SMP Muhammadiyah Banguntapan Rutin Adakan Program 'Jumat Ceria'", "SMP Muhammadiyah Banguntapan secara konsisten melaksanakan program 'Jumat Ceria' dengan tujuan untuk mewujudkan siswa yang sehat dan bahagia.", 'Kegiatan', '2026-08-04 07:30:00', 1, $jumat ),
	);
	foreach ( $news as $i => $n ) {
		$key = 'berita-' . $i;
		if ( smp_seed_find( 'post', $key ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $n[0],
			'post_excerpt'  => $n[1],
			'post_content'  => smp_seed_blocks( $n[5] ),
			'post_date'     => $n[3],
			'post_category' => array_filter( array( $cat[ $n[2] ] ?? 0 ) ),
			'meta_input'    => array( '_smp_seed' => $key ),
		) );
		if ( $id && ! is_wp_error( $id ) && $g( $n[4] ) ) {
			set_post_thumbnail( $id, $g( $n[4] ) );
		}
	}

	/* Guru & karyawan */
	for ( $i = 0; $i <= 9; $i++ ) {
		$key = 'guru-' . $i;
		if ( smp_seed_find( 'guru', $key ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_type'   => 'guru',
			'post_status' => 'publish',
			'post_title'  => 0 === $i ? 'Nama Kepala Sekolah' : 'Nama Guru ' . $i,
			'menu_order'  => $i,
			'meta_input'  => array( '_smp_seed' => $key, '_smp_jabatan' => 0 === $i ? 'Kepala Sekolah' : 'Guru Pelajaran', '_smp_kepsek' => 0 === $i ? '1' : '' ),
		) );
	}

	update_option( 'smp_seeded', 1 );
	flush_rewrite_rules();
}
