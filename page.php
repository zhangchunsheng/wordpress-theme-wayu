<?php get_header(); ?>

<div id="page" class="container mt20">
    <?php get_template_part('templates/box', 'global-top') ?>
    <?php echo wy_breadcrumbs(); while (have_posts()):the_post();?>
        <div id="page-empty">
            <div id="page-<?php the_ID() ?>" class="row row-cols-1">
                <div id="post-main" class="col-lg-<?php wy_hide_sidebar_out('12','8') ?> col-md-12 <?php wy_open_box_animated('animated fadeInLeft') ?> ">
                    <div class="p-block">
                        <div><h1 id="post-title" class="mb-0 wayu-text t-xxl"><?php the_title() ?></h1></div>
                        <div class="options p-flex-sbc mt20">
                            <div>
                                <?php if (!wy_is_checked('hide_post_views')): ?>
                                <div class="option wayu-bg ta3 t-sm me-1"><i class="fa-regular fa-eye me-1"></i><span id="post-views"><?php wy_get_post_views();  ?></span><span><?php _e('次阅读', WAYU) ?></span></div>
                                <?php endif; ?>
                                <a href="#comments"><div class="option wayu-bg ta3 t-sm me-1"><i class="fa-regular fa-comment me-1"></i><?php comments_number() ?></div></a>
                                <?php if (is_user_logged_in() && current_user_can('edit_post', $post->ID)): ?>
                                    <a target="_blank" href="<?php echo get_edit_post_link() ?>">
                                        <div class="option wayu-bg ta3 t-sm me-1"><i
                                                    class="fa-regular fa-pen-to-square me-1"></i><?php _e('编辑', WAYU) ?></div>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php if(!wy_is_checked("hide_global_sidebar")): ?>
                            <div>
                                <div class="option wayu-bg ta3 t-sm me-1 d-none d-lg-inline-block post-main-size"><i class="fa fa-up-right-and-down-left-from-center"></i></div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="mt20 wayu-text <?php get_entry_content_class() ?>">
                            <?php the_content() ?>
                            <?php do_action('wy_page_content_footer'); ?>
                            <?php
                            $link_pages = wp_link_pages(array(
                                'before'=> '<li>',
                                'after'=> '</li>',
                                'prev_text'=>'&laquo;',
                                'next_text'=>'&raquo;',
                                'format'=>'<li>%1</li>',
                                'echo'=>false
                            ));
                            if(!empty($link_pages)):
                                ?>
                                <div class="mt20 clearfix text-center">
                                    <ul class="pagination float-end">
                                        <?php echo $link_pages ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php get_template_part('templates/post', 'actions') ?>
                    </div>
                    <?php dynamic_sidebar('page_content_comment_top'); ?>
                    <?php comments_template() ?>
                    <?php dynamic_sidebar('page_content_comment_bottom'); ?>
                </div>
                <?php get_sidebar() ?>
            </div>
            <?php get_template_part('templates/box', 'global-bottom') ?>
        </div>
    <?php endwhile; ?>
</div>

<?php get_footer() ?>
