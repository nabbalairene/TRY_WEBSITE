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
define( 'AUTH_KEY',          'lDJp]lmOJm7PWdqcH^>.XX2}CvP#K(tabKAJfJ<_4zB,qoQS(FVl(QX&DAf)fKhk' );
define( 'SECURE_AUTH_KEY',   '~RnOm@k;%M}/1p%0_Bp{>:?V/FsG}wd*cgFrUyQCL5b*]xuaT|{VUBPb`mOSZTDr' );
define( 'LOGGED_IN_KEY',     'VLPb_q`+,8~OK_3s$+y!)BClL/_<4jd,-Rim9i|5Yh!foTe%i,Q!B>U)|LGn yya' );
define( 'NONCE_KEY',         'X?[epT@9Oaj0eG%xGjI,Eze~x5=X-R?; 6p>@z8O,eexleyf.Jk&$-8}onyq JK$' );
define( 'AUTH_SALT',         's2&/<wVVyS+TEic7pI?A4(y0:NXW6T6QcQHEfk7@Q0+}5};F|;2RV_6y}#RQDs|P' );
define( 'SECURE_AUTH_SALT',  '48B_qh.*Bx@=G-Koe8SQ++S_3RDM?y{%RHN>E~u/s=^`JJCfnCCX;q+=#/f1VR`t' );
define( 'LOGGED_IN_SALT',    '1X.M1W,!i}lp?n^2qChD|Ms(x7<}ix2awOEcw)l ?uMn7m(TPV,Ufp97je*%*43>' );
define( 'NONCE_SALT',        'E~C~5f6EOrEb$a-hWH[`{Z_K!bfB33s]]OZVY+@z=-k`W$bKxfQx]:oh1$3sp&;G' );
define( 'WP_CACHE_KEY_SALT', 'jWk^bSR@O$D+npKzs3+@?U3U75tG@oD[_F}YXPtQWe.XK[_4}uHd!~RT9m#cr9IF' );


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
