<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="main-content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nairobi_News_Re
 */
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$page_name = basename($url);
$categories = get_the_category();
$postType = get_post_type();
error_reporting(0);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#F0F0F0">
    <meta name="msapplication-TileColor" content=#F0F0F0>
    <meta property="og:locale" content="en_GB">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:type" content="website" />
    <meta name="robots" content="index,follow">
    <meta name="google-site-verification" content="7PI23eF83yLrptihU4-C11bEaznAQl8mts5BfCS1W2U" />
    <meta name="copyright" content="Nation Media Group">
    <link rel="manifest" href="<?php echo site_url(); ?>/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="canonical" href="<?php the_permalink();?>"/>
    <?php
    if ( !is_front_page() && !is_category() &&  !is_page()) { ?>
        <?php if (get_post_type( get_the_ID() ) =='photos') { ?>
            <link rel="amphtml" href="https://nairobinews.nation.co.ke/amp/gallery/photos/<?php the_ID(); ?>">
            <?php } else {?>
            <link rel="amphtml" href="<?php echo site_url(); ?>/amp/<?php echo esc_html( $categories[0]->slug).'/'.$post->post_name; ?>">
        <?php } ?>
   <?php } ?>
    <?php
    if ( is_front_page()){?>
    <meta name="author" content="NAIROBI NEWS - NATION MEDIA GROUP" />
    <meta content="NAIROBI NEWS::Nation Media Group" itemprop="sourceOrganization" name="source">
    <meta name ="description" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta itemprop="name" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta itemprop="description" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta itemprop="author" itemtype="http://schema.org/Person" content="NAIROBI NEWS - NATION MEDIA GROUP">
    <meta itemprop="logo" itemtype="http://schema.org/Logo" content="https://nairobinews.nation.co.ke/wp-content/themes/_nn_theme/assets/img/logo.svg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@Nairobi_News">
    <meta name="twitter:title" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta name="twitter:description" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta name="twitter:creator" content="@Nairobi_News">
    <meta name="twitter:image" content="https://nairobinews.nation.co.ke/wp-content/themes/_nn_theme/assets/img/logo.svg">
    <meta name="twitter:data1" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta name="twitter:label1" content="author">
    <meta name="twitter:data2" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta name="twitter:label2" content="summary">
    <meta name="keywords" content="Nairobi News, Latest News, Gossip, Sports and Entertainment"/>
    <meta property="fb:app_id" content="119242211439858">
    <meta property="fb:pages" content="497615353664351">
    <meta property="og:title" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <meta property="og:type" content="article">
    <meta property="og:url" content="https://nairobinews.nation.co.ke">
    <meta property="og:image" content="https://nairobinews.nation.co.ke/wp-content/themes/_nn_theme/assets/img/logo.svg">
    <meta property="og:image:secure_url" content="https://nairobinews.nation.co.ke/wp-content/themes/_nn_theme/assets/img/logo.svg">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="494">
    <meta property="og:description" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
    <?php
    }
    ?>
    <link rel="shortcut icon" type="image/x-icon" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="96x96" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon-64x64.png">
    <link rel="icon" type="image/png" sizes="24x24" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon-24x24.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon/favicon-16x16.png">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/main_v3.css?v=1">
    <?php wp_head(); ?>
    <!-- Google Analytics -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-1030601-4"></script>
    <script src="https://cdn.nation.co.ke/dmp/bluekai-dfp-header-integration.js" type="text/javascript"></script>    
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-1030601-4');
    </script>
    <!-- End Google Analytics -->
    <!-- Start Alexa Certify Javascript -->
    <script type="text/javascript">
        _atrk_opts = { atrk_acct:"7CIsk1acBb00OC", domain:"nation.co.ke",dynamic: true};
        (function() { var as = document.createElement('script'); as.type = 'text/javascript'; as.async = true; as.src = "https://certify-js.alexametrics.com/atrk.js"; var s = document.getElementsByTagName('script')[0];s.parentNode.insertBefore(as, s); })();
    </script>
    <noscript><img src="https://certify.alexametrics.com/atrk.gif?account=7CIsk1acBb00OC" style="display:none" height="1" width="1" alt="" /></noscript>
    <!-- End Alexa Certify Javascript -->
    <script async='async' src='https://www.googletagservices.com/tag/js/gpt.js'></script>
    <script>
        var googletag = googletag || {};
        googletag.cmd = googletag.cmd || [];
    </script>
    <?php
    if ( is_front_page() || is_category() ||  is_page()) { ?>
        <!--// Default homepage-->
        <script>
            googletag.cmd.push(function() {
window.bk_dfp_integration = window.bk_dfp_integration || {}; window.bk_dfp_integration.functions = window.bk_dfp_integration.functions || {}; if(typeof bk_dfp_integration.functions.sendDfp === "function"){ bk_dfp_integration.functions.sendDfp(); }
                googletag.defineOutOfPageSlot('/1010816/NN-Out-of-Page', 'div-gpt-ad-1540468650627-0').addService(googletag.pubads());
				googletag.defineSlot('/1010816/NN-MOBILE-HOME1', [300, 250], 'div-gpt-ad-1567074516265-0').addService(googletag.pubads());
				googletag.enableServices();
            });
        </script>
    <?php } else { ?>
        <!--//everything else-->
        <script>
		  googletag.cmd.push(function() {

window.bk_dfp_integration = window.bk_dfp_integration || {}; window.bk_dfp_integration.functions = window.bk_dfp_integration.functions || {}; if(typeof bk_dfp_integration.functions.sendDfp === "function"){ bk_dfp_integration.functions.sendDfp(); }

			googletag.defineOutOfPageSlot('/1010816/NN-Profit-Button', 'div-gpt-ad-1560489456971-0').addService(googletag.pubads());
			googletag.pubads().enableSingleRequest();
			googletag.enableServices();
		  });
		</script>

        <!-- /1010816/NN-Profit-Button -->
        <div id='div-gpt-ad-1560489456971-0'>
        <script>
        googletag.cmd.push(function() {
window.bk_dfp_integration = window.bk_dfp_integration || {}; window.bk_dfp_integration.functions = window.bk_dfp_integration.functions || {}; if(typeof bk_dfp_integration.functions.sendDfp === "function"){ bk_dfp_integration.functions.sendDfp(); }        
         googletag.display('div-gpt-ad-1560489456971-0'); });
        </script>
        </div>

     <!--   <script type="text/javascript">
            window._taboola = window._taboola || [];
            _taboola.push({article:'auto'});
            !function (e, f, u, i) {
                if (!document.getElementById(i)){
                    e.async = 1;
                    e.src = u;
                    e.id = i;
                    f.parentNode.insertBefore(e, f);
                }
            }(document.createElement('script'),
                document.getElementsByTagName('script')[0],
                '//cdn.taboola.com/libtrc/nmg-nairobinews/loader.js',
                'tb_loader_script');
        </script> -->
        <!-- TABOOLA START   -->
<script type="text/javascript">
  window._taboola = window._taboola || [];
  _taboola.push({article:'auto'});
  !function (e, f, u, i) {
    if (!document.getElementById(i)){
      e.async = 1;
      e.src = u;
      e.id = i;
      f.parentNode.insertBefore(e, f);
    }
  }(document.createElement('script'),
  document.getElementsByTagName('script')[0],
  '//cdn.taboola.com/libtrc/nmg-nairobinews/loader.js',
  'tb_loader_script');
  if(window.performance && typeof window.performance.mark == 'function')
    {window.performance.mark('tbl_ic');}
</script> 
<!-- TABOOLA END -->
    <?php } ?>


    <script type="text/javascript">
        var _sf_async_config = _sf_async_config || {};
        /** CONFIGURATION START **/
        _sf_async_config.uid = 63208; // ACCOUNT NUMBER
        _sf_async_config.domain = 'nairobinews.nation.co.ke'; // DOMAIN
        _sf_async_config.flickerControl = false;
        _sf_async_config.useCanonical = true;
        _sf_async_config.useCanonicalDomain = false;
        /** CONFIGURATION END **/
        var _sf_startpt = (new Date()).getTime();
    </script>
    <script async src="//static.chartbeat.com/js/chartbeat_mab.js"></script>
    <meta name="google-site-verification" content="Yo5tTKQh8_E8Z1u-si3gaQLwezTdZ4A_r-IKKuTQgqA" />
    
</head>

<body <?php if (is_single()) { echo 'class="inner-body"';} ?>>
<div id="content_overlay"></div>
<div id="mp-menu" class="mp-menu">
    <div class="mp-level">
        <div class="mp-level-scroll">
            <div class="search-form">
                <div class="form-container posRelative">
                    <!--<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">-->
                    <form action="<?php echo site_url(); ?>/results" method="get">
                        <input type="text" name="q" value="" class="input-text" placeholder="Type here to search..." />
                        <button type="submit" class="search-submit"></button>
                    </form>
                </div>
            </div>
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container' => 'ul',
                    //'items_wrap' => '<ul id="%1$s" class="unstyled">%3$s</ul>',
                    'menu_class' => 'unstyled',
                ) );
            ?>
            <div class="whats-appLink">
                <div class="title">Join our Telegram Channel</div>
                <a href="https://telegram.me/NairobiNews">
                    <i class="fa fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
            </div>
            <div class="meta-social clearfix">
                <div class="social-content">
                    <ul class="unstyled">
                        <span class="title">Connect with us</span>
                        <li class="facebook">
                            <a href="https://www.facebook.com/NairobiNewsKE/" target="_blank" title="Facebook">
                                <i class="fa fa-facebook"></i>
                                <span class="hide">Facebook</span>
                            </a>
                        </li>
                        <li class="twitter">
                            <a href="https://twitter.com/Nairobi_News" target="_blank" title="Twitter">
                                <i class="fa fa-twitter"></i>
                                <span class="hide">Twitter</span>
                            </a>
                        </li>

                        <li class="instagram">
                            <a href="http://instagram.com/Nairobi_News" target="_blank" title="Instagram">
                                <i class="fa fa-instagram"></i>
                                <span class="hide">Instagram</span>
                            </a>
                        </li>
                        <!-- <li id="alerts" class="alert close">
                            <a href="javascript:void(0);" title="Updates made in the last 5 minutes">
                                <span class="alert-num">
                                    <?php $the_alerts = new WP_Query( array('post_type' => 'post','date_query' => array(array('after'    => '5 minutes ago','inclusive' => true,),),));
                                    echo $count = $the_alerts->found_posts;
                                    ?>
                                </span>
                                <i class="fa fa-bell"></i>
                                <span class="hide">Alerts</span>
                            </a>
                        </li> -->
                    </ul>
                </div>
            </div>
          
          
        </div>
    </div>
</div>
<div id="top-section">
    <header id="main-header" class="clearfix">
        <div class="row">
            <div class="row">
                <div class="grid-2 cell">
                    <div class="site-branding">
                        <h1 style="font-size: 0px; margin: 0px;">Nairobi News</h1>
                        <div class="site-logo mobile-hidden">
                           <a href="<?php echo home_url(); ?>"><img src="<?php bloginfo('template_directory'); ?>/assets/images/logo.svg" alt="Nairobi News Logo" /></a>
                        </div>
                    </div>
                </div>
                <?php
                //if (is_front_page() || is_home() || is_category() ||  is_page()) {
                ?>
                    <div class="grid-10 cell">
                        <div class="ad-container nobg">
                            
                        <?php
							if ( is_front_page()) { ?>
							<?php dynamic_sidebar( 'home-top-banner' ); ?>
							<?php } else if (is_category() ||  is_page()) {?>
                            <?php dynamic_sidebar( 'section-top-banner' ); ?>
                            <?php } else { ?>
                        	<?php dynamic_sidebar( 'article-top-banner' ); ?>
                        <?php } ?>
                        </div>
                    </div>
               
			   
            </div>
        </div>
        <div id="mobile-menu" class="mobile-menu web-hidden">
            <div class="row">
                <div class="row">
                    <div class="grid-6 cell">
                        <div class="site-logo">
                            <a href="<?php echo site_url(); ?>">
                                <img src="<?php bloginfo('template_directory'); ?>/assets/images/logo-black.svg" alt="Nairobi News Logo" />
                            </a>
                        </div>
                    </div>
                    <div class="grid-6 cell">
                        <div id="js-mobile-menu" class="hamburger-menu menu-on mobile-menuclose">
                            <div class="line-menu"></div>
                            <div class="line-menu"></div>
                            <div class="line-menu"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
</div>

<main id="main-content" role="content">
