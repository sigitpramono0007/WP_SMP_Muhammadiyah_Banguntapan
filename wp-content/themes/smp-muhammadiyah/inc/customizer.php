<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_sanitize_maps_url( $url ) {
	$url   = esc_url_raw( trim( (string) $url ), array( 'https' ) );
	$parts = wp_parse_url( $url );

	if ( empty( $parts['host'] ) || empty( $parts['path'] ) ) {
		return '';
	}

	$hosts = array( 'www.google.com', 'google.com', 'maps.google.com' );

	if ( ! in_array( $parts['host'], $hosts, true ) || 0 !== strpos( $parts['path'], '/maps' ) ) {
		return '';
	}

	return $url;
}

function smp_add_setting( $wp_customize, $section, $id, $label, $type = 'text', $description = '' ) {
	$defaults  = smp_defaults();
	$sanitizer = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'image'    => 'absint',
		'maps'     => 'smp_sanitize_maps_url',
	);

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
			'sanitize_callback' => $sanitizer[ $type ],
		)
	);

	if ( 'image' === $type ) {
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => $section,
					'mime_type'   => 'image',
				)
			)
		);
		return;
	}

	$wp_customize->add_control(
		$id,
		array(
			'label'       => $label,
			'description' => $description,
			'section'     => $section,
			'type'        => 'maps' === $type ? 'url' : $type,
		)
	);
}

function smp_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'smp_panel',
		array(
			'title'    => 'Pengaturan Sekolah',
			'priority' => 30,
		)
	);

	$sections = array(
		'smp_hero'      => 'Beranda: Hero',
		'smp_welcome'   => 'Beranda: Kata Sambutan',
		'smp_stats'     => 'Beranda: Statistik',
		'smp_adv'       => 'Beranda: Keunggulan',
		'smp_news'      => 'Beranda: Berita Terkini',
		'smp_contact'   => 'Kontak & Footer',
		'smp_social'    => 'Media Sosial',
	);

	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'smp_panel',
			)
		);
	}

	$fallback_note = 'Jika kosong, foto contoh bawaan tema akan tampil.';

	smp_add_setting( $wp_customize, 'smp_hero', 'smp_hero_image', 'Foto latar hero', 'image', $fallback_note );
	smp_add_setting( $wp_customize, 'smp_hero', 'smp_hero_kicker', 'Teks kecil di atas judul' );
	smp_add_setting( $wp_customize, 'smp_hero', 'smp_hero_title', 'Judul hero' );
	smp_add_setting( $wp_customize, 'smp_hero', 'smp_hero_text', 'Teks di bawah judul', 'textarea' );

	smp_add_setting( $wp_customize, 'smp_welcome', 'smp_welcome_title', 'Judul bagian' );
	smp_add_setting( $wp_customize, 'smp_welcome', 'smp_welcome_photo', 'Foto kepala sekolah', 'image', 'Jika kosong, siluet foto akan tampil.' );
	smp_add_setting( $wp_customize, 'smp_welcome', 'smp_welcome_text', 'Isi sambutan', 'textarea', 'Pisahkan paragraf dengan baris kosong.' );

	for ( $i = 1; $i <= 4; $i++ ) {
		smp_add_setting( $wp_customize, 'smp_stats', "smp_stat_{$i}_number", "Statistik {$i}: angka" );
		smp_add_setting( $wp_customize, 'smp_stats', "smp_stat_{$i}_label", "Statistik {$i}: keterangan" );
	}

	smp_add_setting( $wp_customize, 'smp_adv', 'smp_adv_eyebrow', 'Label kecil' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_adv_title', 'Judul bagian', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_curriculum_image', 'Kartu kurikulum: foto latar', 'image', $fallback_note );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_curriculum_title', 'Kartu kurikulum: judul' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_curriculum_text', 'Kartu kurikulum: teks', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_extra_title', 'Kartu ekstrakurikuler: judul', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_extra_tags', 'Kartu ekstrakurikuler: daftar kegiatan', 'textarea', 'Pisahkan dengan koma.' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_extra_image_1', 'Kartu ekstrakurikuler: foto atas', 'image', $fallback_note );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_extra_image_2', 'Kartu ekstrakurikuler: foto bawah', 'image', $fallback_note );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_faith_title', 'Blok akhlak: judul' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_faith_text', 'Blok akhlak: teks', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_adv', 'smp_faith_tags', 'Blok akhlak: daftar kegiatan', 'textarea', 'Pisahkan dengan koma.' );

	smp_add_setting( $wp_customize, 'smp_news', 'smp_news_title', 'Judul bagian' );
	smp_add_setting( $wp_customize, 'smp_news', 'smp_news_button', 'Teks tombol' );

	smp_add_setting( $wp_customize, 'smp_contact', 'smp_address', 'Alamat', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_phone', 'Telepon' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_email', 'Email', 'email' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_hours', 'Jam layanan' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_maps_url', 'URL peta Google Maps (embed)', 'maps', 'Di Google Maps pilih Bagikan, Sematkan peta, lalu salin isi atribut src pada kode iframe. Jika kosong, gambar peta contoh tampil.' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_footer_desc', 'Deskripsi singkat di footer', 'textarea' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_footer_copyright', 'Teks hak cipta', 'text', 'Jika kosong, dibuat otomatis dari nama situs dan tahun berjalan.' );
	smp_add_setting( $wp_customize, 'smp_contact', 'smp_contact_recipient', 'Email penerima formulir saran', 'email', 'Jika kosong, email administrator situs digunakan.' );

	foreach ( smp_social_networks() as $key => $name ) {
		smp_add_setting( $wp_customize, 'smp_social', "smp_{$key}_label", "{$name}: nama akun" );
		smp_add_setting( $wp_customize, 'smp_social', "smp_{$key}_url", "{$name}: tautan profil", 'url', 'Jika kosong, nama akun tampil tanpa tautan.' );
	}
}
add_action( 'customize_register', 'smp_customize_register' );
