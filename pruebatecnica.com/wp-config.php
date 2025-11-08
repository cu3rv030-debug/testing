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
define( 'DB_NAME', 'pruebatecnica' );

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
define( 'AUTH_KEY',         ' t`*Hk`LtiMrAVb,ld-K3@f!]_M7TEa`HLJq1vR(d>bS|_(;}z~u2;*Gn:ZEDOJY' );
define( 'SECURE_AUTH_KEY',  ' Kjtdk>KaFQdyvDLJ3Aa4We7YZK_7Kl`<9wn!msKydy+nlu],H(DxTfrFP(O<!!L' );
define( 'LOGGED_IN_KEY',    '}#~4$4{P|uf_#?0)oP#O`(o1O_~0%8ejY3/Ucn:]RV`xaMZ>j;?QS?nb 68h3UP7' );
define( 'NONCE_KEY',        ',s{`23o.*]sL7J1Qh6Y-37ap<6:IgLt9n~-]n-eDSgJ3-,@7G}2e|wRL+A=+-FV.' );
define( 'AUTH_SALT',        'Mr/X~-]E]Q+c:G4zd+4YWS+rGr+/k_am9Qd/m5[J;6]fFPY7iA)}]R{0Dd9m65/5' );
define( 'SECURE_AUTH_SALT', 'y8-/crnLN+0VJ&Qo^7Nbzz[G)oZeYytL?8GRvgq4l=n6zyl~0-cd^Si+9n-q&vdV' );
define( 'LOGGED_IN_SALT',   'N7E;yQ5+o<WTn92>ZYv)E6(*xTGdmjy%Y;OJD|,c)H(Hz8wq@VGH+5rG36qZm#. ' );
define( 'NONCE_SALT',       '5{&<k|#S~/)Q#5L(.U{HjfHJ^2IG7@slN4s)W3)R1)~GjAtHucE#5vgfvl=m6MqP' );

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
