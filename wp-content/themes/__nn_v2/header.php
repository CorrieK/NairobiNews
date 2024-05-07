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
//$page_name = basename($url);
//$categories = get_the_category();
//$postType = get_post_type();
//error_reporting(0);
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PH7GQKX');
    </script>
    <!-- End Google Tag Manager -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-1030601-83"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-1030601-83');
    </script>
    <meta charset="<?php bloginfo('charset'); ?>">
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
    <link rel="manifest" href="<?php echo home_url(); ?>/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="canonical" href="<?php if (is_home()) {
                                    echo home_url();
                                } else {
                                    the_permalink();
                                } ?>" />
    <?php
    if (!is_front_page() && !is_category() &&  !is_page()) { ?>
        <?php if (get_post_type(get_the_ID()) == 'photos') { ?>
            <link rel="amphtml" href="https://nairobinews.nation.co.ke/amp/gallery/photos/<?php the_ID(); ?>">
        <?php } else { ?>
            <link rel="amphtml" href="<?php echo home_url(); ?>/amp/article?slug=<?php echo $post->post_name; ?>">
        <?php } ?>
    <?php } ?>
    <?php
    if (is_front_page() || is_home()) { ?>
        <meta name="author" content="NAIROBI NEWS - NATION MEDIA GROUP" />
        <meta content="NAIROBI NEWS::Nation Media Group" itemprop="sourceOrganization" name="source">
        <meta name="description" content="Nairobi News &#8211; Latest News, Gossip, Sports and Entertainment News from the heart of Nairobi.">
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
        <meta name="keywords" content="Nairobi News, Latest News, Gossip, Sports and Entertainment" />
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

    <link rel="apple-touch-icon-precomposed" sizes="57x57" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-57x57.png" />
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-114x114.png" />
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-72x72.png" />
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-144x144.png" />
    <link rel="apple-touch-icon-precomposed" sizes="60x60" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-60x60.png" />
    <link rel="apple-touch-icon-precomposed" sizes="120x120" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-120x120.png" />
    <link rel="apple-touch-icon-precomposed" sizes="76x76" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-76x76.png" />
    <link rel="apple-touch-icon-precomposed" sizes="152x152" href="https://nnmedia.nation.africa/assets/images/favicon/apple-touch-icon-152x152.png" />
    <link rel="icon" type="image/png" href="https://nnmedia.nation.africa/assets/images/favicon/favicon-196x196.png" sizes="196x196" />
    <link rel="icon" type="image/png" href="https://nnmedia.nation.africa/assets/images/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/png" href="https://nnmedia.nation.africa/assets/images/favicon/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="https://nnmedia.nation.africa/assets/images/favicon/favicon-16x16.png" sizes="16x16" />
    <link rel="icon" type="image/png" href="https://nnmedia.nation.africa/assets/images/favicon/favicon-128.png" sizes="128x128" />
    <meta name="application-name" content="&nbsp;" />
    <meta name="msapplication-TileColor" content="#FFFFFF" />
    <meta name="msapplication-TileImage" content="mstile-144x144.png" />
    <meta name="msapplication-square70x70logo" content="mstile-70x70.png" />
    <meta name="msapplication-square150x150logo" content="mstile-150x150.png" />
    <meta name="msapplication-wide310x150logo" content="mstile-310x150.png" />
    <meta name="msapplication-square310x310logo" content="mstile-310x310.png" />
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <style type="text/css">
        @media only screen and (max-width: 990px) {
            #main-header {
                background: #ec1846;
                padding: 7px 0;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 50px;
                z-index: 999999;
                -webkit-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
                -webkit-backface-visibility: hidden;
                backface-visibility: hidden;
            }

            #main-header .ad-container {
                display: none;
            }

            #main-header .grid-4 {
                width: 100%;
            }

            .site-branding {
                max-width: 50px;
            }

            .hamburger-menu {
                position: absolute;
                right: 0;
                top: 0;
                -webkit-box-sizing: initial;
                box-sizing: initial;
                width: 22px;
                height: 20px;
                padding: 10px 22px;
                text-align: right;
                cursor: pointer;
                -webkit-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
                border-radius: 0;
                background: transparent;
                border: none;
                -webkit-box-shadow: none;
                box-shadow: none;
            }

            .hamburger-menu .line-menu {
                display: inline-block;
                width: 22px;
                height: 2px;
                background: #fff;
                border-radius: 0;
                -webkit-transition: .2s;
                -o-transition: .2s;
                transition: .2s;
                display: block;
                position: relative;
                margin-right: auto;
                margin-top: 4px;
                -webkit-transition: all .4s;
                -o-transition: all .4s;
                transition: all .4s;
            }

            .hamburger-menu .line-menu:first-child {
                margin-top: 0;
            }

            .mobile-menu .site-logo {
                max-width: 50px;
            }
        }

        .main-nav {
            background: #ec1846;
            height: 50px;
            width: 100%;
        }

        .incontent-ad {
            float: left;
            width: 300px;
            padding: 0px;
            margin: 5px;
        }
    </style>

    <link rel="preload" href="https://nnmedia.nation.africa/assets/css/main_v0.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://nnmedia.nation.africa/assets/css/main_v0.css">
    </noscript>
    <?php wp_head(); ?>

    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js"></script>
    <?php
    if (is_front_page() || is_category() ||  is_page()) { ?>
        <!--// Default homepage-->
        <script>
            googletag.cmd.push(function() {
                window.bk_dfp_integration = window.bk_dfp_integration || {};
                window.bk_dfp_integration.functions = window.bk_dfp_integration.functions || {};
                if (typeof bk_dfp_integration.functions.sendDfp === "function") {
                    bk_dfp_integration.functions.sendDfp();
                }
                googletag.defineOutOfPageSlot('/1010816/NN-Out-of-Page', 'div-gpt-ad-1540468650627-0').addService(
                    googletag.pubads());
                //googletag.defineSlot('/1010816/NN-MOBILE-HOME1', [300, 250], 'div-gpt-ad-1567074516265-0').addService(googletag.pubads());
                googletag.enableServices();
            });
        </script>
    <?php } else { ?>
        <!--//everything else-->

        <!-- /1010816/NN-Profit-Button -->
        <script>
            window.googletag = window.googletag || {
                cmd: []
            };
            googletag.cmd.push(function() {
                googletag.defineOutOfPageSlot('/1010816/NN-Profit-Button', 'div-gpt-ad-1646634584003-0').addService(
                    googletag.pubads());
                googletag.pubads().enableSingleRequest();
                googletag.pubads().collapseEmptyDivs();
                googletag.enableServices();
            });
        </script>


    <?php } ?>

    <script>
        window.googletag = window.googletag || {
            cmd: []
        };
        googletag.cmd.push(function() {
            googletag.defineOutOfPageSlot('/1010816/NN-Out-of-Page', 'div-gpt-ad-1656397419267-0').addService(
                googletag.pubads());
            googletag.pubads().enableSingleRequest();
            googletag.pubads().collapseEmptyDivs();
            googletag.enableServices();
        });
    </script>

    <meta name="google-site-verification" content="Yo5tTKQh8_E8Z1u-si3gaQLwezTdZ4A_r-IKKuTQgqA" />

    <script>
        var pageConfig = {
            allowOverlayExpansion: true,
            allowPushExpansion: true,
            sandbox: true
        };
        googletag.pubads().setSafeFrameConfig(pageConfig);
    </script>

    <script>
        window.googletag = window.googletag || {
            cmd: []
        };
        googletag.cmd.push(function() {
            //googletag.defineSlot('/1010816/NN-1x1', [1, 1], 'div-gpt-ad-1634797332515-0').addService(googletag.pubads());
            //googletag.defineSlot('/1010816/NN-Arcticle-728x90', [[300, 250], [728, 90], [468, 60]], 'div-gpt-ad-1642148151895-0').addService(googletag.pubads());
            //googletag.defineSlot('/1010816/NN-Arcticle-728x90-2', [[728, 90], [300, 250], [468, 60]], 'div-gpt-ad-1642151579726-0').addService(googletag.pubads());
            googletag.pubads().enableSingleRequest();
            googletag.pubads().collapseEmptyDivs();
            googletag.enableServices();
        });
    </script>

    <!-- Chartbeat_mab.js library is responsible for Chartbeat's headline and image testing functionality -->

    <script async src="//static.chartbeat.com/js/chartbeat_mab.js"></script>

    <!-- TABOOLA START   -->
    <script type="text/javascript">
        window._taboola = window._taboola || [];
        _taboola.push({
            article: 'auto'
        });
        ! function(e, f, u, i) {
            if (!document.getElementById(i)) {
                e.async = 1;
                e.src = u;
                e.id = i;
                f.parentNode.insertBefore(e, f);
            }
        }(document.createElement('script'),
            document.getElementsByTagName('script')[0],
            '//cdn.taboola.com/libtrc/nmg-nairobinews/loader.js',
            'tb_loader_script');
        if (window.performance && typeof window.performance.mark == 'function') {
            window.performance.mark('tbl_ic');
        }
    </script>
    <!-- TABOOLA END -->

    <!-- Google Interstitial -->
    <!-- <script async src=https://securepubads.g.doubleclick.net/tag/js/gpt.js></script> -->
    <script type="text/javascript">
        window.googletag = window.googletag || {
            cmd: []
        };
        googletag.cmd.push(function() {
            var interstitialSlot = googletag.defineOutOfPageSlot('/1010816/web_interstatial', googletag.enums
                    .OutOfPageFormat.INTERSTITIAL)
                .addService(googletag.pubads());
            if (interstitialSlot) { // null if the page or device is ineligible for intestattial ads
                googletag.enableServices();
                googletag.display(interstitialSlot);
            }
        });
    </script>

    <!-- Google Interstitial -->


    <!-- AdBlocker Snippet -->
    

    <!-- AdBlocker Snippet -->



</head>

<body <?php if (is_single()) {
            echo 'class="inner-body"';
        } ?>>

    <div id="sk-wrap">
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PH7GQKX" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        <div id="content_overlay"></div>

        <div id="mp-menu" class="mp-menu">
            <div class="mp-level">
                <div class="mp-level-scroll">
                    <div class="search-form">
                        <div class="form-container posRelative">
                            <!--<form action="<?php echo esc_url(home_url('/')); ?>" method="get">-->
                            <form action="<?php echo home_url(); ?>/results" method="get">
                                <input type="text" name="q" value="" class="input-text" placeholder="Type here to search..." />
                                <button type="submit" class="search-submit" role="button"></button>
                            </form>
                        </div>
                    </div>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => 'ul',
                        //'items_wrap' => '<ul id="%1$s" class="unstyled">%3$s</ul>',
                        'menu_class' => 'unstyled',
                    ));
                    ?>
                    <div class="whats-appLink">
                        <div class="title">Join our Telegram Channel</div>
                        <a href="https://telegram.me/NairobiNews">
                            <i class="fa fa-telegram"></i>
                            <span>Telegram</span>
                        </a>
                    </div>
                    <div class="meta-social clearfix">
                        <div class="social-content">
                            <ul class="unstyled">
                                <span class="title">Connect with us</span>
                                <li class="facebook">
                                    <a href="https://www.facebook.com/NationNairobi" target="_blank" title="Facebook">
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
                                    <a href="https://www.instagram.com/nationnairobi/" target="_blank" title="Instagram">
                                        <i class="fa fa-instagram"></i>
                                        <span class="hide">Instagram</span>
                                    </a>
                                </li>

                                <li class="tiktok">
                                    <a href="https://www.tiktok.com/@nairobi.news" target="_blank" title="TikTok">
                                        <i class="fa fa-tiktok"> <img src="https://nnmedia.nation.africa/assets/images/tiktok.svg" width="15px" height="15px"></i>
                                        <span class="hide">TikTok</span>
                                    </a>
                                </li>
                                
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
                                    <a href="<?php echo home_url(); ?>"><img src="https://nnmedia.nation.africa/assets/images/logo.svg" alt="Nairobi News Logo" /></a>
                                </div>
                            </div>
                        </div>
                        <?php
                        //if (is_front_page() || is_home() || is_category() ||  is_page()) {
                        ?>
                        <div class="grid-10 cell">
                            <div class="ad-container nobg">

                                <?php
                                if (is_front_page()) { ?>
                                    <?php dynamic_sidebar('home-top-banner'); ?>
                                <?php } else if (is_category() ||  is_page()) { ?>
                                    <?php dynamic_sidebar('section-top-banner'); ?>
                                <?php } else { ?>
                                    <?php dynamic_sidebar('article-top-banner'); ?>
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
                                    <a href="<?php echo home_url(); ?>">
                                        <img src="https://nnmedia.nation.africa/assets/images/logo-black.svg" alt="Nairobi News Logo" />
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
            <nav id="main-navigation" class="main-nav clearfix" role="nav">
                <div class="content">
                    <div class="row">
                        <div class="nav-left">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'container' => 'ul',
                                //'items_wrap' => '<ul id="%1$s" class="unstyled">%3$s</ul>',
                                'menu_class' => 'unstyled',
                            ));
                            ?>
                        </div>
                        <div class="nav-right">

                            <div id="search-show" class="right-search">
                                <div class="right-search__icon search-close">
                                    <span class="fa fa-search"></span>
                                </div>
                                <div class="search-form">
                                    <div class="form-container">
                                        <form action="<?php echo home_url(); ?>/results" method="get">
                                            <input type="text" name="q" value="" class="input-text" placeholder="Type here to search..." />
                                            <button type="submit" class="search-submit"></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="meta-social clearfix">
                                <div class="social-content">
                                    <ul class="unstyled">
                                        <li class="facebook">
                                            <a href="https://www.facebook.com/NationNairobi" target="_blank" title="Facebook">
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
                                            <a href="https://www.instagram.com/nationnairobi/" target="_blank" title="Instagram">
                                                <i class="fa fa-instagram"></i>
                                                <span class="hide">Instagram</span>
                                            </a>
                                        </li>

                                        <li class="tiktok">
                                            <a href="https://www.tiktok.com/@nairobi.news" target="_blank" title="TikTok">
                                                <i class="fa fa-tiktok"> <img src="https://nnmedia.nation.africa/assets/images/tiktok.svg" width="15px" height="15px"></i>
                                                <span class="hide">TikTok</span>
                                            </a>
                                        </li>
                                        <li id="alerts" class="alert close">
                                            <a href="#" title="Updates made in the last 20 minutes">
                                                <span class="alert-num">
                                                    <?php 
                                                    $args = array(
                                                        'post_type' => 'post',
                                                        'date_query' => array(
                                                            array(
                                                                'after' => '20 minutes ago',
                                                                'inclusive' => true,
                                                            ),
                                                        ),
                                                        'no_found_rows' => false, /* This is important*/
                                                    );
                                                    $query = new WP_Query($args);
                                                    echo $count = $query->found_posts;
                                                    wp_reset_postdata();
                                                    ?>
                                                </span>
                                                <i class="fa fa-bell"></i>
                                                <span class="hide">Alerts.</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div id="dropdown-latest" class="dropdown-item">
                                <div class="dropdown-content">
                                    <!-- <div class="dropdown-title">
                                <h3>My alerts</h3>
                            </div> -->
                                    <?php
                                    $args = array('post_type' => 'post', 'posts_per_page' => 3, 'order' => 'DESC', 'ignore_sticky_posts' => true, 'date_query' => array(array('after'    => '20 minutes ago', 'inclusive' => true,),'no_found_rows' => false,),);
                                    ?>
                                    <?php
                                    $query = new WP_Query($args); //
                                    while ($query->have_posts()) : $query->the_post();
                                    ?>
                                        <div class="item-list">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            <span class="render-text">Updated <?php echo time_ago(); ?></span>
                                        </div>
                                    <?php endwhile; wp_reset_postdata();?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <main id="main-content" role="content">