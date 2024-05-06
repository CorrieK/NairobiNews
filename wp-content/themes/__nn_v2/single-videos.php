<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Nairobi_News_Re
 */
get_header();
global $post;
$pageID = $post->ID;
$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'featured' );
$caption = wp_get_attachment_caption( get_post_thumbnail_id( $post->ID ));
$authorEmail = get_the_author_meta( 'email' );
$postcat = get_the_category( $post->ID);
$thePostID = $pageID;
$theauthor = get_post_meta($thePostID, 'author', true);
$mychartcat = $postcat;
$youtubeID = get_field('youtube_video_id');
$post_object = get_field('writer');
$writer = get_post_meta($thePostID, 'writer', true);
?>
<?php
while ( have_posts() ) : the_post();
    ?>
    <main id="main-content" role="article">


        <section id="single-content" class="single-content mt-40 clearfix">
            <div class="content">
                <div class="row">
                    <div class="row">
                        <div class="grid-8 cell">
                            <div class="single-container">
                                <div class="article-content">
                                    <div class="article-content__top">
                                        <div class="content-top__title">

                                            <?php
                                            //get all the categories the post belongs to
                                            $categories = wp_get_post_categories( $post->ID );
                                            //loop through them
                                            foreach($categories as $c){
                                                $cat = get_category( $c );
                                                //get the name of the category
                                                $cat_id = get_cat_ID( $cat->name );
                                                //make a list item containing a link to the category
                                                echo '<span class="meta-label"><a href="'.get_category_link($cat_id).'">'.$cat->name.'</a></span>';
                                            }
                                            ?>
                                            <h1><?php the_title(); ?></h1>
                                        </div>
                                        <div class="content-top__meta mt-20 clearfix">
                                            <div class="row">
                                                <div class="grid-6 cell">
                                                    <div class="meta-articles__details">


                                                        <div class="meta-details">
                                                            <div class="meta-author">
                                                                <span><?php the_time('F jS, Y') ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid-6 cell">
                                                    <div class="meta-articles__social clearfix">
                                                        <div class="social-content">
                                                            <ul class="unstyled">
                                                                <li>
                                                                    <span>Share this</span>
                                                                </li>
                                                                <li class="facebook">
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://www.facebook.com/sharer/sharer.php?u=<?php (the_permalink()); ?>&amp;t=<?php urlencode(the_title()); ?>" target="_blank" data-url="http://www.facebook.com/sharer/sharer.php?u=<?php (the_permalink()); ?>&amp;t=<?php urlencode(the_title()); ?>" title="Facebook">
                                                                        <i class="fa fa-facebook"></i>
                                                                        <span class="hide">Facebook</span>
                                                                    </a>
                                                                </li>
                                                                <li class="twitter">
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://twitter.com/intent/tweet?url=<?php (the_permalink()); ?>&amp;text=<?php urlencode(the_title()); ?>" title="Twitter">
                                                                        <i class="fa fa-twitter"></i>
                                                                        <span class="hide">Twitter</span>
                                                                    </a>
                                                                </li>

                                                                <li class="linkedin">
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php (the_permalink()); ?>&title=<?php urlencode(the_title()); ?>&summary=<?php urlencode(the_title()); ?>&source=NairobiNews" title="LinkedIn">
                                                                        <i class="fa fa-linkedin"></i>
                                                                        <span class="hide">LinkedIn</span>
                                                                    </a>
                                                                </li>
                                                                <li class="email">
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="mailto:?subject=<?php urlencode(the_title()); ?>&body=<?php (the_permalink()); ?>" title="Email" target="_blank">
                                                                        <i class="fa fa-envelope-o"></i>
                                                                        <span class="hide">Email</span>
                                                                    </a>
                                                                </li>
                                                                <li class="whatsapp">
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="whatsapp://send?text=<?php (the_permalink()); ?>" title="WhatsApp">
                                                                        <i class="fa fa-whatsapp"></i>
                                                                        <span class="hide">WhatsApp</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="article-content__banner">
                                        <div class="banner-container">
                                                <?php //the_post_thumbnail( 'single-image' ); ?>
                                                <iframe width="100%" height="560" src="https://www.youtube.com/embed/<?php echo $youtubeID; ?>?feature=oembed" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>

                                        </div>
                                    </div>
                                    <?php $_tracker = the_field('special_tracker'); ?>

                                    <!-- start Chatbeat script-->
                                    <script type='text/javascript' src='//www.youtube.com/iframe_api'></script>
                                    <script type='text/javascript'>
                                        _sf_async_config.path = "<?php the_permalink(); ?>";
                                        _sf_async_config.sections = "<?php foreach ((get_the_category()) as $category) {echo $category->cat_name . ','; } ?>";
                                        _sf_async_config.authors = "<?php echo trim($storyAuthor);echo trim($theauthor);?>";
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
                                    <!-- end Chatbeat script-->
                                    <!-- start content insights -->
                                    <script type="text/javascript">
                                        /* CONFIGURATION START */
                                        var _ain = {
                                            id: "1688",
                                            postid: "<?php global $post;echo $post->ID; ?>",
                                            maincontent: ".content-top__title, .article-content__banner",
                                            excludecontent: "#taboola-below-article-thumbnails",
                                            title: "<?php the_title(); ?>",
                                            pubdate: "<?php echo get_the_date('Y-m-d');?>",
                                            authors: "<?php if ($author=='') {$post = $post_object;setup_postdata( $post ); the_title();wp_reset_postdata();}else{echo $author;}?>",
                                            sections: "<?php foreach ((get_the_category()) as $category) {echo $category->cat_name . ','; } ?>",
                                            tags: "<?php $posttags = get_the_tags(); if ($posttags) { foreach($posttags as $tag) { echo $tag->name . ', ';
                                            }
                                            }
                                                ?>",
                                            comments: ""
                                        };
                                        /* CONFIGURATION END */
                                        (function (d, s) {
                                            var sf = d.createElement(s);
                                            sf.type = 'text/javascript';
                                            sf.async = true;
                                            sf.src = (('https:' == d.location.protocol)
                                                ? 'https://d7d3cf2e81d293050033-3dfc0615b0fd7b49143049256703bfce.ssl.cf1.rackcdn.com'
                                                : 'http://t.contentinsights.com') + '/stf.js';
                                            var t = d.getElementsByTagName(s)[0];
                                            t.parentNode.insertBefore(sf, t);
                                        })(document, 'script');
                                    </script>
                                    <!-- End content insights --> 
                                    <div class="article-content__content mt-40">
                                        <?php the_content();?>
                                    </div>
                                    <div class="article-content__tags">
                                        <div class="list-tags">
                                            <?php the_tags( '<ul  class="unstyled"><li>', '</li><li>', '</li></ul>' ); ?>

                                        </div>
                                    </div>
                                    <?php
                                    $previous = get_previous_post();
                                    $next = get_next_post();
                                    ?>
                                    <div id="stick-article-nav" class="article-content___nav">
                                        <div class="row">
                                            <div class="grid-4 cell">
                                                <?php if ( get_previous_post() ) { ?>
                                                    <div class="content-nav__item prev-item">
                                                        <a href="<?php echo get_permalink($previous->ID); ?>" title="<?php echo get_the_title($previous); ?>">
                                                            <span class="hide-mobile">
                                                                <?php echo titleSummary(get_the_title($previous)); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="grid-4 cell">
                                                <div class="meta-articles__social clearfix">
                                                    <div class="social-content">
                                                        <ul class="unstyled">
                                                            <li class="facebook">
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://www.facebook.com/sharer/sharer.php?u=<?php (the_permalink()); ?>&amp;t=<?php urlencode(the_title()); ?>" target="_blank" data-url="http://www.facebook.com/sharer/sharer.php?u=<?php (the_permalink()); ?>&amp;t=<?php urlencode(the_title()); ?>" title="Facebook">
                                                                    <i class="fa fa-facebook"></i>
                                                                    <span class="hide">Facebook</span>
                                                                </a>
                                                            </li>
                                                            <li class="twitter">
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://twitter.com/intent/tweet?url=<?php (the_permalink()); ?>&amp;text=<?php urlencode(the_title()); ?>" title="Twitter">
                                                                    <i class="fa fa-twitter"></i>
                                                                    <span class="hide">Twitter</span>
                                                                </a>
                                                            </li>

                                                            <li class="linkedin">
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php (the_permalink()); ?>&title=<?php urlencode(the_title()); ?>&summary=<?php urlencode(the_title()); ?>&source=NairobiNews" title="LinkedIn">
                                                                    <i class="fa fa-linkedin"></i>
                                                                    <span class="hide">LinkedIn</span>
                                                                </a>
                                                            </li>
                                                            <li class="email">
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="mailto:?subject=<?php urlencode(the_title()); ?>&body=<?php (the_permalink()); ?>" title="Email" target="_blank">
                                                                    <i class="fa fa-envelope-o"></i>
                                                                    <span class="hide">Email</span>
                                                                </a>
                                                            </li>
                                                            <li class="whatsapp">
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="whatsapp://send?text=<?php (the_permalink()); ?>" title="WhatsApp">
                                                                    <i class="fa fa-whatsapp"></i>
                                                                    <span class="hide">WhatsApp</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid-4 cell">
                                                <?php if ( get_next_post() ) { ?>
                                                    <div class="content-nav__item next-item">
                                                        <a href="<?php echo get_permalink($next->ID) ?>" title="<?php echo get_the_title($next) ?>">
                                                            <span class="hide-mobile">
                                                                <?php echo titleSummary(get_the_title($next)); ?>
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="articles-content__related mt-40">
                                    <div class="pane-grid pane-container clearfix">
                                        <div class="pane-title posRelative mb-20">
                                            <div class="pane-title__content">
                                                <div class="pane-title__heading">
                                                    <h2>
                                                        <a href="javascript:void(0);">Also read</a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="trending-pane" class="posRelative mobile-full">
                                            <div class="row">

                                                <?php
                                                $args = array('post_type' => 'videos','post_status' => 'publish','post__not_in' => array( $post->ID ),'posts_per_page' => 3,'order' => 'DESC','ignore_sticky_posts'=>true);
                                                ?>
                                                <?php
                                                $custom_query = new WP_Query($args); //
                                                while($custom_query->have_posts()) : $custom_query->the_post();
                                                    $post_id = $post->ID;
                                                    //$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );
                                                    ?>
                                                    <div class="item grid-4 cell">
                                                        <div class="item-content">
                                                            <div class="pane-box">
                                                                <a href="<?php the_permalink(); ?>">
                                                                    <div class="pane-box__img">
                                                                        <?php the_post_thumbnail( 'regular-thumb' ); ?>
                                                                    </div>
                                                                    <div class="pane-box__content">
                                                                        <div class="content-title">
                                                                            <h3><?php the_title(); ?></h3>
                                                                        </div>
                                                                        <div class="content-meta">
                                                                            <span class="render-text"><?php the_time('l, F jS, Y') ?></span>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="taboola-ads" class="taboola-ad-below-article">
                                    <!-- start revenue script-->
                                    <div id="taboola-below-article-thumbnails"></div>
                                    <script type="text/javascript">
                                        window._taboola = window._taboola || [];
                                        _taboola.push({
                                            mode: 'thumbnails-a',
                                            container: 'taboola-below-article-thumbnails',
                                            placement: 'Below Article Thumbnails',
                                            target_type: 'mix'
                                        });
                                    </script>
                                    <!-- end revenue script-->
                                </div>
                            </div>
                        </div>
                        <div class="grid-4 cell">
                            <div class="ad-container">
                                <?php dynamic_sidebar( 'articlebanner1-320by250' ); ?>
                            </div>
                            <div id="mustr-pane" class="vidoes-pane mt-20">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="javascript:void(0);">Must Read</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $args = array('post_type' => 'post','post_status' => 'publish','category_name' => 'editors-picks','posts_per_page' => 4,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
                                        //$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );
                                        ?>
                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>?utm_source=pic">
                                                <div class="pane-box__img posRelative">
                                                    <?php the_post_thumbnail( 'regular-thumb' ); ?>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php the_title(); ?></h3>
                                                    </div>
                                                    <div class="content-meta">
                                                        <span class="render-text"><?php the_time('l, F jS, Y') ?></span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                            <div class="ad-container">
                                <?php dynamic_sidebar( 'articlebanner2-320by250' ); ?>
                            </div>
                            <div id="vidoes-pane" class="vidoes-pane">
                            <div class="pane-grid pane-container clearfix">
                                <div class="pane-title posRelative mb-20">
                                    <div class="pane-title__content">
                                        <div class="pane-title__heading">
                                            <div class="pane-title-label">
                                                <a href="<?php echo site_url(); ?>/gallery/">Watch<i class="fa fa-angle-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                $args = array('post_type' => 'videos','post_status' => 'publish','category_name' => 'videos','posts_per_page' => 2,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true);
                                ?>
                                <?php
                                $custom_query = new WP_Query($args); //
                                while($custom_query->have_posts()) : $custom_query->the_post();
                                    $post_id = $post->ID;
									$youtubeID = get_post_meta( get_the_ID(), 'youtube_video_id', true );
                                    $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'thumb' );
                                    ?>

                                <div class="pane-box">
                                    <div class="pane-box__img posRelative">
                                       <a data-fancybox="" href="https://www.youtube.com/embed/<?php echo $youtubeID; ?>?rel=0?autoplay=0" target="_blank">
                                            <div class="play-video__btn">
                                                <div class="centered">
                                                    <div class="centeredInner">
                                                        <i class="fa fa-play"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="img-boxbg wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                        </a>
                                    </div>
                                    <div class="pane-box__content">
                                        <div class="content-title">
                                            <h3><a href="<?php the_permalink(); ?>"><?php titleSummary(get_the_title()); ?></a></h3>
                                        </div>
                                        <div class="content-meta">
                                            <!--<span class="render-text"><?php echo time_ago(); ?></span>-->
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                            <div id="gallery-pane" class="gallery-pane mt-20">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="javascript:void(0);">Photo Gallery<i class="fa fa-angle-right"></i></a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    $args = array('post_type' => 'photos','post_status' => 'publish','posts_per_page' => 3,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
                                        $youtubeID = get_field('youtube_video_id');
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                        $pictures = get_field('photos');
                                        ?>
                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="pane-box__img posRelative">
                                                    <div class="img-boxbg wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                                    <div class="pic-num">
                                                        <div class="pic-icon">
                                                            <i class="fa fa-camera"></i>
                                                        </div>
                                                        <div class="count"><?php echo $count = count($pictures); ?></div>
                                                    </div>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php titleSummary(get_the_title()); ?></h3>
                                                    </div>
                                                    <div class="content-meta">
                                                        <span class="render-text"><?php echo time_ago(); ?></span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endwhile; ?>


                                </div>
                            </div>
                            <div id="buzz-pane" class="buzz-pane">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="https://www.kenyabuzz.com/" target="_blank">KenyaBuzz<i class="fa fa-angle-right"></i></a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pane-box">
                                        <a href="https://www.kenyabuzz.com/movies/movie/aquaman" target="_blank">
                                            <div class="pane-box__img posRelative">
                                                <div class="pane-bg wp-post-image" data-bg="url(<?php bloginfo('template_directory'); ?>/assets/images/buzz-01.jpg)"></div>
                                            </div>
                                            <div class="pane-box__content">
                                                <div class="content-title">
                                                    <h3>Aquaman</h3>
                                                </div>
                                                <div class="content-capt">
                                                    <p>The film reveals the origin story of half-human, half-Atlantean ... </p>
                                                </div>
                                                <div class="content-meta">
                                                    <span class="render-text">BUY TICKET</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="pane-box">
                                        <a href="https://www.kenyabuzz.com/movies/movie/glass" target="_blank">
                                            <div class="pane-box__img posRelative">
                                                <div class="pane-bg wp-post-image" data-bg="url(<?php bloginfo('template_directory'); ?>/assets/images/buzz-03.jpg)"></div>
                                            </div>
                                            <div class="pane-box__content">
                                                <div class="content-title">
                                                    <h3>Glass</h3>
                                                </div>
                                                <div class="content-capt">
                                                    <p>Following the conclusion of Split, Glass finds David Dunn ...</p>
                                                </div>
                                                <div class="content-meta">
                                                    <span class="render-text">BUY TICKET</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php endwhile; ?>

<!-- Taboola Thumbnails-->
<div id="taboola-below-article-thumbnails-1"></div>
        <script type="text/javascript">
        window._taboola = window._taboola || [];
        _taboola.push({
            mode: 'thumbnails-a',
            container: 'taboola-below-article-thumbnails-1',
            placement: 'Below Article Thumbnails 1',
            target_type: 'mix'
        });
        </script> 

        <!-- Taboola Thumbnails-->
        
<?php
get_footer();
