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
define( 'AUTH_KEY',          'J9qCA}NIp[<v`=I>3bi-8JSA?O89GhKLl:Eu>XL|rsg(dU1D$=g{/P0krCSR/|G~' );
define( 'SECURE_AUTH_KEY',   'q=;:n$64uj,]+W*Z%B3Wtrgs&r+SBh@]f5|i]5&g}pv%Mxp(Vm&J[QAf41n*-I+y' );
define( 'LOGGED_IN_KEY',     '(tvM&b$CbViwVjKt&!9KQtAm NjK2Q^P=dF/mOo.53o$3-d#OXBB!M@jUu,WUh%+' );
define( 'NONCE_KEY',         'k*yHjFl2, n8MuS]i`c#BanUGXsB%m)WN|vIpe^aJP|qI@7Jp.B+AqaGRH,`CSXI' );
define( 'AUTH_SALT',         'tA+6}(2/cOr;VCd?n7V-VbYynccSyuock`ZjX!a~e>;QCh~ [Ird9K:4dpo9fw-]' );
define( 'SECURE_AUTH_SALT',  '9b82,-Z?tXm$0VQ88^q~> CJMmt)!vg.`[f.0RmtC$zTR]xq|+kaOfRevFLr)[.K' );
define( 'LOGGED_IN_SALT',    '5Eh<VU]EwF?T@A+<21Rcwo)e:GYP{d+uo0OSm 0PN]T%X=HX~(fu6/6#*oCUKOz0' );
define( 'NONCE_SALT',        '>fXVA:[R_7rFpvr8z6c=Ck~mso@$l/lLL7}aBQ;tc*y/qz+H0@l#4o4.q!<DE4[]' );
define( 'WP_CACHE_KEY_SALT', 'n-z~U-=#%FJG-iBj7rtlR}UUJ}eV:g3/cT1kK>:%j9taQSCr+kvG(>NM!/ :hZKi' );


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
