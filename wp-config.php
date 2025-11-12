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
define( 'DB_NAME', 'wordpress_db' ); 

/** MySQL database username */
define( 'DB_USER', 'admin' );

/** MySQL database password */
define( 'DB_PASSWORD', 'Alienpython123' );

/** MySQL hostname */
define( 'DB_HOST', 'wordprressinstance.c89kycay8m25.us-east-1.rds.amazonaws.com' );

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
define( 'AUTH_KEY',          'Bun%/p2f3DiB!DgC2w@ Ku5:j=]aL~-/|(}QviS5_@XRVu,34TK1D(|H=K~.1hAI' );
define( 'SECURE_AUTH_KEY',   'Ig5N)@0D^,rdk^byr_pxNlZpO#{/E9?>Tlf*NcRH>_4(>BCKZGY_7?40!1kZvw#m' );
define( 'LOGGED_IN_KEY',     'LNPsF=1XQc3Ne8<PC9>G_3&i47Fn<Tn70e[%qZ8K?~lE[u5VGJ>{5y$EpeQbV&5O' );
define( 'NONCE_KEY',         '^$VGMJf9fb?:&HOB_avkJ>m[N0D?k},6dZYT[U|l/](&f:5<<5=_$FKqRn}A5sC4' );
define( 'AUTH_SALT',         ',BG,I{u~:Vx=~UIhEG}.pgO_G]y!rf-/T|aIp{$;v^{y~q0QyqVqYap|3qM)j%QD' );
define( 'SECURE_AUTH_SALT',  'Wz(;T W*.19@K5F1zSPv4G6^ cwCaEB-5i+1..RCx3JUb]Il1<]*;RcwZo=z|o5 ' );
define( 'LOGGED_IN_SALT',    'Dn,R@,l|! Sc<jA1dqkCW@XHuV@yB0[*}N*#kAte(rCZj7L-o{s}bAFI+zJZmc)F' );
define( 'NONCE_SALT',        'NkQjSpV>-:( xYjO`@14;l@G<LGO7^(=pq2.3VC+vv_i5Vz0wJ]xxv$K2PiG074c' );
define( 'WP_CACHE_KEY_SALT', 'r.$&D=~YX]h2q#a<Fc*D2o]+[A*5tf-cxU^_>O|#8y]b!~x|aJ;b!!]YX`?)3F2$' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
/* Force correct URLs */
if (isset($_SERVER['HTTP_HOST'])) {
    define('WP_HOME', 'http://' . $_SERVER['HTTP_HOST']);
    define('WP_SITEURL', 'http://' . $_SERVER['HTTP_HOST']);
} else {
    define('WP_HOME', 'http://44.194.58.211');
    define('WP_SITEURL', 'http://44.194.58.211');
}

/* Disable file editing */
define('DISALLOW_FILE_EDIT', false);
