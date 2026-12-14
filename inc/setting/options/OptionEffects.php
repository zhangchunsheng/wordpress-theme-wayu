<?php

namespace Wayu\Theme\setting\options;

class OptionEffects extends BaseOptionItem
{
    function get_fields(): array
    {
        return [
            'key' => 'effects',
            'label' => __('页面效果', WAYU),
            'icon' => 'dashicons-art',
            'fields' => [
                [
                    'id' => 'effects_music_open',
                    'label' => __('启用背景音乐', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('使用 assets/music/徐州味道.mp3；浏览器可能要求首次交互后才能播放', WAYU),
                ],
                [
                    'id' => 'effects_music_url',
                    'label' => __('自定义音乐地址', WAYU),
                    'sdt' => '',
                    'showRefId' => 'effects_music_open',
                    'tips' => __('留空使用《徐州味道.mp3》，支持 HTTP/HTTPS 或站内绝对路径', WAYU),
                ],
                [
                    'id' => 'effects_music_volume',
                    'label' => __('音乐音量', WAYU),
                    'type' => 'number',
                    'sdt' => 0.5,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('0–1', WAYU),
                ],
                [
                    'id' => 'effects_music_loop',
                    'label' => __('循环播放', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                ],
                [
                    'id' => 'effects_music_autoplay',
                    'label' => __('首次交互后自动播放', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('关闭后仅在用户点击音乐按钮时播放', WAYU),
                ],
                [
                    'id' => 'effects_music_button',
                    'label' => __('显示播放/暂停按钮', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                ],
                [
                    'id' => 'effects_animation_open',
                    'label' => __('启用页面进入动画', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('为文章卡片、正文和侧边栏增加进入与菜单悬浮动画，尊重减少动态效果设置', WAYU),
                ],
                [
                    'id' => 'effects_animation_type',
                    'label' => __('进入动画样式', WAYU),
                    'type' => 'radio',
                    'sdt' => 'fade-up',
                    'showRefId' => 'effects_animation_open',
                    'options' => [
                        ['label' => __('上浮淡入', WAYU), 'value' => 'fade-up'],
                        ['label' => __('侧向淡入', WAYU), 'value' => 'fade-side'],
                        ['label' => __('轻微缩放', WAYU), 'value' => 'zoom-in'],
                    ],
                ],
                [
                    'id' => 'effects_menu_image_open',
                    'label' => __('启用菜单装饰图片', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_menu_image_url',
                    'label' => __('菜单装饰图片', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'showRefId' => 'effects_menu_image_open',
                    'tips' => __('建议使用透明背景 PNG/WebP，移动端自动隐藏', WAYU),
                ],
                [
                    'id' => 'effects_menu_image_height',
                    'label' => __('菜单图片高度', WAYU),
                    'type' => 'number',
                    'sdt' => 48,
                    'showRefId' => 'effects_menu_image_open',
                    'tips' => __('16–100 px', WAYU),
                ],
                [
                    'id' => 'effects_menu_image_position',
                    'label' => __('菜单图片位置', WAYU),
                    'type' => 'radio',
                    'sdt' => 'right',
                    'showRefId' => 'effects_menu_image_open',
                    'options' => [
                        ['label' => __('左侧', WAYU), 'value' => 'left'],
                        ['label' => __('右侧', WAYU), 'value' => 'right'],
                    ],
                ],
                [
                    'id' => 'effects_cursor_open',
                    'label' => __('启用自定义鼠标图片', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_cursor_url',
                    'label' => __('鼠标图片', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'showRefId' => 'effects_cursor_open',
                    'tips' => __('建议使用不超过 32×32 的透明 PNG，浏览器是否支持取决于图片格式和大小', WAYU),
                ],
                [
                    'id' => 'effects_snow_open',
                    'label' => __('启用下雪效果', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_snow_density',
                    'label' => __('雪花密度', WAYU),
                    'type' => 'number',
                    'sdt' => 80,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('10–300，数值越大同屏雪花越多', WAYU),
                ],
                [
                    'id' => 'effects_snow_speed',
                    'label' => __('下落速度', WAYU),
                    'type' => 'number',
                    'sdt' => 1,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('0.2–3 倍', WAYU),
                ],
                [
                    'id' => 'effects_snow_accumulate',
                    'label' => __('屏幕底部累积积雪', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_open',
                ],
                [
                    'id' => 'effects_snow_max_depth',
                    'label' => __('最大积雪厚度', WAYU),
                    'type' => 'number',
                    'sdt' => 64,
                    'showRefId' => 'effects_snow_accumulate',
                    'tips' => __('10–120 px', WAYU),
                ],
                [
                    'id' => 'effects_snow_clear',
                    'label' => __('显示一键清雪按钮', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_accumulate',
                ],
                [
                    'id' => 'effects_snow_mobile',
                    'label' => __('移动端显示下雪', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'effects_snow_open',
                ],
                [
                    'id' => 'effects_respect_reduced_motion',
                    'label' => __('尊重减少动态效果设置', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('系统开启减少动态效果时停用雪花动画', WAYU),
                ],
            ],
        ];
    }
}
