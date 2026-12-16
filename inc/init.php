<?php

add_action('after_setup_theme', 'deel_setup');
function deel_setup()
{
    //去除头部冗余代码
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'feed_links', 2, 1);
    remove_action('wp_head', 'rsd_link');//移除离线编辑器开放接口
    remove_action('wp_head', 'wlwmanifest_link');//移除离线编辑器开放接口
    remove_action('wp_head', 'index_rel_link');//本页链接
    remove_action('wp_head', 'parent_post_rel_link');//清除前后文信息
    remove_action('wp_head', 'start_post_rel_link');//清除前后文信息
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
    remove_action('wp_head', 'rel_canonical');//本页链接
    remove_action('wp_head', 'wp_generator');//移除WordPress版本号
    remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);//本页短链接

    add_filter('embed_oembed_discover', '__return_false');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
    remove_filter('pre_oembed_result', 'wp_filter_pre_oembed_result', 10);

    // 屏蔽匿名 REST API；已登录且具备编辑能力的用户仍放行（古腾堡依赖 REST）
    if (wy_is_checked('close_rest_api')) {
        add_filter('rest_jsonp_enabled', '__return_false');
        add_filter('rest_authentication_errors', 'wy_rest_authentication_errors');
    }

    if(wy_is_checked('close_xmlrpc')){
        add_filter('xmlrpc_enabled', '__return_false');
    }

    // 移除头部 wp-json 标签和 HTTP header 中的 link
    remove_action('wp_head', 'rest_output_link_wp_head', 10);
    remove_action('template_redirect', 'rest_output_link_header', 11);

    //清除wp_footer带入的embed.min.js
    function git_deregister_embed_script()
    {
        wp_deregister_script('wp-embed');
    }

    add_action('wp_footer', 'git_deregister_embed_script');

    //禁止 s.w.org
    function git_remove_dns_prefetch($hints, $relation_type)
    {
        if ('dns-prefetch' === $relation_type) {
            return array_diff(wp_dependencies_unique_hosts(), $hints);
        }
        return $hints;
    }

    add_filter('wp_resource_hints', 'git_remove_dns_prefetch', 10, 2);

    //去除部分默认小工具
    function unregister_d_widget()
    {
        unregister_widget('WP_Widget_Search');
        unregister_widget('WP_Widget_Recent_Comments');
        unregister_widget('WP_Widget_Tag_Cloud');
        unregister_widget('WP_Nav_Menu_Widget');
    }

    add_action('widgets_init', 'unregister_d_widget');
    //分类，标签描述添加图片：放宽为文章级白名单，而非完全移除过滤
    foreach (['pre_term_description', 'pre_link_description', 'pre_link_notes'] as $wy_kses_filter) {
        remove_filter($wy_kses_filter, 'wp_filter_kses');
        add_filter($wy_kses_filter, 'wp_filter_post_kses');
    }
    remove_filter('term_description', 'wp_kses_data');
    add_filter('term_description', 'wp_kses_post');
    //添加主题特性
    add_theme_support('post-thumbnails');//缩略图设置
    add_theme_support('post-formats', array('aside'));//增加文章形式
    add_theme_support('title-tag');
    add_theme_support('custom-background', array(
            'default-repeat' => 'repeat',
            'default-position-x' => 'left',
            'default-position-y' => 'top',
            'default-size' => 'auto',
            'default-attachment' => 'fixed'
        )
    );
    //屏蔽顶部工具栏
    add_filter('show_admin_bar', '__return_false');
    // 友情链接扩展
    add_filter('pre_option_link_manager_enabled', '__return_true');
    //评论回复邮件通知
//    add_action('comment_post', 'comment_mail_notify');
    //自动勾选评论回复邮件通知，不勾选则注释掉
//    add_action('comment_form', 'deel_add_checkbox');
    //移除自动保存和修订版本
    add_action('wp_print_scripts', 'disable_autosave');
    function disable_autosave()
    {
        wp_deregister_script('autosave');
    }

    add_filter('wp_revisions_to_keep', 'specs_wp_revisions_to_keep', 10, 2);
    function specs_wp_revisions_to_keep($num, $post)
    {
        return 0;
    }
}

/**
 * Whether the current user may use REST while close_rest_api is enabled.
 */
function wy_rest_api_user_can_access()
{
    return is_user_logged_in() && (
        current_user_can('edit_posts')
        || current_user_can('edit_pages')
    );
}

/**
 * Block anonymous REST when close_rest_api is on; allow editors for Gutenberg.
 *
 * @param mixed $access Authentication result from other callbacks.
 * @return mixed
 */
function wy_rest_authentication_errors($access)
{
    if (true === $access || is_wp_error($access)) {
        return $access;
    }

    if (wy_rest_api_user_can_access()) {
        return $access;
    }

    return new WP_Error(
        'rest_cannot_access',
        __('REST API已经被关闭，请打开后再进行尝试', WAYU),
        array('status' => 403)
    );
}

/**
 * Disable the emoji's
 */
function wy_disable_emojis()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('tiny_mce_plugins', 'wy_disable_emojis_tinymce');
}

add_action('init', 'wy_disable_emojis');
/**
 * Filter function used to remove the tinymce emoji plugin.
 */
function wy_disable_emojis_tinymce($plugins)
{
    if (is_array($plugins)) {
        return array_diff($plugins, array('wpemoji'));
    } else {
        return array();
    }
}

//开启支持
add_theme_support('custom-background');

add_action('init', array(\Wayu\Theme\classes\meta\WayuAbsMeta::class, 'load'));

$wy_right_slug = 'PGRpdiBjbGFzcz0iZnMxMiBtdDEwIGMtc3ViIj4NCiAgICAgICAgICAgICAgICA8c3Bhbj4NCiAgICAgICAgICAgICAgICAgICAgPGkgY2xhc3M9ImZhLWJyYW5kcyBmYS13b3JkcHJlc3MiPjwvaT4mbmJzcDtUaGVtZSBieSA8YSB0YXJnZXQ9Il9ibGFuayIgY2xhc3M9ImMtc3ViIiB0aXRsZT0iV2F5dSB2e1dBWVVfVkVSU0lPTn0iDQogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgaHJlZj0iaHR0cHM6Ly9naXRodWIuY29tL3poYW5nY2h1bnNoZW5nL3dvcmRwcmVzcy10aGVtZS13YXl1Ij5XYXl1PC9hPg0KICAgICAgICAgICAgICAgIDwvc3Bhbj4NCiAgICAgICAgICAgIDwvZGl2Pg==';

function wy_env_check()
{
    $php_version = phpversion();
    $last_version = '7.4';
    $content = [];
    if (version_compare($php_version, $last_version, '<')) {
        $content[] = '<p>' . sprintf(__('您正在使用过时的PHP版本<code>%1$s</code>，Wayu主题需要PHP版本大于<code>%2$s</code>才能完整使用全部功能，请升级PHP版本。', WAYU), $php_version, $last_version) . '</p>';
    }
    $need_ext = ['gd'];
    $not_ext = [];
    foreach ($need_ext as $ext) {
        if (!extension_loaded($ext)) {
            $not_ext[] = '<code>' . $ext . '</code>';
        }
    }
    if (count($not_ext) > 0) {
        $content[] = '<p>' . sprintf(__('您的PHP缺少扩展%1$s，缺少这些扩展可能导致部分功能无法使用，请及时安装这些扩展。', WAYU), implode(', ', $not_ext)) . '</p>';
    }
    if (!empty($content)) {
        echo '<div class="error">' . (join('', $content)) . '</div>';
    }
}

add_action('admin_notices', 'wy_env_check');

function wy_init_register_assets()
{
    if (is_admin()) {
        wp_enqueue_style('wayu-strawberry-icon-admin', wy_get_static_url() . '/assets/libs/strawberry-icon.css', [], WAYU_CUR_VER_STR);
        wp_enqueue_script('wayu-admin', wy_get_static_url() . '/assets/dist/js/admin.min.js', [], WAYU_CUR_VER_STR, true);
    } else {
        wp_register_script('jquery', wy_get_static_url() . '/assets/libs/jquery.min.js', [], WAYU_CUR_VER_STR);
        wp_enqueue_script('jquery');
        wp_enqueue_style('wayu-libs', wy_get_static_url() . '/assets/dist/style/libs.min.css', [], WAYU_CUR_VER_STR);
        wp_enqueue_style('wayu', wy_get_static_url() . '/assets/dist/style/style.min.css', ['wayu-libs'], WAYU_CUR_VER_STR);
        wp_enqueue_script('wayu-libs', wy_get_static_url() . '/assets/dist/js/libs.min.js', [], WAYU_CUR_VER_STR, true);
        wp_enqueue_script('wayu-layer', wy_get_static_url() . '/assets/libs/layer/layer.js', [], WAYU_CUR_VER_STR, true);
        wp_enqueue_script('wayu-spark-md5', wy_get_static_url() . '/assets/libs/spark-md5.min.js', [], WAYU_CUR_VER_STR, true);
        if (wy_is_checked('strawberry_icon')) {
            wp_enqueue_style('wayu-strawberry-icon', wy_get_static_url() . '/assets/libs/strawberry-icon.css', [], WAYU_CUR_VER_STR);
        }
        if (wy_is_checked('dplayer')) {
            wp_enqueue_style('wayu-dplayer', wy_get_static_url() . '/assets/libs/dplayer/DPlayer.min.css', ['wayu'], WAYU_CUR_VER_STR);
            wp_enqueue_script('wayu-dplayer', wy_get_static_url() . '/assets/libs/dplayer/DPlayer.min.js', ['wayu-libs'], WAYU_CUR_VER_STR, true);
        }
        if (wy_is_checked('post_poster_open')) {
            wp_enqueue_script('wayu-html2canvas', wy_get_static_url() . '/assets/libs/html2canvas.min.js', [], WAYU_CUR_VER_STR, true);
        }
        if (wy_get_option('vd_type') === 'gt') {
            wp_enqueue_script('wayu-gt4', wy_get_static_url() . '/assets/libs/gt4.js', [], WAYU_CUR_VER_STR, true);
        }
        if (wy_get_option('vd_type') === 'turnstile') {
            wp_enqueue_script('wayu-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, true);
        }
        if (wy_is_checked('cn_sc_tc_toggle') || wy_get_option('cn_sc_tc_default', 'sc') === 'tc') {
            wp_enqueue_script('wayu-opencc', 'https://cdn.jsdelivr.net/npm/opencc-js@1.0.5/dist/umd/full.js', [], '1.0.5', true);
        }
        $wayu_script_deps = array('wayu-libs');
        if (wy_is_checked('cn_sc_tc_toggle') || wy_get_option('cn_sc_tc_default', 'sc') === 'tc') {
            $wayu_script_deps[] = 'wayu-opencc';
        }
        wp_enqueue_script('wayu', wy_get_static_url() . '/assets/dist/js/wayu.min.js', $wayu_script_deps, WAYU_CUR_VER_STR, true);

        $wayu_i18n = [
            '表单元素为空' => __('表单元素为空', WAYU),
            '请求错误：%s' => __('请求错误：%s', WAYU),
            '复制%s成功' => __('复制%s成功', WAYU),
            '复制%s失败' => __('复制%s失败', WAYU),
            '切换自动换行' => __('切换自动换行', WAYU),
            '复制代码' => __('复制代码', WAYU),
            '已复制到剪切板' => __('已复制到剪切板', WAYU),
            '复制失败' => __('复制失败', WAYU),
            '取消自动换行' => __('取消自动换行', WAYU),
            '提示' => __('提示', WAYU),
            '评论信息不能为空' => __('评论信息不能为空', WAYU),
            '评论内容不能为空' => __('评论内容不能为空', WAYU),
            '验证码不能为空' => __('验证码不能为空', WAYU),
            '评论已提交成功' => __('评论已提交成功', WAYU),
            '请等待%s秒' => __('请等待%s秒', WAYU),
            '提交评论' => __('提交评论', WAYU),
            '提交中...' => __('提交中...', WAYU),
            '结构有误' => __('结构有误', WAYU),
            '操作过于频繁' => __('操作过于频繁', WAYU),
            '点赞异常' => __('点赞异常', WAYU),
            '加载中...' => __('加载中...', WAYU),
            '加载更多' => __('加载更多', WAYU),
            '加载失败' => __('加载失败', WAYU),
            '加载异常' => __('加载异常', WAYU),
            '获取内容节点数据失败' => __('获取内容节点数据失败', WAYU),
            '请求Github项目详情异常：%s' => __('请求Github项目详情异常：%s', WAYU),
            '无内容' => __('无内容', WAYU),
            '加载失败：%s' => __('加载失败：%s', WAYU),
            '请先选择模型' => __('请先选择模型', WAYU),
            '选择主题配色' => __('选择主题配色', WAYU),
            '请先输入内容' => __('请先输入内容', WAYU),
            '请求异常：%s' => __('请求异常：%s', WAYU),
            'AI绘画' => __('AI绘画', WAYU),
            'AI问答' => __('AI问答', WAYU),
            '对话信息' => __('对话信息', WAYU),
            '复制' => __('复制', WAYU),
            '确定要清空历史记录吗？' => __('确定要清空历史记录吗？', WAYU),
            '确定' => __('确定', WAYU),
            '取消' => __('取消', WAYU),
        ];
        wp_localize_script('wayu', 'WAYU_I18N', $wayu_i18n);

        //加载全站黑白样式
        if (wy_is_checked('grey')) {
            wp_add_inline_style('wayu', 'html {
                filter: grayscale(100%);
                -webkit-filter: grayscale(100%);
                -moz-filter: grayscale(100%);
                -o-filter: grayscale(100%);
            }');
        }

        //加载自定义主题色
        if (!empty(wy_get_option('style_color_primary'))) {
            wp_add_inline_style('wayu', 'body{--wy-c-primary:' . wy_get_option('style_color_primary') . '}');
        }

        //加载头部样式
        wp_add_inline_style('wayu', wy_head_style_var());
        $site_max_width_style = wy_site_max_width_style();
        if (!empty($site_max_width_style)) {
            wp_add_inline_style('wayu', $site_max_width_style);
        }

        //加载自定义样式
        if (!empty(wy_get_option('css_code_header', ''))) {
            wp_add_inline_style('wayu', wy_get_option('css_code_header', ''));
        }

        // 修复：文章列表卡片模式 3/4 列时（第2/3卡片）横向间距缺失
        // 主题现有的 odd/even padding 仅适用于 2 列，需要额外覆盖
        $wy_posts_card_gutter_fix_css = <<<'CSS'
@media (min-width: 768px) {
  #posts .post-item-card.col-md-4:nth-child(3n+1){padding-left:0!important;padding-right:7px!important;}
  #posts .post-item-card.col-md-4:nth-child(3n+2){padding-left:7px!important;padding-right:7px!important;}
  #posts .post-item-card.col-md-4:nth-child(3n){padding-left:7px!important;padding-right:0!important;}
}
@media (min-width: 992px) {
  #posts .post-item-card.col-lg-4:nth-child(3n+1){padding-left:0!important;padding-right:7px!important;}
  #posts .post-item-card.col-lg-4:nth-child(3n+2){padding-left:7px!important;padding-right:7px!important;}
  #posts .post-item-card.col-lg-4:nth-child(3n){padding-left:7px!important;padding-right:0!important;}
  #posts .post-item-card.col-lg-3:nth-child(4n+1){padding-left:0!important;padding-right:7px!important;}
  #posts .post-item-card.col-lg-3:nth-child(4n+2),
  #posts .post-item-card.col-lg-3:nth-child(4n+3){padding-left:7px!important;padding-right:7px!important;}
  #posts .post-item-card.col-lg-3:nth-child(4n){padding-left:7px!important;padding-right:0!important;}
}
@media (max-width: 576px) {
  #posts .post-item-card,
  #posts .post-item-card:nth-child(odd),
  #posts .post-item-card:nth-child(even){padding-left:0!important;padding-right:0!important;}
}
CSS;
        wp_add_inline_style('wayu', $wy_posts_card_gutter_fix_css);
    }
}

add_action('init', 'wy_init_register_assets');

add_filter('script_loader_tag', 'wy_assets_scr_handle', 10, 3);
add_filter('style_loader_tag', 'wy_assets_href_handle', 10, 3);
function wy_assets_scr_handle($tag, $handle, $source)
{
    if (in_array($handle, ['wayu-effects', 'wayu-live2d', 'wayu-live2d-engine'], true)) {
        $tag = str_replace(' src', ' defer data-no-instant src', $tag);
        return $tag;
    }
    if (strpos($handle, 'wayu') === 0 && strpos($source,'instant=true')===false)
    {
        $tag = str_replace(' src', ' data-no-instant src', $tag);
    }
    return $tag;
}

function wy_assets_href_handle($tag, $handle, $source)
{
    if (strpos($handle, 'wayu') === 0 && strpos($source,'instant=true')===false) {
        $tag = str_replace(' href', ' data-no-instant href', $tag);
    }
    return $tag;
}

function wy_dequeue_jquery_migrate( $scripts ) {
    if ( ! is_admin() && ! empty( $scripts->registered['jquery'] ) ) {
        $scripts->registered['jquery']->deps = array_diff(
            $scripts->registered['jquery']->deps,
            [ 'jquery-migrate' ]
        );
    }
}
add_action( 'wp_default_scripts', 'wy_dequeue_jquery_migrate' );
