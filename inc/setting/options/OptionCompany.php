<?php

namespace Wayu\Theme\setting\options;

class OptionCompany extends BaseOptionItem
{

    function get_fields(): array
    {
        return [
            'key' => 'company',
            'label' => __('企业布局', WAYU),
            'icon' => 'dashicons-building',
            'fields' => [
                [
                    'id' => 'company_product_title',
                    'label' => __('产品介绍-大标题', WAYU),
                    'sdt' => __('产品介绍', WAYU),
                ],
                [
                    'id' => 'company_products',
                    'label' => __('产品列表', WAYU),
                    'type' => 'dynamic-list',
                    'sdt' => [],
                    'draggable' => true,
                    'dynamicModel' => [
                        ['id' => 'title', 'label' => __('标题', WAYU), 'std' => ''],
                        ['id' => 'img', 'label' => __('图片', WAYU), 'std' => '', 'type' => 'img'],
                        ['id' => 'desc', 'label' => __('描述', WAYU), 'std' => ''],
                        ['id' => 'link', 'label' => __('链接', WAYU), 'std' => ''],
                    ],
                ],
                [
                    'id' => 'company_do_title',
                    'label' => __('做什么-大标题', WAYU),
                    'sdt' => __('做什么', WAYU),
                ],
                [
                    'id' => 'company_dos',
                    'label' => __('做什么-列表', WAYU),
                    'type' => 'dynamic-list',
                    'sdt' => [],
                    'draggable' => true,
                    'dynamicModel' => [
                        ['id' => 'title', 'label' => __('标题', WAYU), 'std' => ''],
                        ['id' => 'icon', 'label' => __('图标', WAYU), 'std' => ''],
                        ['id' => 'desc', 'label' => __('描述', WAYU), 'std' => ''],
                    ],
                ],
                [
                    'id' => 'company_do_img',
                    'label' => __('做什么-左侧展示图', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                ],
                [
                    'id' => 'company_news_open',
                    'label' => __('显示新闻', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'company_news_title',
                    'label' => __('新闻模块标题', WAYU),
                    'sdt' => __('新闻动态', WAYU),
                    'showRefId' => 'company_news_open',
                ],
                [
                    'id' => 'company_news_cid',
                    'label' => __('新闻分类目录', WAYU),
                    'type' => 'select',
                    'sdt' => '',
                    'multiple' => true,
                    'showRefId' => 'company_news_open',
                    'options' => self::get_category(),
                ],
                [
                    'id' => 'company_news_max_num',
                    'label' => __('新闻显示数量', WAYU),
                    'type' => 'number',
                    'sdt' => 4,
                    'showRefId' => 'company_news_open',
                ],
                [
                    'id' => 'company_show_2box',
                    'label' => __('企业两栏CMS分类', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'company_show_2box_id',
                    'label' => __('企业两栏CMS分类项', WAYU),
                    'type' => 'select',
                    'sdt' => '',
                    'multiple' => true,
                    'showRefId' => 'company_show_2box',
                    'options' => self::get_category(),
                ],
                [
                    'id' => 'company_show_2box_num',
                    'label' => __('企业两栏CMS分类每栏显示数量', WAYU),
                    'type' => 'number',
                    'sdt' => 6,
                    'showRefId' => 'company_show_2box',
                ],
            ],
        ];
    }
}
