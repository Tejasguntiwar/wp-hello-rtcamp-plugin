<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'Cq{/Ujd);AL&*OT=PpaWZ6W(ecxCGkVqI<IQ+._+AB;{^W*^<Vy$ZGAwpI6Qec]0' );
define( 'SECURE_AUTH_KEY',   '$<3Pf7bP:{KTE}Xv~gk3zT&B-.J<+pYvfv3:c]}Mga$g`3]ro3RP2Q/ZDqZT5|ra' );
define( 'LOGGED_IN_KEY',     'l.3#+wHg*ZAdv^45Tn<ny4m5lbPvP9?!.rf;+mGA,]O6<~x;~.c#A$M<v9%xSZ[l' );
define( 'NONCE_KEY',         'YCs(>]H9K3_!pB4omVc+`ps`t/_pCXp%#Nt7y8TTn!pBVd}kVIAxsk-vj44N?#6u' );
define( 'AUTH_SALT',         '%X+9-#:&8*%:Gt:i8+k}7i8x>:d? B4mmJ%cBg7C{5nSgW.C<+*m0#4g[6q,|BxZ' );
define( 'SECURE_AUTH_SALT',  '<r_j@E=<0IH:); Y;U%rxecf2 ?~E94pET5a09oxHm)[Xj|=Ucl2b?3tf46zj4Uy' );
define( 'LOGGED_IN_SALT',    '!BYWp:v.|<;@G#{_W;8?-gF qbz.g,1S(2f`,7E!?AW Sm^Mcye!8)EPELlK%L2q' );
define( 'NONCE_SALT',        'Yc}L0tt!2 $6Q) b>NdH=<kJJ3ra,gFX2R.cK:`>?|v&8Ow +I920J5 oF]e[K{~' );
define( 'WP_CACHE_KEY_SALT', 'weC@6*^a&Jcvf[j M}dobi2kZ6d;KcIl&n@,Sp3^75Z9X3KCLyQuUmL_NScZk/,v' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
