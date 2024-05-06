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
//print_r($post);
$pageID = $post->ID;
$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'featured' );
$caption = wp_get_attachment_caption( get_post_thumbnail_id( $post->ID ));
//$author = get_post_meta( get_the_ID(), 'author', true );
$postcat = get_the_category( $post->ID);
$postCategoryID = $postcat[0]->cat_ID;
$thePostID = $pageID;
$mychartcat = $postcat;
$writer = get_post_meta( get_the_ID(), 'author', true );
$esqwriter = esc_sql($writer);

?>

    
    <main id="main-content" role="article" class='main_content'>

        <section id="single-content" class="single-content mt-40 clearfix">
            <div class="content">
                <div class="row">
                    <div class="row">
                        <div class="grid-8 cell">
                            <div class="single-container">
								<?php
                                    while ( have_posts() ) : the_post();
                                ?>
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
                                            <h2><?php the_title(); ?></h2>
                                        </div>
                                        <div class="content-top__meta mt-20 clearfix">
                                            <div class="row">
                                                <div class="grid-6 cell">
                                                    <div class="meta-articles__details">
                                                        <div class="meta-avatar">
                                                        <?php if ($writer !='') { ?>
                                                            <div class="avatar-content">
															    <div class="avatar-content__img wp-post-image" data-bg="url(<?php //echo getAuthorImg($writerID); ?>)"></div>
                                                            </div>
															
                                                        <?php } ?>
                                                        </div>
                                                        <div class="meta-details">
                                                            <div class="meta-author">
                                                            <?php  if ($writer !='') { ?>
                                                                <span class="render-text by">
                                                                    <span class="mr-5">By</span>
                                                                    <a href="javascript:void(0);" role="author">
																	<?php if (getAuthor(get_the_ID()) !='') {echo getAuthor(get_the_ID());} else { echo 'Nairobi News Reporter';} ?></a></span>
                                                             <?php } ?>
															 
                                                                <span><?php the_time('F jS, Y') ?> <i class="dot"></i> <?php echo prefix_estimated_reading_time( get_the_content() ); ?> min read</span>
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
                                                                    <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://twitter.com/intent/tweet?url=<?php (the_permalink()); ?>&amp;text=<?php urlencode(the_title()); ?>&via=Nairobi_News" title="Twitter">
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
                                            <div class="banner-image">
                                               <?php the_post_thumbnail( 'single-image' ); ?>
                                               <?php
                                                $img = wp_get_attachment_image_src( get_post_thumbnail_id( $pageID ), 'single-image' ); 
                                               ?>
                                               <!-- <img width="auto" height="auto" src="<?php echo $img[0]; ?>" loading="lazy" class="attachment-single-image size-single-image wp-post-image loaded" alt="<?php the_title(); ?>" data-src="<?php echo $img[0]; ?>" title="<?php the_title(); ?>" pinger-seen="true" data-was-processed="true" data-dw-processed-inimage="true" data-dw-target-viewable="true"> -->
                                            </div>
                                            <div class="banner-caption">
                                                <!--<span class="render-text"> <?php echo $caption; ?>&nbsp;</span>-->
                                                <?php
                                                $getCaption = get_post(get_post_thumbnail_id())->post_excerpt;
                                                //the_post_thumbnail();
                                                if(!empty($getCaption)){//If description is not empty show the div
                                                    echo '<span class="render-text">' . $getCaption . '</span>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="article-content__content clearfix mt-40">
                                        
                                        <div class="incontent-ad" <?php if (my_wp_is_mobile()){ echo 'style="float:none; width:100%; padding:0px;margin:5px auto;"';} else { echo 'style="float:left; width:300px; padding:0px;margin:5px;"';} ?>>
                                           <script>
											googletag.cmd.push(function() {
											googletag.defineSlot('/1010816/NN-ARTICLE-4', [300, 250], 'div-gpt-ad-1553666013837-0').addService(googletag.pubads());
											googletag.enableServices(); });
											</script>
											<div id='div-gpt-ad-1553666013837-0' style='height:250px; width:300px;'>
											<script>
											googletag.cmd.push(function() { googletag.display('div-gpt-ad-1553666013837-0'); });
											</script>
											</div>
                                            <br />
                                            
                                           
                                            
                                            
                                        </div>

                                        <?php the_content();?>
                                        <?php if (my_wp_is_mobile()) { ?>
                                            <div class="mobile-ad">
                                                
                                                <script>
													googletag.cmd.push(function() {
													var mapping = googletag.sizeMapping().addSize([1024, 0], [[970, 90], [728, 90]]).addSize([600, 0], [300, 250]).addSize([800, 0], [728, 90]).addSize([0, 0], [300, 250]).build();   
													googletag.defineSlot('/1010816/NN-ARTICLE-1', [[970,90],[300, 250], [728, 90]], 'div-gpt-ad-1553665820582-0').defineSizeMapping(mapping).addService(googletag.pubads());
													googletag.enableServices();});
													</script>
													<div id='div-gpt-ad-1553665820582-0'>
													<script>
													googletag.cmd.push(function() { googletag.display('div-gpt-ad-1553665820582-0'); });
													</script>
													</div>

                                            </div>
                                        <?php } ?>
                                    </div>
                                    
                                     <?php echo $_tracker = get_post_meta( get_the_ID(), 'special_tracker', true ); ?>
                                     

                                    
    
    
                                    <div class="article-content__tags">

                                        <div class="list-tags">

                                            <?php the_tags( '<ul  class="unstyled"><li>', '</li><li>', '</li></ul>' ); ?>

                                        </div>
                                        <div class="join-wc clearfix">
                                            <div class="row">
                                                <div class="grid-8 cell">
                                                    <div class="join-text">
                                                        <p>Nairobi News is now available on Telegram. For handpicked stories every day, subscribe to our channel today.</p>
                                                    </div>
                                                </div>
                                                <div class="grid-4 cell">
                                                    <div class="join-link whats-appLink">
                                                        <a href="https://telegram.me/NairobiNews" target="_blank">
                                                            <i class="fa fa-commenting-o"></i>
                                                            <span>Telegram channel</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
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
                                                                <a OnClick="window.open(this.href,'targetWindow','toolbar=no,location=0,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=250'); return false;" href="http://twitter.com/intent/tweet?url=<?php (the_permalink()); ?>&amp;text=<?php urlencode(the_title()); ?>&via=Nairobi_News" title="Twitter">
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
                                                    <a href="<?php echo get_permalink($next->ID) ?>" title="<?php echo get_the_title($next) ?>" rel="next">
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
                                <div class="articles-content__author mt-40">
                                    <!-- start Chatbeat script-->
                                    <script type='text/javascript' src='//www.youtube.com/iframe_api'></script>
                                    <script type='text/javascript'>
                                        _sf_async_config.path = "<?php the_permalink(); ?>";
                                        _sf_async_config.title = "<?php echo html_entity_decode(str_replace("& #8217","'",get_the_title())); ?>";
                                        _sf_async_config.sections = "<?php foreach ((get_the_category()) as $category) {echo $category->cat_name . ','; } ?>";
                                        _sf_async_config.authors = "<?php if (getAuthor(get_the_ID()) !='') {echo getAuthor(get_the_ID());} else { echo 'Nairobi News Reporter';} ?>";								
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
                                            postid: "<?php echo get_the_ID(); ?>",
                                            maincontent: ".content-top__title, .article-content__content",
                                            excludecontent: "#taboola-below-article-thumbnails",
                                            title: "<?php the_title(); ?>",
                                            pubdate: "<?php echo get_the_date('Y-m-d');?>",
											authors: "<?php if (getAuthor(get_the_ID()) !='') {echo getAuthor(get_the_ID());} else { echo 'Nairobi News Reporter';} ?>",								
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
                                    <br />
                                    <?php dynamic_sidebar( 'between-authror-ad' ); ?>
                                </div>
                                <?php endwhile; ?>
                                
                                
                            </div>
                        </div>
                        
                        <div class="grid-4 cell">
                            <div class="ad-container">
                                <?php dynamic_sidebar( 'articlebanner1-320by250' ); ?>
                                <?php if (!my_wp_is_mobile() || !my_wp_is_tablet()) { ?>
                                 
                                <?php } ?>
                            </div>
                            <div id="mustr-pane" class="vidoes-pane mt-20">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="<?php echo site_url(); ?>/top-news/">Latest Stories<i class="fa fa-angle-right"></i></a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $args = array('post_type' => 'post','post_status' => 'publish','posts_per_page' => 6,'orderby' => 'date','order' => 'DESC','post__not_in' => array( $pageID),'ignore_sticky_posts'=>true);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'thumb' );
                                        ?>
                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="pane-box__img posRelative">
                                                    <?php //the_post_thumbnail( 'regular-thumb' ); ?>
                                                    <div class="img-boxbg wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php titleSummary(get_the_title()); ?></h3>
                                                    </div>
                                                    <div class="content-meta">
                                                        <span class="render-text"><?php the_time('F jS, Y') ?></span>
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
                                    <?php
                                    $str = file_get_contents('https://api.kenyabuzz.com/nnSnippets');
                                    $json = json_decode($str, true);
                                    foreach ($json['data']['movies'] as $key => $value) { ?>

                                      <div class="pane-box">
                                        <a href="https://kenyabuzz.com/movies/preview/<?php echo $json['data']['movies'][$key]['slug']; ?>" target="_blank">
                                            <div class="pane-box__img posRelative">
                                                <div class="pane-bg wp-post-image" data-bg="url(https://www.kenyabuzz.com/public/<?php echo $json['data']['movies'][$key]['poster'];?>)"></div>
                                            </div>
                                            <div class="pane-box__content">
                                                <div class="content-title">
                                                    <h3><?php echo $json['data']['movies'][$key]['name']; ?></h3>
                                                </div>
                                                <div class="content-capt">
                                                    <p><?php echo titleSummary($json['data']['movies'][$key]['api_data']['overview']);?> </p>
                                                </div>
                                                <div class="content-meta">
                                                    <span class="render-text">BUY TICKET</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <?php } ?>
                                    
                                    

                                    <?php
                                    $str = file_get_contents('https://api.kenyabuzz.com/nnSnippets');
                                    $json = json_decode($str, true);
                                    foreach ($json['data']['events'] as $key => $value) { ?>

                                        <div class="pane-box">
                                            <a href="https://www.kenyabuzz.com/events/event/<?php echo $json['data']['events'][$key]['slug']; ?>" target="_blank">
                                                <div class="pane-box__img posRelative">
                                                    <div class="pane-bg wp-post-image" data-bg="url(<?php echo $json['data']['events'][$key]['poster']; ?>)"></div>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php echo $json['data']['events'][$key]['name']; ?></h3>
                                                    </div>
                                                    <div class="content-capt">
                                                        <p><?php echo titleSummary($json['data']['events'][$key]['description']);?> </p>
                                                    </div>
                                                    <div class="content-meta">
                                                        <span class="render-text">BUY TICKET</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>

                                    <?php } ?>
                                    
                                    
                                    <?php
                                    //$str = file_get_contents('https://cms.kenyabuzz.com/lifestyle/wp-json/lifestyle/v1/lifestyleOnNn');
                                    //$json = json_decode($str, true);

                                    //foreach ($json as $key => $value) { ?>
                                        <!-- <div class="pane-box">
                                            <a href="<?php echo 'https://cms.kenyabuzz.com/lifestyle/'.$json[$key]['post_name']; ?>" target="_blank">
                                                <div class="pane-box__img posRelative">
                                                    <div class="pane-bg wp-post-image" data-bg="url(<?php echo $json[$key]['acf']['pictures'][0]['sizes']['medium_large']; ?>)"></div>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php echo $json[$key]['post_title']; ?></h3>
                                                    </div>
                                                    <div class="content-capt">
                                                        <p><?php echo titleSummary($json[$key]['post_title']);?> </p>
                                                    </div>
                                                    
                                                </div>
                                            </a>
                                        </div> -->
                                    <?php //} ?>
                                   
                                </div>
                            </div>
                            
                            <div id="taboola-ads" class="taboola-ad-below-article content-sticky">
                                    <!-- start revenue script-->
                                 <!--   <div id="taboola-below-article-thumbnails"></div>
                                    <script type="text/javascript">
                                        window._taboola = window._taboola || [];
                                        _taboola.push({
                                            mode: 'thumbnails-a',
                                            container: 'taboola-below-article-thumbnails',
                                            placement: 'Below Article Thumbnails',
                                            target_type: 'mix'
                                        });
                                    </script> -->
                                    <!-- end revenue script-->
                                    <!-- start revenue script-->
                                    <!-- <div id="taboola-below-article-thumbnails"></div>
                                        <script type="text/javascript">
                                        window._taboola = window._taboola || [];
                                        _taboola.push({
                                            mode: 'alternating-thumbnails-b',
                                            container: 'taboola-below-article-thumbnails',
                                            placement: 'Below Article Thumbnails',
                                            target_type: 'mix'
                                        });
                                        </script> 
                                    </div> -->
                                    <!-- end revenue script-->
                                
                        </div>
                     
                        
                    </div>
                </div>
            </div>
            <div class="smart_scroll_container" id='post-<?php echo get_the_ID(); ?>'></div>
        </section>
    </main>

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