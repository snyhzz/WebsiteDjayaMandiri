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
define( 'AUTH_KEY',         'XlzDxX_Zi_nX<Z5)$TC[/~DA<0#r>r8-2U$7(!o:=r]EcmVI)A3HPPL?(}!49@Jt' );
define( 'SECURE_AUTH_KEY',  'Q!^;9Gt:_JIuTz Zc0u_5 Fr(+t[S2L5,{Eet2a<y7IYZDi$QGb#B+Yhap4_uR1S' );
define( 'LOGGED_IN_KEY',    '/zw:{ur#>w+ra%G}[nCc$YoHU43dZpr3OC#f>^b`_GfeH<%(Lvu<6{oqtu_[E?$g' );
define( 'NONCE_KEY',        'ePhlL=YSeX8|@0*e?m*q1o+7j3;Kno2|Vu[8[LT)Yua`?!f3(u>&K)Mwy6>E !@*' );
define( 'AUTH_SALT',        'a9UP_]p*U<itSwz`mv!EL[@4]+J4E<er297zh6=Xb!s*GhWt/X=Z!|9e4^KW_X_<' );
define( 'SECURE_AUTH_SALT', '?M~M!Z@307XPI%V6lv;Ty6(24[CTewUuHm2B@-~{I=5=Tql!TGO)oT9~hZ/3,NDj' );
define( 'LOGGED_IN_SALT',   'g0rFg%<#5W2J%7DOmK2H ;/9<eBrls?*=P|xo@91tyDW(_Jum`]6;!NCBU#!$s;8' );
define( 'NONCE_SALT',       '2R=T-Q+%9J88Ek8BUM,#{]~uQf(BB<,eZ.+`Lk<}07|V+GImCxZs)L*2>r^kn&_0' );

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
