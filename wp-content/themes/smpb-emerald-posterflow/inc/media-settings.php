<?php
/**
 * Pengelolaan foto lewat dashboard WordPress (tanpa edit kode):
 *   1. Slideshow Beranda  – foto, urutan, dan durasi pergantian (hero beranda).
 *   2. Background Login   – foto latar halaman wp-login.php.
 *
 * Disimpan di opsi terpisah (smp_hero_slides, smp_hero_interval, smp_login_bg) sehingga tidak
 * menyentuh opsi "smp_settings" yang sudah ada. Tidak ada data yang ditulis sebelum admin menekan Simpan.
 * Menu berada di bawah "Pengaturan Sekolah" dan memakai gaya standar WordPress Admin.
 * CSS/JS admin hanya dimuat di dua halaman ini; tidak ada CSS tema yang diterapkan ke seluruh /wp-admin.
 */
defined( 'ABSPATH' ) || exit;

/* =====================================================================
 * Helper (dipakai frontend & halaman login)
 * ===================================================================== */

/** Daftar ID foto slideshow (urut sesuai pengaturan; hanya lampiran gambar yang masih ada). */
function smp_hero_slide_ids(): array {
	$raw = (string) get_option( 'smp_hero_slides', '' );
	$ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) );
	return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
}

/** Jeda pergantian slide dalam milidetik (bawaan 7 detik). */
function smp_hero_interval_ms(): int {
	$s = (int) get_option( 'smp_hero_interval', 7 );
	$s = $s >= 3 && $s <= 30 ? $s : 7;
	return $s * 1000;
}

/** URL foto background login ('' bila belum diatur). */
function smp_login_bg_url(): string {
	$id = (int) get_option( 'smp_login_bg', 0 );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	return (string) wp_get_attachment_image_url( $id, 'full' );
}

/* =====================================================================
 * Pendaftaran opsi + sanitasi
 * ===================================================================== */

function smp_sanitize_slide_ids( $v ): string {
	$out = array();
	foreach ( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $v ) ) ) ) as $id ) {
		if ( wp_attachment_is_image( $id ) ) {
			$out[] = $id;
		}
	}
	return implode( ',', $out );
}

function smp_sanitize_hero_interval( $v ): int {
	$v = (int) $v;
	return $v >= 3 && $v <= 30 ? $v : 7;
}

function smp_sanitize_login_bg( $v ): int {
	$id = absint( $v );
	return $id && wp_attachment_is_image( $id ) ? $id : 0;
}

add_action( 'admin_init', function () {
	register_setting( 'smp_hero_group', 'smp_hero_slides', array( 'type' => 'string', 'sanitize_callback' => 'smp_sanitize_slide_ids', 'default' => '' ) );
	register_setting( 'smp_hero_group', 'smp_hero_interval', array( 'type' => 'integer', 'sanitize_callback' => 'smp_sanitize_hero_interval', 'default' => 7 ) );
	register_setting( 'smp_login_group', 'smp_login_bg', array( 'type' => 'integer', 'sanitize_callback' => 'smp_sanitize_login_bg', 'default' => 0 ) );
} );

// Sama seperti "Pengaturan Sekolah": Editor / Pengelola Konten boleh mengatur.
add_filter( 'option_page_capability_smp_hero_group', fn() => 'edit_others_posts' );
add_filter( 'option_page_capability_smp_login_group', fn() => 'edit_others_posts' );

/** Setelah disimpan, kosongkan cache halaman (LiteSpeed Cache / WP Rocket) agar perubahan langsung tampil. */
function smp_purge_page_cache(): void {
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
}
foreach ( array( 'smp_hero_slides', 'smp_hero_interval', 'smp_login_bg' ) as $smp_opt ) {
	add_action( "add_option_{$smp_opt}", 'smp_purge_page_cache' );
	add_action( "update_option_{$smp_opt}", 'smp_purge_page_cache' );
}

/* =====================================================================
 * Menu admin (submenu "Pengaturan Sekolah")
 * ===================================================================== */

/** Daftar hook halaman admin milik fitur ini (untuk membatasi pemuatan CSS/JS). */
function smp_media_hooks( ?string $add = null ): array {
	static $hooks = array();
	if ( null !== $add ) {
		$hooks[] = $add;
	}
	return $hooks;
}

add_action( 'admin_menu', function () {
	$h = add_submenu_page( 'smp-settings', 'Slideshow Beranda', 'Slideshow Beranda', 'edit_others_posts', 'smp-hero-slides', 'smp_hero_slides_page' );
	if ( $h ) {
		smp_media_hooks( $h );
	}
	$h = add_submenu_page( 'smp-settings', 'Background Login', 'Background Login', 'edit_others_posts', 'smp-login-bg', 'smp_login_bg_page' );
	if ( $h ) {
		smp_media_hooks( $h );
	}
}, 20 );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, smp_media_hooks(), true ) ) {
		return; // halaman admin lain tidak disentuh sama sekali.
	}
	wp_enqueue_media();
	wp_enqueue_style( 'smp-admin-media', SMP_URI . '/assets/css/admin-media.css', array(), smp_asset_ver( 'assets/css/admin-media.css' ) );
	wp_enqueue_script( 'smp-admin-media', SMP_URI . '/assets/js/admin-media.js', array( 'jquery', 'jquery-ui-sortable' ), smp_asset_ver( 'assets/js/admin-media.js' ), true );
	wp_localize_script( 'smp-admin-media', 'smpMedia', array(
		'pickSlides' => 'Pilih foto untuk slideshow',
		'addSlides'  => 'Tambahkan ke slideshow',
		'pickOne'    => 'Pilih foto pengganti',
		'useOne'     => 'Gunakan foto ini',
		'pickLogin'  => 'Pilih foto background login',
		'useLogin'   => 'Gunakan sebagai background',
		'noImage'    => 'Belum ada foto.',
		'dupe'       => 'Foto itu sudah ada di slideshow.',
	) );
} );

/* =====================================================================
 * Halaman 1: Slideshow Beranda
 * ===================================================================== */

/** Satu baris foto pada daftar slideshow. $id = 0 menghasilkan cetakan kosong untuk JavaScript. */
function smp_slide_row( int $id ): string {
	$img   = $id ? wp_get_attachment_image( $id, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : '';
	$title = $id ? get_the_title( $id ) : '';
	return '<li class="smp-slide-row" data-id="' . (int) $id . '">'
		. '<span class="smp-slide-handle dashicons dashicons-menu" title="Seret untuk mengubah urutan" aria-hidden="true"></span>'
		. '<span class="smp-slide-no" aria-hidden="true"></span>'
		. '<span class="smp-slide-thumb">' . $img . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput
		. '<span class="smp-slide-name">' . esc_html( $title ) . '</span>'
		. '<span class="smp-slide-actions">'
		. '<button type="button" class="button smp-slide-up" aria-label="Naikkan urutan"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>'
		. '<button type="button" class="button smp-slide-down" aria-label="Turunkan urutan"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>'
		. '<button type="button" class="button smp-slide-replace">Ganti</button>'
		. '<button type="button" class="button-link button-link-delete smp-slide-del">Hapus</button>'
		. '</span></li>';
}

function smp_hero_slides_page(): void {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	$ids      = smp_hero_slide_ids();
	$interval = (int) ( smp_hero_interval_ms() / 1000 );
	?>
<div class="wrap smp-media-page">
	<h1>Slideshow Beranda</h1>
	<?php settings_errors(); ?>
	<p>Foto di bawah ini tampil bergantian di bagian paling atas halaman Beranda, dengan judul dan teks sambutan tetap berada di atas foto. Jumlah foto tidak dibatasi. Foto yang ditambahkan langsung masuk ke slideshow.</p>
	<form method="post" action="options.php">
		<?php settings_fields( 'smp_hero_group' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">Foto slideshow</th>
				<td>
					<input type="hidden" id="smp-slides-input" name="smp_hero_slides" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
					<ul id="smp-slides" class="smp-slides">
						<?php
						foreach ( $ids as $id ) {
							echo smp_slide_row( (int) $id ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</ul>
					<p id="smp-slides-empty" class="smp-slides-empty"<?php echo $ids ? ' hidden' : ''; ?>>Belum ada foto. Selama kosong, Beranda menampilkan <strong>foto hero bawaan</strong> (Pengaturan Sekolah → Tampilan Umum → Foto hero beranda).</p>
					<p>
						<button type="button" class="button button-primary" id="smp-slides-add">Tambah foto dari Pustaka Media</button>
						<span class="description smp-slides-total"><span id="smp-slides-count"><?php echo (int) count( $ids ); ?></span> foto</span>
					</p>
					<p class="description">Seret baris (ikon ☰) atau pakai tombol panah untuk mengatur urutan. Foto pertama tampil lebih dulu. Disarankan foto lanskap, lebar minimal 1600 px. Menghapus foto di sini tidak menghapusnya dari Pustaka Media.</p>
					<script type="text/html" id="smp-slide-tpl"><?php echo smp_slide_row( 0 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="smp_hero_interval">Ganti otomatis setiap</label></th>
				<td>
					<input type="number" id="smp_hero_interval" name="smp_hero_interval" class="small-text" min="3" max="30" step="1" value="<?php echo esc_attr( $interval ); ?>"> detik
					<p class="description">Bawaan 7 detik (boleh 3–30). Pengunjung juga bisa berpindah foto sendiri dengan tombol panah atau titik; setelah itu slideshow tetap berjalan otomatis.</p>
				</td>
			</tr>
		</table>
		<?php submit_button( 'Simpan Perubahan' ); ?>
	</form>
</div>
	<?php
}

/* =====================================================================
 * Halaman 2: Background Login
 * ===================================================================== */

function smp_login_bg_page(): void {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	$id  = (int) get_option( 'smp_login_bg', 0 );
	$id  = $id && wp_attachment_is_image( $id ) ? $id : 0;
	$img = $id ? wp_get_attachment_image( $id, 'large', false, array( 'alt' => '' ) ) : '';
	?>
<div class="wrap smp-media-page">
	<h1>Background Login</h1>
	<?php settings_errors(); ?>
	<p>Foto ini menjadi latar halaman masuk (<code>wp-login.php</code>). Kotak login tetap putih agar mudah dibaca, dan foto otomatis diberi lapisan gelap tipis. Dashboard setelah login tidak terpengaruh.</p>
	<form method="post" action="options.php">
		<?php settings_fields( 'smp_login_group' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">Foto background</th>
				<td>
					<input type="hidden" id="smp-login-input" name="smp_login_bg" value="<?php echo esc_attr( $id ); ?>">
					<div id="smp-login-prev" class="smp-login-prev"><?php echo $img ?: '<span class="smp-login-none">Belum ada foto. Halaman login memakai latar hijau bawaan.</span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<p>
						<button type="button" class="button button-primary" id="smp-login-pick"><?php echo $id ? 'Ganti foto' : 'Pilih foto'; ?></button>
						<button type="button" class="button-link button-link-delete" id="smp-login-clear"<?php echo $id ? '' : ' hidden'; ?>>Hapus foto</button>
					</p>
					<p class="description">Disarankan foto lanskap, minimal 1600 × 900 px (mis. 1920 × 1080), ukuran file di bawah 1 MB. Foto menyesuaikan layar HP, tablet, dan komputer secara otomatis. Untuk melihat hasilnya, buka <code>wp-login.php</code> setelah keluar (logout) atau di jendela penyamaran.</p>
				</td>
			</tr>
		</table>
		<?php submit_button( 'Simpan Perubahan' ); ?>
	</form>
</div>
	<?php
}

/* =====================================================================
 * Gaya halaman login (hanya dimuat lewat hook login_enqueue_scripts → wp-login.php)
 * ===================================================================== */

function smp_login_css( string $logo_url, string $bg_url ): string {
	$name = preg_replace( '/[<>\r\n]+/', ' ', wp_strip_all_tags( (string) get_bloginfo( 'name' ) ) );
	$name = str_replace( array( '\\', '"' ), array( '\\\\', '\\"' ), (string) $name );

	if ( '' !== $bg_url ) {
		$bg = 'linear-gradient(rgba(0,32,13,.58),rgba(0,32,13,.58)),url("' . esc_url_raw( $bg_url ) . '") center/cover no-repeat';
	} else {
		$bg = 'radial-gradient(circle at 12% 18%,rgba(242,183,5,.20),transparent 42%),radial-gradient(circle at 88% 86%,rgba(255,255,255,.12),transparent 40%),linear-gradient(135deg,#005A24 0%,#00762F 55%,#0B8F3D 100%)';
	}

	return 'html{background:#00762F}
body.login{min-height:100vh;background:' . $bg . ';font-family:Poppins,system-ui,sans-serif}
#login{max-width:100%;box-sizing:border-box}
.login h1 a{background:url("' . esc_url_raw( $logo_url ) . '") center/contain no-repeat;width:110px;height:110px;margin:0 auto 8px}
.login h1::after{content:"' . $name . '";display:block;text-align:center;color:#fff;font:600 17px/1.35 Poppins,system-ui,sans-serif;margin:0 0 22px;text-shadow:0 2px 8px rgba(0,0,0,.55)}
.login form{background:#fff;border-radius:14px;border:0;box-shadow:0 14px 34px rgba(0,0,0,.28);border-top:5px solid #F2B705}
.login label{font-weight:600;color:#1B1F4B}
.login .button-primary{background:#00762F;border-color:#005A24;width:100%;height:42px;font-weight:600;border-radius:8px;float:none;margin-top:8px}
.login .button-primary:hover{background:#005A24}
.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#fff;text-shadow:0 1px 4px rgba(0,0,0,.6)}
.login #nav a:hover,.login #backtoblog a:hover{color:#F2B705}
.login .message,.login .success{border-left-color:#F2B705}
@media (max-width:400px){#login{width:100%;padding-inline:14px}}';
}
