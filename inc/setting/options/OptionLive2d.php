<?php

namespace Wayu\Theme\setting\options;

class OptionLive2d extends BaseOptionItem
{
    function get_fields(): array
    {
        return [
            'key' => 'live2d',
            'label' => __('Live2D 看板娘', WAYU),
            'icon' => 'dashicons-format-image',
            'fields' => [
                [
                    'id' => 'live2d_open',
                    'label' => __('启用 Live2D', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('默认使用随主题打包的 Shizuku 模型，无需第三方 CDN；启用后才加载前台资源', WAYU),
                ],
                [
                    'id' => 'live2d_model_url',
                    'label' => __('模型 JSON 地址', WAYU),
                    'sdt' => '',
                    'showRefId' => 'live2d_open',
                    'tips' => __('留空使用内置模型；支持 HTTP/HTTPS 或站内绝对路径，需确保模型引用的纹理和动作文件可访问', WAYU),
                ],
                [
                    'id' => 'live2d_position',
                    'label' => __('显示位置', WAYU),
                    'type' => 'radio',
                    'sdt' => 'right',
                    'showRefId' => 'live2d_open',
                    'options' => [
                        ['label' => __('右下角', WAYU), 'value' => 'right'],
                        ['label' => __('左下角', WAYU), 'value' => 'left'],
                    ],
                ],
                [
                    'id' => 'live2d_width',
                    'label' => __('画布宽度', WAYU),
                    'type' => 'number',
                    'sdt' => 200,
                    'showRefId' => 'live2d_open',
                    'tips' => __('80–500 px', WAYU),
                ],
                [
                    'id' => 'live2d_height',
                    'label' => __('画布高度', WAYU),
                    'type' => 'number',
                    'sdt' => 400,
                    'showRefId' => 'live2d_open',
                    'tips' => __('120–800 px', WAYU),
                ],
                [
                    'id' => 'live2d_h_offset',
                    'label' => __('水平偏移', WAYU),
                    'type' => 'number',
                    'sdt' => 0,
                    'showRefId' => 'live2d_open',
                    'tips' => __('-500–500 px，负值向屏幕内侧移动', WAYU),
                ],
                [
                    'id' => 'live2d_v_offset',
                    'label' => __('垂直偏移', WAYU),
                    'type' => 'number',
                    'sdt' => -20,
                    'showRefId' => 'live2d_open',
                    'tips' => __('-500–500 px', WAYU),
                ],
                [
                    'id' => 'live2d_scale',
                    'label' => __('模型缩放', WAYU),
                    'type' => 'number',
                    'sdt' => 1,
                    'showRefId' => 'live2d_open',
                    'tips' => __('0.5–3，建议保持默认值 1', WAYU),
                ],
                [
                    'id' => 'live2d_opacity',
                    'label' => __('透明度', WAYU),
                    'type' => 'number',
                    'sdt' => 0.9,
                    'showRefId' => 'live2d_open',
                    'tips' => __('0.1–1，1 为不透明', WAYU),
                ],
                [
                    'id' => 'live2d_z_index',
                    'label' => __('显示层级', WAYU),
                    'type' => 'number',
                    'sdt' => 998,
                    'showRefId' => 'live2d_open',
                    'tips' => __('1–9999；如遮挡其他组件可适当调低', WAYU),
                ],
                [
                    'id' => 'live2d_mobile_show',
                    'label' => __('移动端显示', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'live2d_open',
                    'tips' => __('默认在移动端停用，以减少遮挡和性能消耗', WAYU),
                ],
                [
                    'id' => 'live2d_mobile_scale',
                    'label' => __('移动端缩放', WAYU),
                    'type' => 'number',
                    'sdt' => 0.8,
                    'showRefId' => 'live2d_mobile_show',
                    'tips' => __('0.5–1.5', WAYU),
                ],
                [
                    'id' => 'live2d_dialog',
                    'label' => __('显示人物对话框', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'live2d_open',
                    'tips' => __('仅使用运行库内置交互，不请求第三方一言 API', WAYU),
                ],
                [
                    'id' => 'live2d_respect_reduced_motion',
                    'label' => __('尊重减少动态效果设置', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'live2d_open',
                    'tips' => __('用户操作系统开启“减少动态效果”时不初始化 Live2D', WAYU),
                ],
            ],
        ];
    }
}
