<?php
/**
 * Halaman "Pengaturan Sekolah" (tanpa plugin): semua konten statis dikelola di sini.
 * Disimpan di satu opsi: smp_settings.
 */
defined( 'ABSPATH' ) || exit;

/** Skema field: [label, tipe, default, bantuan]. Tipe: text|textarea|url|email|image|gallery|checkbox|select|date. Select memakai elemen ke-5 (daftar pilihan). */
function smp_fields(): array {
	static $f = null;
	if ( null !== $f ) {
		return $f;
	}
	$sambutan = "Assalamu'alaikum warahmatullahi wabarakatuh, selamat datang di website resmi SMP Muhammadiyah Banguntapan tercinta kehadiran ruang digital ini kami dedikasikan sebagai jendela informasi yang cepat dan terbuka sekaligus menjadi jembatan silaturahmi antara sekolah orang tua dan masyarakat luas sebagai institusi pendidikan kami berkomitmen menyelenggarakan pendidikan yang seimbang dengan tidak hanya memacu keunggulan prestasi akademik tetapi juga menanamkan karakter yang kuat melalui penerapan kurikulum terpadu dengan visi mulia yaitu mencetak generasi penerus yang berilmu berakhlak mulia serta bertakwa terima kasih atas kepercayaan anda mari terus bersinergi mewujudkan lingkungan belajar yang inspiratif dan membawa keberkahan bagi masa depan anak-anak kita.";
	$sejarah  = "**SMP Muhammadiyah Banguntapan,** didirikan pada tahun 1977 dan awalnya berlokasi di Kampung Kalangan, sebelah utara Jalan Wonosari. Seiring berkembangnya kebutuhan pendidikan, sekolah ini kemudian pindah ke Dusun Wiyoro Lor, Desa Baturetno, Kecamatan Banguntapan, Kabupaten Bantul, di bawah naungan Pimpinan Daerah Muhammadiyah (PDM) Kabupaten Bantul.\n\nPada tahun 2010, sekolah memperluas area dengan membeli lahan baru di seberang bangunan utama. Pembangunan gedung tambahan dilakukan pada tahun 2015–2016 dan hingga sekarang digunakan untuk mendukung kegiatan belajar mengajar.\n\nSelama lebih dari empat dekade, SMP Muhammadiyah Banguntapan terus mengembangkan sarana dan kualitas pendidikannya. Sekolah ini juga menerapkan kurikulum ISMUBA (Al-Islam, Kemuhammadiyahan, dan Bahasa Arab) sebagai dasar untuk membentuk siswa yang berkarakter Islami dan memiliki moral yang kuat.";

	$f = array(
		'umum'      => array( 'title' => 'Tampilan Umum', 'fields' => array(
			'logo'       => array( 'Logo sekolah', 'image', 0, 'Nama & tagline situs diubah di Pengaturan → Umum.' ),
			'hero_image' => array( 'Foto hero beranda (apel/upacara)', 'image', 0, 'Disarankan lebar minimal 1600 px.' ),
			'hero_pre'   => array( 'Teks kecil hero', 'text', 'Selamat Datang Di' ),
			'hero_title' => array( 'Judul hero', 'text', 'SMP Muhammadiyah Banguntapan' ),
			'hero_sub'   => array( 'Subteks hero', 'text', 'Mewujudkan Pendidikan Yang Unggul, Berkarakter, Dan Berlandaskan Nilai-Nilai Islam' ),
		) ),
		'sambutan'  => array( 'title' => 'Kata Sambutan', 'fields' => array(
			'sambutan_judul' => array( 'Judul', 'text', 'Kata Sambutan' ),
			'sambutan_foto'  => array( 'Foto kepala sekolah', 'image', 0, 'Kosongkan untuk memakai siluet.' ),
			'sambutan_teks'  => array( 'Teks sambutan', 'textarea', $sambutan ),
		) ),
		'statistik' => array( 'title' => 'Statistik (4 kotak hijau)', 'fields' => array() ),
		'keunggulan' => array( 'title' => 'Keunggulan', 'fields' => array(
			'kg_label'   => array( 'Label kecil', 'text', 'Keunggulan' ),
			'kg_judul'   => array( 'Judul bagian', 'text', 'Tempat tumbuhnya ilmu, akhlak, dan karya' ),
			'kg1_judul'  => array( 'Kartu foto: judul', 'text', 'Kurikulum ISMUBA' ),
			'kg1_teks'   => array( 'Kartu foto: teks', 'text', 'Al-Islam, Kemuhammadiyahan, dan Bahasa Arab hadir dalam keseharian siswa, bukan hanya di dalam kelas.' ),
			'kg1_foto'   => array( 'Kartu foto: gambar', 'image', 0 ),
			'kg2_judul'  => array( 'Kartu hijau: judul', 'text', 'Ekstrakurikuler yang menyalurkan bakat' ),
			'kg2_chips'  => array( 'Kartu hijau: daftar ekskul', 'text', 'Hizbul Wathan, Tapak Suci, Tahfidz, Olahraga, Seni', 'Pisahkan dengan koma.' ),
			'kg2_foto1'  => array( 'Kartu hijau: foto atas', 'image', 0 ),
			'kg2_foto2'  => array( 'Kartu hijau: foto bawah', 'image', 0 ),
			'kg3_judul'  => array( 'Blok teks: judul', 'text', 'Berakhlak mulia, berlandaskan Al-Islam' ),
			'kg3_teks'   => array( 'Blok teks: isi', 'textarea', 'Nilai-nilai Islam kami hadirkan dalam keseharian sekolah, mulai dari sholat berjamaah dan tadarus hingga kajian pagi. Bukan sekadar kewajiban, tetapi kebiasaan yang membentuk pribadi jujur, santun, dan bertanggung jawab.' ),
			'kg3_tautan' => array( 'Blok teks: kegiatan', 'text', 'Sholat Dhuha, Tadarus, Kajian Pagi, Pesantren Kilat, Hari Besar Islam', 'Pisahkan dengan koma.' ),
		) ),
		'profil'    => array( 'title' => 'Profil Sekolah', 'fields' => array(
			'sejarah_foto'  => array( 'Foto gedung sekolah', 'image', 0 ),
			'sejarah_teks'  => array( 'Teks sejarah', 'textarea', $sejarah, 'Pisahkan paragraf dengan satu baris kosong. Tulis **teks** untuk huruf tebal.' ),
		) ),
		'visimisi'  => array( 'title' => 'Visi & Misi', 'fields' => array(
			'visi'   => array( 'Visi', 'textarea', 'Mewujudkan generasi yang unggul dalam prestasi, berkarakter Islami, dan berkemajuan' ),
			'misi_1' => array( 'Misi 01', 'text', 'Menyelenggarakan pendidikan yang menumbuhkan akhlak mulia dan ketaatan beribadah.' ),
			'misi_2' => array( 'Misi 02', 'text', 'Mengembangkan potensi akademik dan non-akademik siswa secara menyeluruh.' ),
			'misi_3' => array( 'Misi 03', 'text', 'Membangun budaya belajar yang disiplin, mandiri, dan kompetitif.' ),
			'misi_4' => array( 'Misi 04', 'text', 'Menjalin kerja sama dengan orang tua dan masyarakat dalam mendidik siswa.' ),
		) ),
		'timeline'  => array( 'title' => 'Timeline Sekolah', 'fields' => array() ),
		'galeri'    => array( 'title' => 'Galeri Sekolah', 'fields' => array(
			'galeri_ids' => array( 'Foto galeri', 'gallery', '', 'Pilih banyak foto sekaligus. Susunan mengikuti urutan pilihan. Ukuran kotak menyesuaikan foto (lanskap/potret) otomatis.' ),
		) ),
		'program'   => array( 'title' => 'Program Unggulan & Ekstrakurikuler', 'fields' => array(
			'program_intro' => array( 'Pengantar halaman Program Unggulan', 'textarea', 'Program-program yang menjadi ciri pendidikan di SMP Muhammadiyah Banguntapan.', 'Daftar program diubah lewat menu Program Unggulan di sebelah kiri.' ),
			'ekskul_intro'  => array( 'Pengantar halaman Ekstrakurikuler', 'textarea', 'Wadah bagi siswa untuk menyalurkan minat dan bakat di luar jam pelajaran.', 'Daftar ekskul diubah lewat menu Ekstrakurikuler di sebelah kiri.' ),
		) ),
		'popup'     => array( 'title' => 'Pop-up Informasi', 'fields' => array(
			'popup_on'      => array( 'Pop-up', 'checkbox', '1', 'Centang untuk menampilkan pop-up saat pengunjung membuka website.' ),
			'popup_judul'   => array( 'Judul', 'text', 'Pendaftaran Murid Baru 2027/2028 Telah Dibuka' ),
			'popup_gambar'  => array( 'Gambar (opsional)', 'image', 0, 'Disarankan landscape, lebar minimal 800 px (mis. brosur atau poster).' ),
			'popup_teks'    => array( 'Isi informasi', 'textarea', 'SMP Muhammadiyah Banguntapan membuka Sistem Penerimaan Murid Baru (SPMB) tahun ajaran 2027/2028. Ikuti informasi terbaru melalui halaman Berita.', 'Pisahkan paragraf dengan satu baris kosong.' ),
			'popup_tombol'  => array( 'Teks tombol (kosongkan bila tanpa tombol)', 'text', 'Baca Selengkapnya' ),
			'popup_url'     => array( 'Tautan tombol', 'url', '', 'Kosongkan untuk mengarah ke halaman Berita.' ),
			'popup_frek'    => array( 'Seberapa sering tampil', 'select', 'sesi', '', array( 'sesi' => 'Sekali setiap kunjungan (disarankan)', 'hari' => 'Sekali sehari', 'selalu' => 'Setiap halaman dibuka' ) ),
			'popup_mulai'   => array( 'Tampil mulai tanggal (opsional)', 'date', '' ),
			'popup_selesai' => array( 'Tampil sampai tanggal (opsional)', 'date', '', 'Setelah tanggal ini pop-up otomatis berhenti tampil.' ),
		) ),
		'wa'        => array( 'title' => 'Chat WhatsApp', 'fields' => array(
			'wa_on'     => array( 'Tombol WhatsApp', 'checkbox', '1', 'Centang untuk menampilkan tombol chat mengambang di semua halaman.' ),
			'wa_nomor'  => array( 'Nomor WhatsApp', 'text', '', 'Contoh: 081234567890 atau 6281234567890. Tombol baru tampil setelah nomor diisi.' ),
			'wa_label'  => array( 'Teks pada tombol', 'text', 'Chat WhatsApp' ),
			'wa_pesan'  => array( 'Pesan pembuka', 'text', 'Assalamu\'alaikum, saya ingin bertanya tentang SMP Muhammadiyah Banguntapan.', 'Teks yang sudah terisi otomatis saat pengunjung membuka WhatsApp.' ),
			'wa_posisi' => array( 'Posisi tombol', 'select', 'kanan', '', array( 'kanan' => 'Kanan bawah', 'kiri' => 'Kiri bawah' ) ),
		) ),
		'sidebar'   => array( 'title' => 'Sidebar', 'fields' => array(
			'sidebar_on'  => array( 'Sidebar', 'checkbox', '1', 'Tampil di halaman Berita, isi berita, hasil pencarian, dan halaman umum. Isi diatur di Tampilan → Widget → Sidebar Sekolah; bila kosong dipakai isi bawaan.' ),
			'sidebar_pos' => array( 'Posisi sidebar', 'select', 'kanan', '', array( 'kanan' => 'Kanan', 'kiri' => 'Kiri' ) ),
		) ),
		'kontak'    => array( 'title' => 'Kontak & Footer', 'fields' => array(
			'footer_desc'   => array( 'Deskripsi singkat footer', 'textarea', 'Mencetak generasi unggul, berkarakter Islami, dan berkemajuan melalui pendidikan yang ramah, disiplin, dan berprestasi.' ),
			'kontak_intro'  => array( 'Paragraf pengantar halaman Kontak', 'textarea', 'Punya pertanyaan atau ingin berkunjung? Hubungi kami lewat informasi di bawah atau kirim pesan langsung.' ),
			'alamat'        => array( 'Alamat', 'textarea', "Banguntapan, Bantul,\nDaerah Istimewa Yogyakarta" ),
			'telepon'       => array( 'Telepon', 'text', '(0274) 000 000' ),
			'email'         => array( 'Email', 'email', 'info@sekolah.sch.id', 'Pesan dari formulir Kontak dikirim ke alamat ini.' ),
			'jam'           => array( 'Jam layanan', 'text', 'Senin – Jumat, 07.00 – 15.00 WIB' ),
			'wpforms_id'    => array( 'ID formulir WPForms (opsional)', 'text', '', 'Kosongkan untuk memakai formulir bawaan theme (tersimpan di menu Pesan Masuk). Bila diisi angka ID dari WPForms, formulir WPForms yang tampil di halaman Kontak.' ),
			'kontak_galeri_ids' => array( 'Foto mini galeri halaman Kontak', 'gallery', '', 'Pilih sampai 6 foto untuk galeri kecil di halaman Kontak. Bila dikosongkan, dipakai foto dari Galeri Sekolah; bila itu juga kosong, dipakai foto sekolah bawaan theme.' ),
			'maps_embed'    => array( 'Alamat embed Google Maps (peta footer)', 'url', 'https://www.google.com/maps?q=SMP+Muhammadiyah+Banguntapan&output=embed', 'Peta ditampilkan di footer (desktop & tablet), tidak lagi di halaman Kontak. Kosongkan kolom ini bila peta footer tidak diinginkan. Google Maps → Bagikan → Sematkan peta → salin isi src="…".' ),
		) ),
		'sosial'    => array( 'title' => 'Media Sosial', 'fields' => array(
			'ig_handle' => array( 'Instagram – nama akun', 'text', '@smpmoeba' ),
			'ig_url'    => array( 'Instagram – tautan', 'url', 'https://www.instagram.com/smpmoeba' ),
			'fb_handle' => array( 'Facebook – nama', 'text', 'Smpmoeba' ),
			'fb_url'    => array( 'Facebook – tautan', 'url', 'https://www.facebook.com/smpmoeba' ),
			'tt_handle' => array( 'TikTok – nama akun', 'text', '@spemuba.bantul' ),
			'tt_url'    => array( 'TikTok – tautan', 'url', 'https://www.tiktok.com/@spemuba.bantul' ),
			'yt_handle' => array( 'YouTube – nama', 'text', '@spemuba.tv' ),
			'yt_url'    => array( 'YouTube – tautan', 'url', 'https://www.youtube.com/@spemuba.tv' ),
		) ),
	);

	$nums   = array( '40+', '16', '7', '200+' );
	$labels = array( 'Tahun Berdiri', 'Guru & Karyawan', 'Ekstrakurikuler', 'Siswa Aktif' );
	for ( $i = 1; $i <= 4; $i++ ) {
		$f['statistik']['fields'][ "stat_{$i}_num" ]   = array( "Kotak $i – angka", 'text', $nums[ $i - 1 ] );
		$f['statistik']['fields'][ "stat_{$i}_label" ] = array( "Kotak $i – keterangan", 'text', $labels[ $i - 1 ] );
	}
	$tl = array(
		array( '1986', 'Sekolah berdiri pertama kali di kawasan Banguntapan, Bantul.' ),
		array( '2010', 'Perluasan lahan dan pembenahan fasilitas belajar dilakukan.' ),
		array( '2016', 'Gedung baru rampung dibangun untuk menunjang kegiatan belajar.' ),
		array( 'KINI', 'Menerapkan kurikulum ISMUBA berbasis Al-Islam dan kemuhammadiyahan.' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$f['timeline']['fields'][ "tl_{$i}_judul" ] = array( "Titik $i – judul", 'text', $tl[ $i - 1 ][0] );
		$f['timeline']['fields'][ "tl_{$i}_teks" ]  = array( "Titik $i – deskripsi", 'text', $tl[ $i - 1 ][1] );
	}
	/** Memungkinkan varian theme (mis. pop-up Portrait) menyesuaikan label/bantuan field tanpa mengubah kunci opsi. */
	$f = apply_filters( 'smp_fields', $f );
	return $f;
}

function smp_defaults(): array {
	static $d = null;
	if ( null === $d ) {
		$d = array();
		foreach ( smp_fields() as $s ) {
			foreach ( $s['fields'] as $k => $def ) {
				$d[ $k ] = $def[2];
			}
		}
	}
	return $d;
}

/** Ambil nilai pengaturan (kembali ke bawaan bila belum pernah disimpan). */
function smp_get( string $key ) {
	$o = get_option( 'smp_settings' );
	if ( is_array( $o ) && array_key_exists( $key, $o ) ) {
		return $o[ $key ];
	}
	$d = smp_defaults();
	return $d[ $key ] ?? '';
}

function smp_sanitize_settings( $in ): array {
	$in  = is_array( $in ) ? $in : array();
	$out = array();
	foreach ( smp_fields() as $s ) {
		foreach ( $s['fields'] as $k => $def ) {
			$v = $in[ $k ] ?? '';
			switch ( $def[1] ) {
				case 'image':
					$v = absint( $v );
					break;
				case 'gallery':
					$v = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $v ) ) ) );
					break;
				case 'textarea':
					$v = sanitize_textarea_field( $v );
					break;
				case 'checkbox':
					$v = '1' === (string) $v ? '1' : '';
					break;
				case 'select':
					$v = array_key_exists( (string) $v, (array) ( $def[4] ?? array() ) ) ? (string) $v : (string) $def[2];
					break;
				case 'date':
					$v = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? (string) $v : '';
					break;
				case 'url':
					$v = esc_url_raw( $v );
					break;
				case 'email':
					$v = sanitize_email( $v );
					break;
				default:
					$v = sanitize_text_field( $v );
			}
			$out[ $k ] = $v;
		}
	}
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'smp_group', 'smp_settings', array( 'sanitize_callback' => 'smp_sanitize_settings' ) );
} );
// Editor (bukan hanya Administrator) boleh mengubah pengaturan ini.
add_filter( 'option_page_capability_smp_group', fn() => 'edit_others_posts' );

add_action( 'admin_menu', function () {
	add_menu_page( 'Pengaturan Sekolah', 'Pengaturan Sekolah', 'edit_others_posts', 'smp-settings', 'smp_settings_page', 'dashicons-building', 3 );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_smp-settings' === $hook ) {
		wp_enqueue_media();
	}
} );

function smp_media_field( string $name, $val, bool $multi ): void {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $val ) ) );
	echo '<div class="smp-media" data-multi="' . ( $multi ? '1' : '0' ) . '">';
	echo '<input type="hidden" name="smp_settings[' . esc_attr( $name ) . ']" value="' . esc_attr( implode( ',', $ids ) ) . '">';
	echo '<div class="smp-prev">';
	foreach ( $ids as $id ) {
		echo wp_get_attachment_image( $id, 'thumbnail' );
	}
	echo '</div><p><button type="button" class="button smp-pick">' . ( $multi ? 'Pilih foto' : 'Pilih gambar' ) . '</button> <button type="button" class="button-link smp-clear">Hapus</button></p></div>';
}

function smp_settings_page(): void {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Pengaturan Sekolah</h1><p>Semua isi statis website (sambutan, statistik, visi-misi, kontak, media sosial, galeri, pop-up, WhatsApp, sidebar) diubah di sini. Berita, guru, dan pesan masuk punya menu sendiri di sebelah kiri.</p>';
	if ( isset( $_GET['smp_seeded'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Data contoh selesai dibuat.</p></div>';
	}
	echo '<form method="post" action="options.php">';
	settings_fields( 'smp_group' );
	foreach ( smp_fields() as $sec => $s ) {
		echo '<h2 class="title" id="sec-' . esc_attr( $sec ) . '">' . esc_html( $s['title'] ) . '</h2><table class="form-table" role="presentation">';
		foreach ( $s['fields'] as $k => $def ) {
			[ $label, $type ] = $def;
			$help = $def[3] ?? '';
			$val  = smp_get( $k );
			$id   = 'smp_' . $k;
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
			if ( 'image' === $type || 'gallery' === $type ) {
				smp_media_field( $k, $val, 'gallery' === $type );
			} elseif ( 'checkbox' === $type ) {
				echo '<label><input id="' . esc_attr( $id ) . '" type="checkbox" name="smp_settings[' . esc_attr( $k ) . ']" value="1" ' . checked( $val, '1', false ) . '> Aktifkan</label>';
			} elseif ( 'select' === $type ) {
				echo '<select id="' . esc_attr( $id ) . '" name="smp_settings[' . esc_attr( $k ) . ']">';
				foreach ( (array) ( $def[4] ?? array() ) as $ov => $ol ) {
					echo '<option value="' . esc_attr( $ov ) . '"' . selected( (string) $val, (string) $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
			} elseif ( 'textarea' === $type ) {
				echo '<textarea id="' . esc_attr( $id ) . '" name="smp_settings[' . esc_attr( $k ) . ']" rows="5" class="large-text">' . esc_textarea( $val ) . '</textarea>';
			} else {
				echo '<input id="' . esc_attr( $id ) . '" type="' . ( 'url' === $type ? 'url' : ( 'email' === $type ? 'email' : ( 'date' === $type ? 'date' : 'text' ) ) ) . '" name="smp_settings[' . esc_attr( $k ) . ']" value="' . esc_attr( $val ) . '" class="large-text">';
			}
			if ( $help ) {
				echo '<p class="description">' . esc_html( $help ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}
	submit_button( 'Simpan Perubahan' );
	echo '</form>';
	if ( current_user_can( 'manage_options' ) ) {
		echo '<hr><h2 class="title">Data contoh</h2><p>Membuat halaman, menu, berita, guru, dan foto contoh yang belum ada (tidak menimpa data yang sudah Anda ubah).</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'smp_seed' );
		echo '<input type="hidden" name="action" value="smp_seed">';
		submit_button( 'Buat data contoh', 'secondary' );
		echo '</form>';
	}
	echo '</div>';
}

add_action( 'admin_head', function () {
	if ( get_current_screen() && 'toplevel_page_smp-settings' === get_current_screen()->id ) {
		echo '<style>.smp-prev img{width:90px;height:90px;object-fit:cover;border-radius:6px;margin:0 6px 6px 0}.form-table th{width:240px}</style>';
	}
} );

add_action( 'admin_footer', function () {
	if ( ! get_current_screen() || 'toplevel_page_smp-settings' !== get_current_screen()->id ) {
		return;
	}
	?>
<script>
jQuery(function($){
  $(document).on('click','.smp-pick',function(e){
    e.preventDefault();
    var w=$(this).closest('.smp-media'),multi=w.data('multi')==1;
    var frame=wp.media({title:'Pilih gambar',multiple:multi?'add':false,library:{type:'image'}});
    frame.on('open',function(){
      var v=w.find('input[type=hidden]').val();if(!v)return;
      var sel=frame.state().get('selection');
      v.split(',').forEach(function(id){var at=wp.media.attachment(id);at.fetch();sel.add(at);});
    });
    frame.on('select',function(){
      var ids=[],html='';
      frame.state().get('selection').each(function(a){a=a.toJSON();ids.push(a.id);var u=(a.sizes&&a.sizes.thumbnail)?a.sizes.thumbnail.url:a.url;html+='<img src="'+u+'" alt="">';});
      w.find('input[type=hidden]').val(ids.join(','));w.find('.smp-prev').html(html);
    });
    frame.open();
  });
  $(document).on('click','.smp-clear',function(e){e.preventDefault();var w=$(this).closest('.smp-media');w.find('input[type=hidden]').val('');w.find('.smp-prev').empty();});
});
</script>
	<?php
} );
