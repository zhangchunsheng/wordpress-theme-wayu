<?php

namespace Wayu\Theme\setting\options;

class OptionValidate extends BaseOptionItem
{

    function get_fields(): array
    {
        return [
            'key' => 'validate',
            'label' => __('验证及防刷', WAYU),
            'icon' => 'dashicons-shield',
            'fields' => [
                [
                    'id' => 'vd_type',
                    'label' => __('验证码类型', WAYU),
                    'type' => 'radio',
                    'sdt' => 'img',
                    'radioType' => 'button',
                    'tips' => __('若使用 Cloudflare Turnstile：到 Cloudflare Dashboard > Turnstile 创建站点，填写 Site Key / Secret Key，验证码类型选择 Cloudflare Turnstile，并开启「启用评论验证」或「启用后台注册验证」。站点域名需加入 Turnstile 允许主机。', WAYU),
                    'options' => [
                        [
                            'value' => 'img',
                            'label' => __('图形验证码', WAYU),
                        ],
                        [
                            'value' => 'gt',
                            'label' => __('极验验证码', WAYU),
                        ],
                        [
                            'value' => 'turnstile',
                            'label' => 'Cloudflare Turnstile',
                        ],
                    ],
                ],
                [
                    'id' => 'vd_comment',
                    'label' => __('启用评论验证', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'vd_register',
                    'label' => __('启用后台注册验证', WAYU),
                    'type' => 'switch',
                    'tips' => __('开启后，WordPress后台注册页面将显示验证码（支持图形验证码和Turnstile）', WAYU),
                    'sdt' => false,
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('极验验证码', WAYU),
                    'open' => true,
                    'children' => [
                        [
                            'id' => 'vd_gt_id',
                            'label' => __('极验验证ID', WAYU),
                            'sdt' => ''
                        ],
                        [
                            'id' => 'vd_gt_key',
                            'label' => __('极验验证Key', WAYU),
                            'sdt' => ''
                        ]
                    ]
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => 'Cloudflare Turnstile',
                    'open' => true,
                    'tips' => __('到 Cloudflare Dashboard > Turnstile 创建站点，填写 Site Key / Secret Key，验证码类型选择 Cloudflare Turnstile，并开启「启用评论验证」或「启用后台注册验证」。站点域名需加入 Turnstile 允许主机。', WAYU),
                    'children' => [
                        [
                            'id' => 'vd_turnstile_site_key',
                            'label' => __('Turnstile Site Key', WAYU),
                            'sdt' => '',
                            'tips' => __('在 Cloudflare Dashboard > Turnstile 中创建站点后获取', WAYU),
                        ],
                        [
                            'id' => 'vd_turnstile_secret_key',
                            'label' => __('Turnstile Secret Key', WAYU),
                            'sdt' => '',
                            'tips' => __('在 Cloudflare Dashboard > Turnstile 中创建站点后获取，请妥善保管', WAYU),
                        ]
                    ]
                ],
                [
                    'id' => 'vd_comment_need_chinese',
                    'label' => __('评论内容中必须含有中文字符', WAYU),
                    'type' => 'switch',
                    'tips' => __('开启后，评论中必须含有至少1个中文字符，否则将会被拦截', WAYU),
                    'sdt' => false,
                ],
                [
                    'id' => 'vd_kwd_access_reject',
                    'label' => __('恶意统计关键字访问屏蔽', WAYU),
                    'type' => 'switch',
                    'tips' => __('开启后，将会使含有指定关键字的query参数请求得到403拒绝访问，防止站点统计的恶意刷量', WAYU),
                    'sdt' => false,
                ],
                [
                    'id' => 'vd_kwd_access_reject_list',
                    'label' => __('恶意统计关键字访问屏蔽参数', WAYU),
                    'tips' => __('多个之间使用半角<code>,</code>进行分隔', WAYU),
                    'sdt' => 'wd,str',
                ],
            ],
        ];
    }
}
