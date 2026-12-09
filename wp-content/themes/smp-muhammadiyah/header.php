<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content">Lewati ke konten</a>

<header class="site-header">
	<div class="site-header__brand">
		<div class="site-header__logo"><?php smp_the_logo(); ?></div>
		<div class="site-header__text">
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<p class="site-tagline"><?php bloginfo( 'description' ); ?></p>
		</div>
	</div>

	<nav class="site-nav" aria-label="Menu utama">
		<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-menu">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
			<span class="nav-toggle__label">Menu</span>
		</button>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu',
				'menu_class'     => 'primary-menu',
				'container'      => false,
				'fallback_cb'    => 'smp_fallback_menu',
			)
		);
		?>
	</nav>
</header>

<main id="content" class="site-main">
