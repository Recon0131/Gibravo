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
define( 'AUTH_KEY',          'm9y*2T-TS`|Y+81.Z^&y/UFd9f]M>,~S]sP:F0JJpplS{w/D;<Co>z;eBSx_=8lO' );
define( 'SECURE_AUTH_KEY',   'Wmm.^t;+S)=jYFG8[>HlG2#9Np?i2`qI=%[La@[o-{c&lXN}6$=Un.xj.M)l.+v-' );
define( 'LOGGED_IN_KEY',     '{/l+cgYB%jX_2j7ONXWa|uBLx5Dg<]]ESf%sv|C*6GJWN24!^L.m=KjB`o*sW4%}' );
define( 'NONCE_KEY',         'D7cDV4.R*+rhO$rO[-;hcT/a!6~Oo}Ypr2=v!j{p}M,fr;s+MCq$AI^7XPhArnis' );
define( 'AUTH_SALT',         'X[NQ~TfJ)sYrG&)6I`A[{xt])aQ@%7 `,Nx*+OtQ?+{kVS3eC3;>wp:sT+x?{S*o' );
define( 'SECURE_AUTH_SALT',  '0b(kqgnW(1bKli:D#6&Y:1(XsDyt&`#F4)Em:5X}C3G*D>z)D?yd0vTKJ9 % H<4' );
define( 'LOGGED_IN_SALT',    '-tio$yaL;::b`$A[Er!^QZ/G-u1q$ZxH!L&xW(!T)lY#Ct~#7@EGl71M461++^2~' );
define( 'NONCE_SALT',        'lC;}-rS}<N!)^BByh]H~xXD.uTQnJ-FdQ|V~AJ@[-h+Y.N.uE9`w4UigSM2nC:In' );
define( 'WP_CACHE_KEY_SALT', '(s5)@cm<_F7IT>jP.a!IRI~@m`AQ;vTJK<dmHO-?aBF4H:,oZl= *(m.[Q$wzgI.' );
define('WP_MEMORY_LIMIT', '768M');
define('WP_MAX_MEMORY_LIMIT', '912M');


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
