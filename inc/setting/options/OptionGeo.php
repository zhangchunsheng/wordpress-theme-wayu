<?php

namespace Wayu\Theme\setting\options;

class OptionGeo extends BaseOptionItem
{
    function get_fields(): array
    {
        return [
            'key' => 'geo',
            'label' => __('GEO生成式优化', WAYU),
            'icon' => 'dashicons-rest-api',
            'fields' => [
                [
                    'id' => 'geo_open',
                    'label' => __('开启 GEO', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('生成式引擎优化：提供真实摘要、实体、引用、结构化数据及 AI 爬虫配置', WAYU),
                ],
                [
                    'id' => 'geo_schema_open',
                    'label' => __('输出 GEO 结构化数据', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'geo_open',
                    'tips' => __('输出 Article/WebSite JSON-LD；检测到常见 SEO 插件时自动跳过，避免重复', WAYU),
                ],
                [
                    'id' => 'geo_summary_open',
                    'label' => __('在正文前显示内容摘要与实体', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'geo_open',
                    'tips' => __('文章编辑页可填写 GEO 摘要和核心实体；可见内容与结构化数据保持一致', WAYU),
                ],
                [
                    'id' => 'geo_publisher',
                    'label' => __('内容发布方名称', WAYU),
                    'sdt' => '',
                    'showRefId' => 'geo_open',
                    'tips' => __('留空使用网站名称', WAYU),
                ],
                [
                    'id' => 'geo_publisher_logo',
                    'label' => __('发布方 Logo URL', WAYU),
                    'sdt' => '',
                    'showRefId' => 'geo_open',
                    'tips' => __('留空使用站点图标，建议使用清晰且可公开访问的图片', WAYU),
                ],
                [
                    'id' => 'geo_site_topics',
                    'label' => __('网站核心主题', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'showRefId' => 'geo_open',
                    'tips' => __('每行一个主题，仅填写网站真实涉及的领域', WAYU),
                ],
                [
                    'id' => 'geo_ai_training',
                    'label' => __('AI 训练爬虫', WAYU),
                    'type' => 'radio',
                    'sdt' => 'default',
                    'showRefId' => 'geo_open',
                    'options' => [
                        ['label' => __('遵循现有规则', WAYU), 'value' => 'default'],
                        ['label' => __('明确允许', WAYU), 'value' => 'allow'],
                        ['label' => __('禁止抓取', WAYU), 'value' => 'disallow'],
                    ],
                    'tips' => __('包括 GPTBot、ClaudeBot、CCBot、Google-Extended 等；仅表达抓取意愿', WAYU),
                ],
                [
                    'id' => 'geo_ai_search',
                    'label' => __('AI 搜索与用户触发爬虫', WAYU),
                    'type' => 'radio',
                    'sdt' => 'default',
                    'showRefId' => 'geo_open',
                    'options' => [
                        ['label' => __('遵循现有规则', WAYU), 'value' => 'default'],
                        ['label' => __('明确允许', WAYU), 'value' => 'allow'],
                        ['label' => __('禁止抓取', WAYU), 'value' => 'disallow'],
                    ],
                    'tips' => __('包括 OAI-SearchBot、ChatGPT-User、Claude-User、PerplexityBot 等', WAYU),
                ],
                [
                    'id' => 'geo_llms_open',
                    'label' => __('启用 llms.txt（实验性）', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'geo_open',
                    'tips' => __('需先开启 GEO 生成式优化。通过 /llms.txt 提供站点简介、核心主题和有限数量的公开文章链接，不镜像全文；若 Nginx 直接返回 404，请添加 location = /llms.txt { rewrite ^ /index.php?wayu_llms=1 last; } 并重载 Nginx', WAYU),
                ],
                [
                    'id' => 'geo_llms_description',
                    'label' => __('llms.txt 补充说明', WAYU),
                    'type' => 'textarea',
                    'sdt' => '',
                    'showRefId' => 'geo_llms_open',
                    'tips' => __('可填写内容范围、引用要求或联系方式，留空使用网站描述', WAYU),
                ],
                [
                    'id' => 'geo_llms_posts',
                    'label' => __('llms.txt 收录文章数量', WAYU),
                    'type' => 'number',
                    'sdt' => 10,
                    'showRefId' => 'geo_llms_open',
                    'tips' => __('0–20，按发布时间列出最新公开文章', WAYU),
                ],
            ],
        ];
    }
}
