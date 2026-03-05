<?php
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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'sq<Fj~+{:DNR&cDNuxe^]xk$<zA]WGJlbQz:7GiuU1rfyd0A(FVO )N29VGfhh%n' );
define( 'SECURE_AUTH_KEY',  '_Yk#cOjIF6_`/kc&B0Sfu:ipz`SuX<U%3}!r}Yp=$^HvD)2NG+c~yd)!+uf5*Q}c' );
define( 'LOGGED_IN_KEY',    'Yg$+yEdqMr#@P?z1=xARp5grWY}q/%55O(+[w4)D!X5^k%Qw3nx)q~yhL=xgX-p ' );
define( 'NONCE_KEY',        'x2T_*OKj[e3SMJ$&2N^c:@/kf@W5*P1M<H`5ow3vD3l<Hg0!A,?._,mgt-_44M7.' );
define( 'AUTH_SALT',        '?N_WY8$?LSC#8]mnTg8*%K96x6R1,5o9L`&j,3@7(Il?2P6bbM0x;uaSD:YeoW5 ' );
define( 'SECURE_AUTH_SALT', 'z4w*OatY3vPwR>R>YgL`|o/,pvBpl*QB([)O!neJ]K8/HQ !G%5gmmzA|*++h:^-' );
define( 'LOGGED_IN_SALT',   'k:*|9`h7s%bihy<yO#k]vcIv$~G`Z2z /s=#q>LA:$Trmr8{3!l]qN3C.UP xW|m' );
define( 'NONCE_SALT',       '<8P8mt|EhV0rAP_-{{x(WP^)?l~Nmq`RL89Z~%tMm?k-G3_oC5r?|A00h__7noi>' );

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
