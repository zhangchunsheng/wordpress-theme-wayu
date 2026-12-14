<?php get_header() ?>

<?php while (have_posts()) : the_post(); ?>
    <div id="post" class="container mt20">
        <?php get_template_part('templates/box', 'global-top') ?>
        <?php echo wy_breadcrumbs() ?>
        <?php get_template_part('ad/page', 'top') ?>
        <div class="row row-cols-1 post-row">
            <div id="post-main"
                 class="col-lg-<?php wy_hide_sidebar_out('12', '8') ?> col-md-12 <?php wy_open_box_animated('animated fadeInLeft') ?> ">
                <div class="p-block">
                    <div><h1 id="post-title" class="mb-0 wayu-text t-xxl"><?php the_title() ?></h1></div>
                    <div class="wayu-post-byline c-sub t-sm">
                        <span><i class="fa-regular fa-user me-1"></i><a rel="author" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php echo esc_html(get_the_author()); ?></a></span>
                        <time datetime="<?php echo esc_attr(get_post_time('c', true)); ?>"><i class="fa-regular fa-clock me-1"></i><?php echo esc_html(get_the_date()); ?></time>
                        <?php if (get_post_time('U') !== get_post_modified_time('U')): ?>
                            <span><?php _e('更新于', WAYU); ?> <time datetime="<?php echo esc_attr(get_post_modified_time('c', true)); ?>"><?php echo esc_html(get_the_modified_date()); ?></time></span>
                        <?php endif; ?>
                    </div>
                    <div class="options p-flex-sbc mt20">
                        <div>
                            <?php if (!wy_is_checked('hide_post_views')): ?>
                                <div class="option wayu-bg ta3 t-sm me-1"><i
                                            class="fa-regular fa-eye me-1"></i>
                                    <span id="post-views"><?php wy_get_post_views(); ?></span><span><?php _e('次阅读', WAYU) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (!wy_post_comment_is_closed()): ?>
                                <a href="#comments">
                                    <div class="option wayu-bg ta3 t-sm me-1"><i
                                                class="fa-regular fa-comment me-1"></i><?php comments_number() ?></div>
                                </a>
                            <?php endif; ?>
                            <?php if (is_user_logged_in() && current_user_can('edit_post', $post->ID)): ?>
                                <a target="_blank" href="<?php echo get_edit_post_link() ?>">
                                    <div class="option wayu-bg ta3 t-sm me-1"><i
                                                class="fa-regular fa-pen-to-square me-1"></i><?php _e('编辑', WAYU) ?>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php if (!wy_is_checked("hide_global_sidebar")): ?>
                            <div>
                                <div class="option wayu-bg ta3 t-sm me-1 d-none d-lg-inline-block post-main-size">
                                    <i class="fa fa-up-right-and-down-left-from-center"></i></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt20 entry-content-box">
                        <div class="<?php get_entry_content_class() ?> content-main wayu-text <?php wy_checked_out('post_content_indent', 'p-indent') ?>">
                            <?php if (wy_is_checked('post_read_time')): ?>
                                <p class="fs12 c-sub no-indent">
                                    <i class="fa-regular fa-clock"></i>
                                    <?php echo wy_read_time_tip() ?>
                                </p>
                            <?php endif; ?>
                            <?php wy_geo_render_summary(); ?>
                            <?php the_content(); ?>
                            <?php do_action('wy_post_content_footer'); ?>
                        </div>
                        <?php
                        $link_pages = wp_link_pages(array(
                            'before' => '<li>',
                            'after' => '</li>',
                            'prev_text' => '&laquo;',
                            'next_text' => '&raquo;',
                            'format' => '<li>%1</li>',
                            'echo' => false
                        ));
                        if (!empty($link_pages)):
                            ?>
                            <div class="mt20 clearfix text-center">
                                <ul class="pagination">
                                    <?php echo $link_pages ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="t-separator c-sub t-sm mt30"><?php _e('正文完', WAYU) ?></div>
                        <?php if (wy_is_checked('post_foot_qrcode_open')): ?>
                            <div class="post-foot-qrcode">
                                <div class="title"><?php echo esc_html(wy_get_option('post_foot_qrcode_title', __('无说明', WAYU))) ?></div>
                                <img src="<?php echo esc_url(wy_get_option('post_foot_qrcode_img', '')) ?>"
                                     alt="post-qrcode">
                            </div>
                        <?php endif; ?>
                        <div class="footer-info wayu-text mt20">
                            <?php echo get_post_tags('mt20 tags', 'mb10') ?>
                            <div class="p-flex-sbc mt20 t-sm">
                                <div>
                                    <span><?php _e('发表至：', WAYU) ?></span><?php echo get_post_category_link_exec(true) ?>
                                </div>
                                <div>
                                    <span class="c-sub"><i class="fa-regular fa-clock"></i> <?php wy_get_post_date() ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php get_template_part('templates/post', 'actions') ?>
                </div>
                <?php dynamic_sidebar('post_content_author_top'); ?>
                <?php if (wy_is_checked('page_copy_right')): ?>
                    <div class="p-block p-flex-sc">
                        <div class="me-3 p-flex-sk-0">
                            <img class="md-avatar mt-1"
                                 src="<?php echo esc_url(wy_get_gravatar(get_the_author_meta('email'))) ?>"
                                 alt="<?php echo esc_attr(get_the_author_meta('display_name')) ?>"
                                 title="<?php echo esc_attr(get_the_author_meta('display_name')) ?>">
                        </div>
                        <div class="wayu-text t-md">
                            <?php $origin_author = get_post_meta(get_the_ID(), 'origin_author', true);
                            if (empty($origin_author)): ?>
                                <div>
                                    <span class="font-weight-bold"><?php _e('版权声明：', WAYU) ?></span><span><?php _e('本站原创文章，由', WAYU) ?></span>
                                    <a class="a-link"
                                       href="<?php global $authordata;
                                       if ($authordata) {
                                           echo esc_url(get_author_posts_url($authordata->ID,
                                               $authordata->user_nicename));
                                       } ?>"><?php echo esc_html(get_the_author()) ?> </a><?php _e('于', WAYU) ?><?php the_date('Y-m-d') ?><?php
                                    _e('发表，', WAYU) ?><?php _e('共计', WAYU) ?><?php echo count_words() ?><?php _e('字。', WAYU) ?>
                                </div>
                                <div class="mt-2">
                                    <span class="font-weight-bold c-sub"><?php _e('转载说明：', WAYU) ?></span><span
                                            class="c-sub"><?php echo wp_kses_post(wy_get_option('post_reprint_note', wy_get_option('footer_copyright'))) ?></span>
                                </div>
                            <?php else: ?>
                                <div>
                                    <span class="font-weight-bold"><?php _e('版权声明：', WAYU) ?></span><?php _e('本文于', WAYU) ?><?php the_date('Y-m-d')
                                    ?><?php _e('转载自', WAYU) ?><a target="_blank"
                                                                  href="<?php echo esc_url(get_post_meta(get_the_ID(), 'origin_url', true)) ?>"
                                                                  class="a-link" rel="nofollow"><?php
                                        echo esc_html($origin_author) ?></a><?php _e('，共计', WAYU) ?><?php echo count_words('') ?><?php _e('字。', WAYU) ?>
                                </div>
                                <div class="mt-2">
                                    <span class="font-weight-bold c-sub"><?php _e('转载提示：', WAYU) ?></span><span
                                            class="c-sub"><?php _e('此文章非本站原创文章，若需转载请联系原作者获得转载授权。', WAYU) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php dynamic_sidebar('post_content_author_bottom'); ?>
                <?php get_template_part('ad/page', 'innerb') ?>
                <?php if (wy_is_checked('page_b_recommend')): ?>
                    <?php get_template_part('templates/post', 'relevant') ?>
                <?php endif; ?>
                <?php get_template_part('templates/module', 'andb') ?>
                <?php dynamic_sidebar('post_content_comment_top'); ?>
                <?php comments_template() ?>
                <?php dynamic_sidebar('post_content_comment_bottom'); ?>
            </div>
            <?php get_sidebar() ?>
        </div>
        <?php get_template_part('templates/box', 'global-bottom') ?>
    </div>

<?php endwhile; ?>

<?php get_footer() ?>
