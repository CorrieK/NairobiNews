<?php
date_default_timezone_set('Africa/Nairobi');
error_reporting(0);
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
		case 'nairobinews.nation.africa':
		case 'www.nairobinews.nation.africa':
			define('DB_NAME', $_SERVER['RDS_DB_NAME']);
			define('DB_USER', $_SERVER['RDS_USERNAME']);
			define('DB_PASSWORD', $_SERVER['RDS_PASSWORD']);
			define('DB_HOST', $_SERVER['RDS_HOSTNAME'] . ':' . $_SERVER['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			define( 'ASSETS_CLIENT_PATH_APP_JS', "https://static.ntvkenya.co.ke/assets/js/app.js?v=1.6" );
			define( 'ASSETS_CLIENT_PATH_VJS', "https://static.ntvkenya.co.ke/assets/js/vJS.js?v=1.5" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "https://static.ntvkenya.co.ke/assets/js/swiper.js?v=1.5" );
			define( 'ASSETS_CLIENT_PATH_APP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/style.css?v=1.8" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/videojs.pip.css?v=1.1" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "https://static.ntvkenya.co.ke/assets/js/pip.js?v=1.1" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "https://static.ntvkenya.co.ke/assets/js/Youtube.js?v=1.1" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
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
			define( 'ASSETS_CLIENT_PATH_APP_JS', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_MAIN_STYLES', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/css/main_v0.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/styles/videojs.pip.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/js/pip.js" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/js/Youtube.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
		break;

		//SWITCH LOCALHOST
		case 'localhost':
			define( 'DB_NAME', 'nairobinews' );
			define( 'DB_USER', 'root' );
			define( 'DB_PASSWORD', 'root' );
			define( 'DB_HOST', 'localhost' );
			define( 'DB_CHARSET', 'utf8' );
			define( 'DB_COLLATE', '' );
			define( 'ASSETS_CLIENT_PATH_APP_JS', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_MAIN_STYLES', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/css/main_v0.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "http://nairobinews.test/wp-content/themes/__nn_v2/assets/styles/videojs.pip.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/js/pip.js" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "http://localhost/nn-beanstalk/wp-content/themes/__nn_v2/assets/js/Youtube.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
		break;
		
		//SWICTH ESLATIC BEANSTALK
		case 'nairobinews.eu-west-1.elasticbeanstalk.com':
			define('DB_NAME', $_SERVER['RDS_DB_NAME']);
			define('DB_USER', $_SERVER['RDS_USERNAME']);
			define('DB_PASSWORD', $_SERVER['RDS_PASSWORD']);
			define('DB_HOST', $_SERVER['RDS_HOSTNAME'] . ':' . $_SERVER['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			define( 'ASSETS_CLIENT_PATH_APP_JS', "https://static.ntvkenya.co.ke/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "https://static.ntvkenya.co.ke/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "https://static.ntvkenya.co.ke/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_PATH_APP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/style.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/videojs.pip.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "https://static.ntvkenya.co.ke/assets/js/pip.js" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "https://static.ntvkenya.co.ke/assets/js/Youtube.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}
			
		break;
	
		//SWICTH CLOUDFRONT
		case 'dnvx3lo6qxryt.cloudfront.net':
			define('DB_NAME', $_SERVER['RDS_DB_NAME']);
			define('DB_USER', $_SERVER['RDS_USERNAME']);
			define('DB_PASSWORD', $_SERVER['RDS_PASSWORD']);
			define('DB_HOST', $_SERVER['RDS_HOSTNAME'] . ':' . $_SERVER['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			define( 'ASSETS_CLIENT_PATH_APP_JS', "https://static.ntvkenya.co.ke/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "https://static.ntvkenya.co.ke/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "https://static.ntvkenya.co.ke/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_PATH_APP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/style.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/videojs.pip.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "https://static.ntvkenya.co.ke/assets/js/pip.js" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "https://static.ntvkenya.co.ke/assets/js/Youtube.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}
		break;
		
		//SWICTH LOAD BALANCER
		case 'awseb-AWSEB-15QEZO4WYBI68-742891109.eu-west-1.elb.amazonaws.com':
			define('DB_NAME', $_SERVER['RDS_DB_NAME']);
			define('DB_USER', $_SERVER['RDS_USERNAME']);
			define('DB_PASSWORD', $_SERVER['RDS_PASSWORD']);
			define('DB_HOST', $_SERVER['RDS_HOSTNAME'] . ':' . $_SERVER['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			define( 'ASSETS_CLIENT_PATH_APP_JS', "https://static.ntvkenya.co.ke/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "https://static.ntvkenya.co.ke/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "https://static.ntvkenya.co.ke/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_PATH_APP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/style.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/videojs.pip.css" );
			define( 'ASSETS_CLIENT_PATH_PIP_JS', "https://static.ntvkenya.co.ke/assets/js/pip.js" );
			define( 'ASSETS_CLIENT_PATH_PIP_YOUTUBE', "https://static.ntvkenya.co.ke/assets/js/Youtube.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video.min.js" );
			define( 'ASSETS_CLIENT_PATH_VIDEOJS_CSS', "https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" );
			if (isset($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO']) && $_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] === 'https') {
				$_SERVER['HTTPS'] = 'on';
			}
		break;
		
		//SWICTH DEFAULT
		default:
			define('DB_NAME', $_SERVER['RDS_DB_NAME']);
			define('DB_USER', $_SERVER['RDS_USERNAME']);
			define('DB_PASSWORD', $_SERVER['RDS_PASSWORD']);
			define('DB_HOST', $_SERVER['RDS_HOSTNAME'] . ':' . $_SERVER['RDS_PORT']);
			define('DB_CHARSET', 'utf8');
			define('DB_COLLATE', '');
			define( 'ASSETS_CLIENT_PATH_APP_JS', "https://static.ntvkenya.co.ke/assets/js/app.js" );
			define( 'ASSETS_CLIENT_PATH_VJS', "https://static.ntvkenya.co.ke/assets/js/vJS.js" );
			define( 'ASSETS_CLIENT_PATH_SWIPER', "https://static.ntvkenya.co.ke/assets/js/swiper.js" );
			define( 'ASSETS_CLIENT_PATH_APP_STYLES', "https://static.ntvkenya.co.ke/assets/styles/style.css" );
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

define('AUTH_KEY',         $_SERVER['AUTH_KEY']);
define('SECURE_AUTH_KEY',  $_SERVER['SECURE_AUTH_KEY']);
define('LOGGED_IN_KEY',    $_SERVER['LOGGED_IN_KEY']);
define('NONCE_KEY',        $_SERVER['NONCE_KEY']);
define('AUTH_SALT',        $_SERVER['AUTH_SALT']);
define('SECURE_AUTH_SALT', $_SERVER['SECURE_AUTH_SALT']);
define('LOGGED_IN_SALT',   $_SERVER['LOGGED_IN_SALT']);
define('NONCE_SALT',       $_SERVER['NONCE_SALT']);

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
define( 'S3_UPLOADS_KEY', $_SERVER['S3_UPLOADS_KEY'] );
define( 'S3_UPLOADS_SECRET', $_SERVER['S3_UPLOADS_SECRET'] );
define( 'S3_UPLOADS_HTTP_CACHE_CONTROL', 365 * 24 * 60 * 60);
define( 'S3_UPLOADS_HTTP_EXPIRES', gmdate( 'D, d M Y H:i:s', time() + (10 * 365 * 24 * 60 * 60) ) .' GMT' );

// Or if using IAM instance profiles, you can use the instance's credentials:
define( 'S3_UPLOADS_USE_INSTANCE_PROFILE', false );

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
