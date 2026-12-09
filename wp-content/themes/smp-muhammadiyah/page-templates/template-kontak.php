<?php
/**
 * Template Name: Kontak
 */

get_header();

while ( have_posts() ) :
	the_post();

	$phone = smp_mod( 'smp_phone' );
	$email = smp_mod( 'smp_email' );
	?>
	<section class="contact">
		<h1 class="contact__title"><?php the_title(); ?></h1>
		<div class="contact__intro entry-content"><?php the_content(); ?></div>

		<div class="contact__grid">
			<dl class="contact-info">
				<div class="contact-info__row">
					<dt>Alamat</dt>
					<dd><?php echo nl2br( esc_html( smp_mod( 'smp_address' ) ) ); ?></dd>
				</div>
				<div class="contact-info__row">
					<dt>Telepon</dt>
					<dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
				</div>
				<div class="contact-info__row">
					<dt>Email</dt>
					<dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd>
				</div>
				<div class="contact-info__row">
					<dt>Jam Layanan</dt>
					<dd><?php echo esc_html( smp_mod( 'smp_hours' ) ); ?></dd>
				</div>
				<div class="contact-info__row">
					<dt>Media Sosial</dt>
					<dd>
						<ul class="contact-social">
							<?php foreach ( smp_social_networks() as $key => $network_name ) : ?>
								<?php
								$label = smp_mod( "smp_{$key}_label" );
								$url   = smp_mod( "smp_{$key}_url" );
								if ( '' === $label ) {
									continue;
								}
								?>
								<li>
									<?php echo esc_html( $network_name ); ?>
									<?php if ( $url ) : ?>
										<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $label ); ?>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</dd>
				</div>
			</dl>

			<form id="saran" class="suggest-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<h2 class="suggest-form__title">Saran</h2>
				<?php smp_contact_notice(); ?>

				<input type="hidden" name="action" value="smp_contact">
				<input type="hidden" name="smp_redirect" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'smp_contact', 'smp_contact_nonce' ); ?>

				<div class="suggest-form__hp" aria-hidden="true">
					<label>Jangan diisi <input type="text" name="smp_website" tabindex="-1" autocomplete="off"></label>
				</div>

				<div class="suggest-form__pair">
					<p class="field">
						<label for="smp_name">Nama</label>
						<input type="text" id="smp_name" name="smp_name" placeholder="Nama lengkap" maxlength="100" required>
					</p>
					<p class="field">
						<label for="smp_email">Email</label>
						<input type="email" id="smp_email" name="smp_email" placeholder="nama@email.com" maxlength="100" required>
					</p>
				</div>
				<p class="field">
					<label for="smp_subject">Subjek</label>
					<input type="text" id="smp_subject" name="smp_subject" placeholder="Tulis subjek pesan" maxlength="150" required>
				</p>
				<p class="field">
					<label for="smp_message">Pesan</label>
					<textarea id="smp_message" name="smp_message" rows="7" placeholder="Tulis pesan Anda di sini" maxlength="5000" required></textarea>
				</p>
				<button type="submit" class="suggest-form__submit">Kirim Pesan</button>
			</form>
		</div>
	</section>
	<?php
endwhile;

get_footer();
