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
define( 'DB_NAME', 'loyola_wp' );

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
define( 'AUTH_KEY',         '0@i$U4^}]RfW_pKTTHP$ZlP~p+tLMpH!s_DP!G@ !qAOl:Vy%c}W8Ug;4Mj`RC?Y' );
define( 'SECURE_AUTH_KEY',  ',Jwy9A!-N{9rIplVef0?fKM-LiSbIn4q%56n8U|[ 4{,~N#3{|:wF*&:v0b[t#u[' );
define( 'LOGGED_IN_KEY',    'Kfrhi:?HbnuY,wcE,@IR };r`HWNX79:sr~o}g4^t9VQn7)Z/6#:@`Omig^*AT,E' );
define( 'NONCE_KEY',        'Mm!yx?^)jrHLspnC-ac+c?|E6/h<{pZ}W-WrDSZ!/$F^!<c]{`/M!+r$u0$WX78?' );
define( 'AUTH_SALT',        '{nSM*V1A@P4Ej&vPp{azxjP.@on|OqLBxq~ ^ir=4:w5R3J%V};[:B]P:EKJ:;|F' );
define( 'SECURE_AUTH_SALT', '.Te6ZI No69RR:2vJ~Lh^6Qml[/{c#svG5-UmZTZfGnQc/=9E_9]>$Ex[L:b|D/3' );
define( 'LOGGED_IN_SALT',   'wNneP<P-g*MZv^Fn~M|^YD<Sc:q]C;rc?Jgvb1EaOLe99BqCH{XTcyl?_r(1zN.D' );
define( 'NONCE_SALT',       '2.AQtHX_y7D:]VM1 om}Q!?& a}MV EW2Z70oD!a]iR)|$q;#QQoj6[oEBe_7SX;' );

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
$table_prefix = 'lp_';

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
