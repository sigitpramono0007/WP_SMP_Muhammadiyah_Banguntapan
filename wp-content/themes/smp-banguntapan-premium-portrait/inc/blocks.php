<?php
/**
 * Komponen halaman (server-side). Dipakai oleh template PHP dan tersedia sebagai
 * shortcode [smp_hero], [smp_stats], dst. agar bisa diletakkan lewat widget Shortcode Elementor.
 */
defined( 'ABSPATH' ) || exit;

/* ---------- Helper ---------- */
function smp_image( $id, string $size = 'large', string $class = '', bool $lazy = true, ?string $alt = null ): string {
	if ( ! $id ) {
		return '';
	}
	$a = array( 'class' => $class, 'loading' => $lazy ? 'lazy' : 'eager', 'decoding' => 'async' );
	if ( null !== $alt ) {
		$a['alt'] = $alt;
	}
	return (string) wp_get_attachment_image( (int) $id, $size, false, $a );
}
function smp_silhouette(): string {
	return '<svg class="smp-sil" viewBox="0 0 300 400" role="img" aria-label="Foto belum diunggah" preserveAspectRatio="xMidYMid slice"><rect width="300" height="400" fill="#c5cce0"/><circle cx="150" cy="140" r="62" fill="#fff"/><path d="M40 400c0-90 50-150 110-150s110 60 110 150z" fill="#fff"/></svg>';
}
function smp_rich( string $t ): string {
	return preg_replace( '/\*\*(.+?)\*\*/s', '<strong>$1</strong>', esc_html( $t ) );
}
function smp_paras( string $t ): string {
	$o = '';
	foreach ( preg_split( '/\R{2,}/', trim( $t ) ) as $p ) {
		$o .= '<p>' . nl2br( smp_rich( $p ) ) . '</p>';
	}
	return $o;
}
function smp_list( string $csv ): array {
	return array_values( array_filter( array_map( 'trim', explode( ',', $csv ) ) ) );
}
function smp_posts_url(): string {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : home_url( '/berita/' );
}
function smp_social(): array {
	$out = array();
	foreach ( array( 'ig' => 'Instagram', 'fb' => 'Facebook', 'tt' => 'TikTok', 'yt' => 'YouTube' ) as $k => $name ) {
		$out[ $k ] = array( 'name' => $name, 'handle' => smp_get( $k . '_handle' ), 'url' => smp_get( $k . '_url' ) );
	}
	return $out;
}
function smp_icon( string $k ): string {
	$svg = array(
		'ig' => '<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.6"/><circle cx="17" cy="7" r="1" fill="#fff" stroke="none"/></svg>',
		'fb' => '<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v6h4v-6h3l1-4h-4V8z"/></svg>',
		'tt' => '<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M16 3a5 5 0 0 0 4 4v3a8 8 0 0 1-4-1.3V15a6 6 0 1 1-6-6v3.2A2.8 2.8 0 1 0 13 15V3h3z"/></svg>',
		'yt' => '<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M10 8.5v7l6-3.5-6-3.5z"/></svg>',
	);
	return '<span class="smp-ico smp-ico--' . $k . '">' . ( $svg[ $k ] ?? '' ) . '</span>';
}
function smp_card( int $post_id ): string {
	$link = get_permalink( $post_id );
	$img  = get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
	return '<article class="smp-card"><a class="smp-card__img" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a><div class="smp-card__body"><h3><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $post_id ) ) . '</a></h3><p>' . esc_html( wp_trim_words( get_the_excerpt( $post_id ), 22, '…' ) ) . '</p><time datetime="' . esc_attr( get_the_date( 'c', $post_id ) ) . '">' . esc_html( get_the_date( 'j F Y', $post_id ) ) . '</time></div></article>';
}

/* ---------- Shortcode ---------- */
add_action( 'init', function () {
	$codes = array(
		'hero', 'sambutan', 'stats', 'keunggulan', 'berita-terkini', 'sejarah', 'timeline',
		'visi-misi', 'guru', 'galeri', 'kontak', 'kategori-filter', 'related', 'share', 'back',
		'program-unggulan', 'ekskul', 'profil-index', 'sidebar',
	);
	foreach ( $codes as $slug ) {
		$fn = 'smp_render_' . str_replace( '-', '_', $slug );
		add_shortcode( 'smp_' . str_replace( '-', '_', $slug ), static function () use ( $fn ) {
			return function_exists( $fn ) ? $fn() : '';
		} );
	}
} );

/* ---------- Header & footer ---------- */
function smp_render_header(): string {
	$logo = smp_get( 'logo' );
	$name = get_bloginfo( 'name' );
	ob_start();
	?>
<a class="skip-link screen-reader-text" href="#konten">Lewati ke konten</a>
<div class="smp-header__top"><div class="smp-wrap smp-header__bar">
	<a class="smp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php
		echo $logo ? smp_image( $logo, 'medium', 'smp-brand__logo', false, 'Logo ' . $name ) : '<img class="smp-brand__logo" src="' . esc_url( SMP_URI . '/assets/img/logo-placeholder.png' ) . '" alt="Logo ' . esc_attr( $name ) . '" width="80" height="80">'; // phpcs:ignore
		?>
		<span class="smp-brand__text"><strong class="smp-brand__name"><?php echo esc_html( $name ); ?></strong><em class="smp-brand__tag"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></em></span>
	</a>
</div></div>
<div class="smp-nav"><div class="smp-wrap smp-nav__inner">
	<button class="smp-nav__toggle" type="button" aria-expanded="false" aria-controls="smp-menu"><span class="smp-burger" aria-hidden="true"></span><span class="smp-nav__label">Menu</span></button>
	<nav id="smp-menu" class="smp-nav__menu" aria-label="Menu utama">
		<?php
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'smp-menu', 'depth' => 2, 'fallback_cb' => 'smp_nav_fallback', 'items_wrap' => '<ul class="%2$s">%3$s</ul>' ) );
		?>
	</nav>
</div></div>
	<?php
	return ob_get_clean();
}

function smp_line_icon( string $k ): string {
	$p = array(
		'pin'  => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 12 2.5a7 7 0 0 1 7 7C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'tel'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'time' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $p[ $k ] ?? '' ) . '</svg>';
}

function smp_render_footer(): string {
	$name  = get_bloginfo( 'name' );
	$tel   = (string) smp_get( 'telepon' );
	$email = (string) smp_get( 'email' );
	$telh  = preg_replace( '/[^\d+]/', '', $tel );
	ob_start();
	?>
<div class="smp-foot"><div class="smp-wrap smp-foot__grid">
	<div class="smp-foot__about">
		<h2 class="smp-foot__name"><?php echo esc_html( $name ); ?></h2>
		<p class="smp-foot__desc"><?php echo esc_html( smp_get( 'footer_desc' ) ); ?></p>
		<h3 class="smp-foot__social-title">Sosial Media</h3>
		<ul class="smp-social">
			<?php foreach ( smp_social() as $k => $s ) : if ( '' === $s['handle'] ) { continue; } ?>
				<li><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $s['name'] . ' ' . $s['handle'] ); ?>"><?php echo smp_icon( $k ); // phpcs:ignore ?><span class="smp-social__handle"><?php echo esc_html( $s['handle'] ); ?></span><span class="screen-reader-text"> (<?php echo esc_html( $s['name'] ); ?>)</span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<nav class="smp-foot__nav" aria-label="Jelajahi">
		<h2 class="smp-foot__title">JELAJAHI</h2>
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'smp-foot__links', 'depth' => 1, 'fallback_cb' => 'smp_nav_fallback', 'items_wrap' => '<ul class="%2$s">%3$s</ul>' ) ); ?>
	</nav>
	<div class="smp-foot__loc">
		<h2 class="smp-foot__title">LOKASI</h2>
		<?php if ( smp_get( 'maps_embed' ) ) : ?>
			<iframe class="smp-map" title="Peta lokasi <?php echo esc_attr( $name ); ?>" src="<?php echo esc_url( smp_get( 'maps_embed' ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		<?php endif; ?>
		<div class="smp-foot__info">
			<div class="smp-foot__item smp-foot__item--addr"><span class="smp-foot__ico"><?php echo smp_line_icon( 'pin' ); // phpcs:ignore ?></span><div><h3>ALAMAT</h3><p><?php echo nl2br( esc_html( smp_get( 'alamat' ) ) ); ?></p></div></div>
			<div class="smp-foot__item"><span class="smp-foot__ico"><?php echo smp_line_icon( 'tel' ); // phpcs:ignore ?></span><div><h3>TELEPON</h3><p><?php echo '' !== $telh ? '<a href="' . esc_url( 'tel:' . $telh ) . '">' . esc_html( $tel ) . '</a>' : esc_html( $tel ); // phpcs:ignore ?></p></div></div>
			<div class="smp-foot__item smp-foot__item--mail"><span class="smp-foot__ico"><?php echo smp_line_icon( 'mail' ); // phpcs:ignore ?></span><div><h3>EMAIL</h3><p><?php echo is_email( $email ) ? '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>' : esc_html( $email ); // phpcs:ignore ?></p></div></div>
		</div>
	</div>
</div>
<div class="smp-foot__copy"><div class="smp-wrap">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $name ); ?>. All Rights Reserved</div></div></div>
	<?php
	return ob_get_clean();
}

/* ---------- Beranda ---------- */
function smp_render_hero(): string {
	// Foto slideshow dari Dashboard → Pengaturan Sekolah → Slideshow Beranda.
	// Bila belum ada, dipakai foto hero bawaan (Pengaturan Sekolah → Tampilan Umum).
	$ids = function_exists( 'smp_hero_slide_ids' ) ? smp_hero_slide_ids() : array();
	if ( ! $ids ) {
		$one = (int) smp_get( 'hero_image' );
		$ids = ( $one && wp_attachment_is_image( $one ) ) ? array( $one ) : array();
	}
	$n      = count( $ids );
	$slider = $n > 1;
	ob_start();
	?>
<section class="smp-hero<?php echo $n ? '' : ' smp-hero--empty'; ?><?php echo $slider ? ' smp-hero--slider' : ''; ?>"<?php
	if ( $slider ) {
		echo ' data-autoplay="' . ( function_exists( 'smp_hero_interval_ms' ) ? (int) smp_hero_interval_ms() : 7000 ) . '" role="region" aria-roledescription="carousel" aria-label="Slideshow beranda"';
	}
	?>>
	<?php if ( $n ) : ?>
	<div class="smp-hero__slides">
		<?php
		foreach ( $ids as $i => $id ) {
			$active = 0 === $i;
			echo '<div class="smp-hero__slide' . ( $active ? ' is-active' : '' ) . '"' . ( $slider ? ' role="group" aria-roledescription="slide" aria-label="' . esc_attr( ( $i + 1 ) . ' dari ' . $n ) . '"' . ( $active ? '' : ' aria-hidden="true"' ) : '' ) . '>';
			if ( $active ) {
				echo wp_get_attachment_image( (int) $id, 'full', false, array( 'class' => 'smp-hero__img', 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				// Foto berikutnya baru diunduh oleh JavaScript saat hampir ditampilkan (hemat kuota pengunjung).
				$src = wp_get_attachment_image_src( (int) $id, 'full' );
				if ( $src ) {
					$set = (string) wp_get_attachment_image_srcset( (int) $id, 'full' );
					echo '<img class="smp-hero__img" alt="" decoding="async" sizes="100vw" width="' . (int) $src[1] . '" height="' . (int) $src[2] . '" data-src="' . esc_url( $src[0] ) . '"' . ( $set ? ' data-srcset="' . esc_attr( $set ) . '"' : '' ) . '>';
				}
			}
			echo '</div>';
		}
		?>
	</div>
	<?php endif; ?>
	<div class="smp-hero__shade"></div>
	<div class="smp-wrap smp-hero__inner">
		<p class="smp-hero__pre"><?php echo esc_html( smp_get( 'hero_pre' ) ); ?></p>
		<h1 class="smp-hero__title"><?php echo esc_html( smp_get( 'hero_title' ) ); ?></h1>
		<p class="smp-hero__sub"><?php echo esc_html( smp_get( 'hero_sub' ) ); ?></p>
	</div>
	<?php if ( $slider ) : ?>
	<button type="button" class="smp-hero__arrow smp-hero__arrow--prev" aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 4 7 12l8 8" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
	<button type="button" class="smp-hero__arrow smp-hero__arrow--next" aria-label="Foto berikutnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 4 8 8-8 8" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
	<div class="smp-hero__dots">
		<?php
		for ( $i = 0; $i < $n; $i++ ) {
			echo '<button type="button" class="smp-hero__dot' . ( 0 === $i ? ' is-active' : '' ) . '" aria-label="' . esc_attr( 'Tampilkan foto ' . ( $i + 1 ) ) . '"' . ( 0 === $i ? ' aria-current="true"' : '' ) . '></button>';
		}
		?>
	</div>
	<?php endif; ?>
</section>
	<?php
	return ob_get_clean();
}

function smp_render_sambutan(): string {
	$id = smp_get( 'sambutan_foto' );
	ob_start();
	?>
<section class="smp-sambutan"><div class="smp-wrap">
	<h2><?php echo esc_html( smp_get( 'sambutan_judul' ) ); ?></h2>
	<div class="smp-sambutan__grid">
		<div class="smp-sambutan__foto"><?php echo $id ? smp_image( $id, 'large', '', true, 'Kepala sekolah' ) : smp_silhouette(); // phpcs:ignore ?></div>
		<div class="smp-sambutan__teks"><?php echo smp_paras( smp_get( 'sambutan_teks' ) ); // phpcs:ignore ?></div>
	</div>
</div></section>
	<?php
	return ob_get_clean();
}

function smp_render_stats(): string {
	ob_start();
	echo '<section class="smp-stats" aria-label="Statistik sekolah"><div class="smp-wrap"><ul class="smp-stats__grid">';
	for ( $i = 1; $i <= 4; $i++ ) {
		echo '<li><strong>' . esc_html( smp_get( "stat_{$i}_num" ) ) . '</strong><span>' . esc_html( smp_get( "stat_{$i}_label" ) ) . '</span></li>';
	}
	echo '</ul></div></section>';
	return ob_get_clean();
}

function smp_render_keunggulan(): string {
	$f1  = smp_get( 'kg1_foto' );
	$f2a = smp_get( 'kg2_foto1' );
	$f2b = smp_get( 'kg2_foto2' );
	ob_start();
	?>
<section class="smp-kg"><div class="smp-wrap">
	<p class="smp-eyebrow"><?php echo esc_html( smp_get( 'kg_label' ) ); ?></p>
	<h2 class="smp-kg__h"><?php echo esc_html( smp_get( 'kg_judul' ) ); ?></h2>
	<div class="smp-bento">
		<article class="smp-bento__photo">
			<?php echo $f1 ? smp_image( $f1, 'large', 'smp-cover', true, '' ) : ''; // phpcs:ignore ?>
			<div class="smp-bento__cap"><h3><?php echo esc_html( smp_get( 'kg1_judul' ) ); ?></h3><p><?php echo esc_html( smp_get( 'kg1_teks' ) ); ?></p></div>
		</article>
		<div class="smp-bento__right">
			<article class="smp-bento__green">
				<div class="smp-bento__greentxt">
					<h3><?php echo esc_html( smp_get( 'kg2_judul' ) ); ?></h3>
					<ul class="smp-chips"><?php foreach ( smp_list( smp_get( 'kg2_chips' ) ) as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?></ul>
				</div>
				<div class="smp-bento__collage"><?php echo smp_image( $f2a, 'medium_large', 'smp-cover', true, '' ) . smp_image( $f2b, 'medium_large', 'smp-cover', true, '' ); // phpcs:ignore ?></div>
			</article>
			<div class="smp-bento__text">
				<h3><?php echo esc_html( smp_get( 'kg3_judul' ) ); ?></h3>
				<p><?php echo esc_html( smp_get( 'kg3_teks' ) ); ?></p>
				<p class="smp-links"><?php echo esc_html( implode( ' · ', smp_list( smp_get( 'kg3_tautan' ) ) ) ); ?></p>
			</div>
		</div>
	</div>
</div></section>
	<?php
	return ob_get_clean();
}

function smp_render_berita_terkini(): string {
	$q = new WP_Query( array( 'posts_per_page' => 7, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	ob_start();
	echo '<section class="smp-latest"><div class="smp-wrap"><h2>Berita Terkini</h2>';
	if ( $q->have_posts() ) {
		echo '<div class="smp-mosaic">';
		$i = 0;
		while ( $q->have_posts() ) {
			$q->the_post();
			++$i;
			$img = get_the_post_thumbnail( get_the_ID(), 1 === $i ? 'large' : 'medium_large', array( 'class' => 'smp-tile__img', 'loading' => 'lazy', 'alt' => '' ) );
			printf(
				'<a class="smp-tile smp-tile--%1$d" href="%2$s">%3$s<span class="smp-tile__shade"></span><span class="smp-tile__txt"><strong>%4$s</strong><time datetime="%5$s">%6$s</time></span></a>',
				$i,
				esc_url( get_permalink() ),
				$img, // phpcs:ignore
				esc_html( get_the_title() ),
				esc_attr( get_the_date( 'c' ) ),
				esc_html( get_the_date( 'j F Y' ) )
			);
		}
		echo '</div>';
		wp_reset_postdata();
	} else {
		echo '<p>Belum ada berita. Tambahkan lewat Tulisan → Tambah Baru.</p>';
	}
	echo '<p class="smp-center"><a class="smp-btn" href="' . esc_url( smp_posts_url() ) . '">Selengkapnya</a></p></div></section>';
	return ob_get_clean();
}

/* ---------- Profil ---------- */
function smp_render_sejarah(): string {
	$id = smp_get( 'sejarah_foto' );
	ob_start();
	?>
<section class="smp-sejarah"><div class="smp-wrap">
	<h1>Sejarah Sekolah</h1>
	<div class="smp-sejarah__grid">
		<div class="smp-sejarah__teks"><?php echo smp_paras( smp_get( 'sejarah_teks' ) ); // phpcs:ignore ?></div>
		<div class="smp-sejarah__foto"><?php echo $id ? smp_image( $id, 'large', '', true, 'Gedung sekolah' ) : '<div class="smp-ph" role="img" aria-label="Foto gedung belum diunggah"></div>'; // phpcs:ignore ?></div>
	</div>
</div></section>
	<?php
	return ob_get_clean();
}

function smp_render_timeline(): string {
	ob_start();
	echo '<section class="smp-timeline" aria-label="Perjalanan sekolah"><div class="smp-wrap"><ol class="smp-timeline__list">';
	for ( $i = 1; $i <= 4; $i++ ) {
		echo '<li><h3>' . esc_html( smp_get( "tl_{$i}_judul" ) ) . '</h3><p>' . esc_html( smp_get( "tl_{$i}_teks" ) ) . '</p></li>';
	}
	echo '</ol></div></section>';
	return ob_get_clean();
}

function smp_render_visi_misi(): string {
	ob_start();
	?>
<section class="smp-vm"><div class="smp-wrap smp-vm__grid">
	<div class="smp-vm__visi"><h2><span>VISI</span></h2><blockquote>“ <?php echo esc_html( smp_get( 'visi' ) ); ?> ”</blockquote></div>
	<div class="smp-vm__misi"><h2><span>MISI</span></h2>
		<ol><?php for ( $i = 1; $i <= 4; $i++ ) { echo '<li><b aria-hidden="true">' . sprintf( '%02d', $i ) . '</b><span>' . esc_html( smp_get( "misi_$i" ) ) . '</span></li>'; } ?></ol>
	</div>
</div></section>
	<?php
	return ob_get_clean();
}

function smp_guru_card( WP_Post $p, bool $kepsek = false ): string {
	$jab = get_post_meta( $p->ID, '_smp_jabatan', true ) ?: ( $kepsek ? 'Kepala Sekolah' : 'Guru Pelajaran' );
	$img = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy', 'alt' => $p->post_title ) ) : smp_silhouette();
	return '<article class="smp-guru' . ( $kepsek ? ' smp-guru--head' : '' ) . '"><div class="smp-guru__foto">' . $img . '</div><p class="smp-guru__role">' . esc_html( $jab ) . '</p><h3 class="smp-guru__name">' . esc_html( $p->post_title ) . '</h3></article>';
}

function smp_render_guru(): string {
	$all = get_posts( array( 'post_type' => 'guru', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	$kep = array();
	$stf = array();
	foreach ( $all as $p ) {
		if ( get_post_meta( $p->ID, '_smp_kepsek', true ) ) {
			$kep[] = $p;
		} else {
			$stf[] = $p;
		}
	}
	ob_start();
	echo '<section class="smp-guru-sec"><div class="smp-wrap"><h2>Daftar Guru &amp; Karyawan</h2>';
	if ( $kep ) {
		echo '<div class="smp-guru-head">' . smp_guru_card( $kep[0], true ) . '</div>';
	}
	if ( $stf ) {
		echo '<div class="smp-guru-grid">';
		foreach ( $stf as $p ) {
			echo smp_guru_card( $p ); // phpcs:ignore
		}
		echo '</div>';
	}
	if ( ! $all ) {
		echo '<p>Belum ada data. Tambahkan lewat menu Guru &amp; Karyawan.</p>';
	}
	echo '</div></section>';
	return ob_get_clean();
}

/* ---------- Galeri (slider) ---------- */
function smp_render_galeri(): string {
	$ids = array_values( array_filter( array_map( 'absint', explode( ',', (string) smp_get( 'galeri_ids' ) ) ) ) );
	$ids = array_values( array_filter( $ids, fn( $i ) => (bool) wp_get_attachment_image_url( $i, 'thumbnail' ) ) );
	if ( ! $ids ) {
		return '<p>Belum ada foto. Tambahkan di Pengaturan Sekolah → Galeri Sekolah.</p>';
	}
	$n = count( $ids );
	ob_start();
	?>
<div class="smp-slider" data-autoplay="5000" role="region" aria-roledescription="carousel" aria-label="Galeri foto sekolah">
	<div class="smp-slider__viewport">
		<ul class="smp-slider__track" tabindex="0" aria-live="off">
			<?php foreach ( $ids as $i => $id ) : ?>
				<?php
				$cap = wp_get_attachment_caption( $id );
				$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
				$cap = $cap ? $cap : $alt;
				?>
				<li class="smp-slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' dari ' . $n ); ?>">
					<?php echo wp_get_attachment_image( $id, 'large', false, array( 'loading' => 0 === $i ? 'eager' : 'lazy', 'decoding' => 'async', 'alt' => $alt ) ); // phpcs:ignore ?>
					<?php if ( $cap ) : ?><span class="smp-slide__cap"><?php echo esc_html( $cap ); ?></span><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $n > 1 ) : ?>
			<button type="button" class="smp-slider__btn smp-slider__btn--prev" aria-label="Foto sebelumnya">‹</button>
			<button type="button" class="smp-slider__btn smp-slider__btn--next" aria-label="Foto berikutnya">›</button>
			<button type="button" class="smp-slider__pause" aria-label="Jeda slide otomatis" aria-pressed="false">❚❚</button>
		<?php endif; ?>
	</div>
	<?php if ( $n > 1 ) : ?>
		<div class="smp-slider__bar">
			<p class="smp-slider__count" aria-live="polite"><span class="smp-slider__now">1</span> / <?php echo (int) $n; ?></p>
			<div class="smp-slider__thumbs">
				<?php foreach ( $ids as $i => $id ) : ?>
					<button type="button" class="smp-slider__thumb" aria-label="Lihat foto <?php echo esc_attr( $i + 1 ); ?>" <?php echo 0 === $i ? 'aria-current="true"' : ''; ?>><?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore ?></button>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</div>
	<?php
	return ob_get_clean();
}

/* ---------- Kontak ---------- */

/**
 * Foto mini gallery halaman Kontak (maks. $max).
 * Urutan sumber: (1) Pengaturan Sekolah → Kontak & Footer → "Foto mini galeri Kontak";
 * (2) bila kosong, Galeri Sekolah yang sudah ada; (3) bila kosong juga, foto sekolah bawaan theme (assets/img).
 *
 * @return array<int,array{html:string,full:string,cap:string}>
 */
function smp_kontak_gallery_items( int $max = 6 ): array {
	$ids = array_values( array_filter( array_map( 'absint', explode( ',', (string) smp_get( 'kontak_galeri_ids' ) ) ) ) );
	if ( ! $ids ) {
		$ids = array_values( array_filter( array_map( 'absint', explode( ',', (string) smp_get( 'galeri_ids' ) ) ) ) );
	}
	$items = array();
	foreach ( $ids as $id ) {
		$full = wp_get_attachment_image_url( $id, 'large' );
		if ( ! $full || ! wp_attachment_is_image( $id ) ) {
			continue;
		}
		$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
		$cap = (string) wp_get_attachment_caption( $id );
		$cap = '' !== $cap ? $cap : $alt;
		$items[] = array(
			'html' => (string) wp_get_attachment_image( $id, 'medium_large', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $alt, 'sizes' => '(max-width: 600px) 46vw, (max-width: 1024px) 30vw, 240px' ) ),
			'full' => $full,
			'cap'  => $cap,
		);
		if ( count( $items ) >= $max ) {
			return $items;
		}
	}
	if ( $items ) {
		return $items;
	}
	// Cadangan: foto sekolah bawaan theme.
	$bundled = array(
		array( 'gedung', 530, 633, 'Gedung SMP Muhammadiyah Banguntapan' ),
		array( 'g-apel', 722, 324, 'Apel pagi siswa SMP Muhammadiyah Banguntapan' ),
		array( 'g-kelas', 723, 326, 'Siswa mengerjakan tugas di kelas' ),
		array( 'g-group', 722, 324, 'Foto bersama siswi dan guru' ),
		array( 'g-lab', 341, 324, 'Siswa belajar di laboratorium komputer' ),
		array( 'g-baris', 341, 324, 'Siswa berbaris di halaman sekolah' ),
	);
	foreach ( $bundled as $b ) {
		if ( ! file_exists( SMP_DIR . '/assets/img/' . $b[0] . '.jpg' ) ) {
			continue;
		}
		$url     = SMP_URI . '/assets/img/' . $b[0] . '.jpg';
		$items[] = array(
			'html' => '<img src="' . esc_url( $url ) . '" width="' . (int) $b[1] . '" height="' . (int) $b[2] . '" alt="' . esc_attr( $b[3] ) . '" loading="lazy" decoding="async">',
			'full' => $url,
			'cap'  => $b[3],
		);
		if ( count( $items ) >= $max ) {
			break;
		}
	}
	return $items;
}

function smp_render_kontak(): string {
	$msg = isset( $_GET['smp_msg'] ) ? sanitize_key( wp_unslash( $_GET['smp_msg'] ) ) : ''; // phpcs:ignore
	$notes = array(
		'ok'   => array( 'ok', 'Terima kasih, pesan Anda sudah terkirim. Kami akan menghubungi Anda secepatnya.' ),
		'err'  => array( 'err', 'Pesan belum terkirim. Pastikan semua kolom terisi, email valid, dan pesan minimal 10 karakter.' ),
		'spam' => array( 'err', 'Pesan ditolak karena terlalu cepat atau terlalu sering dikirim. Coba lagi beberapa saat lagi.' ),
	);
	$tel   = (string) smp_get( 'telepon' );
	$telh  = preg_replace( '/[^\d+]/', '', $tel );
	$email = (string) smp_get( 'email' );
	$jam   = (string) smp_get( 'jam' );
	$gal   = smp_kontak_gallery_items( 6 );
	$gp    = get_page_by_path( 'galeri' );
	$gurl  = $gp ? get_permalink( $gp ) : home_url( '/galeri/' );
	ob_start();
	?>
<section class="smp-kontak"><div class="smp-wrap">
	<header class="smp-kontak__head">
		<p class="smp-eyebrow">Kontak</p>
		<h1>Hubungi Kami</h1>
		<span class="smp-kontak__rule" aria-hidden="true"></span>
		<p class="smp-kontak__intro"><?php echo esc_html( smp_get( 'kontak_intro' ) ); ?></p>
	</header>

	<ul class="smp-ccards">
		<li class="smp-ccard">
			<span class="smp-ccard__ico"><?php echo smp_line_icon( 'pin' ); // phpcs:ignore ?></span>
			<div><h2 class="smp-ccard__label">Alamat</h2><p><?php echo nl2br( esc_html( smp_get( 'alamat' ) ) ); ?></p></div>
		</li>
		<li class="smp-ccard">
			<span class="smp-ccard__ico"><?php echo smp_line_icon( 'tel' ); // phpcs:ignore ?></span>
			<div><h2 class="smp-ccard__label">Telepon</h2><p><?php echo '' !== $telh ? '<a href="' . esc_url( 'tel:' . $telh ) . '">' . esc_html( $tel ) . '</a>' : esc_html( $tel ); // phpcs:ignore ?></p></div>
		</li>
		<li class="smp-ccard">
			<span class="smp-ccard__ico"><?php echo smp_line_icon( 'mail' ); // phpcs:ignore ?></span>
			<div><h2 class="smp-ccard__label">Email</h2><p><?php echo is_email( $email ) ? '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>' : esc_html( $email ); // phpcs:ignore ?></p></div>
		</li>
		<li class="smp-ccard">
			<span class="smp-ccard__ico"><?php echo smp_line_icon( 'time' ); // phpcs:ignore ?></span>
			<div><h2 class="smp-ccard__label">Jam Layanan</h2><p><?php echo esc_html( $jam ); ?></p></div>
		</li>
	</ul>

	<div class="smp-kontak__actions">
		<?php if ( smp_wa_number() ) : ?>
			<a class="smp-wabtn" href="<?php echo esc_url( smp_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo smp_wa_svg(); // phpcs:ignore ?><span>Chat via WhatsApp</span><span class="screen-reader-text"> (membuka WhatsApp di tab baru)</span></a>
		<?php endif; ?>
		<ul class="smp-kontak__social" aria-label="Media sosial">
			<?php foreach ( smp_social() as $k => $s ) : if ( '' === $s['handle'] ) { continue; } ?>
				<li><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener"><?php echo smp_icon( $k ); // phpcs:ignore ?><span><?php echo esc_html( $s['handle'] ); ?></span><span class="screen-reader-text"> (<?php echo esc_html( $s['name'] ); ?>)</span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="smp-kontak__grid">
		<div class="smp-formcard" id="form-saran">
			<h2>Saran</h2>
			<?php $wpf = absint( smp_get( 'wpforms_id' ) ); if ( $wpf && shortcode_exists( 'wpforms' ) ) : ?>
				<?php echo do_shortcode( '[wpforms id="' . $wpf . '" title="false" description="false"]' ); // phpcs:ignore ?>
			<?php else : ?>
			<?php if ( isset( $notes[ $msg ] ) ) : ?>
				<p class="smp-note smp-note--<?php echo esc_attr( $notes[ $msg ][0] ); ?>" role="status"><?php echo esc_html( $notes[ $msg ][1] ); ?></p>
			<?php endif; ?>
			<form class="smp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="smp_contact">
				<input type="hidden" name="dt" value="">
				<div class="smp-hp" aria-hidden="true"><label>Jangan diisi<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<div class="smp-form__row">
					<p><label for="f-nama">Nama</label><input id="f-nama" name="nama" type="text" placeholder="Nama lengkap" required maxlength="100" autocomplete="name"></p>
					<p><label for="f-email">Email</label><input id="f-email" name="email" type="email" placeholder="nama@email.com" required maxlength="120" autocomplete="email"></p>
				</div>
				<p><label for="f-subjek">Subjek</label><input id="f-subjek" name="subjek" type="text" placeholder="Tulis subjek pesan" required maxlength="150"></p>
				<p><label for="f-pesan">Pesan</label><textarea id="f-pesan" name="pesan" rows="6" placeholder="Tulis pesan Anda di sini" required minlength="10" maxlength="3000"></textarea></p>
				<p><button class="smp-btn smp-btn--block" type="submit">Kirim Pesan</button></p>
			</form>
			<?php endif; ?>
		</div>

		<?php if ( $gal ) : ?>
		<aside class="smp-kontak__gal" aria-labelledby="smp-kontak-gal-h">
			<h2 id="smp-kontak-gal-h">Sekilas Sekolah Kami</h2>
			<p class="smp-kontak__galnote">Suasana belajar dan kegiatan di sekolah. Ketuk foto untuk memperbesar.</p>
			<ul class="smp-mgal" data-smp-lightbox>
				<?php foreach ( $gal as $i => $g ) : ?>
					<li><a class="smp-mgal__item" href="<?php echo esc_url( $g['full'] ); ?>" data-caption="<?php echo esc_attr( $g['cap'] ); ?>" aria-label="<?php echo esc_attr( 'Perbesar foto ' . ( $i + 1 ) . ( '' !== $g['cap'] ? ': ' . $g['cap'] : '' ) ); ?>"><?php echo $g['html']; // phpcs:ignore ?></a></li>
				<?php endforeach; ?>
			</ul>
			<p class="smp-kontak__galmore"><a href="<?php echo esc_url( $gurl ); ?>">Lihat galeri lengkap <span aria-hidden="true">→</span></a></p>
		</aside>
		<?php endif; ?>
	</div>
</div></section>
	<?php
	return ob_get_clean();
}

/* ---------- Berita: filter, terkait, bagikan, kembali ---------- */
function smp_render_kategori_filter(): string {
	$cats = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	if ( ! $cats ) {
		return '';
	}
	$cur = is_category() ? get_queried_object_id() : 0;
	$o   = '<nav class="smp-pills" aria-label="Kategori berita"><a href="' . esc_url( smp_posts_url() ) . '"' . ( $cur ? '' : ' aria-current="page"' ) . '>Semua</a>';
	foreach ( $cats as $c ) {
		$o .= '<a href="' . esc_url( get_category_link( $c ) ) . '"' . ( $cur === (int) $c->term_id ? ' aria-current="page"' : '' ) . '>' . esc_html( $c->name ) . '</a>';
	}
	return $o . '</nav>';
}

function smp_render_related(): string {
	$pid = get_queried_object_id();
	if ( ! $pid || ! is_singular( 'post' ) ) {
		return '';
	}
	$ids = array();
	$q   = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( $pid ), 'category__in' => wp_get_post_categories( $pid ), 'fields' => 'ids', 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
	$ids = $q->posts;
	if ( count( $ids ) < 3 ) {
		$q2  = new WP_Query( array( 'posts_per_page' => 3 - count( $ids ), 'post__not_in' => array_merge( array( $pid ), $ids ), 'fields' => 'ids', 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
		$ids = array_merge( $ids, $q2->posts );
	}
	if ( ! $ids ) {
		return '';
	}
	$o = '<section class="smp-related"><div class="smp-wrap"><h2>Berita Terkait</h2><div class="smp-cards">';
	foreach ( $ids as $id ) {
		$o .= smp_card( (int) $id );
	}
	return $o . '</div></div></section>';
}

function smp_render_share(): string {
	$pid = get_queried_object_id();
	if ( ! $pid ) {
		return '';
	}
	$url = get_permalink( $pid );
	$t   = get_the_title( $pid );
	return '<div class="smp-share"><span>Bagikan:</span>'
		. '<a href="' . esc_url( 'https://wa.me/?text=' . rawurlencode( $t . ' ' . $url ) ) . '" target="_blank" rel="noopener">WhatsApp</a>'
		. '<a href="' . esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ) . '" target="_blank" rel="noopener">Facebook</a>'
		. '<button type="button" data-copy="' . esc_attr( $url ) . '">Salin tautan</button></div>';
}

function smp_render_back(): string {
	return '<p class="smp-back"><a href="' . esc_url( smp_posts_url() ) . '">← Kembali ke Berita</a></p>';
}


/* ---------- Agenda (opsional, butuh The Events Calendar) ---------- */
function smp_render_agenda(): string {
	if ( ! function_exists( 'tribe_get_events' ) ) {
		return '';
	}
	$ev = tribe_get_events( array( 'posts_per_page' => 4, 'start_date' => current_time( 'Y-m-d H:i:s' ) ) );
	if ( ! $ev ) {
		return '';
	}
	$o = '<section class="smp-agenda"><div class="smp-wrap"><h2>Agenda Kegiatan</h2><ul class="smp-agenda__list">';
	foreach ( $ev as $e ) {
		$o .= '<li><time datetime="' . esc_attr( tribe_get_start_date( $e, false, 'c' ) ) . '">' . esc_html( tribe_get_start_date( $e, false, 'j F Y' ) ) . '</time><a href="' . esc_url( get_permalink( $e ) ) . '">' . esc_html( get_the_title( $e ) ) . '</a></li>';
	}
	return $o . '</ul></div></section>';
}
add_shortcode( 'smp_agenda', 'smp_render_agenda' );
