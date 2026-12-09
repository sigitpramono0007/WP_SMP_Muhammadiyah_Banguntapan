<?php
/** Header: logo + nama + tagline, navbar hijau sticky. */
defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="smp-site-header">
<?php echo smp_render_header(); // phpcs:ignore ?>
</header>
