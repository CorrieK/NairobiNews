<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nairobi_News_Re
 */

?>
<div class="item grid-12 cell">
    <div class="item-content">
        <div class="pane-box">
                <div class="row clearfix">
                    <div class="grid-3 cell">
                        <div class="pane-box__img">
                            <a href="<?php the_permalink(); ?>"> <?php _nn_clean_post_thumbnail(); ?></a>
                        </div>
                    </div>
                    <div class="grid-9 cell">
                        <div class="pane-box__content pdl-0 mobile-ml-0">
                            <div class="content-title">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            </div>
                            <div class="content-capt">
                                <p><?php summary(get_the_content()); ?></p>
                            </div>
                            <div class="content-meta">
                                <span class="render-text"><?php the_time('F jS, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

