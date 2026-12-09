<?php
/**
 * SEO dasar: meta description, Open Graph, schema School & Article.
 * Otomatis nonaktif bila Yoast SEO / Rank Math / AIOSEO aktif.
 * Sitemap XML & judul halaman memakai fitur bawaan WordPress.
 */
defined( 'ABSPATH' ) || exit;

function smp_seo_plugin_active(): bool {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#00762F">' . "\n";
	if ( smp_seo_plugin_active() ) {
		return;
	}
	$name = get_bloginfo( 'name' );
	$obj  = get_queried_object();
	$desc = get_bloginfo( 'description' );
	$img  = '';
	$url  = is_home() ? smp_posts_url() : home_url( '/' );
	$type = 'website';

	if ( is_singular() && $obj instanceof WP_Post ) {
		$ex   = has_excerpt( $obj ) ? $obj->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $obj->post_content ) ), 30, '…' );
		$desc = $ex ?: $desc;
		$url  = get_permalink( $obj );
		$type = is_singular( 'post' ) ? 'article' : 'website';
		$img  = (string) get_the_post_thumbnail_url( $obj, 'large' );
	}
	if ( ! $img ) {
		$h   = (int) smp_get( 'hero_image' );
		$img = $h ? (string) wp_get_attachment_image_url( $h, 'large' ) : SMP_URI . '/assets/img/logo-placeholder.png';
	}
	$title = wp_get_document_title();
	$desc  = wp_strip_all_tags( $desc );

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:locale" content="id_ID">' . "\n" . '<meta property="og:type" content="%s">' . "\n" . '<meta property="og:site_name" content="%s">' . "\n" . '<meta property="og:title" content="%s">' . "\n" . '<meta property="og:description" content="%s">' . "\n" . '<meta property="og:url" content="%s">' . "\n" . '<meta property="og:image" content="%s">' . "\n" . '<meta name="twitter:card" content="summary_large_image">' . "\n",
		esc_attr( $type ), esc_attr( $name ), esc_attr( $title ), esc_attr( $desc ), esc_url( $url ), esc_url( $img ) );

	$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
	$logo  = (int) smp_get( 'logo' );
	$logou = $logo ? (string) wp_get_attachment_image_url( $logo, 'medium' ) : SMP_URI . '/assets/img/logo-placeholder.png';

	if ( is_front_page() ) {
		$same = array_values( array_filter( array_map( fn( $k ) => smp_get( $k . '_url' ), array( 'ig', 'fb', 'tt', 'yt' ) ) ) );
		$ld   = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'School',
			'name'      => $name,
			'description' => $desc,
			'url'       => home_url( '/' ),
			'logo'      => $logou,
			'image'     => $img,
			'telephone' => smp_get( 'telepon' ),
			'email'     => smp_get( 'email' ),
			'address'   => array( '@type' => 'PostalAddress', 'streetAddress' => str_replace( "\n", ' ', smp_get( 'alamat' ) ), 'addressLocality' => 'Banguntapan, Bantul', 'addressRegion' => 'Daerah Istimewa Yogyakarta', 'addressCountry' => 'ID' ),
			'sameAs'    => $same,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, $flags ) . '</script>' . "\n";
	}
	if ( is_singular( 'post' ) && $obj instanceof WP_Post ) {
		$ld = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Article',
			'headline'      => get_the_title( $obj ),
			'description'   => $desc,
			'image'         => array( $img ),
			'datePublished' => get_the_date( 'c', $obj ),
			'dateModified'  => get_the_modified_date( 'c', $obj ),
			'mainEntityOfPage' => get_permalink( $obj ),
			'author'        => array( '@type' => 'Organization', 'name' => $name ),
			'publisher'     => array( '@type' => 'Organization', 'name' => $name, 'logo' => array( '@type' => 'ImageObject', 'url' => $logou ) ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, $flags ) . '</script>' . "\n";
	}
}, 5 );
