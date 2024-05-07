<?php
date_default_timezone_set('Africa/Nairobi');
//error_reporting(0);
/** @desc this loads the composer autoload file */
require_once dirname(__DIR__) . '/nairobinews/vendor/autoload.php';

/** @desc this instantiates Dotenv and passes in our path to .env */
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();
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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //

//define('SLAVE_HOST',$_SERVER['RDS_SLAVE_HOSTNAME']);


switch($_SERVER['HTTP_HOST']) {


	//SWITCH PRODUCTION
		case 'stg-nn.nation.africa':
		case 'cms-nn.nation.africa':
			define('DB_NAME', $_ENV['RDS_DB_NAME']);
			define('DB_USER', $_ENV['RDS_USERNAME']);
			define('DB_PASSWORD', $_ENV['RDS_PASSWORD']);
			define('DB_HOST', $_ENV['RDS_HOSTNAME'] . ':' . $_ENV['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			/* SSL Settings */
			define('FORCE_SSL_ADMIN', true);

			/** Detect if SSL is used. This is required since we are  terminating SSL either on CloudFront or on ELB */
			// if (($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] == 'https') OR ($_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) {
			// 	$_SERVER['HTTPS']='on';
			// }
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}


		break;
		
		//SWITCH LOCALHOST
		case 'nairobinews.test':
			define( 'DB_NAME', 'nairobinews' );
			define( 'DB_USER', 'dbuser' );
			define( 'DB_PASSWORD', 'password' );
			define( 'DB_HOST', 'localhost' );
			define( 'DB_CHARSET', 'utf8' );
			define( 'DB_COLLATE', '' );
			
		break;

		//SWITCH LOCALHOST
		case 'localhost':
			define( 'DB_NAME', 'nairobinews' );
			define( 'DB_USER', 'root' );
			define( 'DB_PASSWORD', 'root' );
			define( 'DB_HOST', 'localhost' );
			define( 'DB_CHARSET', 'utf8' );
			define( 'DB_COLLATE', '' );
			
		break;
		
		
	    //SWICTH CLOUDFRONT
		case 'dnvx3lo6qxryt.cloudfront.net':
			define('DB_NAME', $_ENV['RDS_DB_NAME']);
			define('DB_USER', $_ENV['RDS_USERNAME']);
			define('DB_PASSWORD', $_ENV['RDS_PASSWORD']);
			define('DB_HOST', $_ENV['RDS_HOSTNAME'] . ':' . $_ENV['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}
		break;
		
		
		//SWICTH DEFAULT
		default:
			define('DB_NAME', $_ENV['RDS_DB_NAME']);
			define('DB_USER', $_ENV['RDS_USERNAME']);
			define('DB_PASSWORD', $_ENV['RDS_PASSWORD']);
			define('DB_HOST', $_ENV['RDS_HOSTNAME'] . ':' . $_ENV['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			
			/* SSL Settings */
			define('FORCE_SSL_ADMIN', true);
	
			/** Detect if SSL is used. This is required since we are  terminating SSL either on CloudFront or on ELB */
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}
			
}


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

 define('AUTH_KEY',         'wx4t-q1&B?Z2KW9m`n3viw+$cf^Hd<cwUM9q}vTgRjbOhuBc}K,nAW=Rh-S:=1ia');
 define('SECURE_AUTH_KEY',  '6Fg6#m(zk8 |k/=(4:3*8e8+[@X=gA@FEXmDN$!;%n7xCaa89c4SK|o@BOJv}=pE');
 define('LOGGED_IN_KEY',    'm-}^FnynQ5&hx}EqMb_MZxR^j-Lm]:*:)<%}i==bv/#F-v+4+COjb:/ap>(8~;q}');
 define('NONCE_KEY',        '@1yBLMK_1l}V|TMl>mqSI7p^B953D7piEVO{S~_3^%,+r)4V-LA>-u75lwUv-ZmL');
 define('AUTH_SALT',        'vb`2{5;=rvja?n((1_hqZ:Tax<|AHOl5m!;a3:7U:8~/= ik<-cUGlp.A+?7L[j{');
 define('SECURE_AUTH_SALT', '*a|#U%I||9jh`z|:VQ s+%SLg`NWWL3LE#s9+ac,u]@&R3Xg0>hsZLY+Vcu8L9?b');
 define('LOGGED_IN_SALT',   '`{>(lSflyTmc(T(>aO!qV>S> ,IfYQ;S)_>_V:YL.dHGz<C/m5ES^Kc0DiTzn(oP');
 define('NONCE_SALT',       'c|[yMW`ZB9{^yX7ta*w3Te=&NGV|,eB-Ou_A0 ,BZSX-PGoc,f+(,+*Ax/kmNXVH');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */

$table_prefix = 'wp_jafand122_';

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

//define('WP_MEMORY_LIMIT', '512M');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

//SET UP AWS S3 FILE UPLOADS FOR MANAGING STATIC MEDIA FILES
define( 'S3_UPLOADS_BUCKET', 'nnmedia.nation.africa' );
define( 'S3_UPLOADS_REGION', 'eu-west-1' ); // the s3 bucket region (excluding the rest of the URL)
// Define the base bucket URL (without trailing slash) https://d1ze29o05ie6ae.cloudfront.net
define( 'S3_UPLOADS_BUCKET_URL', 'https://nnmedia.nation.africa' );
// You can set key and secret directly:
define( 'S3_UPLOADS_KEY', $_ENV['S3_UPLOADS_KEY'] );
define( 'S3_UPLOADS_SECRET', $_ENV['S3_UPLOADS_SECRET'] );
define( 'S3_UPLOADS_HTTP_CACHE_CONTROL', 365 * 24 * 60 * 60);
define( 'S3_UPLOADS_HTTP_EXPIRES', gmdate( 'D, d M Y H:i:s', time() + (10 * 365 * 24 * 60 * 60) ) .' GMT' );

// Or if using IAM instance profiles, you can use the instance's credentials:
define( 'S3_UPLOADS_USE_INSTANCE_PROFILE', false );

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
