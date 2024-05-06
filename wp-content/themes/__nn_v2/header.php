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
    <script>
        /*window.googletag = window.googletag || {cmd: []};
    googletag.cmd.push(function() {
        googletag.defineSlot('/1010816/NN-728x90-1', [[970, 90], [320, 100], [728, 90]], 'div-gpt-ad-1649680740962-0').addService(googletag.pubads());
        googletag.pubads().enableSingleRequest();
        googletag.pubads().collapseEmptyDivs();
        googletag.enableServices();
    });*/
    </script>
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
        (function() {
            function signalGooglefcPresent() {
                if (!window.frames['googlefcPresent']) {
                    if (document.body) {
                        const iframe = document.createElement('iframe');
                        iframe.style =
                            'width: 0; height: 0; border: none; z-index: -1000; left: -1000px; top: -1000px;';
                        iframe.style.display = 'none';
                        iframe.name = 'googlefcPresent';
                        document.body.appendChild(iframe);
                    } else {
                        setTimeout(signalGooglefcPresent, 0);
                    }
                }
            }
            signalGooglefcPresent();
        })();
    </script>

    <script>
        (function() {
            /*

            Copyright The Closure Library Authors.
            SPDX-License-Identifier: Apache-2.0
            */
            'use strict';
            var aa = function(a) {
                    var b = 0;
                    return function() {
                        return b < a.length ? {
                            done: !1,
                            value: a[b++]
                        } : {
                            done: !0
                        }
                    }
                },
                ba = "function" == typeof Object.create ? Object.create : function(a) {
                    var b = function() {};
                    b.prototype = a;
                    return new b
                },
                k;
            if ("function" == typeof Object.setPrototypeOf) k = Object.setPrototypeOf;
            else {
                var m;
                a: {
                    var ca = {
                            a: !0
                        },
                        n = {};
                    try {
                        n.__proto__ = ca;
                        m = n.a;
                        break a
                    } catch (a) {}
                    m = !1
                }
                k = m ? function(a, b) {
                    a.__proto__ = b;
                    if (a.__proto__ !== b) throw new TypeError(a + " is not extensible");
                    return a
                } : null
            }
            var p = k,
                q = function(a, b) {
                    a.prototype = ba(b.prototype);
                    a.prototype.constructor = a;
                    if (p) p(a, b);
                    else
                        for (var c in b)
                            if ("prototype" != c)
                                if (Object.defineProperties) {
                                    var d = Object.getOwnPropertyDescriptor(b, c);
                                    d && Object.defineProperty(a, c, d)
                                } else a[c] = b[c];
                    a.v = b.prototype
                },
                r = this || self,
                da = function() {},
                t = function(a) {
                    return a
                };
            var u;
            var w = function(a, b) {
                this.g = b === v ? a : ""
            };
            w.prototype.toString = function() {
                return this.g + ""
            };
            var v = {},
                x = function(a) {
                    if (void 0 === u) {
                        var b = null;
                        var c = r.trustedTypes;
                        if (c && c.createPolicy) {
                            try {
                                b = c.createPolicy("goog#html", {
                                    createHTML: t,
                                    createScript: t,
                                    createScriptURL: t
                                })
                            } catch (d) {
                                r.console && r.console.error(d.message)
                            }
                            u = b
                        } else u = b
                    }
                    a = (b = u) ? b.createScriptURL(a) : a;
                    return new w(a, v)
                };
            var A = function() {
                return Math.floor(2147483648 * Math.random()).toString(36) + Math.abs(Math.floor(2147483648 * Math
                    .random()) ^ Date.now()).toString(36)
            };
            var B = {},
                C = null;
            var D = "function" === typeof Uint8Array;

            function E(a, b, c) {
                return "object" === typeof a ? D && !Array.isArray(a) && a instanceof Uint8Array ? c(a) : F(a, b, c) :
                    b(a)
            }

            function F(a, b, c) {
                if (Array.isArray(a)) {
                    for (var d = Array(a.length), e = 0; e < a.length; e++) {
                        var f = a[e];
                        null != f && (d[e] = E(f, b, c))
                    }
                    Array.isArray(a) && a.s && G(d);
                    return d
                }
                d = {};
                for (e in a) Object.prototype.hasOwnProperty.call(a, e) && (f = a[e], null != f && (d[e] = E(f, b, c)));
                return d
            }

            function ea(a) {
                return F(a, function(b) {
                    return "number" === typeof b ? isFinite(b) ? b : String(b) : b
                }, function(b) {
                    var c;
                    void 0 === c && (c = 0);
                    if (!C) {
                        C = {};
                        for (var d = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789".split(""),
                                e = ["+/=", "+/", "-_=", "-_.", "-_"], f = 0; 5 > f; f++) {
                            var h = d.concat(e[f].split(""));
                            B[f] = h;
                            for (var g = 0; g < h.length; g++) {
                                var l = h[g];
                                void 0 === C[l] && (C[l] = g)
                            }
                        }
                    }
                    c = B[c];
                    d = Array(Math.floor(b.length / 3));
                    e = c[64] || "";
                    for (f = h = 0; h < b.length - 2; h += 3) {
                        var y = b[h],
                            z = b[h + 1];
                        l = b[h + 2];
                        g = c[y >> 2];
                        y = c[(y & 3) <<
                            4 | z >> 4];
                        z = c[(z & 15) << 2 | l >> 6];
                        l = c[l & 63];
                        d[f++] = "" + g + y + z + l
                    }
                    g = 0;
                    l = e;
                    switch (b.length - h) {
                        case 2:
                            g = b[h + 1], l = c[(g & 15) << 2] || e;
                        case 1:
                            b = b[h], d[f] = "" + c[b >> 2] + c[(b & 3) << 4 | g >> 4] + l + e
                    }
                    return d.join("")
                })
            }
            var fa = {
                    s: {
                        value: !0,
                        configurable: !0
                    }
                },
                G = function(a) {
                    Array.isArray(a) && !Object.isFrozen(a) && Object.defineProperties(a, fa);
                    return a
                };
            var H;
            var J = function(a, b, c) {
                    var d = H;
                    H = null;
                    a || (a = d);
                    d = this.constructor.u;
                    a || (a = d ? [d] : []);
                    this.j = d ? 0 : -1;
                    this.h = null;
                    this.g = a;
                    a: {
                        d = this.g.length;a = d - 1;
                        if (d && (d = this.g[a], !(null === d || "object" != typeof d || Array.isArray(d) || D &&
                                d instanceof Uint8Array))) {
                            this.l = a - this.j;
                            this.i = d;
                            break a
                        }
                        void 0 !== b && -1 < b ? (this.l = Math.max(b, a + 1 - this.j), this.i = null) : this.l =
                            Number.MAX_VALUE
                    }
                    if (c)
                        for (b = 0; b < c.length; b++) a = c[b], a < this.l ? (a += this.j, (d = this.g[a]) ? G(d) :
                            this.g[a] = I) : (d = this.l + this.j, this.g[d] || (this.i = this.g[d] = {}), (d = this
                                .i[a]) ?
                            G(d) : this.i[a] = I)
                },
                I = Object.freeze(G([])),
                K = function(a, b) {
                    if (-1 === b) return null;
                    if (b < a.l) {
                        b += a.j;
                        var c = a.g[b];
                        return c !== I ? c : a.g[b] = G([])
                    }
                    if (a.i) return c = a.i[b], c !== I ? c : a.i[b] = G([])
                },
                M = function(a, b) {
                    var c = L;
                    if (-1 === b) return null;
                    a.h || (a.h = {});
                    if (!a.h[b]) {
                        var d = K(a, b);
                        d && (a.h[b] = new c(d))
                    }
                    return a.h[b]
                };
            J.prototype.toJSON = function() {
                var a = N(this, !1);
                return ea(a)
            };
            var N = function(a, b) {
                    if (a.h)
                        for (var c in a.h)
                            if (Object.prototype.hasOwnProperty.call(a.h, c)) {
                                var d = a.h[c];
                                if (Array.isArray(d))
                                    for (var e = 0; e < d.length; e++) d[e] && N(d[e], b);
                                else d && N(d, b)
                            } return a.g
                },
                O = function(a, b) {
                    H = b = b ? JSON.parse(b) : null;
                    a = new a(b);
                    H = null;
                    return a
                };
            J.prototype.toString = function() {
                return N(this, !1).toString()
            };
            var P = function(a) {
                J.call(this, a)
            };
            q(P, J);

            function ha(a) {
                var b, c = (a.ownerDocument && a.ownerDocument.defaultView || window).document,
                    d = null === (b = c.querySelector) || void 0 === b ? void 0 : b.call(c, "script[nonce]");
                (b = d ? d.nonce || d.getAttribute("nonce") || "" : "") && a.setAttribute("nonce", b)
            };
            var Q = function(a, b) {
                    b = String(b);
                    "application/xhtml+xml" === a.contentType && (b = b.toLowerCase());
                    return a.createElement(b)
                },
                R = function(a) {
                    this.g = a || r.document || document
                };
            R.prototype.appendChild = function(a, b) {
                a.appendChild(b)
            };
            var S = function(a, b, c, d, e, f) {
                try {
                    var h = a.g,
                        g = Q(a.g, "SCRIPT");
                    g.async = !0;
                    g.src = b instanceof w && b.constructor === w ? b.g : "type_error:TrustedResourceUrl";
                    ha(g);
                    h.head.appendChild(g);
                    g.addEventListener("load", function() {
                        e();
                        d && h.head.removeChild(g)
                    });
                    g.addEventListener("error", function() {
                        0 < c ? S(a, b, c - 1, d, e, f) : (d && h.head.removeChild(g), f())
                    })
                } catch (l) {
                    f()
                }
            };
            var ia = r.atob(
                    "aHR0cHM6Ly93d3cuZ3N0YXRpYy5jb20vaW1hZ2VzL2ljb25zL21hdGVyaWFsL3N5c3RlbS8xeC93YXJuaW5nX2FtYmVyXzI0ZHAucG5n"
                ),
                ja = r.atob(
                    "WW91IGFyZSBzZWVpbmcgdGhpcyBtZXNzYWdlIGJlY2F1c2UgYWQgb3Igc2NyaXB0IGJsb2NraW5nIHNvZnR3YXJlIGlzIGludGVyZmVyaW5nIHdpdGggdGhpcyBwYWdlLg=="
                ),
                ka = r.atob("RGlzYWJsZSBhbnkgYWQgb3Igc2NyaXB0IGJsb2NraW5nIHNvZnR3YXJlLCB0aGVuIHJlbG9hZCB0aGlzIHBhZ2Uu"),
                la = function(a, b, c) {
                    this.h = a;
                    this.j = new R(this.h);
                    this.g = null;
                    this.i = [];
                    this.l = !1;
                    this.o = b;
                    this.m = c
                },
                V = function(a) {
                    if (a.h.body && !a.l) {
                        var b =
                            function() {
                                T(a);
                                r.setTimeout(function() {
                                    return U(a, 3)
                                }, 50)
                            };
                        S(a.j, a.o, 2, !0, function() {
                            r[a.m] || b()
                        }, b);
                        a.l = !0
                    }
                },
                T = function(a) {
                    for (var b = W(1, 5), c = 0; c < b; c++) {
                        var d = X(a);
                        a.h.body.appendChild(d);
                        a.i.push(d)
                    }
                    b = X(a);
                    b.style.bottom = "0";
                    b.style.left = "0";
                    b.style.position = "fixed";
                    b.style.width = W(100, 110).toString() + "%";
                    b.style.zIndex = W(2147483544, 2147483644).toString();
                    b.style["background-color"] = ma(249, 259, 242, 252, 219, 229);
                    b.style["box-shadow"] = "0 0 12px #888";
                    b.style.color = ma(0, 10, 0, 10, 0, 10);
                    b.style.display =
                        "flex";
                    b.style["justify-content"] = "center";
                    b.style["font-family"] = "Roboto, Arial";
                    c = X(a);
                    c.style.width = W(80, 85).toString() + "%";
                    c.style.maxWidth = W(750, 775).toString() + "px";
                    c.style.margin = "24px";
                    c.style.display = "flex";
                    c.style["align-items"] = "flex-start";
                    c.style["justify-content"] = "center";
                    d = Q(a.j.g, "IMG");
                    d.className = A();
                    d.src = ia;
                    d.style.height = "24px";
                    d.style.width = "24px";
                    d.style["padding-right"] = "16px";
                    var e = X(a),
                        f = X(a);
                    f.style["font-weight"] = "bold";
                    f.textContent = ja;
                    var h = X(a);
                    h.textContent = ka;
                    Y(a,
                        e, f);
                    Y(a, e, h);
                    Y(a, c, d);
                    Y(a, c, e);
                    Y(a, b, c);
                    a.g = b;
                    a.h.body.appendChild(a.g);
                    b = W(1, 5);
                    for (c = 0; c < b; c++) d = X(a), a.h.body.appendChild(d), a.i.push(d)
                },
                Y = function(a, b, c) {
                    for (var d = W(1, 5), e = 0; e < d; e++) {
                        var f = X(a);
                        b.appendChild(f)
                    }
                    b.appendChild(c);
                    c = W(1, 5);
                    for (d = 0; d < c; d++) e = X(a), b.appendChild(e)
                },
                W = function(a, b) {
                    return Math.floor(a + Math.random() * (b - a))
                },
                ma = function(a, b, c, d, e, f) {
                    return "rgb(" + W(Math.max(a, 0), Math.min(b, 255)).toString() + "," + W(Math.max(c, 0), Math.min(d,
                        255)).toString() + "," + W(Math.max(e, 0), Math.min(f,
                        255)).toString() + ")"
                },
                X = function(a) {
                    a = Q(a.j.g, "DIV");
                    a.className = A();
                    return a
                },
                U = function(a, b) {
                    0 >= b || null != a.g && 0 != a.g.offsetHeight && 0 != a.g.offsetWidth || (na(a), T(a), r
                        .setTimeout(function() {
                            return U(a, b - 1)
                        }, 50))
                },
                na = function(a) {
                    var b = a.i;
                    var c = "undefined" != typeof Symbol && Symbol.iterator && b[Symbol.iterator];
                    b = c ? c.call(b) : {
                        next: aa(b)
                    };
                    for (c = b.next(); !c.done; c = b.next())(c = c.value) && c.parentNode && c.parentNode.removeChild(
                        c);
                    a.i = [];
                    (b = a.g) && b.parentNode && b.parentNode.removeChild(b);
                    a.g = null
                };
            var pa = function(a, b, c, d, e) {
                    var f = oa(c),
                        h = function(l) {
                            l.appendChild(f);
                            r.setTimeout(function() {
                                f ? (0 !== f.offsetHeight && 0 !== f.offsetWidth ? b() : a(), f.parentNode && f
                                    .parentNode.removeChild(f)) : a()
                            }, d)
                        },
                        g = function(l) {
                            document.body ? h(document.body) : 0 < l ? r.setTimeout(function() {
                                g(l - 1)
                            }, e) : b()
                        };
                    g(3)
                },
                oa = function(a) {
                    var b = document.createElement("div");
                    b.className = a;
                    b.style.width = "1px";
                    b.style.height = "1px";
                    b.style.position = "absolute";
                    b.style.left = "-10000px";
                    b.style.top = "-10000px";
                    b.style.zIndex = "-10000";
                    return b
                };
            var L = function(a) {
                J.call(this, a)
            };
            q(L, J);
            var qa = function(a) {
                J.call(this, a)
            };
            q(qa, J);
            var ra = function(a, b) {
                this.l = a;
                this.m = new R(a.document);
                this.g = b;
                this.i = K(this.g, 1);
                b = M(this.g, 2);
                this.o = x(K(b, 4) || "");
                this.h = !1;
                b = M(this.g, 13);
                b = x(K(b, 4) || "");
                this.j = new la(a.document, b, K(this.g, 12))
            };
            ra.prototype.start = function() {
                sa(this)
            };
            var sa = function(a) {
                    ta(a);
                    S(a.m, a.o, 3, !1, function() {
                        a: {
                            var b = a.i;
                            var c = r.btoa(b);
                            if (c = r[c]) {
                                try {
                                    var d = O(P, r.atob(c))
                                } catch (e) {
                                    b = !1;
                                    break a
                                }
                                b = b === K(d, 1)
                            } else b = !1
                        }
                        b ? Z(a, K(a.g, 14)) : (Z(a, K(a.g, 8)), V(a.j))
                    }, function() {
                        pa(function() {
                            Z(a, K(a.g, 7));
                            V(a.j)
                        }, function() {
                            return Z(a, K(a.g, 6))
                        }, K(a.g, 9), K(a.g, 10), K(a.g, 11))
                    })
                },
                Z = function(a, b) {
                    a.h || (a.h = !0, a = new a.l.XMLHttpRequest, a.open("GET", b, !0), a.send())
                },
                ta = function(a) {
                    var b = r.btoa(a.i);
                    a.l[b] && Z(a, K(a.g, 5))
                };
            (function(a, b) {
                r[a] = function(c) {
                    for (var d = [], e = 0; e < arguments.length; ++e) d[e - 0] = arguments[e];
                    r[a] = da;
                    b.apply(null, d)
                }
            })("__h82AlnkH6D91__", function(a) {
                "function" === typeof window.atob && (new ra(window, O(qa, window.atob(a)))).start()
            });
        }).call(this);

        window.__h82AlnkH6D91__(
            "WyJwdWItMDg0NjE0MjY5MTI0ODc4NCIsW251bGwsbnVsbCxudWxsLCJodHRwczovL2Z1bmRpbmdjaG9pY2VzbWVzc2FnZXMuZ29vZ2xlLmNvbS9iL3B1Yi0wODQ2MTQyNjkxMjQ4Nzg0Il0sbnVsbCxudWxsLCJodHRwczovL2Z1bmRpbmdjaG9pY2VzbWVzc2FnZXMuZ29vZ2xlLmNvbS9lbC9BR1NLV3hVZjR3V0lWVWtYdmVubnNOOHhhTm9GSGg4NFQxTkxXakRxT1JyT1lsVG1KalBmc3dwZEJoSk5zY2xZRFF2TFc4UXc3UWJWRVRDUzJINGNXbGRoQmtpU0xBXHUwMDNkXHUwMDNkP3RlXHUwMDNkVE9LRU5fRVhQT1NFRCIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFhGbThnNlVhV05PajllZ2lRTkJCNzE5YUxzUmE3aHF2WDJ4UTdSWmFDMlk3c1dkU1pISTJTR0NHQVduWTg5YmZHbGtkVEsxZ1VTSWpTbEFlVWtCQzh0Q1FcdTAwM2RcdTAwM2Q/YWJcdTAwM2QxXHUwMDI2c2JmXHUwMDNkMSIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFhyQmd2V3lkNjY0R3YzazhhV3ZQbURJMklYMDFlaTNiU2V4aXlDQnVmT0lVbXI4YVNGOFp0ZHZDOTBURTFzOEhmWVpkMG5jbHN0RTNYRDQ0amxSYThXa3dcdTAwM2RcdTAwM2Q/YWJcdTAwM2QyXHUwMDI2c2JmXHUwMDNkMSIsImh0dHBzOi8vZnVuZGluZ2Nob2ljZXNtZXNzYWdlcy5nb29nbGUuY29tL2VsL0FHU0tXeFVadElZaUNyQkFDX3pJZjNhUC1XWW9HbVVCQ194bkFMTzlIcW12QkRpZlR4bGhmZnVCZ2g1Y1VGdEhSOEFZVUpETFUtWUZfdnkwUHQxamlGZEFkdHdjOEFcdTAwM2RcdTAwM2Q/c2JmXHUwMDNkMiIsImRpdi1ncHQtYWQiLDIwLDEwMCwiY0hWaUxUQTRORFl4TkRJMk9URXlORGczT0RRXHUwMDNkIixbbnVsbCxudWxsLG51bGwsImh0dHBzOi8vd3d3LmdzdGF0aWMuY29tLzBlbW4vZi9wL3B1Yi0wODQ2MTQyNjkxMjQ4Nzg0LmpzP3VzcXBcdTAwM2RDQVUiXSwiaHR0cHM6Ly9mdW5kaW5nY2hvaWNlc21lc3NhZ2VzLmdvb2dsZS5jb20vZWwvQUdTS1d4VkR0cWhjXzB3QlpVQjY0dmV0dU5vSDk5b2hpc0tpdEVQYzV5NFhHSEdXR0FvRmsyd2lWZFdmSmRvaE9yLUVFOFJwdXQ0S2RWRjB5dVF3a1RBNW9OeFlIQVx1MDAzZFx1MDAzZCJd"
        );
    </script>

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
                                <!-- <li id="alerts" class="alert close">
                            <a href="javascript:void(0);" title="Updates made in the last 5 minutes">
                                <span class="alert-num">
                                    <?php $the_alerts = new WP_Query(array('post_type' => 'post', 'date_query' => array(array('after'    => '5 minutes ago', 'inclusive' => true,),),));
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
                                                    <?php $the_alerts = new WP_Query(array('post_type' => 'post', 'date_query' => array(array('after'    => '20 minutes ago', 'inclusive' => true,),),));
                                                    echo $count = $the_alerts->found_posts;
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
                                    $args = array('post_type' => 'post', 'posts_per_page' => 3, 'order' => 'DESC', 'ignore_sticky_posts' => true, 'date_query' => array(array('after'    => '20 minutes ago', 'inclusive' => true,),),);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while ($custom_query->have_posts()) : $custom_query->the_post();
                                    ?>
                                        <div class="item-list">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            <span class="render-text">Updated <?php echo time_ago(); ?></span>
                                        </div>
                                    <?php endwhile; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <main id="main-content" role="content">