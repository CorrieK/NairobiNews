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
    <script async src="https://fundingchoicesmessages.google.com/i/pub-0846142691248784?ers=1" nonce="0yMQkrPmZpH0qvZizTOJxQ"></script>
    <script nonce="0yMQkrPmZpH0qvZizTOJxQ">
        !function e(){if(!window.frames.googlefcPresent)if(document.body){const e=document.createElement("iframe");e.style="width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;",e.style.display="none",e.name="googlefcPresent",document.body.appendChild(e)}else setTimeout(e,0)}();
    </script>

    <script>
        (function(){"use strict";var t,n=function(t){var n=0;return function(){return n<t.length?{done:!1,value:t[n++]}:{done:!0}}},e="function"==typeof Object.create?Object.create:function(t){var n=function(){};return n.prototype=t,new n};if("function"==typeof Object.setPrototypeOf)t=Object.setPrototypeOf;else{var o;t:{var r={};try{r.__proto__={a:!0},o=r.a;break t}catch(P){}o=!1}t=o?function(t,n){if(t.__proto__=n,t.__proto__!==n)throw new TypeError(t+" is not extensible");return t}:null}var i,l=t,a=function(t,n){if(t.prototype=e(n.prototype),t.prototype.constructor=t,l)l(t,n);else for(var o in n)if("prototype"!=o)if(Object.defineProperties){var r=Object.getOwnPropertyDescriptor(n,o);r&&Object.defineProperty(t,o,r)}else t[o]=n[o];t.v=n.prototype},c=this||self,s=function(){},u=function(t){return t},h=function(t,n){this.g=n===d?t:""};h.prototype.toString=function(){return this.g+""};var d={},f=function(t){if(void 0===i){var n=null,e=c.trustedTypes;if(e&&e.createPolicy){try{n=e.createPolicy("goog#html",{createHTML:u,createScript:u,createScriptURL:u})}catch(t){c.console&&c.console.error(t.message)}i=n}else i=n}return t=(n=i)?n.createScriptURL(t):t,new h(t,d)},p=function(){return Math.floor(2147483648*Math.random()).toString(36)+Math.abs(Math.floor(2147483648*Math.random())^Date.now()).toString(36)},y={},b=null,g="function"==typeof Uint8Array;function m(t,n,e){return"object"==typeof t?g&&!Array.isArray(t)&&t instanceof Uint8Array?e(t):v(t,n,e):n(t)}function v(t,n,e){if(Array.isArray(t)){for(var o=Array(t.length),r=0;r<t.length;r++){var i=t[r];null!=i&&(o[r]=m(i,n,e))}return Array.isArray(t)&&t.s&&V(o),o}for(r in o={},t)Object.prototype.hasOwnProperty.call(t,r)&&(null!=(i=t[r])&&(o[r]=m(i,n,e)));return o}var w,N={s:{value:!0,configurable:!0}},V=function(t){return Array.isArray(t)&&!Object.isFrozen(t)&&Object.defineProperties(t,N),t},M=function(t,n,e){var o=w;if(w=null,t||(t=o),o=this.constructor.u,t||(t=o?[o]:[]),this.j=o?0:-1,this.h=null,this.g=t,t=(o=this.g.length)-1,!o||(null===(o=this.g[t])||"object"!=typeof o||Array.isArray(o)||g&&o instanceof Uint8Array)?void 0!==n&&-1<n?(this.l=Math.max(n,t+1-this.j),this.i=null):this.l=Number.MAX_VALUE:(this.l=t-this.j,this.i=o),e)for(n=0;n<e.length;n++)(t=e[n])<this.l?(t+=this.j,(o=this.g[t])?V(o):this.g[t]=Z):(o=this.l+this.j,this.g[o]||(this.i=this.g[o]={}),(o=this.i[t])?V(o):this.i[t]=Z)},Z=Object.freeze(V([])),R=function(t,n){if(-1===n)return null;if(n<t.l){n+=t.j;var e=t.g[n];return e!==Z?e:t.g[n]=V([])}return t.i?(e=t.i[n])!==Z?e:t.i[n]=V([]):void 0},W=function(t,n){var e=E;if(-1===n)return null;if(t.h||(t.h={}),!t.h[n]){var o=R(t,n);o&&(t.h[n]=new e(o))}return t.h[n]};M.prototype.toJSON=function(){return function(t){return v(t,(function(t){return"number"==typeof t?isFinite(t)?t:String(t):t}),(function(t){var n;if(void 0===n&&(n=0),!b){b={};for(var e="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789".split(""),o=["+/=","+/","-_=","-_.","-_"],r=0;5>r;r++){var i=e.concat(o[r].split(""));y[r]=i;for(var l=0;l<i.length;l++){var a=i[l];void 0===b[a]&&(b[a]=l)}}}for(n=y[n],e=Array(Math.floor(t.length/3)),o=n[64]||"",r=i=0;i<t.length-2;i+=3){var c=t[i],s=t[i+1];a=t[i+2],l=n[c>>2],c=n[(3&c)<<4|s>>4],s=n[(15&s)<<2|a>>6],a=n[63&a],e[r++]=""+l+c+s+a}switch(l=0,a=o,t.length-i){case 2:a=n[(15&(l=t[i+1]))<<2]||o;case 1:t=t[i],e[r]=""+n[t>>2]+n[(3&t)<<4|l>>4]+a+o}return e.join("")}))}(x(this,!1))};var x=function(t,n){if(t.h)for(var e in t.h)if(Object.prototype.hasOwnProperty.call(t.h,e)){var o=t.h[e];if(Array.isArray(o))for(var r=0;r<o.length;r++)o[r]&&x(o[r],n);else o&&x(o,n)}return t.g},j=function(t,n){return w=n=n?JSON.parse(n):null,t=new t(n),w=null,t};M.prototype.toString=function(){return x(this,!1).toString()};var T=function(t){M.call(this,t)};a(T,M);var U=function(t,n){return n=String(n),"application/xhtml+xml"===t.contentType&&(n=n.toLowerCase()),t.createElement(n)},z=function(t){this.g=t||c.document||document};z.prototype.appendChild=function(t,n){t.appendChild(n)};var H=function(t,n,e,o,r,i){try{var l=t.g,a=U(t.g,"SCRIPT");a.async=!0,a.src=n instanceof h&&n.constructor===h?n.g:"type_error:TrustedResourceUrl",function(t){var n,e=(t.ownerDocument&&t.ownerDocument.defaultView||window).document,o=null===(n=e.querySelector)||void 0===n?void 0:n.call(e,"script[nonce]");(n=o&&(o.nonce||o.getAttribute("nonce"))||"")&&t.setAttribute("nonce",n)}(a),l.head.appendChild(a),a.addEventListener("load",(function(){r(),o&&l.head.removeChild(a)})),a.addEventListener("error",(function(){0<e?H(t,n,e-1,o,r,i):(o&&l.head.removeChild(a),i())}))}catch(t){i()}},S=c.atob("aHR0cHM6Ly93d3cuZ3N0YXRpYy5jb20vaW1hZ2VzL2ljb25zL21hdGVyaWFsL3N5c3RlbS8xeC93YXJuaW5nX2FtYmVyXzI0ZHAucG5n"),X=c.atob("WW91IGFyZSBzZWVpbmcgdGhpcyBtZXNzYWdlIGJlY2F1c2UgYWQgb3Igc2NyaXB0IGJsb2NraW5nIHNvZnR3YXJlIGlzIGludGVyZmVyaW5nIHdpdGggdGhpcyBwYWdlLg=="),G=c.atob("RGlzYWJsZSBhbnkgYWQgb3Igc2NyaXB0IGJsb2NraW5nIHNvZnR3YXJlLCB0aGVuIHJlbG9hZCB0aGlzIHBhZ2Uu"),F=function(t,n,e){this.h=t,this.j=new z(this.h),this.g=null,this.i=[],this.l=!1,this.o=n,this.m=e},Y=function(t){if(t.h.body&&!t.l){var n=function(){I(t),c.setTimeout((function(){return A(t,3)}),50)};H(t.j,t.o,2,!0,(function(){c[t.m]||n()}),n),t.l=!0}},I=function(t){for(var n=C(1,5),e=0;e<n;e++){var o=Q(t);t.h.body.appendChild(o),t.i.push(o)}(n=Q(t)).style.bottom="0",n.style.left="0",n.style.position="fixed",n.style.width=C(100,110).toString()+"%",n.style.zIndex=C(2147483544,2147483644).toString(),n.style["background-color"]=O(249,259,242,252,219,229),n.style["box-shadow"]="0 0 12px #888",n.style.color=O(0,10,0,10,0,10),n.style.display="flex",n.style["justify-content"]="center",n.style["font-family"]="Roboto, Arial",(e=Q(t)).style.width=C(80,85).toString()+"%",e.style.maxWidth=C(750,775).toString()+"px",e.style.margin="24px",e.style.display="flex",e.style["align-items"]="flex-start",e.style["justify-content"]="center",(o=U(t.j.g,"IMG")).className=p(),o.src=S,o.style.height="24px",o.style.width="24px",o.style["padding-right"]="16px";var r=Q(t),i=Q(t);i.style["font-weight"]="bold",i.textContent=X;var l=Q(t);for(l.textContent=G,L(t,r,i),L(t,r,l),L(t,e,o),L(t,e,r),L(t,n,e),t.g=n,t.h.body.appendChild(t.g),n=C(1,5),e=0;e<n;e++)o=Q(t),t.h.body.appendChild(o),t.i.push(o)},L=function(t,n,e){for(var o=C(1,5),r=0;r<o;r++){var i=Q(t);n.appendChild(i)}for(n.appendChild(e),e=C(1,5),o=0;o<e;o++)r=Q(t),n.appendChild(r)},C=function(t,n){return Math.floor(t+Math.random()*(n-t))},O=function(t,n,e,o,r,i){return"rgb("+C(Math.max(t,0),Math.min(n,255)).toString()+","+C(Math.max(e,0),Math.min(o,255)).toString()+","+C(Math.max(r,0),Math.min(i,255)).toString()+")"},Q=function(t){return(t=U(t.j.g,"DIV")).className=p(),t},A=function(t,n){0>=n||null!=t.g&&0!=t.g.offsetHeight&&0!=t.g.offsetWidth||(k(t),I(t),c.setTimeout((function(){return A(t,n-1)}),50))},k=function(t){var e=t.i,o="undefined"!=typeof Symbol&&Symbol.iterator&&e[Symbol.iterator];for(e=o?o.call(e):{next:n(e)},o=e.next();!o.done;o=e.next())(o=o.value)&&o.parentNode&&o.parentNode.removeChild(o);t.i=[],(e=t.g)&&e.parentNode&&e.parentNode.removeChild(e),t.g=null},D=function(t,n,e,o,r){var i=J(e),l=function(e){document.body?function(e){e.appendChild(i),c.setTimeout((function(){i?(0!==i.offsetHeight&&0!==i.offsetWidth?n():t(),i.parentNode&&i.parentNode.removeChild(i)):t()}),o)}(document.body):0<e?c.setTimeout((function(){l(e-1)}),r):n()};l(3)},J=function(t){var n=document.createElement("div");return n.className=t,n.style.width="1px",n.style.height="1px",n.style.position="absolute",n.style.left="-10000px",n.style.top="-10000px",n.style.zIndex="-10000",n},E=function(t){M.call(this,t)};a(E,M);var B=function(t){M.call(this,t)};a(B,M);var _=function(t,n){this.l=t,this.m=new z(t.document),this.g=n,this.i=R(this.g,1),n=W(this.g,2),this.o=f(R(n,4)||""),this.h=!1,n=W(this.g,13),n=f(R(n,4)||""),this.j=new F(t.document,n,R(this.g,12))};_.prototype.start=function(){K(this)};var P,q,K=function(t){tt(t),H(t.m,t.o,3,!1,(function(){t:{var n=t.i,e=c.btoa(n);if(e=c[e]){try{var o=j(T,c.atob(e))}catch(t){n=!1;break t}n=n===R(o,1)}else n=!1}n?$(t,R(t.g,14)):($(t,R(t.g,8)),Y(t.j))}),(function(){D((function(){$(t,R(t.g,7)),Y(t.j)}),(function(){return $(t,R(t.g,6))}),R(t.g,9),R(t.g,10),R(t.g,11))}))},$=function(t,n){t.h||(t.h=!0,(t=new t.l.XMLHttpRequest).open("GET",n,!0),t.send())},tt=function(t){var n=c.btoa(t.i);t.l[n]&&$(t,R(t.g,5))};q=function(t){"function"==typeof window.atob&&new _(window,j(B,window.atob(t))).start()},c[P="__h82AlnkH6D91__"]=function(t){for(var n=[],e=0;e<arguments.length;++e)n[e-0]=arguments[e];c[P]=s,q.apply(null,n)}}).call(this),window.__h82AlnkH6D91__("WyJwdWItMDg0NjE0MjY5MTI0ODc4NCIsW251bGwsbnVsbCxudWxsLCJodHRwczovL2Z1bmRpbmdjaG9pY2VzbWVzc2FnZXMuZ29vZ2xlLmNvbS9iL3B1Yi0wODQ2MTQyNjkxMjQ4Nzg0Il0sbnVsbCxudWxsLCJodHRwczovL2Z1bmRpbmdjaG9pY2VzbWVzc2FnZXMuZ29vZ2xlLmNvbS9lbC9BR1NLV3hVZjR3V0lWVWtYdmVubnNOOHhhTm9GSGg4NFQxTkxXakRxT1JyT1lsVG1KalBmc3dwZEJoSk5zY2xZRFF2TFc4UXc3UWJWRVRDUzJINGNXbGRoQmtpU0xBXHUwMDNkXHUwMDNkP3RlXHUwMDNkVE9LRU5fRVhQT1NFRCIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFhGbThnNlVhV05PajllZ2lRTkJCNzE5YUxzUmE3aHF2WDJ4UTdSWmFDMlk3c1dkU1pISTJTR0NHQVduWTg5YmZHbGtkVEsxZ1VTSWpTbEFlVWtCQzh0Q1FcdTAwM2RcdTAwM2Q/YWJcdTAwM2QxXHUwMDI2c2JmXHUwMDNkMSIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFhyQmd2V3lkNjY0R3YzazhhV3ZQbURJMklYMDFlaTNiU2V4aXlDQnVmT0lVbXI4YVNGOFp0ZHZDOTBURTFzOEhmWVpkMG5jbHN0RTNYRDQ0amxSYThXa3dcdTAwM2RcdTAwM2Q/YWJcdTAwM2QyXHUwMDI2c2JmXHUwMDNkMSIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFVadElZaUNyQkFDX3pJZjNhUC1XWW9HbVVCQ194bkFMTzlIcW12QkRpZlR4bGhmZnVCZ2g1Y1VGdEhSOEFZVUpETFUtWUZfdnkwUHQxamlGZEFkdHdjOEFcdTAwM2RcdTAwM2Q/c2JmXHUwMDNkMiIsImRpdi1ncHQtYWQiLDIwLDEwMCwiY0hWaUxUQTRORFl4TkRJMk9URXlORGczT0RRXHUwMDNkIixbbnVsbCxudWxsLG51bGwsImh0dHBzOi8vd3d3LmdzdGF0aWMuY29tLzBlbW4vZi9wL3B1Yi0wODQ2MTQyNjkxMjQ4Nzg0LmpzP3VzcXBcdTAwM2RDQVUiXSwiaHR0cHM6Ly9mdW5kaW5nY2hvaWNlc21lc3NhZ2VzLmdvb2dsZS5jb20vZWwvQUdTS1d4VkR0cWhjXzB3QlpVQjY0dmV0dU5vSDk5b2hpc0tpdEVQYzV5NFhHSEdXR0FvRmsyd2lWZFdmSmRvaE9yLUVFOFJwdXQ0S2RWRjB5dVF3a1RBNW9OeFlIQVx1MDAzZFx1MDAzZCJd");
    </script>
    <!-- AdBlocker Snippet -->



</head>

<body 
<?php if (is_single()) {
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