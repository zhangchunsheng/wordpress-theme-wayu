<?php

namespace Wayu\Theme\setting\options;

class OptionSeo extends BaseOptionItem{

    function get_fields(): array
    {
        return [
            'key' => 'seo',
            'label' => __('SEO搜索优化', WAYU),
            'icon'=>'dashicons-google',
            'fields' => [
                [
                    'id' => 'seo_open',
                    'label' => __('开启SEO', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'tips'=>__('若您正在使用其它的SEO插件，请取消勾选', WAYU),
                ],
                [
                    'id' => 'web_title',
                    'label' => __('网站标题', WAYU),
                    'sdt' => '',
                    'showRefId' => 'seo_open',
                ],
                [
                    'id' => 'web_title_2',
                    'label' => __('网站副标题', WAYU),
                    'sdt' => '',
                    'showRefId' => 'seo_open',
                ],
                [
                    'id' => 'title_conn',
                    'label' => __('标题连接符', WAYU),
                    'sdt' => '-',
                    'showRefId' => 'seo_open',
                    'tips'=>__('Title连接符号，例如 "-"、"|"', WAYU),
                ],
                [
                    'id' => 'description',
                    'label' => __('网站描述', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'showRefId' => 'seo_open',
                ],
                [
                    'id' => 'keyword',
                    'label' => __('网站关键词', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'showRefId' => 'seo_open',
                ],
                [
                    'id' => 'seo_social_open',
                    'label' => __('输出 Open Graph 与 Twitter Card', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'seo_open',
                    'tips' => __('用于社交分享预览，第三方 SEO 插件启用时自动停用', WAYU),
                ],
                [
                    'id' => 'seo_noindex_search',
                    'label' => __('搜索页禁止索引', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'seo_open',
                    'tips' => __('为搜索结果页输出 noindex,follow，减少重复内容', WAYU),
                ],
                [
                    'id' => 'no_category',
                    'label' => __('不显示分类链接中的<code>category</code>', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'open_baidu_submit',
                    'label' => __('发布文章主动推送至百度', WAYU),
                    'type' => 'switch',
                    'sdt' => 'false',
                ],
                [
                    'id' => 'baidu_submit_url',
                    'label' => __('百度推送接口地址', WAYU),
                    'sdt' => '',
                    'showRefId' => 'open_baidu_submit',
                    'tips'=>__('百度推送接口地址，如：', WAYU)."http://data.zz.baidu.com/urls?site=https://xxx.com&token=XXXXXX"
                ],
            ],
        ];
    }
}
