<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * Home
 * @package Nairobi_News_Re
 */
get_header();
?>

    <section id="featured-news" class="home-feaured mt-40 mb-40 clearfix">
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
                    <!-- Separate mobile and desktop views for better presentation-->
                    <?php //if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>

                    <?php //} else { ?>
                    <!-- end of mobile view-->
                    <!-- start of desktop view-->
                    <div class="grid-8 cell">
                        <div class="conatiner-news">
                            <div class="grid-4 cell full-cell">
                                <?php
                                $args = array('post_type'=>'post','posts_per_page'=>2,'order' => 'DESC', 'offset' => 1,'post__in'  => get_option( 'sticky_posts' ),
                                    'ignore_sticky_posts' => 1,'no_found_rows' => false);
                                ?>
                                <?php
                                $custom_query = new WP_Query($args); //
                                while($custom_query->have_posts()) : $custom_query->the_post();
                                    $post_id = $post->ID;
                                    $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-thumb' );
									$featuredIMG = get_field( 'featured_image_sticky');
									$headline_summary = get_post_meta( get_the_ID(), 'headline_summary', true );
                                    ?>
                                    <div class="item-container medium-container">
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="featured-item posRelative">
                                                <div class="featured-item__img wp-post-image" loading="lazy" data-bg="url(<?php  echo $featuredIMG; ?>)"></div>
                                                <div class="featured-item__box">
                                                    <div class="item-gradient"></div>
                                                    <div class="featured-item__meta">
                                                        <?php
                                                        $categories = get_the_category();
                                                        if ( ! empty( $categories ) ) {
                                                            echo '<div class="meta-label">' . esc_html( $categories[0]->name ) . '</div>';
                                                        }
                                                        ?>
                                                        <h2><?php if($headline_summary !='') { echo $headline_summary;} else {the_title();} ?></h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <div class="grid-8 cell full-cell">
                                <?php
                                $args = array('post_type'=>'post','posts_per_page'=>1,'order' => 'DESC','post__in'  => get_option( 'sticky_posts' ),
                                    'ignore_sticky_posts' => 1,'no_found_rows' => false);
                                ?>
                                <?php
                                $custom_query = new WP_Query($args); //
                                while($custom_query->have_posts()) : $custom_query->the_post();
                                    $post_id = $post->ID;
                                    $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                    $featuredIMG = get_field( 'featured_image_sticky');
									$headline_summary = get_post_meta( get_the_ID(), 'headline_summary', true );
                                    ?>
                                    <div class="item-container large-container">
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="featured-item posRelative">
                                                <div class="featured-item__img wp-post-image" loading="lazy" data-bg="url(<?php echo $featuredIMG; ?>)"></div>
                                                <div class="item-gradient"></div>
                                                <div class="featured-item__box">
                                                    <div class="featured-item__meta">
                                                        <?php
                                                        $categories = get_the_category();
                                                        if ( ! empty( $categories ) ) {
                                                            echo '<div class="meta-label">' . esc_html( $categories[0]->name ) . '</div>';
                                                        }
                                                        ?>
                                                        <h2><?php if($headline_summary !='') { echo $headline_summary;} else {the_title();} ?></h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endwhile; wp_reset_postdata();?>
                            </div>
                        </div>
                    </div>
                    <?php //} ?>
                    <!-- end of desktop view-->
                    <div class="grid-4 cell">
                        <?php if (my_wp_is_mobile() ) { ?>
                            <div class="ad-container mobile-adc" style="display: none;">
                                <div class="row">
                                    <?php dynamic_sidebar( 'mobile2-320by100or50' ); ?>
                                </div>
                            </div>
                        <?php } else { ?>
                        <div class="ad-container">
                            <?php dynamic_sidebar( 'home-320by250' ); ?>
                        </div>
                        <?php   } ?>
                        <div class="pane-grid pane-container clearfix">
                            <?php if (!my_wp_is_mobile() && !my_wp_is_tablet()) { ?>
                            <div id="vot-day-pane" class="vot-day-pane vidoes-pane mt-28">
                                <div class="pane-title posRelative mb-20"> 
                                    <div class="pane-title__content">
                                        <div class="pane-title__heading">
                                            <div class="pane-title-label">
                                                <a href="<?php echo site_url(); ?>/gallery/">Video of the day<i class="fa fa-angle-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="pane-box">
                                    <?php
                                    $args = array('post_type' => 'videos','post_status' => 'publish','category_name' => 'featured-videos','posts_per_page' => 1,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
										$post_name = $post->post_name;
										$youtubeID = get_post_meta( get_the_ID(), 'youtube_video_id', true );
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'thumb' );
                                        ?>
                                        <div class="pane-box__img posRelative">
                                            <a data-fancybox="" href="https://www.youtube.com/embed/<?php echo $youtubeID; ?>?rel=0?autoplay=0" target="_blank">
                                                <div class="play-video__btn" onclick="updateURL('videos/<?php echo $post_name; ?>');">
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
                                    <?php endwhile; wp_reset_postdata();?>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pane-01" class="pane-list clearfix">
        <div class="content">
            <div class="row">
                <div class="row">
                    <div class="grid-8 cell">
                        <div class="pane-grid hm-msr-pane pane-container clearfix">
                            <div class="pane-title posRelative mb-20">
                                <div class="pane-title__content">
                                    <div class="pane-title__heading">
                                        <div class="pane-title-label">
                                            <a href="<?php echo site_url(); ?>/category/editors-picks/">Must Read<i class="fa fa-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                            <?php
                            $args = array('post_type' => 'post','post_status' => 'publish','category_name' => 'editors-picks','posts_per_page' => 4,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
                            ?>
                            <?php
                            $custom_query = new WP_Query($args); //
                            while($custom_query->have_posts()) : $custom_query->the_post();
                                $post_id = $post->ID;
                                //$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );
                                ?>
                                <div class="grid-6 cell">
                                    <div class="pane-box">
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="pane-box__img">
                                                <?php the_post_thumbnail( 'regular-thumb'); ?>
                                            </div>
                                            <div class="pane-box__content">
                                                <div class="content-title">
                                                    <h3><?php the_title(); ?></h3>
                                                </div>
                                                <div class="content-meta">
                                                    <!--<span class="render-text"><?php the_time('F jS, Y') ?></span>-->
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; wp_reset_postdata(); ?>

                            </div>
                        </div>
                        <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
                            <!--Mobile blogs banner -->
                            <div class="ad-container mobile-adc">
                                <div class="row">
                                    <?php dynamic_sidebar( 'mobile3-320by100or50' ); ?>
                                </div>
                            </div>
                            <!-- end of banner-->
                        <?php } ?>
                        
                    </div>
                    <div class="grid-4 cell">
                       
                    
                        

                        <div class="ad-container <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { echo 'mobile-adc';  }?>">
                            <?php dynamic_sidebar( 'latest-320by250' ); ?>
                        </div>
                        <div id="gallery-pane" class="gallery-pane mt-20">
                            <div class="pane-grid pane-container clearfix">
                                <div class="pane-title posRelative mb-20">
                                    <div class="pane-title__content">
                                        <div class="pane-title__heading">
                                            <div class="pane-title-label">
                                                <a href="<?php echo site_url(); ?>/gallery/">Photo Gallery<i class="fa fa-angle-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                $args = array('post_type' => 'photos','post_status' => 'publish','posts_per_page' => 2,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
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
                                                <h3><?php the_title(); ?></h3>
                                            </div>
                                            <div class="content-meta">
                                                <!--<span class="render-text"><?php echo time_ago(); ?></span>-->
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <?php endwhile; wp_reset_postdata(); ?>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pane-02" class="pane-list clearfix">
        <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
            <!--Mobile campaigns banner -->
            <div class="ad-container mobile-adc">
                <div class="row">
                    <?php dynamic_sidebar( 'mobile4-320by100or50' ); ?>
                </div>
            </div>
            <!-- end of banner-->
        <?php } ?>
        
    </section>

    <section id="pane-03" class="pane-list clearfix">
        <div class="content">
            <div class="row">
                <div class="row">
                    <div id="main-column" class="grid-8 cell">
                        <div class="pane-grid pane-container clearfix">
                            <div class="pane-title posRelative mb-20">
                                <div class="pane-title__content">
                                    <div class="pane-title__heading">
                                        <div class="pane-title-label">
                                            <a href="<?php echo site_url(); ?>/category/hashtag/">Trending<i class="fa fa-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="trending-pane" class="mobile-full posRelative">
                                <div class="row">

                                    <?php
                                    $args = array('post_type' => 'post','post_status' => 'publish','category_name' => 'hashtag','posts_per_page' => 3,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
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
                                                <div class="pane-box__img">
                                                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'regular-thumb'); ?></a>
                                                    </div>
                                                    <div class="pane-box__content">
                                                        <div class="content-title">
                                                            <?php
                                                            $categories = get_the_category();
                                                            if ( ! empty( $categories ) ) {
                                                                echo '<div class="meta-label"><a href="' . esc_url( get_category_link( $categories[1]->term_id ) ) . '">' . esc_html( $categories[1]->name ) . '</a></div>';
                                                            }
                                                            ?>
                                                            <h3><a href="<?php the_permalink(); ?>"><?php titleSummary(get_the_title()); ?></a></h3>
                                                        </div>
                                                        <div class="content-meta">
                                                            <!--<span class="render-text"><?php the_time('F jS, Y') ?></span>-->
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    <?php endwhile; wp_reset_postdata();?>
                                </div>
                            </div>
                        </div>
                        <div class="pane-grid pane-container clearfix">
                            <div class="pane-title posRelative mb-20">
                                <div class="pane-title__content">
                                    <div class="pane-title__heading">
                                        <div class="pane-title-label">
                                            <a href="<?php echo site_url(); ?>/top-news/">Latest Articles<i class="fa fa-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="latest-pane" class="latest-pane large-container posRelative">
                                <div class="row">
                                <?php
                                $args = array('post_type' => 'post','post_status' => 'publish','posts_per_page' => 1,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
                                ?>
                                <?php
                                $custom_query = new WP_Query($args); //
                                while($custom_query->have_posts()) : $custom_query->the_post();
                                    $post_id = $post->ID;
                                    $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );
                                    ?>
                                    <div class="item grid-12 cell">
                                        <div class="item-content medium-container mb-20">
                                           
                                                <div class="featured-item posRelative">
                                                    <a href="<?php the_permalink(); ?>">
                                                        <div class="featured-item__img wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                                    </a>
                                                    <div class="featured-item__box">
                                                        <div class="item-gradient"></div>
                                                        <div class="featured-item__meta">
                                                            <?php
                                                            $categories = get_the_category();
                                                            if ( ! empty( $categories ) ) {
                                                                echo '<div class="meta-label"><a style="color:inherit;" href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a></div> ';
                                                            }
                                                            ?>
                                                            <h2><a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a></h2>
                                                        </div>
                                                    </div>
                                                </div>
                                           
                                        </div>
                                    </div>
                                    <?php endwhile; wp_reset_postdata();?>
                                    <?php
                                    $args = array('post_type' => 'post','post_status' => 'publish','posts_per_page' => 8,'orderby' => 'date','offset' => 1,'order' => 'DESC','ignore_sticky_posts'=>true,'no_found_rows' => false);
                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'highlights' );
                                        $imgThumb = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), array(74,55) );
                                        ?>
                                    <div class="item grid-12 cell">
                                        <div class="item-content">
                                            <div class="pane-box">

                                                    <div class="row clearfix">
                                                        <div class="grid-4 cell">
                                                            <a href="<?php the_permalink(); ?>">
                                                            <div class="pane-box__img">
                                                                <div class="imgBg wp-post-image" data-bg="url(<?php echo $img[0]; ?>)"></div>
                                                            </div>
                                                            </a>
                                                        </div>
                                                        <div class="grid-8 cell">
                                                            <div class="pane-box__content pdl-0">
                                                                <div class="content-title">
                                                                    <?php
                                                                    $categories = get_the_category();
                                                                    if ( ! empty( $categories ) ) {
                                                                        echo '<div class="meta-label"><a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>&nbsp;</div>';
                                                                    }
                                                                    ?>
                                                                    <h3><a href="<?php the_permalink(); ?>" ><?php the_title(); ?></a></h3>
                                                                </div>
                                                                <div class="content-capt">
                                                                    <p><?php echo summary(get_the_content()); ?></p>
                                                                </div>
                                                              
                                                            </div>
                                                        </div>
                                                    </div>

                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; wp_reset_postdata();?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { ?>
                        <!--Mobile campaigns banner -->
                        <div class="ad-container mobile-adc">
                            <div class="row">
                                <?php dynamic_sidebar( 'mobile5-320by100or50' ); ?>
                            </div>
                        </div>
                        <!-- end of banner-->
                    <?php } ?>
                    <div class="grid-4 cell">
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
                                    
                                  
                                   
                                </div>
                            </div>
                            
                        <div class="content-sticky">
                            <div class="ad-container <?php if (my_wp_is_mobile() || my_wp_is_tablet()) { echo 'mobile-adc';  }?>">
                                <?php dynamic_sidebar( 'sticky-320by250' ); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   

<?php
//get_sidebar();
get_footer();
