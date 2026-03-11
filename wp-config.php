<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u220568303_zyzsE' );

/** Database username */
define( 'DB_USER', 'u220568303_F3oh3' );

/** Database password */
define( 'DB_PASSWORD', 'fiwaISSLKI' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '9c4PmG6)uD5wK+Z-&=~}acAaSJ*Pd]MqUXcvW7T>CVfoKJOYZ#3IsC]Ba+fJLT M' );
define( 'SECURE_AUTH_KEY',   'sGs*_rQ&t/o;iq&G$v$S#WC;!fgbvsGb~9=QI) t&sGlH.kWTIb-98S5Q&{8Sjs<' );
define( 'LOGGED_IN_KEY',     'K=u>74_`](+JH0Z5A.*ot3+6i{)$]|K#Od_V>u&Au`IT[SrAvvs:~<[PyP?#K zN' );
define( 'NONCE_KEY',         'hBrFP`k@S}fvf2f$_|5Jn8*/<t|.7`i93KY*FR;Mj8aEhs+oP?`w=0jhk/h.S_Hl' );
define( 'AUTH_SALT',         'QBysuZ1EIAjAB|>tY:!h|x60}#}P%*JR^?CzH/myQ~np_dL%.b_*sz7%xd2SOon*' );
define( 'SECURE_AUTH_SALT',  '}^)u[(y:F!~>%uHMq6Eu5&vOTHr@KQ=Mn*|MK<-+j:Z6b}VVYY(|C-&F:4TM]P]|' );
define( 'LOGGED_IN_SALT',    '?o/R6vTeF<S.p}=]=24O[TnMAbrO@~{#FbE]`XdwDCMMK97R]IRvBnGph> Goht8' );
define( 'NONCE_SALT',        ',xLy}i,W_)l.kdoOBUgR;rCTw{(1:HMH3++?SZx#:qjFp=n%)<8lZ@N%gh}fV4Xt' );
define( 'WP_CACHE_KEY_SALT', 'J](J/H)]f+ZeG!V37iqtA9SM@_(rhB9H788FrH@=2>pSZNZ2%o,YNuKhvqZ,Z/ZX' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'ec47fdcff6cf211fe2c73eb47521a8fe' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
