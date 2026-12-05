<?php

namespace Wayu\Theme\setting\options;

class OptionBasic extends BaseOptionItem
{

    function get_fields(): array
    {
        return [
            'key' => 'basic',
            'label' => __('基础设置', WAYU),
            'icon' => 'dashicons-admin-generic',
            'fields' => [
                [
                    'id' => 'mobile_sidebar_enable',
                    'label' => __('移动端侧边栏启用', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'badge' => ['value' => 'New'],
                    'tips' => __('开启后，移动端将显示侧边栏按钮', WAYU)
                ],
                [
                    'id' => 'basic_img_lazy_s',
                    'label' => __('图片懒加载', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'lazy_placeholder_url',
                    'label' => __('懒加载占位图链接', WAYU),
                    'type' => 'text',
                    'sdt' => '',
                    'tips' => __('自定义懒加载占位图URL（留空使用主题默认占位图）', WAYU),
                ],
                [
                    'id' => 'basic_img_lazy_z',
                    'label' => __('正文图片懒加载', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'basic_img_lazy_a',
                    'label' => __('留言头像懒加载', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'off_img_viewer',
                    'label' => __('禁用正文图片灯箱预览', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'off_code_highlighting',
                    'label' => __('禁用主题代码高亮', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'post_content_indent',
                    'label' => __('正文内容首行缩进', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'link_blank_content',
                    'label' => __('正文内容链接新标签页打开', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'link_go_page',
                    'label' => __('正文内容链接加跳转', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'use_post_menu',
                    'label' => __('正文内容侧边目录菜单生成', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __('勾选此项会在正文目录显示文章目录', WAYU),
                ],
                [
                    'id' => 'use_post_menu_open',
                    'label' => __('目录菜单默认展开', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'showRefId' => 'use_post_menu',
                    'tips' => __('开启后文章目录菜单将默认展开显示', WAYU),
                ],
                [
                    'id' => 'comment_ajax',
                    'label' => __('评论ajax翻页', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'page_ajax_load',
                    'label' => __('页面无刷新加载', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __("新标签页打开的链接除外", WAYU)
                ],
                [
                    'id' => 'async_view',
                    'label' => __('异步浏览量统计', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __('此选项为开启缓存后浏览量不自增问题解决方案', WAYU)
                ],
                [
                    'id' => 'view_dedupe_hours',
                    'label' => __('浏览量去重小时数', WAYU),
                    'type' => 'number',
                    'sdt' => 24,
                    'tips' => __('同一用户在该时间窗口内重复访问不计入阅读量（0为不去重）', WAYU)
                ],
                [
                    'id' => 'page_animate',
                    'label' => __('页面模块载入动画', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'page_link_before_icon',
                    'label' => __('页面内容链接前显示图标', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'cn_sc_tc_toggle',
                    'label' => __('简繁体切换按钮', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('开启后，导航栏将显示简繁体切换按钮', WAYU),
                ],
                [
                    'id' => 'cn_sc_tc_default',
                    'label' => __('默认中文字形', WAYU),
                    'type' => 'radio',
                    'sdt' => 'sc',
                    'radioType' => 'button',
                    'options' => [
                        [
                            'value' => 'sc',
                            'label' => __('简体', WAYU),
                        ],
                        [
                            'value' => 'tc',
                            'label' => __('繁体', WAYU),
                        ],
                    ],
                    'tips' => __('可设定站点默认以简体或繁体显示；开启上方按钮后前台可手动切换', WAYU),
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'open' => wy_is_checked('post_expire_tips_open'),
                    'label' => __('文章超过时效提示', WAYU),
                    'children'=>[
                        [
                            'id' => 'post_expire_tips_open',
                            'label' => __('启用', WAYU),
                            'type' => 'switch',
                            'sdt' => 'false',
                        ],
                        [
                            'id' => 'post_expire_tips_day',
                            'label' => __('大于N天', WAYU),
                            'type' => 'number',
                            'sdt' => 100,
                        ],
                        [
                            'id' => 'post_expire_tips',
                            'label' => __('提示内容', WAYU),
                            'sdt' => __('<i class="fa fa-circle-exclamation me-1"></i>提醒：本文最后更新于{date}，文中所关联的信息可能已发生改变，请知悉！', WAYU),
                            'tips' => __('{date}：文章最后更新时间', WAYU),
                        ],
                    ]
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'open' => true,
                    'label' => __('评论相关', WAYU),
                    'children' => [
                        [
                            'id' => 'comment_level',
                            'label' => __('评论等级', WAYU),
                            'type' => 'switch',
                            'sdt' => 'false',
                        ],
                        [
                            'id' => 'comment_mail_notify',
                            'label' => __('评论回复邮件通知', WAYU),
                            'type' => 'switch',
                            'sdt' => 'false',
                        ],
                        [
                            'id' => 'comment_has_at',
                            'label' => __('评论@功能', WAYU),
                            'type' => 'switch',
                            'sdt' => 'false',
                        ],
                        [
                            'id' => 'comment_author_link_go',
                            'label' => __('评论者网站链接使用跳转页', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                            'tips' => __('开启后评论者填写的网站链接会继续使用主题跳转页；关闭后将直接跳转到评论者网站', WAYU),
                        ],
                        [
                            'id' => 'comment_show_ua',
                            'label' => __('评论显示用户UA', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'comment_show_ip',
                            'label' => __('评论显示IP归属地及运营商', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'comment_dont_show_owner_ip',
                            'label' => __('不显示站长IP归属地及运营商', WAYU),
                            'type' => 'switch',
                            'sdt' => false,
                        ],
                        [
                            'id' => 'comment_duplicate_check',
                            'label' => __('启用重复评论检测', WAYU),
                            'type' => 'switch',
                            'sdt' => false,
                            'tips' => __('开启后将禁止用户发表完全相同的评论内容。关闭后用户可以发送重复的简短回复（如"谢谢"），推荐关闭以提升用户体验', WAYU),
                        ],
                    ]
                ],
                [
                    'id' => 'post_poster_open',
                    'label' => __('文章海报生成', WAYU),
                    'tips' => __('使用此功能如果出现图片无法生成，请检查图片是否符合跨域要求；若站点logo不显示，请将logo上传到媒体库并使用媒体库中的logo链接', WAYU),

                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'page_copy_right',
                    'label' => __('显示正文版权说明', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'page_b_recommend',
                    'label' => __('显示正文底部相关推荐', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'page_b_recommend_num',
                    'label' => __('正文底部相关推荐文章数量', WAYU),
                    'tips' => __('建议是4的倍数，不然会出现空缺位置', WAYU),
                    'type' => 'number',
                    'sdt' => 4,
                ],
                [
                    'id' => 'link_page',
                    'label' => __('友情链接页面', WAYU),
                    'type' => 'select',
                    'options' => self::get_pages(),
                ],
                [
                    'id' => 'index_link_id',
                    'label' => __('首页友情链接目录ID', WAYU),
                    'type' => 'select',
                    'options' => self::get_link_category(),
                ],
                [
                    'id' => 'index_link_order_by',
                    'label' => __('首页友情链接排序字段', WAYU),
                    'tips' => __('根据链接字段进行排序，缺省默认值为ID排序', WAYU),
                    'type' => 'select',
                    'options' => self::get_link_order_by(),
                ],
                [
                    'id' => 'index_link_order',
                    'label' => __('首页友情链接排序顺序', WAYU),
                    'tips' => __('缺省默认值为升序 (ASC)', WAYU),
                    'type' => 'select',
                    'options' => self::get_link_order(),
                ],
                [
                    'id' => 'gravatar_url',
                    'label' => __('Gravatar头像源', WAYU),
                    'type' => 'radio',
                    'sdt' => 'cravatar',
                    'radioType' => 'radio',
                    'options' => [
                        [
                            'value' => 'wp',
                            'label' => __('WordPress默认', WAYU),
                        ],
                        [
                            'value' => 'cn',
                            'label' => __('WordPress国内默认', WAYU),
                        ],
                        [
                            'value' => 'cn_ssl',
                            'label' => __('WordPress国内默认SSL', WAYU),
                        ],
                        [
                            'value' => 'cravatar',
                            'label' => 'Cravatar',
                        ],
                        [
                            'value' => 'v2ex',
                            'label' => 'V2EX',
                        ],
                        [
                            'value' => 'loli',
                            'label' => 'loli.net'
                        ],
                        [
                            'value' => 'custom',
                            'label' => __('自定义', WAYU)
                        ]
                    ],
                ],
                [
                    'id'=>'gravatar_custom_url',
                    'label'=>__('自定义Gravatar源', WAYU),
                    'tips'=>__('例如：',WAYU).'<code>gravatar.example.com</code>',
                    'showRefId'=>'func:(function(args){return args.data.gravatar_url==="custom"})(args)'
                ],
                [
                    'id' => 'post_reward',
                    'label' => __('文章赞赏', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'post_reward_alipay',
                    'label' => __('文章赞赏支付宝二维码', WAYU),
                    'type' => 'img',
                    'showRefId' => 'post_reward',
                    'tips' => __('请选择宽高比例为1:1的图片', WAYU)
                ],
                [
                    'id' => 'post_reward_wx',
                    'label' => __('文章赞赏微信二维码', WAYU),
                    'type' => 'img',
                    'showRefId' => 'post_reward',
                    'tips' => __('请选择宽高比例为1:1的图片', WAYU)
                ],
                [
                    'id' => 'post_foot_qrcode_open',
                    'label' => __('文章正文底部二维码', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips' => __('请选择宽高比例为1:1的图片', WAYU)
                ],
                [
                    'id' => 'post_foot_qrcode_title',
                    'label' => __('文章正文底部二维码标题', WAYU),
                    'sdt' => '',
                    'showRefId' => 'post_foot_qrcode_open',
                ],
                [
                    'id' => 'post_foot_qrcode_img',
                    'label' => __('文章正文底部二维码', WAYU),
                    'type' => 'img',
                    'showRefId' => 'post_foot_qrcode_open',
                ],
                [
                    'id' => 'post_reprint_note',
                    'label' => __('文章转载说明', WAYU),
                    'type' => 'textarea',
                    'sdt' => __('除特殊说明外本站文章皆由CC-4.0协议发布，转载请注明出处。', WAYU),
                ],
                [
                    'id' => 'post_read_time',
                    'label' => __('文章阅读时间', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ]
            ],
        ];
    }
}
