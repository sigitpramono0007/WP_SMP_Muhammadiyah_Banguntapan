<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'db_smp_muhammadiyah_banguntapan' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'Z6pP<8o`ubFc:XxwZ=x39(7`XZP!s9SC4rv}lda_N_#t8u]+=Y*1d)?St#[,2@xV' );
define( 'SECURE_AUTH_KEY',  '3`A1+-z{$2LF_(.>PG-Q*D`so;sP^w`ShH];h1lb!3t(ijKRS:qQgfW2rJD:Z3e%' );
define( 'LOGGED_IN_KEY',    'I:H,<`4hM2X@U9.CJtxkyWS?`*<,-qU>7Gn1Z1pUI?@}# G%v+,N: Z_lH%dK]UY' );
define( 'NONCE_KEY',        'Gbx*Az&NTmRs]-{hKIYO%>^)TasC45q,k;L.v4XX8NCS[<0*sH+=(;Z~$G7NIu#z' );
define( 'AUTH_SALT',        't8]Iu,5x>,N?Pmnk F@NQ&j[s`-mG9C;wjp<Pmd?y+j+~HCS#yJFlw@w,?>7t%7^' );
define( 'SECURE_AUTH_SALT', 'fANcwm,Wv-BUQR5O!@1);p2w~`@{Jpt2jKZ}[zsYP0Nkt:a9~)v8Si#:IqG$>l^F' );
define( 'LOGGED_IN_SALT',   'A!vT+G:7qLw^h2CdW=871U|WF3gww*GPXE1i37TF/NGkOImW+;%,&fG}@FPFfiw|' );
define( 'NONCE_SALT',       '-8CGjU~$i _.deGKnc-!4ff5fPsS7b>FIwlFdCdUC~oRf#p h QdMTL]~Yv!P8)6' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
