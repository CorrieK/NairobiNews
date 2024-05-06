<?php
/**
 * Nairobi News Re functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Nairobi_News_Re
 */

if ( ! function_exists( '_nn_clean_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function _nn_clean_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Nairobi News Re, use a find and replace
		 * to change '_nn_clean' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( '_nn_clean', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'primary' => esc_html__( 'Primary', '_nn_clean' ),
		) );

        // Post formats - we support 4 post format: standard, gallery, video and audio
        add_theme_support( 'post-formats', array( 'standard', 'gallery', 'video', 'audio', 'link', 'quote' ) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( '_nn_clean_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		) ) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );
	}
endif;
add_action( 'after_setup_theme', '_nn_clean_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function _nn_clean_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( '_nn_clean_content_width', 640 );
}
add_action( 'after_setup_theme', '_nn_clean_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function _nn_clean_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Featured Zone Sidebar/Home', '_nn_clean' ),
		'id'            => 'home-320by250',
		'description'   => esc_html__( 'Add widgets here.', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
	) );

    register_sidebar( array(
        'name'          => esc_html__( 'Must Read Ad 300by250', '_nn_clean' ),
        'id'            => 'mustread-320by250',
        'description'   => esc_html__( 'Add widgets here.', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Blogs Ad 300by250', '_nn_clean' ),
        'id'            => 'blogs-320by250',
        'description'   => esc_html__( 'Add widgets here.', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Latest Articles Ad 300by250', '_nn_clean' ),
        'id'            => 'latest-320by250',
        'description'   => esc_html__( 'Add widgets here.', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Home Sticky Banner', '_nn_clean' ),
        'id'            => 'sticky-320by250',
        'description'   => esc_html__( 'Add widgets here.', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Article Banner 1', '_nn_clean' ),
        'id'            => 'articlebanner1-320by250',
        'description'   => esc_html__( 'Provide Ad codes below', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Article Banner 2', '_nn_clean' ),
        'id'            => 'articlebanner2-320by250',
        'description'   => esc_html__( 'Provide Ad codes below', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Category/Page Side Banner 1', '_nn_clean' ),
        'id'            => 'catbanner1-320by250',
        'description'   => esc_html__( 'Category/Page 300 BY 250 Banner', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Category/Page Side Banner 2', '_nn_clean' ),
        'id'            => 'catbanner2-320by250',
        'description'   => esc_html__( 'Category/Page 300 BY 250 Banner', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Category Sidebar', '_nn_clean' ),
        'id'            => 'sidebar-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Category/Page Sticky Sidebar', '_nn_clean' ),
        'id'            => 'category-section-320by250',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Single Sidebar', '_nn_clean' ),
        'id'            => 'sidebar-5',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Single Sticky Sidebar', '_nn_clean' ),
        'id'            => 'sidebar-6',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Section Top Banner', '_nn_clean' ),
        'id'            => 'section-top-banner',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list widget %2$s">',
        'after_widget'  => '</div>',

    ) );
	
	register_sidebar( array(
        'name'          => __( 'Article Top Banner', '_nn_clean' ),
        'id'            => 'article-top-banner',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list widget %2$s">',
        'after_widget'  => '</div>',

    ) );
	
	register_sidebar( array(
        'name'          => __( 'Home Top Banner', '_nn_clean' ),
        'id'            => 'home-top-banner',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list widget %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Mobile Home Top Banner 320/100/50', '_nn_clean' ),
        'id'            => 'mobile1-320by100or50',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list mobile-ad %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Mobile Home 2nd Banner 320/100/50', '_nn_clean' ),
        'id'            => 'mobile2-320by100or50',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list mobile-ad %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Mobile Home 3nd Banner 320/100/50', '_nn_clean' ),
        'id'            => 'mobile3-320by100or50',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list mobile-ad %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Mobile Home 4th Banner 320/100/50', '_nn_clean' ),
        'id'            => 'mobile4-320by100or50',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list mobile-ad %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Mobile Home 5th Banner 320/100/50', '_nn_clean' ),
        'id'            => 'mobile5-320by100or50',
        'description'   => esc_html__( 'Copy and paste HTML ad codes', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list mobile-ad %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Single Top Banner', '_nn_clean' ),
        'id'            => 'single-top-banner',
        'description'   => esc_html__( 'Copy and paste HTML ad codes - use custom HTML type', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list widget %2$s">',
        'after_widget'  => '</div>',

    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Intro', '_nn_clean' ),
        'id'            => 'footer-intro',
        'description'   => esc_html__( 'Nairobi News Intro? Who is NN...', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="about-img__text add-list widget %2$s"><span class="render-text">',
        'after_widget'  => '</span></div>',

    ) );
	
	register_sidebar( array(
        'name'          => __( 'Between Author and Also Read', '_nn_clean' ),
        'id'            => 'between-authror-ad',
        'description'   => esc_html__( 'Copy and paste HTML ad codes - use custom HTML type', '_nn_clean' ),
        'before_widget' => '<div id="%1$s" class="add-list widget %2$s">',
        'after_widget'  => '</div>',

    ) );


}
add_action( 'widgets_init', '_nn_clean_widgets_init' );

/**
 * Enqueue scripts and styles.
 */

function _nn_clean_scripts() {
	//wp_enqueue_style( '_nn_clean-style', get_stylesheet_uri() );

	wp_enqueue_style( '_nn_clean-style', 'https://nnmedia.nation.africa/assets/css/style.css', array(), '20151215', true );

	//wp_enqueue_script( '_nn_clean-skip-link-focus-fix', get_template_directory_uri() . '/js/skip-link-focus-fix.js', array(), '20151215', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', '_nn_clean_scripts' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
/*if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}*/

add_filter('show_admin_bar', '__return_false');

function custom_loginlogo() {
    echo '<style type="text/css">
h1 a {background-image: url(https://nnmedia.nation.africa/assets/images/logo-old.svg) !important;
padding-bottom: 0px;
width: 280px !important;
height: 110px !important;
-webkit-background-size: 280px !important;
background-size: 280px !important;
background-position: left !important;
}

</style>';
}
add_action('login_head', 'custom_loginlogo');

//disable srcset images
add_filter( 'wp_calculate_image_srcset', '__return_false' );

add_action( 'after_setup_theme', '_nn_theme_setup' );
function _nn_theme_setup() {
    add_image_size( 'featured',1320, 740, true );
    add_image_size( 'thumb',180, 180, true );
}

add_image_size( 'footer-thumb', 130, 73, TRUE); // Hard Crop Mode
add_image_size( 'featured-image', 550, 520, TRUE ); // Soft Crop Mode
add_image_size( 'single-image', 1320, 9999 ); // Unlimited Height Mode
add_image_size( 'featured-thumb', 332, 260, TRUE );
add_image_size( 'hashtag-thumb', 150, 150, TRUE );
add_image_size( 'lazy-thumb', 27, 27, TRUE );
add_image_size( 'regular-thumb', 470, 264, TRUE );





function summary($string){
    $string = strip_tags($string);
    if (strlen($string) > 140) {
        // truncate string
        $stringCut = substr($string, 0,140);
        // make sure it ends in a word so assassinate doesn't become ass...
        $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'...';

    }
    echo $string;
}

function ogsummary($string){
    $string = strip_tags($string);
    if (strlen($string) > 200) {
        // truncate string
        $stringCut = substr($string, 0, 200);
        // make sure it ends in a word so assassinate doesn't become ass...
        $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'';

    }
    echo $string;
}

function BigStorySummary($string){
    $string = strip_tags($string);
    if (strlen($string) > 220) {
        // truncate string
        $stringCut = substr($string, 0,220);
        // make sure it ends in a word so assassinate doesn't become ass...
        $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'...';

    }
    echo $string;
}

function titleSummary($string){
    $string = strip_tags($string);
    if (strlen($string) > 60) {
        // truncate string
        $stringCut = substr($string, 0,60);
        // make sure it ends in a word so assassinate doesn't become ass...
        $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'...';

    }
    echo $string;
}


function time_ago( $type = 'post' ) {
    $d = 'comment' == $type ? 'get_comment_time' : 'get_post_time';
    return human_time_diff($d('U'), current_time('timestamp')) . " " . __('ago');

}

// remove version from scripts and styles
function remove_version_scripts_styles($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'remove_version_scripts_styles', 9999);
add_filter('script_loader_src', 'remove_version_scripts_styles', 9999);

// Determine if we're on the site's home page
function ndigital_get_current_url($raw = false) {
    global $wp;
    $current_url = add_query_arg( $wp->query_string, '', home_url( $wp->request ) );
    $parsed_url = parse_url($current_url);
    parse_str($parsed_url['query'], $current_query_vars);
    //print_r($parsed_url);
    $current_parsed_url = $parsed_url['scheme'] . '://' . $parsed_url['host'] . $parsed_url['path'];
    return $raw ? $current_url : $current_parsed_url;
}

function ndigital_is_homepage() {
    global $wp;
    $current_url = ndigital_get_current_url(true);
    $current_parsed_url = ndigital_get_current_url();
    if(is_front_page() || is_home() || (($current_parsed_url == home_url() || substr(str_replace(home_url(), '', $current_parsed_url), 0, 5) == '/page') && !is_search()) ){
        return true;
    }
    return false;
}

function doctype_opengraph($output) {
    return $output . '
    xmlns:og="http://opengraphprotocol.org/schema/"
    xmlns:fb="http://www.facebook.com/2008/fbml"';
}
add_filter('language_attributes', 'doctype_opengraph');

function fb_opengraph() {
    global $post;
    if(is_single()) {
        if(has_post_thumbnail($post->ID)) {
            $img_src = wp_get_attachment_image_src(get_post_thumbnail_id( $post->ID ), 'featured');
        } else {
            $img_src = get_stylesheet_directory_uri() . '/images/opengraph_image.jpg';
        }
		$seoTitle = get_the_title($post->ID);
		$category = get_the_category();
		$firstCategory = $category[0]->cat_name;
		$arr = explode(' ',trim(get_the_title()));
        $author = get_post_meta( $post->ID, 'author', true );
    ?>
 	<title><?php if ($seoTitle !='') { echo $seoTitle; } else { echo the_title(); }?></title>
    <meta property="og:title" content="<?php if ($seoTitle !='') { echo $seoTitle; } else { echo the_title(); }?>"/>
    <meta property="og:description" content='<?php if($post->post_content !='') { echo ogsummary(strip_tags($post->post_content)); } else { echo $excerpt = get_bloginfo('description'); } ?>'/>
    <meta name="description" content='<?php if($post->post_content !='') { echo ogsummary(strip_tags($post->post_content)); } else { echo $excerpt = get_bloginfo('description'); } ?>' />
    <meta name="keywords" content="<?php $my_tags = get_the_tags();if ( $my_tags ) {foreach ( $my_tags as $tag ) {$tag_names[] = $tag->name; } echo implode( ', ', $tag_names );}?>    
    ">
    <meta property="fb:app_id" content="119242211439858" />
    <meta property="fb:pages" content="497615353664351"/>
    <meta property="og:locale" content="en_UK"/>
    <meta property="og:locale:alternate" content="en_US"/>
    <meta property="og:article:published_time" content="<?php echo get_the_date( 'Y-m-d' ); ?> <?php the_time( 'H:i:s' ); ?>" />
    <meta property="og:type" content="article"/>
    <meta property="og:url" content="<?php echo the_permalink(); ?>"/>
    <meta property="og:site_name" content="<?php echo get_bloginfo(); ?>"/>
    <meta property="og:image" content="<?php echo $img_src[0]; ?>"/>
    <meta property="og:image:width" content="1400" />
	<meta property="og:image:height" content="744" />    
    <meta name="twitter:site" content="@Nairobi_News" />
    <meta name="twitter:title" content="<?php echo the_title(); ?>" />
    <meta property="article:publisher" content="https://www.facebook.com/NationNairobi/" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:description" content='<?php if($post->post_content !='') { ogsummary(strip_tags(addslashes($post->post_content))); } else { $excerpt = get_bloginfo('description'); } ?>' />
    <meta name="twitter:title" content="<?php if ($seoTitle !='') { echo $seoTitle; } else { echo the_title(); }?>" />
    <meta name="twitter:site" content="@Nairobi_News" />
    <meta name="twitter:image" content="<?php echo $img_src[0]; ?>" />
    <meta name="twitter:creator" content="@Nairobi_News" />
    <script type="application/ld+json">
        {
        "@context": "https://schema.org/",
        "@type": "Article",
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "<?php echo the_permalink(); ?>"
        },
        "headline": "<?php echo the_title(); ?>",
        "description": "<?php echo ogsummary(strip_tags(addslashes($post->post_content))); ?>",
        "image": "<?php echo $img_src[0]; ?>",
        "author": {
            "@type": "Person",
            "name": "<?php echo $author; ?>"
        },
        "publisher": {
            "@type": "Organization",
            "name": "Nairobi News",
            "logo": {
            "@type": "ImageObject",
            "url": "https://nnmedia.nation.africa/assets/images/logo.svg"
            }
        },
        "datePublished": "<?php echo get_the_date( 'c' );?>",
        "dateModified": "<?php echo get_the_modified_date( 'c' );?>"
        }
        </script>
 
<?php
    } else { ?>
        <?php return;
    }
}
add_action('wp_head', 'fb_opengraph', 5);

add_filter('the_content', function( $content ){
    //--Remove all inline styles--
    $content = preg_replace('/ style=("|\')(.*?)("|\')/','',$content);
    return $content;
}, 20);

/* check if user using smaller mobile device */
function my_wp_is_mobile() {
    include_once ( get_template_directory() . '/inc/Mobile_Detect.php');
    $detect = new Mobile_Detect;
    if( $detect->isMobile() && !$detect->isTablet() ) {
        return true;
    } else {
        return false;
    }
}

/* check if user using tablet device */
function my_wp_is_tablet() {
    include_once ( get_template_directory() . '/inc/Mobile_Detect.php');
    $detect = new Mobile_Detect;
    if( $detect->isTablet() ) {
        return true;
    } else {
        return false;
    }
}

add_action( 'add_meta_boxes', 'so_custom_meta_box' );

function so_custom_meta_box($post){
	$post_types = array ( 'post', 'page', 'photos', 'videos' );
    add_meta_box('so_meta_box', 'Writer Metabox', 'custom_element_grid_class_meta_box', $post_types, 'normal' , 'high');
}

add_action('save_post', 'so_save_metabox');

function so_save_metabox(){ 
    global $post;
    if(isset($_POST["custom_element_grid_class"])){
         //UPDATE: 
        $meta_element_class = $_POST['custom_element_grid_class'];
        //END OF UPDATE

        update_post_meta($post->ID, 'author', $meta_element_class);
        //print_r($_POST);
    }
}

function custom_element_grid_class_meta_box($post){
    $meta_element_class = get_post_meta($post->ID, 'author', true); //true ensures you get just one value instead of an array
	//$writerID = get_post_meta($post->ID, 'writer', true);
    ?>   
    
    
	
    <!--<select name="custom_element_grid_class" id="custom_element_grid_class" onchange="updateAuthor(event)">
    <datalist id="browsers">
    <option selected="selected" value="<?php echo $meta_element_class; ?>"><?php echo $meta_element_class; ?></option>
    <option value="">Please select existing authors/writers</option>
<?php
	//global $wpdb;
	//$table = $wpdb->prefix.'posts';
	//$storyAuthors = $wpdb->get_results("SELECT post_title FROM $table WHERE post_type = 'authors' AND post_status = 'publish' ORDER by post_title ASC");
	//$storyWriter = $wpdb->get_var("SELECT post_title FROM $table WHERE post_type = 'authors' AND ID = $writerID");
?>
<?php
//foreach($storyAuthors as $storyAuthor){
?>
        <option value="<?php echo $storyAuthor->post_title; ?>"><?php echo $storyAuthor->post_title; ?></option>  
          
<?php //} ?>
    </datalist>
    </select>-->
    <div class="acf-label">
    	<label for="myText" style="color:#000000; font-size:14px;"><strong>Writer Byline</strong></label>
    	<!--<p class="description" style="padding:2px; color:#eb1533;">Please enter the writer below.</p>-->
    </div>
    <!--<label>Or enter preffered author/writer:  </label>-->
    <input list="authors" type="text" id="myText" name="custom_element_grid_class" value="<?php if ($meta_element_class !='') {echo $meta_element_class;} ?>" size="40px" />
    <!--<script type="text/javascript">
	function updateAuthor(e) {
		document.getElementById("myText").value = e.target.value
	}
	</script>-->
    <div class="acf-label">
    	<!--<label for="custom_element_grid_class" style="color:#000000; font-size:14px;"><strong>Writer/Author</strong></label>-->
    	<!--<p class="description" style="padding:2px; color:#eb1533;">Please select writer/author: (If he/she is not available please add beforehand <strong><a href="<?php echo site_url(); ?>/wp-admin/edit.php?post_type=authors" style="color:#000; font-size:13px;" target="_blank">here</a></strong>. Not doing so will result in authors missing bios, and a link to associate their articles as a collection) </p>-->
       <!-- <p class="description" style="padding:2px; color:#eb1533;">Please feel free to add the writer in a legacy way.( For the author profile (photo,bio and Twitter etc) Create the writer profile <strong><a href="<?php echo site_url(); ?>/wp-admin/edit.php?post_type=authors" style="color:#000; font-size:13px;" target="_blank">here</a></strong>. Not doing so will result in authors missing bios, and a link to associate their articles as a collection) e.g <a href="https://nairobinews.nation.co.ke/authors/joseph-openda" target="_blank">https://nairobinews.nation.co.ke/authors/joseph-openda</a> </p>-->
    </div>
    <?php
}


function prefix_insert_after_paragraph2( $ads, $content ) {
    if ( ! is_array( $ads ) ) {
        return $content;
    }

    $closing_p = '</p>';
    $paragraphs = explode( $closing_p, $content );

    foreach ($paragraphs as $index => $paragraph) {
        if ( trim( $paragraph ) ) {
            $paragraphs[$index] .= $closing_p;
        }

        $n = $index + 1;
        if ( isset( $ads[ $n ] ) ) {
            $paragraphs[$index] .= $ads[ $n ];
        }
    }

    return implode( '', $paragraphs );
}



add_filter( 'the_content', 'prefix_insert_post_ads' );
function prefix_insert_post_ads( $content ) {
    //if ( is_single() && ! is_admin() && my_wp_is_mobile()) {
        $content = prefix_insert_after_paragraph2( array(
            // The format is: '{PARAGRAPH_NUMBER}' => 'AD_CODE',
            //'1' => '<div>Ad code after FIRST paragraph goes here</div>',
            '3' => "<div class='mobile-ad-' style='padding:5px;'>
				<!--  /1010816/NN-Arcticle-728x90 -->
				<div id='div-gpt-ad-1642148151895-0' style='min-width: 300px; min-height: 60px;'>
				<script>
				googletag.cmd.push(function() { googletag.display('div-gpt-ad-1642148151895-0'); });
				</script>
				</div>
			</div>",
            '6' => "<div class='mobile-ad-' style='padding:5px;'>
				<!-- /1010816/NN-Arcticle-728x90-2 -->
				<div id='div-gpt-ad-1642151579726-0' style='min-width: 300px; min-height: 60px;'>
				<script>
				googletag.cmd.push(function() { googletag.display('div-gpt-ad-1642151579726-0'); });
				</script>
				</div>

			</div>",
        ), $content );
    //}

    return $content;
}

function prefix_insert_after_paragraphx( $ads, $content ) {
    if ( ! is_array( $ads ) ) {
        return $content;
    }

    $closing_p = '</p>';
    $paragraphs = explode( $closing_p, $content );

    foreach ($paragraphs as $index => $paragraph) {
        if ( trim( $paragraph ) ) {
            $paragraphs[$index] .= $closing_p;
        }

        $n = $index + 1;
        if ( isset( $ads[ $n ] ) ) {
            $paragraphs[$index] .= $ads[ $n ];
        }
    }

    return implode( '', $paragraphs );
}

// add_filter( 'the_content', 'insert_related_stories' );
// function insert_related_stories( $content ) {
//     if ( is_single() && ! is_admin() ) {
//         $content = prefix_insert_after_paragraphx( array(
           
//             '2' =>getRelated(),
//             '8' => "<div class='mobile-ad' style='padding:5px;'>
// 				<!-- /1010816/NN-Mobile-IN-ARTICLE3 -->
// 				<div id='div-gpt-ad-1547187122892-0'>
// 				<script>
// 				googletag.cmd.push(function() { googletag.display('div-gpt-ad-1547187122892-0'); });
// 				</script>
// 				</div>

// 			</div>",
//         ), $content );
//     }

//     return $content;
// }


// function getRelated() {
// 	// Get a random post id.
//     $tags = wp_get_post_tags(get_the_ID());
//     $first_tag = $tags[0]->term_id;
//     $args = array(
//         'tag__in' => array($first_tag),
//         'posts_per_page' => 4,
// 		'order'=> 'DESC',
//         'orderby' => 'date',
//         'post__not_in' => array( get_the_ID() ),
//         'fields'  => 'ids',
//         'post_status' => 'publish',
//     );
 
//     $random_posts = get_posts($args);
 	
//     // Check if a random post id was found.
//     if ( isset( $random_posts[0] ) && $random_posts[0] ) {
 
//         // Insert content after first top-level paragraph.
//         $args = array(
//             'insert_after_p' => 1,
//         );
// 		$thumb1 = wp_get_attachment_image_src( get_post_thumbnail_id(  $random_posts[0] ), 'hashtag-thumb' );
// 		$thumb2 = wp_get_attachment_image_src( get_post_thumbnail_id(  $random_posts[1] ), 'hashtag-thumb' );
// 		$thumb3 = wp_get_attachment_image_src( get_post_thumbnail_id(  $random_posts[2] ), 'hashtag-thumb' );
// 		$thumb4 = wp_get_attachment_image_src( get_post_thumbnail_id(  $random_posts[3] ), 'hashtag-thumb' );
 
//         // Create a link to the random post.
// 		$content = '<div class="other-stories related-content clearfix"><div class="grid-12 cell"><h3>Related Stories</h3></div><div class="row"><ul>';
//         $content .= '<div class="grid-6 cell"><li><a href=' . get_permalink( $random_posts[0] ) . '><span class="related-content__image"><img src="'.$thumb1[0].'" /></span><span class="related-content__text">' . get_the_title( $random_posts[0] ) . '</span></a></li></div>';
// 		$content .= '<div class="grid-6 cell"><li><a href=' . get_permalink( $random_posts[1] ) . '><span class="related-content__image"><img src="'.$thumb2[0].'" /></span><span class="related-content__text">' . get_the_title( $random_posts[1] ) . '</span></a></li></div>';
// 		$content .= '<div class="grid-6 cell"><li><a href=' . get_permalink( $random_posts[2] ) . '><span class="related-content__image"><img src="'.$thumb3[0].'" /></span><span class="related-content__text">' . get_the_title( $random_posts[2] ) . '</span></a></li></div>';
// 		$content .= '<div class="grid-6 cell"><li><a href=' . get_permalink( $random_posts[3] ) . '><span class="related-content__image"><img src="'.$thumb4[0].'" /></span><span class="related-content__text">' . get_the_title( $random_posts[3] ) . '</span></a></li></div>';
// 		//$content .= '<li><a href=' . get_permalink( $random_posts[] ) . '>' . get_the_title( $random_posts[1] ) . '</a></li>';
// 		$content .= '</ul></div></div>';
 
        
//     }
 
//     return $content;
// }

add_action('wp_dashboard_setup', 'my_custom_dashboard_widgets');

function my_custom_dashboard_widgets() {
    global $wp_meta_boxes;

    wp_add_dashboard_widget('custom_help_widget', 'For Technical Web Support', 'custom_dashboard_help');
}

function custom_dashboard_help() {
    echo '<p>Welcome to Nairobi News Dashboard! Need assitance? Contact the developer <a href="mailto:pkoech@ke.nationmedia.com"> pkoech@ke.nationmedia.com</a>. For WordPress Tutorials visit: <a href="https://www.wpbeginner.com" target="_blank">WPBeginner</a></p>';
}



function fb_disable_feed() {
    wp_die( __('No feed available,please visit our <a href="'. get_bloginfo('url') .'">homepage</a>!') );
}

//add_action('do_feed', 'fb_disable_feed', 1);
//add_action('do_feed_rdf', 'fb_disable_feed', 1);
//add_action('do_feed_rss', 'fb_disable_feed', 1);
//add_action('do_feed_rss2', 'fb_disable_feed', 1);
//add_action('do_feed_atom', 'fb_disable_feed', 1);

remove_action('welcome_panel', 'wp_welcome_panel');

/**
 * Estimates the reading time for a given piece of $content.
 *
 * @param string $content Content to calculate read time for.
 * @param int $wpm Estimated words per minute of reader.
 *
 * @returns	int $time Esimated reading time.
 * echo prefix_estimated_reading_time( get_the_content() ); ?> min read
 */
function prefix_estimated_reading_time( $content = '', $wpm = 300 ) {
    $clean_content = strip_shortcodes( $content );
    $clean_content = strip_tags( $clean_content );
    $word_count = str_word_count( $clean_content );
    $time = ceil( $word_count / $wpm );
    return $time;
}


function wpb_set_post_views($postID) {
    $count_key = 'wpb_get_post_views';
    $count = get_post_meta($postID, $count_key, true);
    if($count==''){
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    }else{
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
//To keep the count accurate, lets get rid of prefetching
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

function wpb_track_post_views ($post_id) {
    if ( !is_single() ) return;
    if ( empty ( $post_id) ) {
        global $post;
        $post_id = $post->ID;
    }
    wpb_set_post_views($post_id);
}
add_action( 'wp_head', 'wpb_track_post_views');

//wpb_get_post_views(get_the_ID());
function wpb_get_post_views($postID){
    $count_key = 'wpb_get_post_views';
    $count = get_post_meta($postID, $count_key, true);
    if($count==''){
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
        return "0 View";
    }
    return $count.' Views';
}

function ci_get_related_posts( $post_id, $related_count, $args = array() ) {
    $terms = get_the_terms( $post_id, 'category' );

    if ( empty( $terms ) ) $terms = array();

    $term_list = wp_list_pluck( $terms, 'slug' );

    $related_args = array(
        'post_type' => 'post',
        'posts_per_page' => $related_count,
        'post_status' => 'publish',
        'post__not_in' => array( $post_id ),
        'orderby' => 'rand',
        'tax_query' => array(
            array(
                'taxonomy' => 'category',
                'field' => 'slug',
                'terms' => $term_list
            )
        )
    );

    return new WP_Query( $related_args );
}


function slugify($string){
    $slug=preg_replace('/[^A-Za-z0-9-]+/', '-', $string);
    $slug = strtolower($slug);
    return $slug;
}

function pagination($pages = '', $range = 4)
{
    $showitems = ($range * 2)+1;

    global $paged;
    if(empty($paged)) $paged = 1;

    if($pages == '')
    {
        global $wp_query;
        $pages = $wp_query->max_num_pages;
        if(!$pages)
        {
            $pages = 1;
        }
    }

    if(1 != $pages)
    {
        echo "<ul class=\"unstyled\">";
        //echo "<ul class=\"pagination\"><span>Page ".$paged." of ".$pages."</span>";
        //if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo "<a href='".get_pagenum_link(1)."'>&laquo; First</a>";
        if($paged > 1 && $showitems < $pages) echo "<li class='nav-previous'><a href='".get_pagenum_link($paged - 1)."'><span class=\"meta-nav\">&larr;</span> Prev</a></li>";

        for ($i=1; $i <= $pages; $i++)
        {
            if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems ))
            {
                echo ($paged == $i)? "<li class=\"\"><a class='current'>".$i."</a></li>":"<li><a href='".get_pagenum_link($i)."' class=\"inactive\">".$i."</a></li>";
            }
        }

        if ($paged < $pages && $showitems < $pages) echo "<li class='nav-next'><a href=\"".get_pagenum_link($paged + 1)."\">Next <span class=\"meta-nav\">&rarr;</span></a></li>";
        //if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<a href='".get_pagenum_link($pages)."'>Last &raquo;</a>";
        echo "</ul>\n";
    }
}

function get_relative_permalink( $url ) {
    return str_replace( home_url(), "", $url );
}

function get_the_content_with_formatting ($more_link_text = '(more...)', $stripteaser = 0, $more_file = '') {
	$content = get_the_content($more_link_text, $stripteaser, $more_file);
	$content = apply_filters('the_content', $content);
	$content = str_replace(']]>', ']]&gt;', $content);
	return $content;
}

function pic_gallery( $request_data ) {
    $args = array(
        'post_type' => 'photos',
        'posts_per_page'=>1,
        'numberposts'=>1,
        //'post__in'  => get_option( 'sticky_posts' ),
        //'ignore_sticky_posts' => 1
    );

    $posts = get_posts($args);
    foreach ($posts as $key => $post) {
        $posts[$key]->acf = get_fields($post->ID);
    }
    return  $posts;
}

add_action( 'rest_api_init', function () {
    register_rest_route( 'galleries/v1', '/post/', array(
        'methods' => 'GET',
        'callback' => 'pic_gallery'
    ));
});




function single_story( $data) {
    $args = array(
        'post_type' => 'ampstories',
        'posts_per_page'=>1,
        'p' => $data['id'],
        'numberposts'=>1,
        //'post__in'  => get_option( 'sticky_posts' ),
        //'ignore_sticky_posts' => 1
    );

    $posts = get_posts($args);
    foreach ($posts as $key => $post) {
        $posts[$key]->acf = get_fields($post->ID);
    }
    return  $posts;
}

add_action( 'rest_api_init', function () {
    register_rest_route( 'story/v1', '/post/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => 'single_story'
    ));
});

function nn_widget( $request_data ) {
    $args = array(
        'post_type' => 'post',
        'posts_per_page'=>6,
        'numberposts'=>6,
        //'post__in'  => get_option( 'sticky_posts' ),
        //'ignore_sticky_posts' => 1
    );

    $posts = get_posts($args);
    $post_data = array();
    foreach ($posts as $post) {
        $post_id = $post->ID;
        $post_title = $post->post_title;
        $post_image = get_post_thumbnail_id( $post_id );
        $post_thumb = $post_meta["group_image"] = wp_get_attachment_image_src($post_image)[0];
        $post_link = get_permalink($post_id);

        $post_data[ $post_id ][ 'post_title' ] = $post_title;
        $post_data[ $post_id ][ 'post_thumb' ] = $post_thumb;
        $post_data[ $post_id ][ 'post_link' ] = $post_link;

    }
    //return  $posts;
    return rest_ensure_response( $post_data );
}

add_action( 'rest_api_init', function () {
    register_rest_route( 'dnWidget/v1', '/post/', array(
        'methods' => 'GET',
        'callback' => 'nn_widget'
    ));
});



function rss_post_thumbnail($content) {
global $post;
if(has_post_thumbnail($post->ID)) {
$content = '<p>' . get_the_post_thumbnail($post->ID) .
'</p>' . get_the_content();
}
return $content;
}
add_filter('the_excerpt_rss', 'rss_post_thumbnail');
add_filter('the_content_feed', 'rss_post_thumbnail');

//$GLOBALS['wp_roles']->add_cap( 'author','edit_others_posts' );
function wpb_change_author_role(){
    global $wp_roles;
    $wp_roles->remove_cap( 'author', 'delete_posts' );
    $wp_roles->remove_cap( 'author', 'delete_published_posts' );
    $wp_roles->add_cap( 'author', 'edit_others_posts' );
 
}
add_action('init', 'wpb_change_author_role');

//Remove Gutenberg Block Library CSS from loading on the frontend
function smartwp_remove_wp_block_library_css(){
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-blocks-style' ); // Remove WooCommerce block CSS
} 
add_action( 'wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100 );

// Fully Disable Gutenberg editor.
add_filter('use_block_editor_for_post_type', '__return_false', 10);
// Don't load Gutenberg-related stylesheets.
add_action( 'wp_enqueue_scripts', 'remove_block_css', 100 );
function remove_block_css() {
wp_dequeue_style( 'wp-block-library' ); // Wordpress core
wp_dequeue_style( 'wp-block-library-theme' ); // Wordpress core
wp_dequeue_style( 'wc-block-style' ); // WooCommerce
wp_dequeue_style( 'storefront-gutenberg-blocks' ); // Storefront theme
}

function related_posts_endpoint( $request_data ) {
    $uposts = get_posts(
    array(
        'post_type' => 'post',
        'category__in'   => wp_get_post_categories($request_data['post_id']),
        'posts_per_page' => 5,
        'post__not_in'   => array($request_data['post_id']),//your requested post id 
    )
    );
    return  $uposts;
 }
add_action( 'rest_api_init', function () {
    register_rest_route( 'sections/v1', '/post/related/', array(
            'methods' => 'GET',
            'callback' => 'related_posts_endpoint'
    ));
});

function lifestyleOnNn( $request_data ) {

    $args = array('post_type'=>'post','posts_per_page'=>5,'order' => 'DESC');
    $posts = get_posts($args);
    foreach ($posts as $key => $post) {
        $posts[$key]->acf = get_fields($post->ID);
    }
    return  $posts;
}

add_action( 'rest_api_init', function () {
    register_rest_route( 'lifestyle/v1', '/lifestyleOnNn/', array(
        'methods' => 'GET',
        'callback' => 'lifestyleOnNn'
    ));
});

//Return all related meta fields in the WP-REST-API
register_rest_field( 'post', 'metadata', array(
    'get_callback' => function ( $data ) {
        return get_post_meta( $data['id'], '', '' );
 }, ));

 function getAuthor($post_id) {
    global $wpdb;
    $table = $wpdb->prefix.'postmeta';
    $result = $wpdb->get_var("SELECT meta_value FROM $table WHERE post_id = $post_id AND meta_key ='author'");
    return $result;
}

function getAuthorImg($post_id) {
    global $wpdb;
    $table = $wpdb->prefix.'postmeta';
    $result = $wpdb->get_var("SELECT guid FROM $table AS pm INNER JOIN wp_jafand122_posts AS p ON pm.meta_value=p.ID WHERE pm.post_id = $post_id AND pm.meta_key = '_thumbnail_id'");
    return $result;
}

function getAuthorBio($post_id) {
    global $wpdb;
    $table = $wpdb->prefix.'posts';
    $result = $wpdb->get_var("SELECT post_content FROM $table WHERE ID = $post_id AND post_status = 'publish' ");
    return $result;
}

function getAuthorID($writer) {
    global $wpdb;
    $table = $wpdb->prefix.'posts';
    $result = $wpdb->get_var("SELECT ID FROM $table WHERE post_title = '$writer' AND post_status ='publish' AND post_type = 'authors'");
    return $result;
}
function wp_register_cron_endpoint() {
    register_rest_route( 'crons', '/run_cron', array(
        'methods' => 'GET',
        'callback' =>  'run_crons'
    )); 
  }
  
  add_action( 'rest_api_init', 'wp_register_cron_endpoint' );
  
  function run_crons(){
    /*** Do whatever you want ***/
  }
  
include_once('customposts.php');