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
define( 'DB_NAME', 'educenter' );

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
define( 'AUTH_KEY',         'V0]>eX[J S9:?vBWwN[)_fF6M,i=H6<e_X;d/ltl`@8#D^F#ANtSF>m8V$=@w^Wu' );
define( 'SECURE_AUTH_KEY',  '<IUgh#U(3x;,eQs6^a]|HiDSyWjEVhH*So`g0EqO;?Z4b~kKXP,PdB1N.d:z]hj>' );
define( 'LOGGED_IN_KEY',    'lKI{|J&Yi$4R+a1sJ{RCh`kN.Z)gOMJR<qT,RpG)q1+,,31[b*1s3gQ}PbD+}]d:' );
define( 'NONCE_KEY',        '3e?=?WV#|IDAf3u%B]N] /~~D(]-_PjAG~#.wA#-Ud%<1;]Q7NvIc4qJ=@nsY{w(' );
define( 'AUTH_SALT',        'v,.{f)Y]fH+D}`uDdht{ck+cFL]%a{YnY)+yNA!$~6c-GfMo=Ndn;r?dGS[LIO8t' );
define( 'SECURE_AUTH_SALT', 'glR]X`x2MK)XaI::W2=RJ,737:e`#^MDjoR?;n.:oy0N<x.{7*$7l<6IXQb^00<h' );
define( 'LOGGED_IN_SALT',   'HtET@&$Z#V!rtc<o}Nd}wG~)vEg<N&xrH(WjE92NSbjTN[6Y#]Y,FNRt%/cXVF]/' );
define( 'NONCE_SALT',       '1e;,^k)Ta8JDH}a!jwQTZRR$/&fE+.3@o3/?@nzI6*cRPN_6nCrXG%h4SwM^>X%S' );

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
