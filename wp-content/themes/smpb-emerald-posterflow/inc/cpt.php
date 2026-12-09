<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'guru', array(
		'labels'       => array(
			'name'                  => 'Guru & Karyawan',
			'singular_name'         => 'Guru / Karyawan',
			'add_new'               => 'Tambah Baru',
			'add_new_item'          => 'Tambah Guru / Karyawan',
			'edit_item'             => 'Ubah Guru / Karyawan',
			'all_items'             => 'Semua Guru & Karyawan',
			'featured_image'        => 'Foto',
			'set_featured_image'    => 'Pilih foto',
			'remove_featured_image' => 'Hapus foto',
			'use_featured_image'    => 'Gunakan sebagai foto',
			'title'                 => 'Nama',
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-groups',
		'menu_position' => 5,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'rewrite'      => false,
	) );

	register_post_type( 'pesan', array(
		'labels'       => array(
			'name'          => 'Pesan Masuk',
			'singular_name' => 'Pesan',
			'all_items'     => 'Semua Pesan',
			'edit_item'     => 'Lihat Pesan',
			'not_found'     => 'Belum ada pesan.',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email-alt',
		'menu_position' => 6,
		'supports'     => array( 'title' ),
		'capability_type' => 'post',
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
		'rewrite'      => false,
	) );
} );

/* ---------- Guru: kolom isian ---------- */
add_action( 'add_meta_boxes_guru', function () {
	add_meta_box( 'smp_guru', 'Data Jabatan', function ( $post ) {
		wp_nonce_field( 'smp_guru', 'smp_guru_nonce' );
		$jab = get_post_meta( $post->ID, '_smp_jabatan', true );
		$kep = get_post_meta( $post->ID, '_smp_kepsek', true );
		echo '<p><label for="smp_jabatan"><strong>Jabatan</strong></label><br><input type="text" id="smp_jabatan" name="smp_jabatan" class="widefat" placeholder="Guru Pelajaran" value="' . esc_attr( $jab ) . '"></p>';
		echo '<p><label><input type="checkbox" name="smp_kepsek" value="1" ' . checked( $kep, '1', false ) . '> Tampilkan sebagai Kepala Sekolah (kartu di tengah atas)</label></p>';
		echo '<p class="description">Urutan tampil: isi kotak "Urutan" (Order) di panel Atribut. Angka kecil tampil lebih dulu.</p>';
	}, 'guru', 'normal', 'high' );
} );
add_action( 'save_post_guru', function ( $id ) {
	if ( ! isset( $_POST['smp_guru_nonce'] ) || ! wp_verify_nonce( $_POST['smp_guru_nonce'], 'smp_guru' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id ) ) {
		return;
	}
	update_post_meta( $id, '_smp_jabatan', sanitize_text_field( wp_unslash( $_POST['smp_jabatan'] ?? '' ) ) );
	update_post_meta( $id, '_smp_kepsek', empty( $_POST['smp_kepsek'] ) ? '' : '1' );
} );
add_filter( 'manage_guru_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Nama', 'smp_jab' => 'Jabatan', 'smp_ord' => 'Urutan', 'thumb' => 'Foto' );
} );
add_action( 'manage_guru_posts_custom_column', function ( $col, $id ) {
	if ( 'smp_jab' === $col ) {
		echo esc_html( get_post_meta( $id, '_smp_jabatan', true ) . ( get_post_meta( $id, '_smp_kepsek', true ) ? ' (Kepala Sekolah)' : '' ) );
	} elseif ( 'smp_ord' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
	} elseif ( 'thumb' === $col ) {
		echo get_the_post_thumbnail( $id, array( 48, 48 ) ) ?: '—';
	}
}, 10, 2 );

/* ---------- Pesan masuk: tampilan baca-saja ---------- */
add_action( 'add_meta_boxes_pesan', function () {
	add_meta_box( 'smp_pesan', 'Isi Pesan', function ( $post ) {
		$m = fn( $k ) => get_post_meta( $post->ID, $k, true );
		echo '<table class="form-table"><tr><th>Nama</th><td>' . esc_html( $m( '_nama' ) ) . '</td></tr>';
		echo '<tr><th>Email</th><td><a href="mailto:' . esc_attr( $m( '_email' ) ) . '">' . esc_html( $m( '_email' ) ) . '</a></td></tr>';
		echo '<tr><th>Subjek</th><td>' . esc_html( $m( '_subjek' ) ) . '</td></tr>';
		echo '<tr><th>Pesan</th><td>' . nl2br( esc_html( $m( '_pesan' ) ) ) . '</td></tr>';
		echo '<tr><th>Diterima</th><td>' . esc_html( get_the_date( 'j F Y, H.i', $post ) ) . ' WIB</td></tr></table>';
	}, 'pesan', 'normal', 'high' );
	remove_meta_box( 'submitdiv', 'pesan', 'side' );
	add_meta_box( 'submitdiv', 'Tindakan', 'post_submit_meta_box', 'pesan', 'side', 'high' );
} );
add_filter( 'manage_pesan_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Subjek', 'smp_nama' => 'Pengirim', 'smp_email' => 'Email', 'date' => 'Tanggal' );
} );
add_action( 'manage_pesan_posts_custom_column', function ( $col, $id ) {
	if ( 'smp_nama' === $col ) {
		echo esc_html( get_post_meta( $id, '_nama', true ) );
	} elseif ( 'smp_email' === $col ) {
		echo esc_html( get_post_meta( $id, '_email', true ) );
	}
}, 10, 2 );

/* ---------- Program Unggulan & Ekstrakurikuler ---------- */
add_action( 'init', function () {
	$common = array(
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'       => false,
	);
	register_post_type( 'program', array_merge( $common, array(
		'labels'        => array(
			'name' => 'Program Unggulan', 'singular_name' => 'Program', 'add_new' => 'Tambah Baru', 'add_new_item' => 'Tambah Program',
			'edit_item' => 'Ubah Program', 'all_items' => 'Semua Program', 'featured_image' => 'Foto / ikon', 'set_featured_image' => 'Pilih foto',
			'remove_featured_image' => 'Hapus foto', 'use_featured_image' => 'Gunakan sebagai foto', 'not_found' => 'Belum ada program.',
		),
		'menu_icon'     => 'dashicons-star-filled',
		'menu_position' => 7,
	) ) );
	register_post_type( 'ekskul', array_merge( $common, array(
		'labels'        => array(
			'name' => 'Ekstrakurikuler', 'singular_name' => 'Ekskul', 'add_new' => 'Tambah Baru', 'add_new_item' => 'Tambah Ekstrakurikuler',
			'edit_item' => 'Ubah Ekstrakurikuler', 'all_items' => 'Semua Ekstrakurikuler', 'featured_image' => 'Foto kegiatan', 'set_featured_image' => 'Pilih foto',
			'remove_featured_image' => 'Hapus foto', 'use_featured_image' => 'Gunakan sebagai foto', 'not_found' => 'Belum ada ekstrakurikuler.',
		),
		'menu_icon'     => 'dashicons-awards',
		'menu_position' => 8,
	) ) );
} );
foreach ( array( 'program', 'ekskul' ) as $smp_cpt ) {
	add_filter( "manage_{$smp_cpt}_posts_columns", function ( $c ) {
		return array( 'cb' => $c['cb'], 'title' => 'Nama', 'smp_ord' => 'Urutan', 'thumb' => 'Foto' );
	} );
	add_action( "manage_{$smp_cpt}_posts_custom_column", function ( $col, $id ) {
		if ( 'smp_ord' === $col ) {
			echo (int) get_post_field( 'menu_order', $id );
		} elseif ( 'thumb' === $col ) {
			echo get_the_post_thumbnail( $id, array( 48, 48 ) ) ?: '—'; // phpcs:ignore
		}
	}, 10, 2 );
}
