<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smp_contact_redirect( $url, $status ) {
	wp_safe_redirect( add_query_arg( 'smp_status', $status, $url ) . '#saran' );
	exit;
}

function smp_handle_contact() {
	$redirect = home_url( '/' );

	if ( isset( $_POST['smp_redirect'] ) ) {
		$redirect = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['smp_redirect'] ) ), home_url( '/' ) );
	}

	$redirect = remove_query_arg( 'smp_status', $redirect );

	$nonce = isset( $_POST['smp_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['smp_contact_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'smp_contact' ) ) {
		smp_contact_redirect( $redirect, 'invalid' );
	}

	if ( ! empty( $_POST['smp_website'] ) ) {
		smp_contact_redirect( $redirect, 'ok' );
	}

	$name    = isset( $_POST['smp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['smp_name'] ) ) : '';
	$email   = isset( $_POST['smp_email'] ) ? sanitize_email( wp_unslash( $_POST['smp_email'] ) ) : '';
	$subject = isset( $_POST['smp_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['smp_subject'] ) ) : '';
	$message = isset( $_POST['smp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['smp_message'] ) ) : '';

	if ( '' === $name || '' === $subject || '' === $message || ! is_email( $email ) ) {
		smp_contact_redirect( $redirect, 'incomplete' );
	}

	if ( strlen( $name ) > 100 || strlen( $subject ) > 150 || strlen( $message ) > 5000 ) {
		smp_contact_redirect( $redirect, 'incomplete' );
	}

	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$limit_key   = 'smp_contact_' . md5( $remote_addr );

	if ( get_transient( $limit_key ) ) {
		smp_contact_redirect( $redirect, 'wait' );
	}

	$to = smp_mod( 'smp_contact_recipient' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	$mail_subject = sprintf( '[%s] Saran: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $subject );
	$mail_body    = "Nama: {$name}\nEmail: {$email}\n\n{$message}\n";
	$headers      = array( 'Reply-To: ' . $email );

	if ( wp_mail( $to, $mail_subject, $mail_body, $headers ) ) {
		set_transient( $limit_key, 1, MINUTE_IN_SECONDS );
		smp_contact_redirect( $redirect, 'ok' );
	}

	smp_contact_redirect( $redirect, 'failed' );
}
add_action( 'admin_post_nopriv_smp_contact', 'smp_handle_contact' );
add_action( 'admin_post_smp_contact', 'smp_handle_contact' );

function smp_contact_notice() {
	$messages = array(
		'ok'         => array( 'success', 'Terima kasih, pesan Anda sudah terkirim.' ),
		'incomplete' => array( 'error', 'Mohon lengkapi semua kolom dengan email yang valid.' ),
		'invalid'    => array( 'error', 'Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.' ),
		'wait'       => array( 'error', 'Mohon tunggu sebentar sebelum mengirim pesan lagi.' ),
		'failed'     => array( 'error', 'Pesan belum dapat dikirim. Silakan coba lagi nanti.' ),
	);

	$status = isset( $_GET['smp_status'] ) ? sanitize_key( wp_unslash( $_GET['smp_status'] ) ) : '';

	if ( ! isset( $messages[ $status ] ) ) {
		return;
	}

	printf(
		'<p class="form-notice form-notice--%1$s" role="status">%2$s</p>',
		esc_attr( $messages[ $status ][0] ),
		esc_html( $messages[ $status ][1] )
	);
}
