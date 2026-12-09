<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_starter_content() {
	$news = array(
		array( 'spmb', 'berita-1-2', 'Telah dibuka!, Sistem penerimaan Murid Baru Tahun Ajaran 2027/2028', 'SMP Muhammadiyah Banguntapan telah resmi membuka pendaftaran Sistem Penerimaan Murid Baru (SPMB) untuk tahun ajaran 2027/2028.' ),
		array( 'jumat-ceria', 'berita-1-1', "Wujudkan Siswa Sehat dan Bahagia, SMP Muhammadiyah Banguntapan Rutin Adakan Program 'Jumat Ceria'", "SMP Muhammadiyah Banguntapan secara konsisten melaksanakan program 'Jumat Ceria' dengan tujuan untuk mewujudkan siswa yang sehat dan bahagia." ),
		array( 'uang-saku', 'berita-1-5', 'Penyerahan Uang Saku kepada Finalis OlympicAD VIII Makassar dari PCM Banguntapan Utara', 'Pimpinan Cabang Muhammadiyah (PCM) Banguntapan Utara memberikan dukungan langsung melalui acara penyerahan uang saku kepada para siswa berprestasi.' ),
		array( 'pemilihan-ipm', 'berita-1-4', 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua IPM sebagai ajang regenerasi kepemimpinan siswa.', 'SMP Muhammadiyah Banguntapan menggelar pemilihan Ketua Ikatan Pelajar Muhammadiyah (IPM) sebagai ajang regenerasi kepemimpinan siswa.' ),
		array( 'workshop-kelas', 'berita-1-3', 'Tingkatkan Kualitas Pembelajaran, SMP Muhammadiyah Banguntapan Gelar Workshop Pengelolaan Kelas', 'Sebagai upaya untuk meningkatkan kualitas pembelajaran, sekolah menyelenggarakan Workshop Pengelolaan Kelas pada hari Senin, 21 September 2026.' ),
		array( 'police-goes-to-school', 'berita-1-6', 'SMP Muhammadiyah Banguntapan mengadakan sosialisasi untuk meningkatkan wawasan dan kedisiplinan siswa.', 'Melalui program "Police Goes to School", SMP Muhammadiyah Banguntapan bekerja sama dengan jajaran kepolisian setempat sukses menyelenggarakan kegiatan sosialisasi.' ),
		array( 'ketua-ipm-terpilih', 'berita-2-2', 'Selamat dan Sukses: Dinda Amira K. Terpilih Sebagai Ketua IPM SMP Muhammadiyah Banguntapan 2026-2027', 'Semoga kandidat yang terpilih mampu membawa IPM menjadi lebih aktif, kreatif, dan berkemajuan.' ),
		array( 'hari-batik', 'berita-2-1', 'Peringati Hari Batik Nasional 2026, SMP Muhammadiyah Banguntapan Usung Pesan "Lestarikan Budaya, Jaga Jati Diri Bangsa"', 'Dalam rangka merayakan Hari Batik Nasional pada 2 Oktober 2026, siswa-siswi SMP Muhammadiyah Banguntapan tampil mengenakan ragam busana batik untuk menumbuhkan kebanggaan terhadap warisan budaya nusantara.' ),
		array( 'hari-kesaktian-pancasila', 'berita-2-3', 'SMP Muhammadiyah Banguntapan Peringati Hari Kesaktian Pancasila 1 Oktober 2026 dengan Semangat Persatuan Bangsa', 'Melalui poster resminya, SMP Muhammadiyah Banguntapan mengajak seluruh siswa untuk memperingati Hari Kesaktian Pancasila sebagai wujud cinta tanah air.' ),
	);

	$attachments = array();
	$posts       = array(
		'beranda' => array(
			'post_type'  => 'page',
			'post_title' => 'Beranda',
		),
		'profil'  => array(
			'post_type'    => 'page',
			'post_title'   => 'Profil Sekolah',
			'template'     => 'page-templates/template-profil.php',
			'thumbnail'    => '{{img-gedung}}',
			'post_content' => '<p><strong>SMP Muhammadiyah Banguntapan,</strong> didirikan pada tahun 1977 dan awalnya berlokasi di Kampung Kalangan, sebelah utara Jalan Wonosari. Seiring berkembangnya kebutuhan pendidikan, sekolah ini kemudian pindah ke Dusun Wiyoro Lor, Desa Baturetno, Kecamatan Banguntapan, Kabupaten Bantul, di bawah naungan Pimpinan Daerah Muhammadiyah (PDM) Kabupaten Bantul.</p><p>Pada tahun 2010, sekolah memperluas area dengan membeli lahan baru di seberang bangunan utama. Pembangunan gedung tambahan dilakukan pada tahun 2015–2016 dan hingga sekarang digunakan untuk mendukung kegiatan belajar mengajar.</p><p>Selama lebih dari empat dekade, SMP Muhammadiyah Banguntapan terus mengembangkan sarana dan kualitas pendidikannya. Sekolah ini juga menerapkan kurikulum ISMUBA (Al-Islam, Kemuhammadiyahan, dan Bahasa Arab) sebagai dasar untuk membentuk siswa yang berkarakter Islami dan memiliki moral yang kuat.</p>',
		),
		'galeri'  => array(
			'post_type'  => 'page',
			'post_title' => 'Galeri Sekolah',
			'template'   => 'page-templates/template-galeri.php',
		),
		'berita'  => array(
			'post_type'  => 'page',
			'post_title' => 'Berita',
		),
		'kontak'  => array(
			'post_type'    => 'page',
			'post_title'   => 'Kontak',
			'template'     => 'page-templates/template-kontak.php',
			'post_content' => '<p>Punya pertanyaan atau ingin berkunjung? Hubungi kami lewat informasi di bawah atau kirim pesan langsung.</p>',
		),
	);

	$attachments['img-gedung'] = array(
		'post_title' => 'Gedung sekolah',
		'file'       => 'assets/images/demo/gedung-sekolah.jpg',
	);

	foreach ( $news as $item ) {
		$attachments[ 'img-' . $item[0] ] = array(
			'post_title' => $item[2],
			'file'       => 'assets/images/demo/' . $item[1] . '.jpg',
		);
		$posts[ $item[0] ]                = array(
			'post_type'    => 'post',
			'post_title'   => $item[2],
			'post_excerpt' => $item[3],
			'post_content' => '<p>' . $item[3] . '</p><p>Isi berita contoh. Ganti dengan isi berita yang sebenarnya.</p>',
			'thumbnail'    => '{{img-' . $item[0] . '}}',
		);
	}

	$menu_items = array(
		'beranda' => array( 'Beranda', 'Beranda' ),
		'profil'  => array( 'Profil', 'Profil Sekolah' ),
		'galeri'  => array( 'Galeri', 'Galeri' ),
		'berita'  => array( 'Berita', 'Berita' ),
		'kontak'  => array( 'Kontak', 'Kontak' ),
	);
	$primary    = array();
	$footer     = array();

	foreach ( $menu_items as $slug => $titles ) {
		$primary[] = array(
			'type'      => 'post_type',
			'object'    => 'page',
			'object_id' => '{{' . $slug . '}}',
			'title'     => $titles[0],
		);
	}

	foreach ( array( 'beranda', 'profil', 'berita', 'galeri', 'kontak' ) as $slug ) {
		$footer[] = array(
			'type'      => 'post_type',
			'object'    => 'page',
			'object_id' => '{{' . $slug . '}}',
			'title'     => $menu_items[ $slug ][1],
		);
	}

	return array(
		'options'     => array(
			'blogname'        => 'SMP Muhammadiyah Banguntapan',
			'blogdescription' => 'Mencetak Generasi Unggul, Berkarakter, dan Berkemajuan',
			'show_on_front'   => 'page',
			'page_on_front'   => '{{beranda}}',
			'page_for_posts'  => '{{berita}}',
		),
		'attachments' => $attachments,
		'posts'       => $posts,
		'nav_menus'   => array(
			'primary' => array(
				'name'  => 'Menu Utama',
				'items' => $primary,
			),
			'footer'  => array(
				'name'  => 'Menu Footer',
				'items' => $footer,
			),
		),
	);
}
