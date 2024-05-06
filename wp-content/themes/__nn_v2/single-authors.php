<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nairobi_News_Re
 */

get_header();
//print_r($wp_query)
$category = get_category( get_query_var( 'cat' ) );
$cat_id = $category->cat_ID;
global $post;
$post_slug=$post->ID;
$post_slug_title=$post->post_title;
?>

    <main id="main-content" role="main">
        <section id="pane-01" class="pane-list mt-40 clearfix">
            <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
                <!--Mobile top banner -->
                <div class="ad-container mobile-adc mrt-0">
                    <div class="row">
                        <?php dynamic_sidebar( 'mobile1-320by100or50' ); ?>
                    </div>
                </div>
                <!-- end of mobile top banner-->
            <?php } ?>
            <div class="content">
                <div class="row">
                    <div class="row">
                        <div class="grid-8 cell">
                            <div class="pane-grid pane-container clearfix">
                                <div id="search-results" class="latest-pane search-results posRelative">
                                    <div class="row">
                                        <div class="item grid-12 cell">
                                            <?php if ( have_posts() ) : ?>
                                            <div class="item-content item-search">
                                                <div class="item-search__content mb-20">


                                                    <div class="search-display">
                                                        <p>
                                                            <?php
                                                            /* translators: %s: search query. */
                                                            printf( esc_html__( 'Latest stories by: %s', '_foodhub' ), '<strong>' . get_the_title($post->ID) . '</strong>' );
                                                            ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="item-search-list">


                                            <?php
											$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                                            $args = array('post_type' => 'post','meta_query' => array('relation' => 'OR',array('key'=> 'writer','value'=> $post_slug,'compare' => 'LIKE',),array('key' => 'author','value'   =>  $post_slug_title,'compare' => 'LIKE',),),'post_status' => 'publish','posts_per_page' => 20,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'paged' => $paged);
                                            ?>
                                            <?php
                                            $custom_query = new WP_Query($args); //
                                            while($custom_query->have_posts()) : $custom_query->the_post();
                                                $post_id = $post->ID;
                                                //$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );


                                                /**
                                                 * Run the loop for the search to output the results.
                                                 * If you want to overload this in a child theme then include a file
                                                 * called content-search.php and that will be used instead.
                                                 */
                                                get_template_part( 'template-parts/content', 'author' );

                                            endwhile;

                                            //the_posts_navigation();


                                            else :

                                                get_template_part( 'template-parts/content', 'none' );

                                            endif;
                                            ?>



                                        </div>
                                        <!--<div class="pagination mt-20">
                                            <?php if (function_exists("pagination")) {
                                                pagination($custom_query->max_num_pages);
                                            } ?>
                                            <?php wp_reset_postdata(); ?>
                                        </div>-->
                                    </div>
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
                                                    <a href="javascript:void(0);">Latest Stories<i class="fa fa-angle-right"></i></a>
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
                                            <a href="<?php the_permalink(); ?>?utm_source=story">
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
                            <div id="vidoes-pane" class="vidoes-pane mt-20">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="javascript:void(0);">Watch</a>
                                                </h2>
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
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                        ?>

                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>?utm_source=story">
                                                <div class="pane-box__img posRelative">
                                                    <div class="play-video__btn">
                                                        <div class="centered">
                                                            <div class="centeredInner">
                                                                <i class="fa fa-play"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="img-boxbg wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php the_title(); ?></h3>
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
										$youtubeID = get_post_meta( get_the_ID(), 'youtube_video_id', true );
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
										$pictures = get_post_meta( get_the_ID(), 'photos', true );
                                        ?>
                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>?utm_source=story">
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
