<?php

wy_ajax_register('wy_ajax_dialog_reward', 'wy_ajax_dialog_reward', true);
function wy_ajax_dialog_reward()
{
    $reward_alipay = wy_get_option('post_reward_alipay');
    $reward_wx = wy_get_option('post_reward_wx');
    if (empty($reward_alipay) && empty($reward_wx)) {
        echo '<div class="mt20 text-center">' . __('暂无打赏二维码', WAYU) . '</div>';
    } else {
        ?>
        <div class="p-flex-sbc">
            <?php if (!empty($reward_alipay)): ?>
                <div class="mr10" id="reward-alipay">
                    <img src="<?php echo $reward_alipay; ?>" style="width: 140px" alt="<?php _e('支付宝赞赏', WAYU) ?>" title="<?php _e('支付宝赞赏', WAYU) ?>" data-bs-toggle="tooltip"/>
                    <p class="mt10 text-center fs12"><i class="fa-brands fa-alipay"></i>&nbsp;<?php _e('请使用支付宝扫一扫', WAYU) ?></p>
                </div>
            <?php endif; ?>
            <?php if (!empty($reward_wx)): ?>
                <div id="reward-wx">
                    <img src="<?php echo $reward_wx ?>" style="width: 140px" alt="<?php _e('微信赞赏', WAYU) ?>" title="<?php _e('微信赞赏', WAYU) ?>" data-bs-toggle="tooltip"/>
                    <p class="mt10 text-center fs12"><i class="fa-brands fa-weixin"></i>&nbsp;<?php _e('请使用微信扫一扫', WAYU) ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php } ?>
    <?php wp_die();
} ?>
