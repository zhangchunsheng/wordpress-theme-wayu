<?php

namespace Wayu\Theme\setting\options;

class OptionGlobal extends BaseOptionItem
{

    function get_fields(): array
    {
        $palette_options = [];
        foreach (wy_theme_palette_options() as $value => $palette) {
            $palette_options[] = ['value' => $value, 'label' => $palette['label']];
        }
        return [
            'key' => 'global',
            'label' => __('全局设置', WAYU),
            'icon' => 'dashicons-admin-site',
            'fields' => [
                [
                    'id' => 'index_mode',
                    'label' => __('首页布局', WAYU),
                    'type' => 'radio',
                    'sdt' => 'blog',
                    'radioType' => 'button',
                    'options' => [
                        [
                            'value' => 'blog',
                            'label' => __('博客风格', WAYU),
                        ],
                        [
                            'value' => 'cms',
                            'label' => __('CMS风格', WAYU),
                        ],
                        [
                            'value' => 'company',
                            'label' => __('企业风格', WAYU),
                        ],
                    ],
                ],
                [
                    'id' => 'post_style',
                    'label' => __('文章风格', WAYU),
                    'type' => 'radio',
                    'sdt' => 'list',
                    'radioType' => 'button',
                    'options' => [
                        [
                            'value' => 'list',
                            'label' => __('列表风格', WAYU),
                        ],
                        [
                            'value' => 'card',
                            'label' => __('卡片风格', WAYU),
                        ],
                    ],
                ],
                [
                    'id' => 'site_max_width',
                    'label' => __('网站最大宽度', WAYU),
                    'type' => 'number',
                    'sdt' => 1240,
                    'step' => 10,
                    'min' => 320,
                    'max' => 2560,
                    'tips' => __('单位：px。默认 1240；建议 320-2560。仅影响桌面端内容容器宽度，移动端保持自适应。', WAYU),
                ],
                [
                    'id' => 'blog_show_load_more',
                    'label' => __('博客模式显示加载更多', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'theme_mode',
                    'label' => __('主题模式', WAYU),
                    'type' => 'radio',
                    'sdt' => 'light',
                    'radioType' => 'button',
                    'options' => [
                        [
                            'value' => 'light',
                            'label' => __('日光模式', WAYU),
                        ],
                        [
                            'value' => 'dark',
                            'label' => __('暗黑模式', WAYU),
                        ],
                    ],
                ],
                [
                    'id' => 'theme_dark_palette',
                    'label' => __('暗黑模式主题颜色', WAYU),
                    'type' => 'radio',
                    'sdt' => 'bootstrap',
                    'radioType' => 'button',
                    'options' => [
                        [
                            'value' => 'bootstrap',
                            'label' => __('纯黑', WAYU),
                        ],
                        [
                            'value' => 'blueblack',
                            'label' => __('蓝黑', WAYU),
                        ],
                    ],
                ],
                [
                    'id' => 'theme_light_palette',
                    'label' => __('浅色模式主题颜色', WAYU),
                    'type' => 'radio',
                    'sdt' => 'default',
                    'radioType' => 'button',
                    'options' => $palette_options,
                    'tips' => __('柔和绿参考 Soft Green 的米白与橄榄绿风格，浅粉参考 Light Pink 的灰粉与玫粉风格；仅影响浅色模式', WAYU),
                ],
                [
                    'id' => 'theme_palette_s',
                    'label' => __('允许用户选择主题配色', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'tips' => __('开启后前台显示调色板按钮，用户选择会保存一年；关闭后统一使用上方默认配色', WAYU),
                ],
                [
                    'id' => 'theme_mode_s',
                    'label' => __('允许切换主题模式', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                ],
                [
                    'id' => 'nav_blur',
                    'label' => __('导航栏毛玻璃效果', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'html_page_permalink',
                    'label' => __('页面使用.html后缀', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __('更改后需要重新保存<strong>固定链接</strong>', WAYU),
                ],
                [
                    'id' => 'chinese_format',
                    'label' => __('开启中文格式化（文案排版）', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __('参考', WAYU) . "：<a href='https://github.com/sparanoid/chinese-copywriting-guidelines' target='_blank'>https://github.com/sparanoid/chinese-copywriting-guidelines</a>"
                ],
                [
                    'id' => 'on_txt_logo',
                    'label' => __('使用文字LOGO', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'light_logo',
                    'label' => __('日光模式LOGO', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'tips' => __('若不上传则显示文字LOGO，比例：500*125，请尽量选择png无底色图片', WAYU),
                ],
                [
                    'id' => 'dark_logo',
                    'label' => __('暗黑模式LOGO', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'tips' => __('若不上传则显示文字LOGO，比例：500*125，请尽量选择png无底色图片', WAYU),
                ],
                [
                    'id' => 'logo_loop_light',
                    'label' => __('LOGO扫光动画', WAYU),
                    'type' => 'switch',
                    'badge' => ['value' => 'New'],
                    'sdt' => false,
                ],
                [
                    'id' => 'favicon',
                    'label' => __('网站图标', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'tips' => __('比例：32*32，请尽量选择png无底色图片', WAYU),
                ],
                [
                    'id' => 'stop5x_editor',
                    'label' => __('禁用Gutenberg编辑器', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'use_widgets_block',
                    'label' => __('使用区块小工具', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'upload_webp',
                    'label' => __('允许上传webp', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'hide_post_views',
                    'label' => __('隐藏文章浏览量', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'close_post_comment',
                    'label' => __('关闭全站评论功能', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'hide_footer_wp_t',
                    'label' => __('隐藏底部<code>感谢使用WordPress进行创作</code>和左上角标识', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'grey',
                    'label' => __('全站变灰', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'disable_not_admin_user_profile',
                    'label' => __('禁止非管理员访问用户资料页', WAYU),
                    'type' => 'switch',
                    'badge' => ['value' => 'New'],
                    'sdt' => false,
                ],
                [
                    'id' => 'compress_html',
                    'label' => __('将HTML压缩成一行', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'hide_global_sidebar',
                    'label' => __('关闭全局侧边栏显示', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'keep_single_sidebar',
                    'label' => __('关闭全局侧边栏时仍保留文章页侧边栏', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'hide_global_sidebar',
                    'tips' => __('开启后，首页、分类、标签、搜索等归档页隐藏侧边栏，文章页仍显示（单篇文章仍可用「隐藏侧边栏」metabox 覆盖）', WAYU),
                ],
                [
                    'id' => 'close_rest_api',
                    'label' => __('禁止使用', WAYU) . ' REST API',
                    'tips' => __('开启后将禁止匿名访问 REST API；已登录且具备编辑权限的用户仍可使用，以免古腾堡编辑器无法保存特色图等。如使用了<b>小程序</b>等前台 REST 功能，请不要开启此选项', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'close_xmlrpc',
                    'label' => __('禁止使用', WAYU) . ' XML-RPC',
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'disable_timthumb',
                    'label' => __('禁用timthumb缩略图', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('开启后将禁用timthumb缩略图裁剪功能，直接使用原始图片链接', WAYU),
                ],
                [
                    'id' => 'thumbnail_rewrite_open',
                    'label' => __('缩略图伪静态', WAYU),
                    'type' => 'switch',
                    'badge' => ['value' => 'New'],
                    'sdt' => false,
                    'tips' => "⚠️".__('若开启此选项，请自行手动在Nginx配置中添加伪静态规则', WAYU)."：<code>rewrite ^/timthumb/w_([0-9]+)/h_([0-9]+)/q_([0-9]+)/zc_([0-9])/a_([a-z]+)/([0-9A-Za-z_\-]+)\.([0-9a-z]+)$ /wp-content/themes/" . get_template() . "/timthumb.php?w=$1&h=$2&q=$3&zc=$4&a=$5&src=$6;</code>"
                ],
                [
                    'id' => 'thumbnail_allows',
                    'label' => __('缩略图白名单', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'tips' => __("<strong>若使用了其他外链图片须在此处添加外链域名以允许</strong>：一行一个，不要带 <code>http://</code> 或 <code>https://</code> 协议头，例如：<code>blog.example.com</code>", WAYU)
                ],
            ],
        ];
    }
}
