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
                    'label' => __('启用中文对话与提示', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'live2d_open',
                    'tips' => __('使用下方中文内容，不请求第三方一言 API', WAYU),
                ],
                [
                    'id' => 'live2d_loading_text',
                    'label' => __('加载提示', WAYU),
                    'sdt' => '正在召唤蛙鱼，请稍候…',
                    'showRefId' => 'live2d_dialog',
                    'tips' => __('模型初始化期间显示，留空则不显示加载提示', WAYU),
                ],
                [
                    'id' => 'live2d_welcome_messages',
                    'label' => __('中文欢迎语', WAYU),
                    'type' => 'textarea',
                    'sdt' => "你好呀，我是蛙鱼，欢迎来到我的博客！\n今天也要保持好心情哦！\n想找什么内容？从搜索开始吧。",
                    'showRefId' => 'live2d_dialog',
                    'tips' => __('每行一条，初始化后随机显示；最多 10 条，每条 120 字', WAYU),
                ],
                [
                    'id' => 'live2d_tap_messages',
                    'label' => __('点击随机回复', WAYU),
                    'type' => 'textarea',
                    'sdt' => "嘻嘻，再点我就要害羞啦！\n别忘了看看最新文章哦！\n愿你今天有所收获！",
                    'showRefId' => 'live2d_dialog',
                    'tips' => __('每行一条，点击模型时随机显示；留空则关闭点击回复', WAYU),
                ],
                [
                    'id' => 'live2d_dialog_duration',
                    'label' => __('对话显示时长', WAYU),
                    'type' => 'number',
                    'sdt' => 5000,
                    'showRefId' => 'live2d_dialog',
                    'tips' => __('2000–15000 毫秒', WAYU),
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
