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
define( 'AUTH_KEY',          'hsG90b%kn.hs>e/H3-3f@[XQBs=[Tk51yYWxa!N@aAa;bPSp%uyf{QMpVA{oF8gV' );
define( 'SECURE_AUTH_KEY',   ';xD@G]&?<dI{)^t;e#`Re!`3xe&r,k9fc# `#2*}!@*amoU(aAkB#,+=xK,-_bgF' );
define( 'LOGGED_IN_KEY',     'p(*|!f?{6,~b?r-0(leWn&PfI@x)|cmRZZQB;q#}S#qIQY29[=`E.9<od`ovgqhQ' );
define( 'NONCE_KEY',         'z5bf/Hs9mDTlZ}x-hRD]G@]t7lo`:0H yl.<Gdhs3F:dS7v0`.@NF.sS1uw@-AAJ' );
define( 'AUTH_SALT',         'dP!dj!8=B]-ZEpukTHg*a;pyEnpnCV_Zo=g)r{Wt8~Z+7k{r(P?G nd7G3zn&/Zv' );
define( 'SECURE_AUTH_SALT',  '$=3,%gu}34c1=Gv)>) (>PG9OAR_o|i:tbae8?m1v]}~rJV&5SHv.FT0-`Z!<_3r' );
define( 'LOGGED_IN_SALT',    'JiM+ywOi L7C0n?emMO&y5*O!^i5;dt$$cz2DxGo~5dGMT?zos}f:>u-_]HAp}X!' );
define( 'NONCE_SALT',        '>kyc}ovQ-tSC46/5?I1h0 cD~]G1L@T`ya6T*z).cDo;w@>hq~]XSy$L y!v@Tjo' );
define( 'WP_CACHE_KEY_SALT', '&QnE.)Z%6+_`|k*rwB [g3$N$R5$x.]qV7 vUX1n_YUE Z#UM`.}4^f%ADp4cRHn' );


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
