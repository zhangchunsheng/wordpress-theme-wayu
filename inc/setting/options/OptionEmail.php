<?php

namespace Wayu\Theme\setting\options;

class OptionEmail extends BaseOptionItem{

    function get_fields(): array
    {
        return [
            'key' => 'email',
            'label' => __('SMTP邮件', WAYU),
            'icon'=>'dashicons-email-alt',
            'fields' => [
                [
                    'id' => 'smtp_open',
                    'label' => __('开启SMTP', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'tips'=>__('开启会覆盖WordPress默认配置', WAYU),
                ],
                [
                    'id' => 'smtp_ssl',
                    'label' => __('SMTP加密', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                    'showRefId' => 'smtp_open',
                ],
                [
                    'id' => 'smtp_form',
                    'label' => __('发件人邮箱', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                ],
                [
                    'id' => 'smtp_form_n',
                    'label' => __('发件人名称', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                    'tips'=>__('留空则使用 WordPress 默认发件人名称', WAYU),
                ],
                [
                    'id' => 'smtp_host',
                    'label' => __('SMTP服务器', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                    'tips'=>__('如163邮箱的为：smtp.163.com', WAYU)
                ],
                [
                    'id' => 'smtp_port',
                    'label' => __('SMTP端口', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                ],
                [
                    'id' => 'smtp_u',
                    'label' => __('SMTP账户', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                ],
                [
                    'id' => 'smtp_p',
                    'label' => __('SMTP密码', WAYU),
                    'sdt' => '',
                    'showRefId' => 'smtp_open',
                    'tips'=>__('一般非邮箱账号直接密码，而是对应的平台的POP3/SMTP授权码', WAYU),
                ],
                [
                    'id' => 'smtp_test_mail',
                    'label' => __('发送测试邮件', WAYU),
                    'type' => 'slot',
                    'slot' => 'smtp-test-mail',
                    'showRefId' => 'smtp_open',
                    'tips' => __('测试会使用当前表单中的 SMTP 配置，不会自动保存。测试通过后仍需点击右上角保存配置。', WAYU),
                ],
                [
                    'id' => '-',
                    'type' => 'panel',
                    'label' => __('邮件通知模板', WAYU),
                    'open' => false,
                    'children' => [
                        [
                            'id' => 'email_header_img',
                            'label' => __('邮件头图', WAYU),
                            'type' => 'img',
                            'sdt' => '',
                            'tips' => __('设置邮件通知顶部的头图URL（留空不显示）', WAYU),
                        ],
                        [
                            'id' => 'email_primary_color',
                            'label' => __('邮件主色调', WAYU),
                            'type' => 'text',
                            'sdt' => '#007bff',
                            'tips' => __('邮件头部和链接的颜色，默认为 #007bff', WAYU),
                        ],
                    ]
                ],
            ],
        ];
    }
}
