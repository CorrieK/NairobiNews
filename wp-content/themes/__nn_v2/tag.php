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
?>

    <main id="main-content" role="list">
        <section id="top-trending" class="top-trending clearfix">
            <div class="content">
                <div class="row">
                    <div class="row">
                        <?php $args = array('post_type' => 'post','post_status' => 'publish','posts_per_page' => 4,'order' => 'DESC', 'category_name' => 'hashtag','ignore_sticky_posts'=>true ); ?>
                        <?php
                        $custom_query = new WP_Query($args); //
                        while($custom_query->have_posts()) : $custom_query->the_post();
                            $post_id = $post->ID;
                            $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                            ?>
                            <div class="grid-3 cell">
                                <div class="trend-item clearfix">
                                    <a href="<?php the_permalink(); ?>">
                                        <div class="avatar-item">
                                            <div class="avatar avatar-small">
                                                <div class="avatar-bg" style="background-image: url(<?php echo $img[0]; ?>)"></div>
                                            </div>
                                        </div>
                                        <div class="item-text">
                                            <?php
                                            /*                                    $categories = get_the_category();
                                                                                if ( ! empty( $categories ) ) {
                                                                                    echo '<span class="meta-label block-item"><a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a></span>';
                                                                                }
                                                                                */?>

                                            <span class="render-text block-item">
                                                <?php the_title(); ?>
                                            </span>
                                            <span class="block-item meta-date">Updated <?php echo time_ago(); ?></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </section>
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
                                <div id="latest-pane" class="latest-pane large-container posRelative">
                                    <div class="row">

                                    <?php
                                        if ($page_name =='top-news') {
                                            $args = array('post_type'=>'post','posts_per_page'=>1,'order' => 'DESC','ignore_sticky_posts' => 1);
                                        } else {
                                            $args = array('post_type'=>'post','posts_per_page'=>1,'cat' =>$cat_id,'order' => 'DESC','ignore_sticky_posts' => 1);
                                        }

                                    ?>
                                    <?php
                                    $custom_query = new WP_Query($args); //
                                    while($custom_query->have_posts()) : $custom_query->the_post();
                                        $post_id = $post->ID;
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                        ?>
                                        <div class="item grid-12 cell">
                                            <div class="item-content medium-container mb-20">
                                                <a href="<?php the_permalink(); ?>">
                                                    <div class="featured-item posRelative">
                                                        <div class="featured-item__img" style="background-image: url(<?php echo $img[0]; ?>)"></div>
                                                        <div class="featured-item__box">
                                                            <div class="item-gradient"></div>
                                                            <div class="featured-item__meta">
                                                                <?php
                                                                $categories = get_the_category();
                                                                if ( ! empty( $categories ) ) {
                                                                    echo '<span class="meta-label"><a href="' . esc_url( get_category_link( $categories[1]->term_id ) ) . '">' . esc_html( $categories[1]->name ) . '</a></span>';
                                                                }
                                                                ?>
                                                                <h2><?php the_title(); ?></h2>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                        <?php
                                        if ( get_query_var('paged') ) {
                                            $paged = get_query_var('paged');
                                        } elseif ( get_query_var('page') ) { // 'page' is used instead of 'paged' on Static Front Page
                                            $paged = get_query_var('page');
                                        } else {
                                            $paged = 1;
                                        }
                                        if ($page_name =='top-news') {
                                            $args = array('post_type'=>'post','posts_per_page'=>10,'offset' => 1,'order' => 'DESC','ignore_sticky_posts' => 1,'paged' => $paged);
                                        } else {
                                            $args = array('post_type'=>'post','posts_per_page'=>10,'offset' => 1,'cat' =>$cat_id,'order' => 'DESC','ignore_sticky_posts' => 1,'paged' => $paged);
                                        }

                                        ?>
                                        <?php
                                        //$custom_query = new WP_Query($args); //
                                        //while($custom_query->have_posts()) : $custom_query->the_post();
                                        while ( have_posts() ) :
                                            the_post();
                                            $post_id = $post->ID;
                                            $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                            ?>
                                        <div class="item grid-12 cell">
                                            <div class="item-content">
                                                <div class="pane-box">
                                                    <a href="<?php the_permalink(); ?>">
                                                        <div class="row clearfix">
                                                            <div class="grid-4 cell">
                                                                <div class="pane-box__img">
                                                                    <?php the_post_thumbnail( 'regular-thumb' ); ?>
                                                                </div>
                                                            </div>
                                                            <div class="grid-8 cell">
                                                                <div class="pane-box__content pdl-0">
                                                                    <div class="content-title">
                                                                        <h3><?php the_title(); ?></h3>
                                                                    </div>
                                                                    <div class="content-capt">
                                                                        <?php
                                                                        /*$categories = get_the_category();
                                                                        if ( ! empty( $categories ) ) {
                                                                            echo '<span class="meta-label"><a href="' . esc_url( get_category_link( $categories[1]->term_id ) ) . '">' . esc_html( $categories[1]->name ) . '</a></span>';
                                                                        }*/
                                                                        ?>
                                                                        <p><?php echo summary(get_the_content()); ?></p>
                                                                    </div>
                                                                    <div class="content-meta">
                                                                        <span class="render-text"><?php the_time('F jS, Y') ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <?php endwhile;  ?>

                                        <div class="pagination mt-20">
                                            <?php if (function_exists("pagination")) {
                                                pagination($custom_query->max_num_pages);
                                            } ?>
                                            <?php wp_reset_postdata(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid-4 cell">
                            <div class="ad-container">
                                <?php dynamic_sidebar( 'catbanner1-320by250' ); ?>
                            </div>
                            <div id="mustr-pane" class="vidoes-pane mt-20">
                                <div class="pane-grid pane-container clearfix">
                                    <div class="pane-title posRelative mb-20">
                                        <div class="pane-title__content">
                                            <div class="pane-title__heading">
                                                <h2>
                                                    <a href="<?php echo site_url(); ?>/category/blog/editors-picks/">Must Read</a>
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
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="pane-box__img posRelative">
                                                    <?php the_post_thumbnail( 'regular-thumb' ); ?>
                                                </div>
                                                <div class="pane-box__content">
                                                    <div class="content-title">
                                                        <h3><?php the_title(); ?></h3>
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
                                <?php dynamic_sidebar( 'catbanner2-320by250' ); ?>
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
                                        $youtubeID = get_field('youtube_video_id');
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'thumb' );
                                        ?>

                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="pane-box__img posRelative">
                                                    <div class="play-video__btn">
                                                        <div class="centered">
                                                            <div class="centeredInner">
                                                                <i class="fa fa-play"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="img-boxbg" style="background-image: url(<?php echo $img[0]; ?>)"></div>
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
                                        $youtubeID = get_field('youtube_video_id');
                                        $img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'featured-image' );
                                        $pictures = get_field('photos');
                                        ?>
                                        <div class="pane-box">
                                            <a href="<?php the_permalink(); ?>">
                                                <div class="pane-box__img posRelative">
                                                    <div class="img-boxbg" style="background-image: url(<?php echo $img[0]; ?>)"></div>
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
                                                <div class="pane-bg" style="background-image: url(<?php bloginfo('template_directory'); ?>/assets/images/buzz-01.jpg)"></div>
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
                                                <div class="pane-bg" style="background-image: url(<?php bloginfo('template_directory'); ?>/assets/images/buzz-03.jpg)"></div>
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

<?php
get_footer();
