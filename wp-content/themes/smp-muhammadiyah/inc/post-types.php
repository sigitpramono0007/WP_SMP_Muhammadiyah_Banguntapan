<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_register_post_types() {
	register_post_type(
		'guru',
		array(
			'labels'       => array(
				'name'                  => 'Guru & Karyawan',
				'singular_name'         => 'Guru / Karyawan',
				'menu_name'             => 'Guru & Karyawan',
				'add_new'               => 'Tambah Baru',
				'add_new_item'          => 'Tambah Guru / Karyawan',
				'edit_item'             => 'Ubah Guru / Karyawan',
				'all_items'             => 'Semua Guru & Karyawan',
				'search_items'          => 'Cari Guru / Karyawan',
				'not_found'             => 'Belum ada data.',
				'not_found_in_trash'    => 'Tidak ada data di sampah.',
				'featured_image'        => 'Foto',
				'set_featured_image'    => 'Pilih foto',
				'remove_featured_image' => 'Hapus foto',
				'use_featured_image'    => 'Gunakan sebagai foto',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'has_archive'  => false,
			'rewrite'      => false,
			'menu_icon'    => 'dashicons-groups',
			'menu_position' => 21,
			'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'smp_register_post_types' );
