<?php

use Wayu\Theme\classes\meta\WayuAbsMeta;

WayuAbsMeta::newPostMeta('wy-post-seo', [
    'title' => __('SEO设置', WAYU),
    'options' => [
        array(
            "id" => "seo_keywords",
            "title" => __("自定义SEO关键词", WAYU),
            'desc' => __('多个关键词之间使用", "分隔，默认为设置的标签', WAYU),
            "type" => "text"
        ),
        array(
            "id" => "seo_desc",
            "title" => __("自定义SEO描述", WAYU),
            'desc' => __('默认为文章前150个字符（推荐不超过150个字符）', WAYU),
            "type" => "text"
        )
    ]
]);

WayuAbsMeta::newPostMeta('wy-post-basic', [
    'title' => __('基本设置', WAYU),
    'options' => [
        array(
            "id" => "hide_side",
            "title" => __("隐藏侧边栏", WAYU),
            "type" => "checkbox"
        ),
        array(
            "id" => "author_cat_comment",
            "title" => __("评论仅对作者可见", WAYU),
            "type" => "checkbox"
        ),
        array(
            "id" => "sticky_in_category",
            "title" => __("在所属分类中置顶", WAYU),
            "desc" => __("开启后该文章将在其所属分类页面中置顶显示", WAYU),
            "type" => "checkbox"
        ),
        array(
            "id" => "origin_author",
            "title" => __("文章出处名称", WAYU),
            "desc" => __("若非原创则填写此值，包括其下一栏", WAYU),
            "type" => "text"
        ),
        array(
            "id" => "origin_url",
            "title" => __("文章出处链接", WAYU),
            "type" => "text"
        )
    ]
]);

function wy_page_meta_basic()
{
    $link_cats = get_all_category_id_row('link_category');
    WayuAbsMeta::newPostMeta('wy-page-basic', [
        'title' => __('基本设置', WAYU),
        'post_type' => 'page',
        'options' => [
            array(
                "id" => "hide_side",
                "title" => __("隐藏侧边栏", WAYU),
                "type" => "checkbox"
            ),
            array(
                "id" => "author_cat_comment",
                "title" => __("评论仅对作者可见", WAYU),
                "type" => "checkbox"
            ),
            array(
                "id" => "use_theme_link_forward",
                "std" => "0",
                "title" => __("内部链接使用主题链接跳转页", WAYU),
                "type" => "checkbox"
            ),
            array(
                "id" => "page_links_id",
                "std" => "",
                "title" => __("链接显示分类目录ID列表", WAYU),
                'desc' => __("（仅为<b>友情链接</b>及<b>网址导航</b>模板时有效，为空则不显示，可多选）", WAYU),
                "type" => "select",
                'multiple' => true,
                "options" => $link_cats
            ),
            array(
                "id" => "page_books_id",
                "std" => "",
                "title" => __("书籍显示分类目录ID列表", WAYU),
                "desc" => __("（仅为<b>书籍推荐</b>模板时有效，为空则不显示，可多选）", WAYU),
                "type" => "select",
                'multiple' => true,
                "options" => $link_cats
            )
        ]
    ]);
}

wy_page_meta_basic();
