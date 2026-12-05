<?php

include '../../../../wp-blog-header.php';
wy_set_custom_seo(__("链接跳转", WAYU));
$url = '';
$raw_url = $_GET['to'] ?? '';
$name = $_GET['name'] ?? '';
if (!empty($name)) {
    $name = base64_decode(str_replace(' ', '+', $name), true);
    if ($name === false) {
        $name = '';
    }
}
$error = null;
if (empty($raw_url)) {
    $error = __("目标网址为空，无法进行跳转", WAYU);
} else {
    $decoded_url = base64_decode(str_replace(' ', '+', $raw_url), true);
    $url = $decoded_url === false ? '' : esc_url_raw($decoded_url, ['http', 'https']);
    if (strpos($url, "https://") !== 0 && strpos($url, "http://") !== 0) {
        $error = __("跳转链接协议有误", WAYU);
    } else {
        if (wy_is_cur_site($url)) {
            wp_safe_redirect($url);
            exit();
        }
    }
}

get_header();


?>

<div id="content" class="mt20 container min-height-container">

    <?php echo wy_breadcrumbs() ?>

    <div class="text-center p-block wayu-text">
        <h3 class="mt20"><?php _e('跳转提示', WAYU) ?></h3>
        <?php if (!empty($error)): ?>
            <p class="mt20"><?php echo esc_html($error) ?></p>
        <?php else: ?>
            <p class="mt20">
                <span><?php echo esc_html(sprintf(__('您即将离开%s跳转至', WAYU), get_bloginfo('name'))); ?></span><?php echo esc_html(empty($name) ? $url : $name); ?><span><?php _e('，确定进入吗？', WAYU); ?></span>
            </p>
        <?php endif; ?>
        <div class="text-center mt20">
            <a rel="nofollow" href="<?php echo esc_url($url); ?>" class="btn btn-ssm btn-primary"><i
                        class="fa-regular fa-paper-plane"></i>&nbsp;<?php _e('立即进入', WAYU) ?></a>
            <a href="<?php echo esc_url(home_url()) ?>" class="btn btn-ssm btn-secondary"><i
                        class="fa fa-home"></i>&nbsp;<?php _e('返回首页', WAYU) ?></a>
        </div>
    </div>
</div>


<?php get_footer() ?>
