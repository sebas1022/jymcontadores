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
define( 'DB_NAME', getenv('WORDPRESS_DB_NAME') ?: 'jymcontadores' );

/** Database username */
define( 'DB_USER', getenv('WORDPRESS_DB_USER') ?: 'jymcontadores_user' );

/** Database password */
define( 'DB_PASSWORD', getenv('WORDPRESS_DB_PASSWORD') ?: '' );

/** Database hostname */
define( 'DB_HOST', getenv('WORDPRESS_DB_HOST') ?: 'mysql' );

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
define( 'AUTH_KEY',          'jwS>{ r/7b{md!Lm44r6_e:y!Wp*:sg)d%XEvv:E{g7XgzX*v{L/-R4NOhS3Ft!!' );
define( 'SECURE_AUTH_KEY',   '_XQ:L{sM)Sm#*!S</nEe#`ze ,6M*Y{6B,xA|-tHKET%Rqd=Zhrhnk^nn.Ya!,`u' );
define( 'LOGGED_IN_KEY',     '|4{3;xZT[BjzDWh girE4Vg5}%oZylc._s9GV4Ccu~A8I$#Cr$k1;b=?IDF_lY;E' );
define( 'NONCE_KEY',         'B>=1Wt..rrW7Lm5<+3JOBM#|^qq2lFT o;x+=#n<a,67V52R:I{s?Ir.h*fo)EKY' );
define( 'AUTH_SALT',         '[h`%%a[A9elck@C7-5l{.O(lv-n84<rSj16dV1ma1k3 @}4e#hOAqRAj71pLDxa^' );
define( 'SECURE_AUTH_SALT',  'B g/2>XSr%LXJzO,`~(c|-X6v4vE$$5{pDWkW|cIbKQ&/a<g%+ 6Xy5rkdpFnUm5' );
define( 'LOGGED_IN_SALT',    '*}#,}30_K:XfKnl!M  jorOYi10Eepvkp@EEMCdBSF3DG`0iX CIG[LBp3qkR$`w' );
define( 'NONCE_SALT',        '.aXlKvrzNVX:!R[q{fBY5Q_9t%E_/HlYx*D.5@<x[vR!,I*Y8?CN7Z;uv._dk7]^' );
define( 'WP_CACHE_KEY_SALT', '?xM<mhBF$s4j@1A,o@}/YBw8(K??4^y]CVb|a*t _`?m+O/RrF-[qVX1xj|Y)irM' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
