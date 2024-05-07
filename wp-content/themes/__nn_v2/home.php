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
                                'ignore_sticky_posts' => 1);
                            $custom_query = new WP_Query($args); 
                            if($custom_query->have_posts()):
                                while($custom_query->have_posts()) : $custom_query->the_post();
                                    $post_id = get_the_ID();
                                    $featuredIMG = get_field( 'featured_image_sticky', $post_id);
                                    $headline_summary = get_post_meta( $post_id, 'headline_summary', true );
                                    ?>

                                    <div class="item-container medium-container">
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="featured-item posRelative">
                                                <div class="featured-item__img wp-post-image" loading="lazy" data-bg="url(<?php  echo $featuredIMG; ?>)"></div>
                                                <div class="featured-item__box">
                                                    <div class="item-gradient"></div>
                                                    <div class="featured-item__meta">
                                                        <?php
                                                        $categories = get_the_category($post_id);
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
                                <?php endwhile; wp_reset_postdata(); endif; ?>
                        </div>
                            <div class="grid-8 cell full-cell">
                                <?php
                                $args = array('post_type'=>'post','posts_per_page'=>1,'order' => 'DESC','post__in'  => get_option( 'sticky_posts' ),
                                    'ignore_sticky_posts' => 1);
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
                                <?php endwhile; ?>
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
                                    $args = array('post_type' => 'videos','post_status' => 'publish','category_name' => 'featured-videos','posts_per_page' => 1,'orderby' => 'date','order' => 'DESC','ignore_sticky_posts'=>true);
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
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

   

<?php
//get_sidebar();
//get_footer();
