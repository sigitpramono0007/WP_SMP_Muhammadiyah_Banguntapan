<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_add_meta_boxes() {
	add_meta_box( 'smp_profile', 'Profil Sekolah (template Profil Sekolah)', 'smp_render_profile_box', 'page', 'normal', 'default' );
	add_meta_box( 'smp_gallery', 'Foto Galeri (template Galeri)', 'smp_render_gallery_box', 'page', 'normal', 'default' );
	add_meta_box( 'smp_staff', 'Jabatan', 'smp_render_staff_box', 'guru', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'smp_add_meta_boxes' );

function smp_render_profile_box( $post ) {
	wp_nonce_field( 'smp_save_profile', 'smp_profile_nonce' );

	$heading  = smp_page_meta( $post->ID, '_smp_history_heading' );
	$timeline = smp_page_meta( $post->ID, '_smp_timeline' );
	$visi     = smp_page_meta( $post->ID, '_smp_visi' );
	$misi     = smp_page_meta( $post->ID, '_smp_misi' );
	?>
	<p>Bagian ini hanya tampil pada halaman yang memakai template <strong>Profil Sekolah</strong>. Teks sejarah ditulis di editor halaman, dan foto gedung diatur lewat Featured Image.</p>
	<p>
		<label for="smp_history_heading"><strong>Judul bagian sejarah</strong></label><br>
		<input type="text" class="widefat" id="smp_history_heading" name="smp_history_heading" value="<?php echo esc_attr( $heading ); ?>">
	</p>
	<p>
		<label for="smp_timeline"><strong>Garis waktu</strong></label><br>
		<textarea class="widefat" rows="5" id="smp_timeline" name="smp_timeline"><?php echo esc_textarea( $timeline ); ?></textarea><br>
		<span class="description">Satu baris satu peristiwa, format: <code>TAHUN|Keterangan</code>.</span>
	</p>
	<p>
		<label for="smp_visi"><strong>Visi</strong></label><br>
		<textarea class="widefat" rows="3" id="smp_visi" name="smp_visi"><?php echo esc_textarea( $visi ); ?></textarea>
	</p>
	<p>
		<label for="smp_misi"><strong>Misi</strong></label><br>
		<textarea class="widefat" rows="5" id="smp_misi" name="smp_misi"><?php echo esc_textarea( $misi ); ?></textarea><br>
		<span class="description">Satu baris satu poin misi. Penomoran dibuat otomatis.</span>
	</p>
	<?php
}

function smp_render_gallery_box( $post ) {
	wp_nonce_field( 'smp_save_gallery', 'smp_gallery_nonce' );

	$ids = smp_gallery_ids( $post->ID );
	?>
	<p>Hanya dipakai pada halaman yang memakai template <strong>Galeri</strong>. Seret foto untuk mengubah urutan. Jika belum ada foto, foto contoh bawaan tema akan tampil.</p>
	<ul class="smp-gallery-list" id="smp-gallery-list">
		<?php foreach ( $ids as $id ) : ?>
			<li data-id="<?php echo esc_attr( $id ); ?>">
				<?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?>
				<button type="button" class="smp-gallery-remove" aria-label="Hapus foto">&times;</button>
			</li>
		<?php endforeach; ?>
	</ul>
	<input type="hidden" id="smp-gallery-ids" name="smp_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
	<button type="button" class="button button-primary" id="smp-gallery-add">Pilih / tambah foto</button>
	<?php
}

function smp_render_staff_box( $post ) {
	wp_nonce_field( 'smp_save_staff', 'smp_staff_nonce' );

	$role = (string) get_post_meta( $post->ID, '_smp_jabatan', true );
	?>
	<p>
		<label for="smp_jabatan"><strong>Jabatan</strong></label><br>
		<input type="text" class="widefat" id="smp_jabatan" name="smp_jabatan" value="<?php echo esc_attr( $role ); ?>" placeholder="Guru Pelajaran">
		<span class="description">Isi persis <code>Kepala Sekolah</code> agar kartu tampil besar di bagian atas. Judul entri dipakai sebagai nama. Urutan diatur lewat kolom Order (Page Attributes).</span>
	</p>
	<?php
}

function smp_can_save( $post_id, $nonce_field, $action ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return false;
	}

	if ( ! isset( $_POST[ $nonce_field ] ) ) {
		return false;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ), $action ) ) {
		return false;
	}

	return current_user_can( 'edit_post', $post_id );
}

function smp_save_page_meta( $post_id ) {
	if ( smp_can_save( $post_id, 'smp_profile_nonce', 'smp_save_profile' ) ) {
		$text_fields = array(
			'smp_history_heading' => '_smp_history_heading',
		);
		$area_fields = array(
			'smp_timeline' => '_smp_timeline',
			'smp_visi'     => '_smp_visi',
			'smp_misi'     => '_smp_misi',
		);

		foreach ( $text_fields as $field => $meta_key ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}

		foreach ( $area_fields as $field => $meta_key ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}
	}

	if ( smp_can_save( $post_id, 'smp_gallery_nonce', 'smp_save_gallery' ) && isset( $_POST['smp_gallery_ids'] ) ) {
		$raw = sanitize_text_field( wp_unslash( $_POST['smp_gallery_ids'] ) );
		$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );

		update_post_meta( $post_id, '_smp_gallery_ids', implode( ',', $ids ) );
	}
}
add_action( 'save_post_page', 'smp_save_page_meta' );

function smp_save_staff_meta( $post_id ) {
	if ( ! smp_can_save( $post_id, 'smp_staff_nonce', 'smp_save_staff' ) || ! isset( $_POST['smp_jabatan'] ) ) {
		return;
	}

	update_post_meta( $post_id, '_smp_jabatan', sanitize_text_field( wp_unslash( $_POST['smp_jabatan'] ) ) );
}
add_action( 'save_post_guru', 'smp_save_staff_meta' );

function smp_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );
	wp_enqueue_style( 'smp-admin', get_theme_file_uri( 'assets/css/admin.css' ), array(), SMP_VERSION );
	wp_enqueue_script( 'smp-admin-gallery', get_theme_file_uri( 'assets/js/admin-gallery.js' ), array( 'jquery', 'jquery-ui-sortable' ), SMP_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'smp_admin_assets' );
