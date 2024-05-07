<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nairobi_News_Re
 */

?>


<footer id="main-footer" class="mt-40" role="section">
    <div class="top-footer padt40 padb40 clearfix">
        <div class="content">
            <div class="row">
                <div class="row">
                    <div class="grid-4 cell">
                        <div class="top-footer__about">
                            <div class="about-logo__img">
                                <img src="https://nnmedia.nation.africa/assets/images/logo-footer.png" alt="Nairobi News Logo" />
                            </div>
                            <?php dynamic_sidebar( 'footer-intro' ); ?>
                            
                            <?php //if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
								<?php
                                if ( is_front_page() || is_category() ||  is_page()) { ?> 
                                      <!-- /1010816/NN-Profit-Button body-->
                                    <div id='div-gpt-ad-1646634584003-0'>
                                            <script>googletag.cmd.push(function() { googletag.display('div-gpt-ad-1646634584003-0'); });</script>
                                        </div>                          
                                <?php } else { ?>
                                    <!-- /1010816/NN-Profit-Button body-->
                                       <div id='div-gpt-ad-1646634584003-0'>
                                            <script>googletag.cmd.push(function() { googletag.display('div-gpt-ad-1646634584003-0'); });</script>
                                        </div>
                                    
                                <?php } ?>
                            
                            <?php //} ?>
                            <!-- /1010816/NN-Home-300x250-1 -->
                           
                        </div>
                    </div>
                    <div class="grid-4 cell">
                        <div class="pane-grid pane-container clearfix">
                            <div class="pane-title posRelative mb-20">
                                <div class="pane-title__content">
                                    <div class="pane-title__heading">
                                        <h2>
                                           Most Popular
                                        </h2>
                                    </div>
                                </div>
                            </div>
                          
                            <?php
                            $args = array(
                                'post_type' => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => 3,
                                'fields' => 'ids', // Get only post IDs to save memory
                                'date_query' => array(
                                    array(
                                        'after' => date('Y-m-d', strtotime('-7 days')),
                                        'inclusive' => true,
                                    )
                                ),
                                'no_found_rows' => false,
                                'orderby' => 'meta_value_num',
                                'meta_key' => 'wpb_get_post_views',
                                'order' => 'DESC',
                                'ignore_sticky_posts'=>true,
                                'update_post_meta_cache'   => false, // Update post meta cache to false
                                'update_post_term_cache'   => false  // Update post term cache to false
                            );

                            $popularPosts = new WP_Query($args);
                            while($popularPosts->have_posts()) : 
                                $popularPosts->the_post();
                                $post = get_post(); // Do this to get the full post data for each post

                                ?>

                                <div class="pane-box">
                                    <div class="pane-box__img">
                                        <a href="<?php echo get_permalink($post); ?>"><?php echo get_the_post_thumbnail( $post, 'footer-thumb' ); ?></a>
                                    </div>
                                    <div class="pane-box__content">
                                        <div class="content-title">
                                            <h3><a href="<?php echo get_permalink($post); ?>"><?php echo get_the_title($post); ?></a></h3>
                                        </div>
                                        <div class="content-meta">
                                            <span class="render-text"><?php echo date('F jS, Y', strtotime($post->post_date)) ?></span>
                                        </div>
                                    </div>
                                
                                </div>

                            <?php endwhile; wp_reset_postdata(); // Resetting postdata after custom loop ?>

                        </div>
                    </div>
                    <div class="grid-4 cell">
                        <div class="pane-grid pane-container clearfix">
                            <div class="pane-title posRelative mb-20">
                                <div class="pane-title__content">
                                    <div class="pane-title__heading">
                                        <h2>
                                           Don't Miss
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <?php 
                            $args = array(
                                'post_type' => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => 3,
                                'no_found_rows' => false,
                                'ignore_sticky_posts'=>true,
                                'update_post_meta_cache'   => false, // Update post meta cache to false
                                'update_post_term_cache'   => false  // Update post term cache to false
                            );

                            $popularPosts = new WP_Query($args);
                            while($popularPosts->have_posts()) : 
                                $popularPosts->the_post();
                                $post = get_post(); // Do this to get the full post data for each post

                                ?>

                                <div class="pane-box">
                                    <div class="pane-box__img">
                                        <a href="<?php echo get_permalink($post); ?>"><?php echo get_the_post_thumbnail( $post, 'footer-thumb' ); ?></a>
                                    </div>
                                    <div class="pane-box__content">
                                        <div class="content-title">
                                            <h3><a href="<?php echo get_permalink($post); ?>"><?php echo get_the_title($post); ?></a></h3>
                                        </div>
                                        <div class="content-meta">
                                            <span class="render-text"><?php echo date('F jS, Y', strtotime($post->post_date)) ?></span>
                                        </div>
                                    </div>
                                
                                </div>

                            <?php endwhile; wp_reset_postdata(); // Resetting postdata after custom loop ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-footer text-center padt20 padb20">
            <span class="render-text">
                Copyright &copy; <?php echo date("Y"); ?> Nation Media Group. All rights reserved.
            </span>
    </div>

</footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://nnmedia.nation.africa/assets/js/plugins.js"></script>
<script src="https://nnmedia.nation.africa/assets/js/app.js"></script>
<script>
    window.lazyLoadOptions = {	
        elements_selector: ".wp-post-image"
    };
</script>
<script async src="https://cdn.jsdelivr.net/npm/vanilla-lazyload@11.0.6/dist/lazyload.min.js"></script>	
<?php if ( is_front_page() || is_home() ){ ?>
    <script async type='text/javascript' src='//www.youtube.com/iframe_api'></script>
    <script type='text/javascript'>
        _sf_async_config.path = 'https://nairobinews.nation.africa';
        _sf_async_config.sections = 'home';
        _sf_async_config.autoDetect=false;
        /** CONFIGURATION END **/
        (function(){
            function loadChartbeat() {
                var e = document.createElement('script');
                var n = document.getElementsByTagName('script')[0];
                e.type = 'text/javascript';
                e.async = true;
                e.src = '//static.chartbeat.com/js/chartbeat_video.js';
                n.parentNode.insertBefore(e, n);
            }
            var _cbv = window._cbv || (window._cbv = []);_cbv.push(['autoDetectYouTubeIframes']);
            loadChartbeat();
        })();
    </script>
<?php } else { ?>
    <script type="text/javascript" async>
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
    </script>
<script type="text/javascript" async>
    window._taboola = window._taboola || [];
    _taboola.push({flush: true});
</script>
<?php } ?>
<script type="text/javascript" async>
    function updateURL(id) {
      if (history.pushState) {
          var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + '#!'+id;
          window.history.pushState({path:newurl},'',newurl);
		  //alert(id);
      }
    }
</script>
<?php if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
<style type="text/css">
.adFooterDFPMobile,.adHeaderDFPMobile{width:[%Width%]px;height:[%Height%]px;z-index:999999;position:fixed;bottom:0;left:50%;margin-left:-160px}
</style>
<script type="text/javascript">
function hideAd(){document.getElementById("hideme").style.display="none"}!function(t){var e={footerClass:"adFooterDFPMobile"};function n(t,e){for(var n in e)t.style[n]=e[n]}function o(t,e){return new RegExp("\\b"+e+"\\b").test(t.className)}function a(t){var a={position:"fixed"};o(t,e.headerClass)?a.top="0":o(t,e.footerClass)&&(a.bottom="0"),n(t,a)}function i(){n(document.body,{"margin-bottom":"0"})}function s(a){var i=t.pageYOffset;o(a,e.footerClass)&&(i+=t.innerHeight-a.clientHeight),n(a,{position:"absolute",top:0,webkitTransform:"translateY("+i+"px)"})}function r(e){s(e),setTimeout(function(){n(e,{"-webkit-transition":"-webkit-transform 150ms ease-out"})},0),t.addEventListener("scroll",function(){s(e)},!1)}t.addEventListener("load",function(){var n,o=t.document,s=o.getElementsByClassName(e.headerClass),l=o.getElementsByClassName(e.footerClass),d=s.length>0?s[0]:null,c=l.length>0?l[0]:null;((n=t.navigator.userAgent).match(/(iPhone|iPod|iPad)/)?n.match(/[5-9]_[0-9]/):!n.match(/(Android)/)||n.match(/[3-9]\.[0-9]\.[0-9]/)||n.match(/2\.[2-3]\.[0-9]/))?(d&&(a(d),i()),c&&(a(c),i())):(d&&(r(d),i()),c&&(r(c),i()))},!1)}(window);
</script>

<?php } ?>

<script type='text/javascript'>
    (function() {
        /** CONFIGURATION START **/
        var _sf_async_config = window._sf_async_config = (window._sf_async_config || {});
        _sf_async_config.uid = 63208; //CHANGE THIS TO YOUR ACCOUNT ID
        _sf_async_config.domain = 'nairobinews.nation.africa'; //CHANGE THIS TO YOUR SITE ID
        _sf_async_config.useCanonical = true;
        _sf_async_config.useCanonicalDomain = true;
        _sf_async_config.sections = ''; //SET PAGE SECTION(S)
        _sf_async_config.authors = ''; //SET PAGE AUTHOR(S)
        /** CONFIGURATION END **/
        function loadChartbeat() {
            var e = document.createElement('script');
            var n = document.getElementsByTagName('script')[0];
            e.type = 'text/javascript';
            e.async = true;
            e.src = '//static.chartbeat.com/js/chartbeat.js';
            n.parentNode.insertBefore(e, n);
        }
        loadChartbeat();
     })();
    </script>
<?php wp_footer(); ?>
<!-- /1010816/NN-Out-of-Page -->
<div id='div-gpt-ad-1656397419267-0'>
  <script>
    googletag.cmd.push(function() { googletag.display('div-gpt-ad-1656397419267-0'); });
  </script>
</div>
<!-- /1010816/NN-1x1 -->
<div id="gpt-passback">
  <script>
    /*window.googletag = window.googletag || {cmd: []};
    googletag.cmd.push(function() {
    googletag.defineSlot('/1010816/NN-1x1', [1, 1], 'gpt-passback').addService(googletag.pubads());
    googletag.enableServices();
    googletag.display('gpt-passback');
    });*/
  </script>
</div>
<div id='div-gpt-ad-1632916589183-0'>
  <script>
    //googletag.cmd.push(function() { googletag.display('div-gpt-ad-1632916589183-0'); });
  </script>
</div>
<!-- Google Tag Manager (noscript) -->
</div>
<script>window.tentacles = {apiToken: 'w2vn6fbas3t2q3zf5vtz9vx6md2exan5'};</script>
<script async src="https://tentacles.smartocto.com/ten/tentacle.js"></script>


<!-- Google Ad AnchorAd & Impression Views -->

<!-- Google Ad AnchorAd & Impression Views-->


</body>
</html>