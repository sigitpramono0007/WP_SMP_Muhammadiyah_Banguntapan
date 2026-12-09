<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_defaults() {
	return array(
		'smp_hero_kicker'       => 'Selamat Datang Di',
		'smp_hero_title'        => 'SMP Muhammadiyah Banguntapan',
		'smp_hero_text'         => 'Mewujudkan Pendidikan Yang Unggul, Berkarakter, Dan Berlandaskan Nilai-Nilai Islam',

		'smp_welcome_title'     => 'Kata Sambutan',
		'smp_welcome_text'      => "Assalamu’alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di website resmi SMP Muhammadiyah Banguntapan. Kehadiran ruang digital ini kami dedikasikan sebagai jendela informasi yang cepat dan terbuka, sekaligus menjadi jembatan silaturahmi antara sekolah, orang tua, dan masyarakat luas.\nSebagai institusi pendidikan Muhammadiyah, kami berkomitmen menyelenggarakan pendidikan yang seimbang. Kami tidak hanya memacu keunggulan prestasi akademik, tetapi juga menanamkan karakter islami yang kuat melalui penerapan kurikulum ISMUBA (Al-Islam, Kemuhammadiyahan, dan Bahasa Arab). Visi kami jelas: mencetak generasi penerus yang berilmu, berakhlak mulia, dan bertakwa.\nTerima kasih atas kepercayaan Anda. Mari terus bersinergi mewujudkan lingkungan belajar yang inspiratif dan membawa keberkahan bagi masa depan anak-anak kita.",

		'smp_stat_1_number'     => '40+',
		'smp_stat_1_label'      => 'Tahun Berdiri',
		'smp_stat_2_number'     => '16',
		'smp_stat_2_label'      => 'Guru & Karyawan',
		'smp_stat_3_number'     => '7',
		'smp_stat_3_label'      => 'Ekstrakurikuler',
		'smp_stat_4_number'     => '200+',
		'smp_stat_4_label'      => 'Siswa Aktif',

		'smp_adv_eyebrow'       => 'Keunggulan',
		'smp_adv_title'         => 'Tempat tumbuhnya ilmu, akhlak, dan karya',
		'smp_curriculum_title'  => 'Kurikulum ISMUBA',
		'smp_curriculum_text'   => 'Al-Islam, Kemuhammadiyahan, dan Bahasa Arab hadir dalam keseharian siswa, bukan hanya di dalam kelas.',
		'smp_extra_title'       => 'Ekstrakurikuler yang menyalurkan bakat',
		'smp_extra_tags'        => 'Hizbul Wathan, Tapak Suci, Tahfidz, Olahraga, Seni',
		'smp_faith_title'       => 'Berakhlak mulia, berlandaskan Al-Islam',
		'smp_faith_text'        => 'Nilai-nilai Islam kami hadirkan dalam keseharian sekolah, mulai dari sholat berjamaah dan tadarus hingga kajian pagi. Bukan sekadar kewajiban, tetapi kebiasaan yang membentuk pribadi jujur, santun, dan bertanggung jawab.',
		'smp_faith_tags'        => 'Sholat Dhuha, Tadarus, Kajian Pagi, Pesantren Kilat, Hari Besar Islam',

		'smp_news_title'        => 'Berita Terkini',
		'smp_news_button'       => 'Selengkapnya',

		'smp_address'           => "Banguntapan, Bantul,\nDaerah Istimewa Yogyakarta",
		'smp_phone'             => '(0274) 000 000',
		'smp_email'             => 'info@sekolah.sch.id',
		'smp_hours'             => 'Senin – Jumat, 07.00 – 15.00 WIB',
		'smp_maps_url'          => '',
		'smp_footer_desc'       => 'Mencetak generasi unggul, berkarakter Islami, dan berkemajuan melalui pendidikan yang ramah, disiplin, dan berprestasi.',
		'smp_footer_copyright'  => '',
		'smp_contact_recipient' => '',

		'smp_instagram_label'   => '@smpmoeba',
		'smp_instagram_url'     => '',
		'smp_facebook_label'    => 'Smpmoeba',
		'smp_facebook_url'      => '',
		'smp_tiktok_label'      => '@spemuba.bantul',
		'smp_tiktok_url'        => '',
		'smp_youtube_label'     => '@spemuba.tv',
		'smp_youtube_url'       => '',
	);
}

function smp_mod( $key ) {
	$defaults = smp_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

function smp_split_list( $text ) {
	$items = preg_split( '/[,\n]+/', (string) $text );

	return array_values( array_filter( array_map( 'trim', $items ), 'strlen' ) );
}

function smp_split_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );

	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

function smp_theme_image( $file, $attr = array() ) {
	$attr = wp_parse_args(
		$attr,
		array(
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
	$path = get_theme_file_path( 'assets/images/' . $file );
	$info = file_exists( $path ) ? wp_getimagesize( $path ) : false;

	if ( $info ) {
		$attr['width']  = $info[0];
		$attr['height'] = $info[1];
	}

	$html = '<img src="' . esc_url( get_theme_file_uri( 'assets/images/' . $file ) ) . '"';

	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}

	return $html . '>';
}

function smp_image( $mod, $fallback_file, $size = 'large', $attr = array() ) {
	$attachment_id = absint( get_theme_mod( $mod ) );

	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		return wp_get_attachment_image( $attachment_id, $size, false, $attr );
	}

	return smp_theme_image( $fallback_file, $attr );
}

function smp_news_url() {
	$page_id = (int) get_option( 'page_for_posts' );

	return $page_id ? get_permalink( $page_id ) : home_url( '/' );
}

function smp_the_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a href="%1$s" class="custom-logo-link" rel="home"><img class="custom-logo" src="%2$s" alt="%3$s" width="174" height="168"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

function smp_fallback_menu( $args = array() ) {
	$class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'primary-menu';
	$items = array(
		array( 'Beranda', home_url( '/' ) ),
	);

	$pages = array(
		'profil' => 'Profil',
		'galeri' => 'Galeri',
	);

	foreach ( $pages as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$items[] = array( $label, get_permalink( $page ) );
		}
	}

	$items[] = array( 'Berita', smp_news_url() );

	$contact = get_page_by_path( 'kontak' );
	if ( $contact ) {
		$items[] = array( 'Kontak', get_permalink( $contact ) );
	}

	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		echo '<li class="menu-item"><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li>';
	}
	echo '</ul>';
}

function smp_social_networks() {
	return array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'tiktok'    => 'TikTok',
		'youtube'   => 'YouTube',
	);
}

function smp_social_icon( $network ) {
	$icons = array(
		'instagram' => '<svg class="icon" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><defs><linearGradient id="smp-ig" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#fdc830"/><stop offset=".5" stop-color="#f1415a"/><stop offset="1" stop-color="#8a3ab9"/></linearGradient></defs><rect width="48" height="48" rx="11" fill="url(#smp-ig)"/><rect x="11" y="11" width="26" height="26" rx="8" fill="none" stroke="#fff" stroke-width="3"/><circle cx="24" cy="24" r="6.5" fill="none" stroke="#fff" stroke-width="3"/><circle cx="32" cy="16" r="2" fill="#fff"/></svg>',
		'facebook'  => '<svg class="icon" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><circle cx="24" cy="24" r="24" fill="#1877f2"/><path fill="#fff" d="M26.6 38V26.2h4l.6-4.6h-4.6v-2.9c0-1.3.4-2.2 2.3-2.2h2.4v-4.1c-.4-.1-1.9-.2-3.5-.2-3.5 0-5.9 2.1-5.9 6v3.4h-4v4.6h4V38z"/></svg>',
		'tiktok'    => '<svg class="icon" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><circle cx="24" cy="24" r="24" fill="#000"/><path fill="#25f4ee" d="M26 12h4.2c.3 2.8 2 4.7 4.8 5v4.2c-1.8 0-3.4-.5-4.8-1.4v8.4c0 4.4-3.4 7.8-7.6 7.8s-7.6-3.4-7.6-7.6 3.5-7.7 8.2-7.4v4.3c-2.2-.4-3.9 1-3.9 3.1 0 1.8 1.4 3.2 3.2 3.2s3.2-1.4 3.2-3.5V12z" transform="translate(-1 -1)"/><path fill="#fe2c55" d="M26 12h4.2c.3 2.8 2 4.7 4.8 5v4.2c-1.8 0-3.4-.5-4.8-1.4v8.4c0 4.4-3.4 7.8-7.6 7.8s-7.6-3.4-7.6-7.6 3.5-7.7 8.2-7.4v4.3c-2.2-.4-3.9 1-3.9 3.1 0 1.8 1.4 3.2 3.2 3.2s3.2-1.4 3.2-3.5V12z" transform="translate(1 1)"/><path fill="#fff" d="M26 12h4.2c.3 2.8 2 4.7 4.8 5v4.2c-1.8 0-3.4-.5-4.8-1.4v8.4c0 4.4-3.4 7.8-7.6 7.8s-7.6-3.4-7.6-7.6 3.5-7.7 8.2-7.4v4.3c-2.2-.4-3.9 1-3.9 3.1 0 1.8 1.4 3.2 3.2 3.2s3.2-1.4 3.2-3.5V12z"/></svg>',
		'youtube'   => '<svg class="icon" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect y="7" width="48" height="34" rx="9" fill="#f00"/><path fill="#fff" d="M20 17.5v13l11-6.5z"/></svg>',
	);

	return isset( $icons[ $network ] ) ? $icons[ $network ] : '';
}

function smp_render_staff_card( $name, $role, $photo_html, $is_head = false ) {
	?>
	<article class="staff-card<?php echo $is_head ? ' staff-card--head' : ''; ?>">
		<div class="staff-card__photo"><?php echo $photo_html; ?></div>
		<p class="staff-card__role"><?php echo esc_html( $role ); ?></p>
		<h3 class="staff-card__name"><?php echo esc_html( $name ); ?></h3>
	</article>
	<?php
}

function smp_profile_defaults() {
	return array(
		'_smp_history_heading' => 'Sejarah Sekolah',
		'_smp_timeline'        => "1986|Sekolah berdiri pertama kali di kawasan Banguntapan, Bantul.\n2010|Perluasan lahan dan pembenahan fasilitas belajar dilakukan.\n2016|Gedung baru rampung dibangun untuk menunjang kegiatan belajar.\nKINI|Menerapkan kurikulum ISMUBA berbasis Al-Islam dan kemuhammadiyahan.",
		'_smp_visi'            => 'Mewujudkan generasi yang unggul dalam prestasi, berkarakter Islami, dan berkemajuan',
		'_smp_misi'            => "Menyelenggarakan pendidikan yang menumbuhkan akhlak mulia dan ketaatan beribadah.\nMengembangkan potensi akademik dan non-akademik siswa secara menyeluruh.\nMembangun budaya belajar yang disiplin, mandiri, dan kompetitif.\nMenjalin kerja sama dengan orang tua dan masyarakat dalam mendidik siswa.",
	);
}

function smp_page_meta( $post_id, $key ) {
	if ( metadata_exists( 'post', $post_id, $key ) ) {
		return (string) get_post_meta( $post_id, $key, true );
	}

	$defaults = smp_profile_defaults();

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

function smp_gallery_ids( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_smp_gallery_ids', true );
	$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );

	return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
}
