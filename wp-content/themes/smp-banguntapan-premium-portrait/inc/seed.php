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

/** Foto contoh dari mockup (sudah dioptimalkan, ada di assets/img). */
function smp_seed_photo_files(): array {
	$k = array(
		'g_apel' => 'g-apel', 'g_putri' => 'g-putri', 'g_lab' => 'g-lab', 'g_baris' => 'g-baris',
		'g_group' => 'g-group', 'g_putra' => 'g-putra', 'g_kelas' => 'g-kelas', 'gedung' => 'gedung',
		'n_pancasila' => 'n-pancasila', 'n_tapaksuci' => 'n-tapaksuci', 'n_uangsaku' => 'n-uangsaku',
		'n_ipm_terpilih' => 'n-ipm-terpilih', 'n_asesmen' => 'n-asesmen', 'n_pemilihan' => 'n-pemilihan',
		'n_batik' => 'n-batik', 'n_g30s' => 'n-g30s', 'n_workshop' => 'n-workshop', 'n_jumat' => 'n-jumat',
		'n_police' => 'n-police', 'n_spmb' => 'n-spmb',
	);
	return array_map( fn( $f ) => $f . '.jpg', $k );
}

/** Teks alternatif foto contoh. */
function smp_seed_alt( string $key ): string {
	$alt = array(
		'g_apel' => 'Apel pagi siswa SMP Muhammadiyah Banguntapan', 'g_putri' => 'Siswi berbaris saat upacara',
		'g_lab' => 'Siswa belajar di laboratorium komputer', 'g_baris' => 'Siswa berbaris di halaman sekolah',
		'g_group' => 'Foto bersama siswi dan guru', 'g_putra' => 'Siswa berbaris di lapangan',
		'g_kelas' => 'Siswa mengerjakan tugas di kelas', 'gedung' => 'Gedung SMP Muhammadiyah Banguntapan',
	);
	return $alt[ $key ] ?? 'Foto kegiatan SMP Muhammadiyah Banguntapan (contoh – ganti dengan foto asli)';
}

/** Apakah lampiran ini kosong / masih foto contoh bawaan theme? (aman untuk ditimpa) */
function smp_is_placeholder_img( int $id ): bool {
	if ( ! $id || ! get_post( $id ) ) {
		return true;
	}
	if ( get_post_meta( $id, '_smp_seed_asset', true ) ) {
		return true;
	}
	return 0 === strpos( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), 'Foto contoh' );
}

function smp_seed_assets(): array {
	$map = get_option( 'smp_seed_assets' );
	$map = is_array( $map ) ? $map : array();
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$files = array( 'logo' => 'logo-placeholder.png', 'hero' => 'ph-hero.jpg' );
	foreach ( smp_seed_photo_files() as $k => $f ) {
		$files[ $k ] = $f;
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
		update_post_meta( $id, '_wp_attachment_image_alt', 'logo' === $k ? 'Logo sekolah (contoh)' : smp_seed_alt( $k ) );
		update_post_meta( $id, '_smp_seed_asset', $k );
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
	$g   = fn( string $k ) => (int) ( $img[ $k ] ?? 0 );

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
	$o += array( 'logo' => $img['logo'] ?? 0, 'hero_image' => $img['hero'] ?? 0 );
	/* Foto contoh dari mockup: hanya menimpa kolom yang masih kosong / foto contoh bawaan. */
	$want = array( 'sejarah_foto' => $g( 'gedung' ) ); // Hero, sambutan, dan Keunggulan tidak disentuh.
	foreach ( $want as $k => $v ) {
		if ( $v && ( empty( $o[ $k ] ) || smp_is_placeholder_img( (int) $o[ $k ] ) ) ) {
			$o[ $k ] = $v;
		}
	}
	$cur = array_filter( array_map( 'absint', explode( ',', (string) ( $o['galeri_ids'] ?? '' ) ) ) );
	if ( ! array_filter( $cur, fn( $i ) => ! smp_is_placeholder_img( (int) $i ) ) ) {
		$o['galeri_ids'] = implode( ',', array_filter( array_map( $g, array( 'g_apel', 'g_putri', 'g_lab', 'g_baris', 'g_group', 'g_putra', 'g_kelas' ) ) ) );
	}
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
		array( 'Selamat dan Sukses: Dinda Amira K. Terpilih Sebagai Ketua IPM SMP Muhammadiyah Banguntapan Periode 2026-2027', 'Pemilihan Ketua IPM SMP Muhammadiyah Banguntapan periode 2026–2027 telah selesai. Dinda Amira K. terpilih sebagai Ketua IPM yang baru.', 'Prestasi', '2026-09-16 10:00:00', 'n_ipm_terpilih', $mk( 'SMP Muhammadiyah Banguntapan', 'mengucapkan selamat kepada Dinda Amira K. yang terpilih sebagai Ketua IPM periode 2026–2027.' ) ),
		array( 'Telah dibuka! Sistem penerimaan Murid Baru Tahun Ajaran 2027/2028', 'SMP Muhammadiyah Banguntapan telah resmi membuka pendaftaran Sistem Penerimaan Murid Baru (SPMB) untuk tahun ajaran 2027/2028.', 'SPMB', '2026-09-16 09:00:00', 'n_spmb', $mk( 'SMP Muhammadiyah Banguntapan', 'telah resmi membuka pendaftaran Sistem Penerimaan Murid Baru (SPMB) untuk tahun ajaran 2027/2028.' ) ),
		array( 'Tingkatkan Kualitas Pembelajaran, SMP Muhammadiyah Banguntapan Gelar Workshop Pengelolaan Kelas', 'Sebagai upaya untuk meningkatkan kualitas pembelajaran, sekolah menyelenggarakan Workshop Pengelolaan Kelas pada hari Senin, 21 September 2026.', 'Kegiatan', '2026-09-14 12:00:00', 'n_workshop', $mk( 'SMP Muhammadiyah Banguntapan', 'menyelenggarakan Workshop Pengelolaan Kelas pada hari Senin, 21 September 2026 untuk meningkatkan kualitas pembelajaran.' ) ),
		array( 'SMP Muhammadiyah Banguntapan mengadakan sosialisasi untuk meningkatkan wawasan dan kedisiplinan siswa.', "Melalui program 'Police Goes to School', SMP Muhammadiyah Banguntapan bekerja sama dengan jajaran kepolisian setempat untuk menyelenggarakan kegiatan sosialisasi.", 'Kegiatan', '2026-09-10 10:00:00', 'n_police', $mk( 'SMP Muhammadiyah Banguntapan', "bekerja sama dengan jajaran kepolisian setempat melalui program 'Police Goes to School'." ) ),
		array( 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua IPM sebagai ajang regenerasi kepemimpinan siswa.', 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua Ikatan Pelajar Muhammadiyah (IPM) sebagai ajang regenerasi kepemimpinan siswa.', 'Kegiatan', '2026-09-02 09:00:00', 'n_pemilihan', $mk( 'SMP Muhammadiyah Banguntapan', 'menggelar pemilihan Ketua Ikatan Pelajar Muhammadiyah (IPM) pada Rabu, 2 September 2026.' ) ),
		array( 'Penyerahan Uang Saku kepada Finalis OlympicAD VIII Makassar dari PCM Banguntapan Utara', 'Pimpinan Cabang Muhammadiyah (PCM) Banguntapan Utara memberikan dukungan langsung melalui acara penyerahan uang saku kepada para siswa berprestasi.', 'Prestasi', '2026-08-20 10:00:00', 'n_uangsaku', $mk( 'Pimpinan Cabang Muhammadiyah (PCM) Banguntapan Utara', 'menyerahkan uang saku kepada para finalis OlympicAD VIII Makassar dari SMP Muhammadiyah Banguntapan.' ) ),
		array( "Wujudkan Siswa Sehat dan Bahagia, SMP Muhammadiyah Banguntapan Rutin Adakan Program 'Jumat Ceria'", "SMP Muhammadiyah Banguntapan secara konsisten melaksanakan program 'Jumat Ceria' dengan tujuan untuk mewujudkan siswa yang sehat dan bahagia.", 'Kegiatan', '2026-08-04 07:30:00', 'n_jumat', $jumat ),
		array( 'Selamat dan Sukses! Dua Siswa SMP Muhammadiyah Banguntapan Raih Juara 3 Tapak Suci Fighting', 'Dua siswa SMP Muhammadiyah Banguntapan, Tri Angga Jati Pitutur (8B) dan Irsyat Fadil Rahmat (8C), meraih juara 3 cabang Tapak Suci Fighting.', 'Prestasi', '2026-08-24 10:00:00', 'n_tapaksuci', $mk( 'SMP Muhammadiyah Banguntapan', 'mengucapkan selamat kepada Tri Angga Jati Pitutur (8B) dan Irsyat Fadil Rahmat (8C) atas raihan Juara 3 cabang Tapak Suci Fighting.' ) ),
		array( 'Selamat Menempuh Asesmen Sumatif Tengah Semester Gasal Tahun Ajaran 2026/2027', 'Asesmen dilaksanakan pada 14–21 September 2026 untuk Kelas Reguler dan 14–23 September 2026 untuk Kelas Kreatif.', 'Pengumuman', '2026-09-12 08:00:00', 'n_asesmen', $mk( 'SMP Muhammadiyah Banguntapan', 'mengucapkan selamat menempuh Asesmen Sumatif Tengah Semester Gasal Tahun Ajaran 2026/2027. Kelas Reguler melaksanakan asesmen pada 14–21 September 2026, sedangkan Kelas Kreatif pada 14–23 September 2026.' ) ),
		array( 'Memperingati G30S/PKI, 30 September 2026', 'SMP Muhammadiyah Banguntapan memperingati peristiwa G30S/PKI untuk mengenang para pahlawan revolusi.', 'Kegiatan', '2026-09-30 08:00:00', 'n_g30s', $mk( 'SMP Muhammadiyah Banguntapan', 'memperingati peristiwa G30S/PKI pada 30 September 2026 untuk mengenang para pahlawan revolusi.' ) ),
		array( 'Memperingati Hari Kesaktian Pancasila, 1 Oktober 2026', 'Pancasila adalah jiwa bangsa, penjaga persatuan, dan kekuatan untuk menjaga Indonesia tetap berdiri.', 'Kegiatan', '2026-10-01 08:00:00', 'n_pancasila', $mk( 'SMP Muhammadiyah Banguntapan', 'memperingati Hari Kesaktian Pancasila pada 1 Oktober 2026.' ) ),
		array( 'Selamat Hari Batik Nasional, 2 Oktober 2026', 'Dalam rangka Hari Batik Nasional, warga sekolah diajak melestarikan budaya dan menjaga jati diri bangsa.', 'Kegiatan', '2026-10-02 08:00:00', 'n_batik', $mk( 'SMP Muhammadiyah Banguntapan', 'mengucapkan selamat Hari Batik Nasional 2 Oktober 2026. Lestarikan budaya, jaga jati diri bangsa.' ) ),
	);
	/* Hapus berita contoh lama buatan versi sebelumnya (nomor 7–12) agar tidak dobel. */
	foreach ( range( 7, 12 ) as $old_i ) {
		$old = smp_seed_find( 'post', 'berita-' . $old_i );
		if ( $old ) {
			wp_delete_post( $old, true );
		}
	}
	foreach ( $news as $i => $n ) {
		$key   = $i < 7 ? 'berita-' . $i : 'berita-baru-' . $i;
		$thumb = $g( $n[4] );
		$have  = smp_seed_find( 'post', $key );
		if ( $have ) {
			if ( $thumb && smp_is_placeholder_img( (int) get_post_thumbnail_id( $have ) ) ) {
				set_post_thumbnail( $have, $thumb );
			}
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
		if ( $id && ! is_wp_error( $id ) && $thumb ) {
			set_post_thumbnail( $id, $thumb );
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
