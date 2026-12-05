<?php

namespace Wayu\Theme\setting\options;

class OptionExtend extends BaseOptionItem
{

    function get_fields(): array
    {
        return [
            'key' => 'extend',
            'label' => __('扩展及兼容', WAYU),
            'icon' => 'dashicons-admin-plugins',
            'fields' => [
                [
                    'id' => 'office_mp_support',
                    'label' => __('Wayu官方小程序支持', WAYU),
                    'type' => 'switch',
                    'value' => defined('WAYU_MP_VERSION'),
                    'tips' => __('Wayu官方小程序支持，此选项安装小程序插件后会自动开启，如需关闭请在小程序插件中关闭', WAYU) . " （<a target='_blank' href='https://github.com/zhangchunsheng/wordpress-theme-wayu'>" . __('了解小程序?', WAYU) . "</a>）",
                    'disabled' => true,
                    'badge' => ['value' => '🔥 ' . __('热门 & 推荐', WAYU)]
                ],
                [
                    'id' => 'user_center',
                    'label' => __('用户中心', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'badge' => ['value' => 'New'],
                    'tips' => __('关闭后主题用户中心 /uc 将不可访问，已登录用户将进入 WordPress 个人资料/后台。前台登录按钮还需在「登录与授权」中开启「快捷登录」，评论区在需要登录时也会显示登录入口。使用前请先配置 WordPress 伪静态规则：', WAYU) . '<code>try_files $uri $uri/ /index.php?$args</code>'
                ],
                [
                    'id' => 'user_center_entry',
                    'label' => __('用户中心入口', WAYU),
                    'type' => 'select',
                    'sdt' => '',
                    'options' => [
                        ['value' => 'theme', 'label' => __('主题用户中心', WAYU)],
                        ['value' => 'wp', 'label' => __('WordPress个人资料', WAYU)],
                        ['value' => 'erphp', 'label' => __('ErphpDown用户中心', WAYU)],
                    ],
                    'tips' => __('仅在开启「用户中心」后生效；关闭「用户中心」后主题 /uc 不可用，登录用户将进入 WordPress 个人资料/后台。未设置时默认使用主题用户中心。', WAYU)
                ],
                [
                    'id' => 'erphpdown_user_center_url',
                    'label' => __('ErphpDown用户中心URL', WAYU),
                    'type' => 'text',
                    'sdt' => '/erphpdown/user',
                    'showRefId' => 'func:(function(args){return args.data.user_center_entry==="erphp"})(args)',
                    'tips' => __('ErphpDown 用户中心地址，可填写完整URL或站内路径', WAYU)
                ],
                [
                    'id' => 'strawberry_icon',
                    'label' => __('Strawberry图标库', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('开启之后会在前台加载Strawberry图标库支持', WAYU)
                ],
                [
                    'id' => 'dplayer',
                    'label' => 'DPlayer' . ' ' . __('支持', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('开启之后会在前台加载DPlayer支持', WAYU)
                ],
            ],
        ];
    }
}
