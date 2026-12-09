</main>

<?php
$address   = smp_mod( 'smp_address' );
$phone     = smp_mod( 'smp_phone' );
$email     = smp_mod( 'smp_email' );
$maps_url  = smp_mod( 'smp_maps_url' );
$copyright = smp_mod( 'smp_footer_copyright' );

if ( '' === $copyright ) {
	$copyright = sprintf( '© %1$s %2$s. All Rights Reserved', wp_date( 'Y' ), get_bloginfo( 'name' ) );
}
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__brand">
			<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="site-footer__desc"><?php echo esc_html( smp_mod( 'smp_footer_desc' ) ); ?></p>

			<h2 class="site-footer__social-title">Sosial Media</h2>
			<ul class="social-list">
				<?php foreach ( smp_social_networks() as $key => $network_name ) : ?>
					<?php
					$label = smp_mod( "smp_{$key}_label" );
					$url   = smp_mod( "smp_{$key}_url" );
					if ( '' === $label ) {
						continue;
					}
					?>
					<li class="social-list__item">
						<?php if ( $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo smp_social_icon( $key ); ?>
								<span><?php echo esc_html( $label ); ?></span>
								<span class="screen-reader-text">(<?php echo esc_html( $network_name ); ?>)</span>
							</a>
						<?php else : ?>
							<span class="social-list__plain">
								<?php echo smp_social_icon( $key ); ?>
								<span><?php echo esc_html( $label ); ?></span>
								<span class="screen-reader-text">(<?php echo esc_html( $network_name ); ?>)</span>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<nav class="site-footer__nav" aria-label="Menu footer">
			<h2 class="site-footer__heading">Jelajahi</h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'smp_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="site-footer__location">
			<h2 class="site-footer__heading">Lokasi</h2>
			<div class="site-footer__map">
				<?php if ( $maps_url ) : ?>
					<iframe src="<?php echo esc_url( $maps_url ); ?>" title="Peta lokasi sekolah" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				<?php else : ?>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/demo/peta.jpg' ) ); ?>" alt="Peta lokasi sekolah" width="696" height="239" loading="lazy" decoding="async">
				<?php endif; ?>
			</div>
			<div class="site-footer__contact">
				<div>
					<h3>Alamat</h3>
					<p><?php echo nl2br( esc_html( $address ) ); ?></p>
				</div>
				<div>
					<h3>Telepon</h3>
					<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
				</div>
				<div>
					<h3>Email</h3>
					<p><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
				</div>
			</div>
		</div>
	</div>

	<p class="site-footer__copy"><?php echo esc_html( $copyright ); ?></p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
