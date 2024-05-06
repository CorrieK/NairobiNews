<?php
/**
 * Template part for displaying results in author pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nairobi_News_Re
 */

?>
<div class="item grid-12 cell post-listing">
                                            <div class="item-content">
                                                <div class="pane-box">
                                                    <a href="<?php the_permalink(); ?>">
                                                        <div class="row clearfix">
                                                            <div class="grid-4 cell">
                                                                <div class="pane-box__img">
                                                                    <?php the_post_thumbnail( 'regular-thumb' ,$attr); ?>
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

