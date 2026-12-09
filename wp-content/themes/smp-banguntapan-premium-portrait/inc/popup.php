<?php
/**
 * Pop-up informasi saat website dibuka — varian PORTRAIT (hanya gambar + tombol X).
 *
 * Pengaturan tetap di Dashboard → Pengaturan Sekolah → Pop-up Informasi (opsi smp_settings, kunci popup_*):
 *   - popup_on       : aktif / nonaktif
 *   - popup_gambar   : gambar portrait (bila kosong dipakai Foto gedung sekolah, seperti perilaku lama)
 *   - popup_frek     : frekuensi tampil (sesi / hari / selalu)
 *   - popup_mulai / popup_selesai : jadwal tampil
 *   - popup_judul    : dipakai hanya sebagai teks alternatif gambar (tidak ditampilkan)
 * popup_teks, popup_tombol, popup_url tidak dipakai di varian ini, tetapi tetap tersimpan (aman bila kembali ke varian Standard).
 */
defined( 'ABSPATH' ) || exit;

/**
 * Data pop-up untuk halaman ini, atau null bila pop-up tidak perlu ditampilkan.
 *
 * @return array<string,mixed>|null
 */
function smp_popup_data(): ?array {
	if ( ! smp_get( 'popup_on' ) || is_customize_preview() || isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return null;
	}
	$img_id = (int) smp_get( 'popup_gambar' );
	if ( ! $img_id ) {
		$img_id = (int) smp_get( 'sejarah_foto' );
	}
	if ( ! $img_id || ! wp_attachment_is_image( $img_id ) ) {
		return null;
	}
	$mulai   = (string) smp_get( 'popup_mulai' );
	$selesai = (string) smp_get( 'popup_selesai' );
	$today   = wp_date( 'Y-m-d' );
	if ( ( $mulai && $today < $mulai ) || ( $selesai && $today > $selesai ) ) {
		return null;
	}
	$meta = wp_get_attachment_metadata( $img_id );
	$w    = is_array( $meta ) && ! empty( $meta['width'] ) ? (int) $meta['width'] : 0;
	$h    = is_array( $meta ) && ! empty( $meta['height'] ) ? (int) $meta['height'] : 0;
	// Rasio lebar/tinggi; bila metadata tidak ada, anggap 4:5 agar ukuran tetap aman.
	$ratio = ( $w > 0 && $h > 0 ) ? $w / $h : 0.8;
	$alt   = trim( (string) get_post_meta( $img_id, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt ) {
		$alt = trim( (string) smp_get( 'popup_judul' ) );
	}
	if ( '' === $alt ) {
		$alt = 'Informasi ' . get_bloginfo( 'name' );
	}
	return array(
		'img_id'  => $img_id,
		'ratio'   => max( 0.3, min( 3.0, $ratio ) ),
		'width'   => $w,
		'alt'     => $alt,
		'key'     => substr( md5( 'portrait' . $img_id ), 0, 10 ), // gambar diganti = pengunjung melihat pop-up baru sekali lagi.
		'mulai'   => $mulai,
		'selesai' => $selesai,
		'freq'    => (string) ( smp_get( 'popup_frek' ) ? smp_get( 'popup_frek' ) : 'sesi' ),
	);
}

/* CSS/JS pop-up: hanya di frontend dan hanya bila pop-up akan tampil. */
add_action( 'wp_enqueue_scripts', function () {
	if ( null === smp_popup_data() ) {
		return;
	}
	wp_enqueue_style( 'smp-popup', SMP_URI . '/assets/css/popup.css', array( 'smp-main' ), smp_asset_ver( 'assets/css/popup.css' ) );
	wp_enqueue_script( 'smp-popup', SMP_URI . '/assets/js/popup.js', array(), smp_asset_ver( 'assets/js/popup.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 20 );

add_action( 'wp_footer', function () {
	$d = smp_popup_data();
	if ( null === $d ) {
		return;
	}
	$style = '--smp-r:' . number_format( (float) $d['ratio'], 4, '.', '' ) . ';' . ( $d['width'] > 0 ? '--smp-w:' . (int) $d['width'] . 'px;' : '' );
	?>
<div class="smp-popup smp-popup--portrait" id="smp-popup" hidden data-key="<?php echo esc_attr( $d['key'] ); ?>" data-freq="<?php echo esc_attr( $d['freq'] ); ?>" data-start="<?php echo esc_attr( $d['mulai'] ); ?>" data-end="<?php echo esc_attr( $d['selesai'] ); ?>" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $d['alt'] ); ?>">
	<div class="smp-popup__box<?php echo $d['ratio'] >= 1 ? ' is-wide' : ''; ?>" style="<?php echo esc_attr( $style ); ?>">
		<button type="button" class="smp-popup__x" aria-label="Tutup pop-up"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
		<?php
		echo wp_get_attachment_image( $d['img_id'], 'large', false, array( 'class' => 'smp-popup__pic', 'sizes' => '(max-width: 520px) 92vw, 460px', 'loading' => 'eager', 'decoding' => 'async', 'alt' => $d['alt'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		?>
	</div>
</div>
	<?php
}, 20 );

/* Teks bantuan di Pengaturan Sekolah menyesuaikan varian Portrait (kunci opsi tidak diubah; tidak ada data yang hilang). */
add_filter( 'smp_fields', function ( $f ) {
	if ( ! isset( $f['popup']['fields'] ) || ! is_array( $f['popup']['fields'] ) ) {
		return $f;
	}
	$p = &$f['popup']['fields'];
	if ( isset( $p['popup_on'] ) ) {
		$p['popup_on'][3] = 'Centang untuk menampilkan pop-up gambar saat pengunjung membuka website. Hilangkan centang untuk menonaktifkan.';
	}
	if ( isset( $p['popup_gambar'] ) ) {
		$p['popup_gambar'][0] = 'Gambar pop-up (PORTRAIT)';
		$p['popup_gambar'][3] = 'Gunakan gambar potret (tinggi lebih besar dari lebar), rasio ideal 3:4 atau 4:5, mis. 1080×1350 px (JPG/WebP). Bila kosong, dipakai Foto gedung sekolah.';
	}
	if ( isset( $p['popup_judul'] ) ) {
		$p['popup_judul'][0] = 'Teks alternatif gambar (tidak ditampilkan)';
		$p['popup_judul'][3] = 'Deskripsi singkat isi gambar untuk pembaca layar. Tidak tampil di pop-up. Bila Pustaka Media sudah memiliki teks alternatif, itu yang dipakai.';
	}
	foreach ( array( 'popup_teks' => 'Isi informasi', 'popup_tombol' => 'Teks tombol', 'popup_url' => 'Tautan tombol' ) as $k => $label ) {
		if ( isset( $p[ $k ] ) ) {
			$p[ $k ][0] = $label . ' (tidak dipakai di varian Portrait)';
		}
	}
	unset( $p );
	return $f;
} );

/* Peringatan di halaman Pengaturan Sekolah bila gambar pop-up bukan portrait (tidak menghalangi penyimpanan). */
add_action( 'admin_notices', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'toplevel_page_smp-settings' !== $screen->id ) {
		return;
	}
	$id = (int) smp_get( 'popup_gambar' );
	if ( ! $id ) {
		return;
	}
	$m = wp_get_attachment_metadata( $id );
	$w = is_array( $m ) && ! empty( $m['width'] ) ? (int) $m['width'] : 0;
	$h = is_array( $m ) && ! empty( $m['height'] ) ? (int) $m['height'] : 0;
	if ( $w > 0 && $h > 0 && $w >= $h ) {
		echo '<div class="notice notice-warning"><p><strong>Gambar pop-up bukan portrait</strong> (' . (int) $w . '×' . (int) $h . ' px). Agar tampil optimal, pilih gambar potret dengan rasio 3:4 atau 4:5.</p></div>';
	}
} );
