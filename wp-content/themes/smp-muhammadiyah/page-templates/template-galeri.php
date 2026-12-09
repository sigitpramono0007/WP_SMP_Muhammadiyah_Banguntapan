<?php
/**
 * Template Name: Galeri
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ids     = smp_gallery_ids( get_the_ID() );
	$is_demo = empty( $ids );
	$demo    = array(
		'demo/galeri-1.jpg' => 'Upacara bendera di halaman sekolah',
		'demo/galeri-2.jpg' => 'Siswi berbaris saat kegiatan sekolah',
		'demo/galeri-3.jpg' => 'Siswa mengerjakan tugas di laboratorium komputer',
		'demo/galeri-4.jpg' => 'Siswa berbaris di halaman sekolah',
		'demo/galeri-5.jpg' => 'Guru dan karyawan berfoto bersama',
		'demo/galeri-6.jpg' => 'Siswa mengikuti kegiatan di lapangan',
		'demo/galeri-7.jpg' => 'Siswa belajar di dalam kelas',
	);
	?>
	<section class="gallery-box">
		<h1 class="gallery-title"><?php the_title(); ?></h1>

		<?php if ( $is_demo && current_user_can( 'edit_pages' ) ) : ?>
			<p class="admin-note">Foto di bawah masih contoh. Tambahkan foto asli lewat kotak &ldquo;Foto Galeri&rdquo; pada halaman ini di Dashboard.</p>
		<?php endif; ?>

		<div class="gallery-grid">
			<?php if ( $is_demo ) : ?>
				<?php foreach ( $demo as $file => $alt ) : ?>
					<figure class="gallery-item">
						<a href="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $file ) ); ?>" data-lightbox>
							<?php echo smp_theme_image( $file, array( 'alt' => $alt ) ); ?>
						</a>
					</figure>
				<?php endforeach; ?>
			<?php else : ?>
				<?php foreach ( $ids as $id ) : ?>
					<figure class="gallery-item">
						<a href="<?php echo esc_url( wp_get_attachment_image_url( $id, 'full' ) ); ?>" data-lightbox>
							<?php echo wp_get_attachment_image( $id, 'large' ); ?>
						</a>
					</figure>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
