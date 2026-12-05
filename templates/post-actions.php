<div class="mt15 post-action-panel">
    <div class="post-action-content">
        <div class="d-flex justify-content-center w-100 c-sub">
            <div class="circle-button wayu-bg text-center <?php if (wayu_post_is_like()): ?>bg-primary text-light<?php endif; ?>"
                 id="post-like" data-id="<?php the_ID() ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wayu_like_' . get_the_ID())) ?>">
                <i class="fa-regular fa-thumbs-up t-md"></i>&nbsp;<span
                        class="t-sm"><?php echo wayu_post_like_num($post->ID) ?></span></div>
            <?php if (wy_is_checked('post_poster_open')): ?>
                <div class="circle-button wayu-bg text-center wy-modal-toggle"
                     title="<?php esc_attr_e('海报', WAYU) ?>" data-no-title data-no-padding data-once-load="true"
                     data-url="<?php echo wy_ajax_url('wy_poster', ['id' => $post->ID]) ?>"
                ><i class="fa-regular fa-images"></i></div>
            <?php endif; ?>
            <?php if (wy_is_checked('post_reward')): ?>
                <div class="circle-button wayu-bg text-center wy-modal-toggle" title="<?php esc_attr_e('赞赏', WAYU) ?>" data-once-load="true"
                     data-url="<?php echo wy_ajax_url('wy_ajax_dialog_reward') ?>">
                    <i class="fa fa-sack-dollar"></i></div>
            <?php endif; ?>
            <div class="circle-button wayu-bg text-center wy-modal-toggle"
                 title="<?php esc_attr_e('分享', WAYU) ?>" data-once-load="true"
                 data-url="<?php echo wy_ajax_url('wy_ajax_dialog_post_share', ['id' => $post->ID]) ?>">
                <i class="fa fa-share-from-square t-md"></i></div>
            <div class="ls">
                <div class="circle-button wayu-bg text-center post-menu-toggle post-menus-box"><i
                            class="fa fa-bars t-md"></i></div>
            </div>
        </div>
    </div>
</div>
