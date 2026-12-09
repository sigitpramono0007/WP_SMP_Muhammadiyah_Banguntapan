<?php
/**
 * Formulir "Saran": simpan ke dashboard (Pesan Masuk) + kirim email ke admin.
 * Anti-spam: honeypot, jeda minimum pengisian (via JS), pembatasan 5 pesan/jam/IP.
 * Tanpa nonce agar aman dengan plugin cache halaman.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_smp_contact', 'smp_handle_contact' );
add_action( 'admin_post_smp_contact', 'smp_handle_contact' );

function smp_contact_redirect( string $state ): void {
	$back = wp_get_referer() ?: home_url( '/kontak/' );
	$back = remove_query_arg( 'smp_msg', strtok( $back, '#' ) );
	wp_safe_redirect( add_query_arg( 'smp_msg', $state, $back ) . '#form-saran' );
	exit;
}

function smp_handle_contact(): void {
	// Honeypot terisi: pura-pura sukses.
	if ( ! empty( $_POST['website'] ) ) {
		smp_contact_redirect( 'ok' );
	}
	$dt = isset( $_POST['dt'] ) ? (int) $_POST['dt'] : -1;
	if ( $dt >= 0 && $dt < 2500 ) {
		smp_contact_redirect( 'spam' );
	}
	$key   = 'smp_cf_' . md5( smp_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		smp_contact_redirect( 'spam' );
	}

	$nama   = sanitize_text_field( wp_unslash( $_POST['nama'] ?? '' ) );
	$email  = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$subjek = sanitize_text_field( wp_unslash( $_POST['subjek'] ?? '' ) );
	$pesan  = sanitize_textarea_field( wp_unslash( $_POST['pesan'] ?? '' ) );

	$len = mb_strlen( $pesan );
	if ( '' === $nama || ! is_email( $email ) || '' === $subjek || $len < 10 || $len > 3000 ) {
		smp_contact_redirect( 'err' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$id = wp_insert_post( array(
		'post_type'   => 'pesan',
		'post_status' => 'publish',
		'post_title'  => mb_substr( $subjek, 0, 150 ),
		'meta_input'  => array( '_nama' => $nama, '_email' => $email, '_subjek' => $subjek, '_pesan' => $pesan, '_ip' => smp_ip() ),
	), true );

	$to   = smp_get( 'email' );
	$to   = is_email( $to ) ? $to : get_option( 'admin_email' );
	$body = "Pesan baru dari formulir Saran website:\n\nNama: $nama\nEmail: $email\nSubjek: $subjek\n\n$pesan\n";
	$sent = wp_mail(
		$to,
		'[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subjek,
		$body,
		array( 'Reply-To: ' . $nama . ' <' . $email . '>' )
	);

	smp_contact_redirect( ( ! is_wp_error( $id ) || $sent ) ? 'ok' : 'err' );
}
