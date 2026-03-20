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
define( 'DB_NAME', 'new' );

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
define( 'AUTH_KEY',         '2n/Nh/8x^)%j$8SvIk6Ek*3?M7olVk(Hny}wYgy_,)DiF,~,r#%wHl!:f4(B};15' );
define( 'SECURE_AUTH_KEY',  'mmegd-59qO3#3vz-Z@(O>{s]Y5l,/_R4|}u~C:MJca.Y_0/{)R {&?(*YDr>[y}a' );
define( 'LOGGED_IN_KEY',    'XkZ[o&@Ei0U30!={6.tUC8NRyS`<RX)01GPAu:iO>DP.e(+FZ[]F@>;UF3^.BE(#' );
define( 'NONCE_KEY',        '[O36ni%v[A]]R<@DqHUgRz>j[b1gs$~h4_LxF|x*e1f9C3mvR*y[V6oq)x/B*|Ca' );
define( 'AUTH_SALT',        '/D%x>%M$07?4gWon%Nd~>67y%BSSRiQaL8<RWC `j,0&Nqs?5KY.]6`n8W}&Uhvg' );
define( 'SECURE_AUTH_SALT', 'sS|-3MMgxN=e9iK7Y(p3*6tHP}*AQK]0c|jf/^a*XV2O0VN7 =sq&5=`YBnK,}$L' );
define( 'LOGGED_IN_SALT',   '+V<V1vU0Q$478?Hc%6r_P)9-ZVQmK?Yn$Ir(&h3]C7FO2Y2,^WK{<H$8hz9]]L1E' );
define( 'NONCE_SALT',       '.9Pp2fD%]VQ.-TZ_on}Hv8$@6nAW6/1nno.z)Um#ZUnadVgdbjzBtzU<{k[2$q}O' );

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
