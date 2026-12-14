<?php

/**
 * Detect popular SEO plugins so the theme does not emit duplicate metadata.
 */
function wy_seo_external_plugin_active()
{
    $active = defined('THE_SEO_FRAMEWORK_VERSION')
        || defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || defined('SEOPRESS_VERSION');
    return (bool)apply_filters('wy_seo_external_plugin_active', $active);
}

function wy_seo_is_enabled()
{
    return wy_is_checked('seo_open', true) && !wy_seo_external_plugin_active();
}

function wy_seo_clean_text($text, $limit = 0)
{
    if (!is_scalar($text)) {
        return '';
    }
    $text = strip_shortcodes((string)$text);
    $text = html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if ($limit > 0 && function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
        $text = rtrim(mb_substr($text, 0, $limit, 'UTF-8')) . '…';
    } elseif ($limit > 0 && !function_exists('mb_strlen') && strlen($text) > $limit) {
        $text = rtrim(substr($text, 0, $limit)) . '…';
    }
    return $text;
}

function wy_seo_paginate_archive_url($url, $paged = null)
{
    $paged = $paged === null ? max(1, (int)get_query_var('paged', 1)) : max(1, (int)$paged);
    if ($paged <= 1 || !$url) {
        return $url;
    }
    if (get_option('permalink_structure')) {
        return trailingslashit($url) . 'page/' . $paged . '/';
    }
    return add_query_arg('paged', $paged, $url);
}

function wy_seo_canonical_url()
{
    if (is_404()) {
        return '';
    }

    $paged = max(1, (int)get_query_var('paged', 1));
    if (is_front_page()) {
        $page_id = (int)get_option('page_on_front');
        return wy_seo_paginate_archive_url($page_id ? get_permalink($page_id) : home_url('/'), $paged);
    }
    if (is_home()) {
        $page_id = (int)get_option('page_for_posts');
        return wy_seo_paginate_archive_url($page_id ? get_permalink($page_id) : home_url('/'), $paged);
    }
    if (is_singular()) {
        $post_id = get_queried_object_id();
        $url = get_permalink($post_id);
        $page = max(1, (int)get_query_var('page', 1));
        if ($page > 1) {
            $url = get_option('permalink_structure')
                ? trailingslashit($url) . $page . '/'
                : add_query_arg('page', $page, $url);
        }
        return $url;
    }
    if (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) {
            $url = get_term_link($term);
            return is_wp_error($url) ? '' : wy_seo_paginate_archive_url($url, $paged);
        }
        return '';
    }
    if (is_author()) {
        return wy_seo_paginate_archive_url(get_author_posts_url(get_queried_object_id()), $paged);
    }
    if (is_search()) {
        return wy_seo_paginate_archive_url(get_search_link(), $paged);
    }
    if (is_year()) {
        return wy_seo_paginate_archive_url(get_year_link(get_query_var('year')), $paged);
    }
    if (is_month()) {
        return wy_seo_paginate_archive_url(get_month_link(get_query_var('year'), get_query_var('monthnum')), $paged);
    }
    if (is_day()) {
        return wy_seo_paginate_archive_url(get_day_link(get_query_var('year'), get_query_var('monthnum'), get_query_var('day')), $paged);
    }
    if (is_post_type_archive()) {
        return wy_seo_paginate_archive_url(get_post_type_archive_link(get_query_var('post_type')), $paged);
    }
    return '';
}

function wy_seo_description()
{
    if (is_singular()) {
        $post = get_post(get_queried_object_id());
        if (!$post) {
            return '';
        }
        $custom = get_post_meta($post->ID, 'seo_desc', true);
        if (trim((string)$custom) !== '') {
            return wy_seo_clean_text($custom, 180);
        }
        $source = $post->post_excerpt !== '' ? $post->post_excerpt : $post->post_content;
        return wy_seo_clean_text($source, 180);
    }
    if (is_front_page() || is_home()) {
        $description = wy_get_option('description');
        return wy_seo_clean_text($description !== '' ? $description : get_bloginfo('description'), 180);
    }
    if (is_category()) {
        $term = get_queried_object();
        $custom = $term ? get_option('seo-cat-desc-' . $term->term_id) : '';
        return wy_seo_clean_text($custom !== '' ? $custom : ($term->description ?? ''), 180);
    }
    if (is_tag() || is_tax()) {
        $term = get_queried_object();
        return wy_seo_clean_text($term->description ?? '', 180);
    }
    if (is_author()) {
        return wy_seo_clean_text(get_the_author_meta('description', get_queried_object_id()), 180);
    }
    if (is_search()) {
        return wy_seo_clean_text(sprintf(__('搜索“%s”的结果', WAYU), get_search_query(false)), 180);
    }
    return '';
}

function wy_seo_keywords()
{
    if (is_front_page() || is_home()) {
        return wy_seo_clean_text(wy_get_option('keyword'), 300);
    }
    if (is_singular()) {
        $custom = get_post_meta(get_queried_object_id(), 'seo_keywords', true);
        if (trim((string)$custom) !== '') {
            return wy_seo_clean_text($custom, 300);
        }
        $tags = get_the_tags(get_queried_object_id());
        return $tags ? wy_seo_clean_text(implode(', ', wp_list_pluck($tags, 'name')), 300) : '';
    }
    if (is_category()) {
        $term = get_queried_object();
        $custom = $term ? get_option('seo-cat-keywords-' . $term->term_id) : '';
        return wy_seo_clean_text($custom !== '' ? $custom : ($term->name ?? ''), 300);
    }
    return '';
}

function wy_seo_image()
{
    if (is_singular()) {
        $image = wy_get_post_cover_image();
        if (is_string($image) && $image !== '') {
            return $image;
        }
    }
    $icon = get_site_icon_url();
    return $icon ?: '';
}

function wy_seo_robots()
{
    $rules = [];
    if (is_404() || is_preview()) {
        $rules[] = 'noindex';
        $rules[] = 'nofollow';
    } elseif (is_search() && wy_is_checked('seo_noindex_search', true)) {
        $rules[] = 'noindex';
        $rules[] = 'follow';
    }
    if (is_singular() && (!is_post_publicly_viewable(get_queried_object_id()) || post_password_required(get_queried_object_id()))) {
        $rules = ['noindex', 'nofollow', 'noarchive'];
    }
    return implode(', ', array_unique($rules));
}

function wy_seo_render_head()
{
    if (!wy_seo_is_enabled()) {
        return;
    }
    $canonical = wy_seo_canonical_url();
    $description = wy_seo_description();
    $keywords = wy_seo_keywords();
    $title = wy_get_seo_title_text();
    $robots = wy_seo_robots();

    if ($keywords !== '') {
        echo '<meta name="keywords" content="' . esc_attr($keywords) . '"/>' . "\n";
    }
    if ($description !== '') {
        echo '<meta name="description" content="' . esc_attr($description) . '"/>' . "\n";
    }
    if ($robots !== '') {
        echo '<meta name="robots" content="' . esc_attr($robots) . '"/>' . "\n";
    }
    if ($canonical !== '') {
        echo '<link rel="canonical" href="' . esc_url($canonical) . '"/>' . "\n";
    }
    if (!wy_is_checked('seo_social_open', true)) {
        return;
    }

    $image = wy_seo_image();
    $type = is_single() ? 'article' : 'website';
    echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '"/>' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '"/>' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '"/>' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(wy_get_web_title()) . '"/>' . "\n";
    if ($description !== '') {
        echo '<meta property="og:description" content="' . esc_attr($description) . '"/>' . "\n";
    }
    if ($canonical !== '') {
        echo '<meta property="og:url" content="' . esc_url($canonical) . '"/>' . "\n";
    }
    if ($image !== '') {
        echo '<meta property="og:image" content="' . esc_url($image) . '"/>' . "\n";
    }
    if (is_single()) {
        echo '<meta property="article:published_time" content="' . esc_attr(get_post_time('c', true)) . '"/>' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr(get_post_modified_time('c', true)) . '"/>' . "\n";
    }
    echo '<meta name="twitter:card" content="' . esc_attr($image !== '' ? 'summary_large_image' : 'summary') . '"/>' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '"/>' . "\n";
    if ($description !== '') {
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '"/>' . "\n";
    }
    if ($image !== '') {
        echo '<meta name="twitter:image" content="' . esc_url($image) . '"/>' . "\n";
    }
}

add_action('wp_head', 'wy_seo_render_head', 2);
