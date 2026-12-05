<?php

namespace Wayu\Theme\setting\options;

class OptionCarousel extends BaseOptionItem
{

    public static function getCarouselIndexArgs($encode = true)
    {
        $args = [
            'navigation' => [
                'nextEl' => '.index-banner-swiper .swiper-button-next',
                'prevEl' => '.index-banner-swiper .swiper-button-prev',
            ],
            'pagination' => [
                'el' => '.index-banner-swiper .swiper-pagination',
                'clickable' => true,
                'dynamicBullets' => true,
            ],
        ];
        if (!empty(wy_get_option('index_carousel_switch_effect'))) {
            $args['effect'] = wy_get_option('index_carousel_switch_effect');
        }
        if (wy_is_checked('index_carousel_mousewheel')) {
            $args['mousewheel'] = ['invert' => true];
        }
        $speed = wy_get_option('index_carousel_autoplay_speed');
        if ($speed && $speed > 0) {
            $args['autoplay'] = ['delay' => $speed, 'disableOnInteraction' => false];
        }
        if (wy_is_checked('index_carousel_loop')) {
            $args['loop'] = true;
        }
        return $encode ? json_encode($args) : $args;
    }

    function get_fields(): array
    {
        return [
            'key' => 'carousel',
            'label' => __('幻灯与公告', WAYU),
            'icon' => 'dashicons-format-gallery',
            'fields' => [
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('首页幻灯片', WAYU),
                    'open' => wy_is_checked('index_carousel'),
                    'children' => [
                        [
                            'id' => '-',
                            'type' => 'info',
                            'tips' => __('说明：幻灯片尺寸建议统一为2:1的比例，例如800*400，另外所有的幻灯片尺寸必须完全一致，否则会出现高度不一的情况！', WAYU),
                        ],
                        [
                            'id' => 'index_carousel',
                            'label' => __('启用', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'index_carousel_mousewheel',
                            'label' => __('鼠标滚轮切换', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'index_carousel_hide_title',
                            'label' => __('隐藏标题', WAYU),
                            'type' => 'switch',
                            'sdt' => false,
                        ],
                        [
                            'id' => 'index_carousel_loop',
                            'label' => __('循环播放', WAYU),
                            'type' => 'switch',
                            'sdt' => true,
                        ],
                        [
                            'id' => 'index_carousel_autoplay_speed',
                            'label' => __('自动播放速度（毫秒）', WAYU),
                            'tips' => __('0为不自动播放', WAYU),
                            'type' => 'number',
                            'sdt' => 3000,
                        ],
                        [
                            'id' => 'index_carousel_switch_effect',
                            'label' => __('切换效果', WAYU),
                            'type' => 'select',
                            'sdt' => '',
                            'options' => [
                                ['label' => __('默认', WAYU), 'value' => ''],
                                ['label' => __('淡入淡出', WAYU), 'value' => 'fade'],
                                ['label' => __('立方体', WAYU), 'value' => 'cube'],
                                ['label' => __('快速翻转', WAYU), 'value' => 'flip'],
                                ['label' => __('覆盖流', WAYU), 'value' => 'coverflow'],
                                ['label' => __('卡片', WAYU), 'value' => 'cards']
                            ]
                        ],
                        [
                            'id' => 'index_carousel_list',
                            'label' => __('幻灯片列表', WAYU),
                            'type' => 'dynamic-list',
                            'sdt' => [],
                            'draggable' => true,
                            'dynamicModel' => [
                                ['id' => 'title', 'label' => __('幻灯标题', WAYU), 'std' => ''],
                                ['id' => 'img', 'label' => __('幻灯图片', WAYU), 'std' => '', 'type' => 'img', 'tips' => __('建议尺寸2:1，所有图片大小必须一致', WAYU)],
                                ['id' => 'link', 'label' => __('指向链接', WAYU), 'std' => ''],
                                ['id' => 'blank', 'label' => __('新标签打开', WAYU), 'std' => false, 'type' => 'switch'],
                                ['id' => 'hide', 'label' => __('隐藏', WAYU), 'type' => 'switch', 'sdt' => false, 'tips' => __('隐藏后将不会显示', WAYU)],
                            ],
                        ],
                    ]
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('全局公告', WAYU),
                    'open' => wy_is_checked('global_notice'),
                    'children' => [
                        [
                            'id' => 'global_notice',
                            'label' => __('启用', WAYU),
                            'type' => 'switch',
                            'sdt' => false,
                        ],
                        [
                            'id' => 'global_notice_autoplay_speed',
                            'label' => __('自动播放速度（毫秒）', WAYU),
                            'tips' => __('0为不自动播放', WAYU),
                            'type' => 'number',
                            'sdt' => 3000,
                        ],
                        [
                            'id' => 'global_notice_list',
                            'label' => __('公告列表', WAYU),
                            'type' => 'dynamic-list',
                            'sdt' => [],
                            'draggable' => true,
                            'dynamicModel' => [
                                ['id' => 'title', 'label' => __('公告标题(支持HTML)', WAYU), 'type' => 'textarea', 'std' => ''],
                                ['id' => 'link', 'label' => __('指向链接(可空)', WAYU), 'std' => ''],
                                ['id' => 'icon', 'label' => __('图标class(可空)', WAYU), 'std' => ''],
                                ['id' => 'hide', 'label' => __('隐藏', WAYU), 'type' => 'switch', 'sdt' => false, 'tips' => __('隐藏后将不会显示', WAYU)],
                            ],
                        ],
                    ]
                ]
            ],
        ];
    }
}
