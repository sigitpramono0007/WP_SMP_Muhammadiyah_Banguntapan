<?php
/**
 * Template Name: Profil Sekolah
 */

get_header();

while ( have_posts() ) :
	the_post();

	$page_id  = get_the_ID();
	$heading  = smp_page_meta( $page_id, '_smp_history_heading' );
	$timeline = array();

	foreach ( smp_split_lines( smp_page_meta( $page_id, '_smp_timeline' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' !== $parts[0] ) {
			$timeline[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
		}
	}

	$visi = smp_page_meta( $page_id, '_smp_visi' );
	$misi = smp_split_lines( smp_page_meta( $page_id, '_smp_misi' ) );
	?>
	<section class="history">
		<div class="history__text">
			<h1 class="history__title"><?php echo esc_html( $heading ); ?></h1>
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
		<div class="history__photo">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'alt' => '' ) );
			} else {
				echo smp_theme_image( 'demo/gedung-sekolah.jpg' );
			}
			?>
		</div>
	</section>

	<?php if ( $timeline ) : ?>
		<section class="timeline-wrap" aria-label="Garis waktu sekolah">
			<hr class="timeline-rule">
			<ol class="timeline">
				<?php foreach ( $timeline as $event ) : ?>
					<li class="timeline__item">
						<h2 class="timeline__year"><?php echo esc_html( $event[0] ); ?></h2>
						<p><?php echo esc_html( $event[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $visi || $misi ) : ?>
		<section class="vm">
			<div class="vm__inner">
				<div class="vm__col vm__col--visi">
					<h2 class="vm__heading">Visi</h2>
					<p class="vm__quote"><?php echo esc_html( $visi ); ?></p>
				</div>
				<div class="vm__col vm__col--misi">
					<h2 class="vm__heading">Misi</h2>
					<ol class="misi-list">
						<?php foreach ( $misi as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ol>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$staff = get_posts(
		array(
			'post_type'     => 'guru',
			'numberposts'   => -1,
			'orderby'       => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows' => true,
		)
	);

	$head_cards  = array();
	$other_cards = array();
	$is_demo     = empty( $staff );
	$avatar      = '<img src="' . esc_url( get_theme_file_uri( 'assets/images/avatar-placeholder.svg' ) ) . '" alt="" loading="lazy" decoding="async">';

	if ( $is_demo ) {
		$head_cards[] = array( 'Nama Kepala Sekolah', 'Kepala Sekolah', $avatar );
		for ( $i = 0; $i < 6; $i++ ) {
			$other_cards[] = array( 'Nama Guru', 'Guru Pelajaran', $avatar );
		}
	} else {
		foreach ( $staff as $person ) {
			$role  = (string) get_post_meta( $person->ID, '_smp_jabatan', true );
			$photo = has_post_thumbnail( $person ) ? get_the_post_thumbnail( $person, 'smp-staff', array( 'alt' => get_the_title( $person ) ) ) : $avatar;
			$card  = array( get_the_title( $person ), $role, $photo );

			if ( 'kepala sekolah' === strtolower( trim( $role ) ) ) {
				$head_cards[] = $card;
			} else {
				$other_cards[] = $card;
			}
		}
	}
	?>
	<section class="staff" aria-labelledby="staff-title">
		<div class="staff__inner">
			<h2 id="staff-title" class="section-title">Daftar Guru &amp; Karyawan</h2>

			<?php if ( $is_demo && current_user_can( 'edit_posts' ) ) : ?>
				<p class="admin-note">Kartu di bawah masih contoh. Tambahkan data asli lewat menu Guru &amp; Karyawan di Dashboard; contoh akan hilang otomatis.</p>
			<?php endif; ?>

			<?php if ( $head_cards ) : ?>
				<div class="staff__head">
					<?php foreach ( $head_cards as $card ) : ?>
						<?php smp_render_staff_card( $card[0], $card[1], $card[2], true ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $other_cards ) : ?>
				<div class="staff__grid">
					<?php foreach ( $other_cards as $card ) : ?>
						<?php smp_render_staff_card( $card[0], $card[1], $card[2] ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
