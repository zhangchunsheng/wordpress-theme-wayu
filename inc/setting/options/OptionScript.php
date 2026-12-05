<?php

namespace Wayu\Theme\setting\options;

class OptionScript extends BaseOptionItem
{

    function get_fields(): array
    {
        return [
            'key' => 'script',
            'label' => __('脚本及样式', WAYU),
            'icon' => 'dashicons-shortcode',
            'fields' => [
                [
                    'id' => 'style_color_primary',
                    'label' => __('站点主色调', WAYU),
                    'type' => 'color',
                    'sdt' => '#1c60f3',
                ],
                [
                    'id' => 'block_not_tran',
                    'label' => __('全站区块不透明度', WAYU),
                    'type' => 'slider',
                    'sdt' => 100,
                    'step' => 1,
                    'max' => 100,
                    'tips' => "func:(function(args){
                        return args.h('div',[
                            args.h('span',null,'".__('小于100则会进行透明显示，部分浏览器可能不兼容', WAYU)." '),
                            args.h(args.el.nTag,{type:'primary',size:'small',round:true},'".__("当前不透明度", WAYU)."：'+args.data.block_not_tran+'%')
                        ])
                    })(args)"
                ],
                [
                    'id' => 'tj_code_header',
                    'label' => __('头部流量统计代码', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'tips' => __("用于在页头添加统计代码（PS：若开启无刷新加载，请在标签上加上<code>data-instant</code>属性）", WAYU)
                ],
                [
                    'id' => 'css_code_header',
                    'label' => __('头部自定义全局CSS样式', WAYU),
                    'type' => 'textarea',
                    'placeholder' => __('例如', WAYU).'：#header{background-color:red !important}',
                    'sdt' => '',
                    'tips' => __('用于在页头添加统自定义CSS样式', WAYU)
                ],
                [
                    'id' => 'tj_code_footer',
                    'label' => __('底部流量统计代码', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                ],
                [
                    'id' => 'footer_info',
                    'label' => __('底部页脚信息', WAYU),
                    'type' => 'textarea',
                    'sdt' => 'Copyright Wayu',
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('底部关于我们', WAYU),
                    'open' => wy_is_checked('footer_about_me_open'),
                    'children' => [
                        [
                            'id' => 'footer_about_me_open',
                            'label' => __('启用', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'footer_about_me_title',
                            'label' => __('标题', WAYU),
                            'sdt' => __('关于我们', WAYU),
                        ],
                        [
                            'id' => 'footer_about_me',
                            'label' => __('内容', WAYU),
                            'tips' => __('支持HTML代码', WAYU),
                            'type' => 'textarea',
                            'sdt' => __('<strong>底部关于我们</strong>', WAYU),
                        ],
                    ]
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('底部版权说明', WAYU),
                    'open' => wy_is_checked('footer_copyright_open'),
                    'children' => [
                        [
                            'id' => 'footer_copyright_open',
                            'label' => __('启用', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'footer_copyright_title',
                            'label' => __('标题', WAYU),
                            'sdt' => __('版权说明', WAYU),
                            'tips' => __('若为空则不显示此栏目', WAYU),
                        ],
                        [
                            'id' => 'footer_copyright',
                            'label' => __('内容', WAYU),
                            'tips' => __('支持HTML代码', WAYU),
                            'type' => 'textarea',
                            'sdt' => __('<strong>底部版权说明</strong>', WAYU),
                        ],
                    ]
                ],
                [
                    'id' => 'down_tips',
                    'label' => __('下载说明', WAYU),
                    'type' => 'textarea',
                    'sdt' => __('本站部分资源来自于网络收集，若侵犯了你的隐私或版权，请及时联系我们删除有关信息。', WAYU),
                ],
            ],
        ];
    }
}
