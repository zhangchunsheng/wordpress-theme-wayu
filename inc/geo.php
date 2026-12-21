<?php

/**
 * Generative Engine Optimization using real, editor-controlled content.
 */
function wy_geo_is_enabled()
{
    return wy_is_checked('geo_open', false);
}

function wy_geo_safe_url($url)
{
    if (!is_scalar($url)) {
        return '';
    }
    $url = trim((string)$url);
    $scheme = wp_parse_url($url, PHP_URL_SCHEME);
    if (!in_array(strtolower((string)$scheme), ['http', 'https'], true)) {
        return '';
    }
    return esc_url_raw($url);
}

function wy_geo_clean_multiline($value, $limit = 2000)
{
    if (!is_scalar($value)) {
        return '';
    }
    $value = sanitize_textarea_field((string)$value);
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $limit, 'UTF-8');
    }
    return substr($value, 0, $limit);
}

function wy_geo_parse_pairs($value, $require_url = false)
{
    $items = [];
    $lines = preg_split('/\r\n|\r|\n/', (string)$value);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = explode('|', $line, 2);
        $name = wy_seo_clean_text($parts[0], 200);
        $url = isset($parts[1]) ? wy_geo_safe_url($parts[1]) : '';
        if ($name === '' || ($require_url && $url === '')) {
            continue;
        }
        $items[] = ['name' => $name, 'url' => $url];
        if (count($items) >= 10) {
            break;
        }
    }
    return $items;
}

function wy_geo_topics()
{
    $topics = [];
    $lines = preg_split('/\r\n|\r|\n/', (string)wy_get_option('geo_site_topics'));
    foreach ($lines as $line) {
        $topic = wy_seo_clean_text($line, 100);
        if ($topic !== '') {
            $topics[] = $topic;
        }
        if (count($topics) >= 10) {
            break;
        }
    }
    return $topics;
}

function wy_geo_public_post($post)
{
    return $post && empty($post->post_password) && !is_preview() && is_post_publicly_viewable($post);
}

function wy_geo_summary($post)
{
    $custom = get_post_meta($post->ID, 'geo_summary', true);
    if (trim((string)$custom) !== '') {
        return wy_seo_clean_text($custom, 500);
    }
    $seo_description = get_post_meta($post->ID, 'seo_desc', true);
    if (trim((string)$seo_description) !== '') {
        return wy_seo_clean_text($seo_description, 500);
    }
    $source = $post->post_excerpt !== '' ? $post->post_excerpt : $post->post_content;
    return wy_seo_clean_text($source, 500);
}

function wy_geo_about($post)
{
    return wy_geo_parse_pairs(get_post_meta($post->ID, 'geo_about', true), false);
}

function wy_geo_references($post)
{
    return wy_geo_parse_pairs(get_post_meta($post->ID, 'geo_references', true), true);
}

function wy_geo_render_summary()
{
    if (!wy_geo_is_enabled() || !wy_is_checked('geo_summary_open', false) || !is_singular()) {
        return;
    }
    $post = get_post();
    if (!wy_geo_public_post($post)) {
        return;
    }
    $summary = wy_geo_summary($post);
    $about = wy_geo_about($post);
    if ($summary === '' && empty($about)) {
        return;
    }
    ?>
    <section class="wayu-geo-summary" aria-labelledby="wayu-geo-summary-title">
        <h2 id="wayu-geo-summary-title"><?php esc_html_e('内容摘要', WAYU); ?></h2>
        <?php if ($summary !== ''): ?>
            <p><?php echo esc_html($summary); ?></p>
        <?php endif; ?>
        <?php if (!empty($about)): ?>
            <div class="wayu-geo-entities">
                <h3><?php esc_html_e('核心实体', WAYU); ?></h3>
                <ul>
                    <?php foreach ($about as $item): ?>
                        <li>
                            <?php if ($item['url'] !== ''): ?>
                                <a href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="external noopener"><?php echo esc_html($item['name']); ?></a>
                            <?php else: ?>
                                <span><?php echo esc_html($item['name']); ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </section>
    <?php
}

function wy_geo_render_references()
{
    if (!wy_geo_is_enabled() || !is_singular()) {
        return;
    }
    $post = get_post();
    if (!wy_geo_public_post($post)) {
        return;
    }
    $references = wy_geo_references($post);
    if (empty($references)) {
        return;
    }
    ?>
    <section class="wayu-geo-references" aria-labelledby="wayu-geo-references-title">
        <h2 id="wayu-geo-references-title"><?php esc_html_e('参考资料', WAYU); ?></h2>
        <ol>
            <?php foreach ($references as $reference): ?>
                <li><a href="<?php echo esc_url($reference['url']); ?>" target="_blank" rel="external noopener"><?php echo esc_html($reference['name']); ?></a></li>
            <?php endforeach; ?>
        </ol>
    </section>
    <?php
}

add_action('wy_post_content_footer', 'wy_geo_render_references');

function wy_geo_publisher()
{
    $name = wy_seo_clean_text(wy_get_option('geo_publisher'), 200);
    if ($name === '') {
        $name = wy_seo_clean_text(get_bloginfo('name'), 200);
    }
    $publisher = [
        '@type' => 'Organization',
        '@id' => home_url('/#organization'),
        'name' => $name,
        'url' => home_url('/'),
    ];
    $logo = wy_geo_safe_url(wy_get_option('geo_publisher_logo'));
    if ($logo === '') {
        $logo = wy_geo_safe_url(get_site_icon_url());
    }
    if ($logo !== '') {
        $publisher['logo'] = ['@type' => 'ImageObject', 'url' => $logo];
    }
    return $publisher;
}

function wy_geo_website_schema()
{
    $topics = wy_geo_topics();
    $website = [
        '@type' => 'WebSite',
        '@id' => home_url('/#website'),
        'url' => home_url('/'),
        'name' => wy_seo_clean_text(wy_get_web_title(), 200),
        'description' => wy_seo_clean_text(wy_get_option('description') ?: get_bloginfo('description'), 300),
        'inLanguage' => str_replace('_', '-', get_locale()),
        'publisher' => ['@id' => home_url('/#organization')],
    ];
    if (!empty($topics)) {
        $website['keywords'] = implode(', ', $topics);
    }
    return $website;
}

function wy_geo_article_schema($post)
{
    $summary = wy_geo_summary($post);
    $article = [
        '@type' => $post->post_type === 'post' ? 'BlogPosting' : 'WebPage',
        '@id' => get_permalink($post) . '#article',
        'url' => get_permalink($post),
        'mainEntityOfPage' => get_permalink($post),
        'headline' => wy_seo_clean_text(get_the_title($post), 300),
        'inLanguage' => str_replace('_', '-', get_locale()),
        'datePublished' => get_post_time('c', true, $post),
        'dateModified' => get_post_modified_time('c', true, $post),
        'isPartOf' => ['@id' => home_url('/#website')],
        'publisher' => ['@id' => home_url('/#organization')],
    ];
    if ($summary !== '') {
        $article['description'] = $summary;
        $article['abstract'] = $summary;
    }
    $image = wy_geo_safe_url(wy_get_post_cover_image());
    if ($image !== '') {
        $article['image'] = [$image];
    }
    if ($post->post_type === 'post') {
        $article['author'] = [
            '@type' => 'Person',
            'name' => get_the_author_meta('display_name', $post->post_author),
            'url' => get_author_posts_url($post->post_author),
        ];
    }
    $categories = get_the_category($post->ID);
    if (!empty($categories)) {
        $article['articleSection'] = array_values(wp_list_pluck($categories, 'name'));
    }
    $tags = get_the_tags($post->ID);
    if (!empty($tags)) {
        $article['keywords'] = implode(', ', wp_list_pluck($tags, 'name'));
    }
    $about = wy_geo_about($post);
    if (!empty($about)) {
        $article['about'] = array_map(function ($item) {
            $entity = ['@type' => 'Thing', 'name' => $item['name']];
            if ($item['url'] !== '') {
                $entity['sameAs'] = $item['url'];
            }
            return $entity;
        }, $about);
    }
    $references = wy_geo_references($post);
    if (!empty($references)) {
        $article['citation'] = array_map(function ($item) {
            return ['@type' => 'CreativeWork', 'name' => $item['name'], 'url' => $item['url']];
        }, $references);
    }
    $origin = wy_geo_safe_url(get_post_meta($post->ID, 'origin_url', true));
    if ($origin !== '') {
        $article['isBasedOn'] = $origin;
    }
    return $article;
}

function wy_geo_render_schema()
{
    if (!wy_geo_is_enabled() || !wy_is_checked('geo_schema_open', true) || wy_seo_external_plugin_active()) {
        return;
    }
    $graph = [wy_geo_website_schema()];
    if (is_singular()) {
        $post = get_post();
        if (!wy_geo_public_post($post)) {
            return;
        }
        $graph[] = wy_geo_article_schema($post);
    } elseif (!is_front_page() && !is_home()) {
        return;
    }
    $enabled = apply_filters('wy_geo_schema_enabled', true, is_singular() ? get_post() : null);
    if (!$enabled) {
        return;
    }
    $data = apply_filters('wy_geo_schema_data', [
        '@context' => 'https://schema.org',
        '@graph' => array_merge([wy_geo_publisher()], $graph),
    ]);
    echo '<script type="application/ld+json">' . wp_json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) . '</script>' . "\n";
}

add_action('wp_head', 'wy_geo_render_schema', 30);

function wy_geo_robots($output)
{
    if (!wy_geo_is_enabled()) {
        return $output;
    }
    $groups = [
        'geo_ai_training' => ['GPTBot', 'ClaudeBot', 'CCBot', 'Google-Extended', 'Applebot-Extended'],
        'geo_ai_search' => ['OAI-SearchBot', 'ChatGPT-User', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot'],
    ];
    $rules = '';
    foreach ($groups as $option => $agents) {
        $action = wy_get_option($option, 'default');
        if (!in_array($action, ['allow', 'disallow'], true)) {
            continue;
        }
        foreach ($agents as $agent) {
            $rules .= 'User-agent: ' . $agent . "\n" . ($action === 'allow' ? 'Allow: /' : 'Disallow: /') . "\n\n";
        }
    }
    if ($rules === '') {
        return $output;
    }
    return rtrim($output) . "\n\n# Wayu GEO\n" . $rules;
}

add_filter('robots_txt', 'wy_geo_robots', 20, 1);

function wy_geo_sanitize_options($options, $old = null)
{
    if (!is_array($options)) {
        return $options;
    }
    foreach (['geo_open', 'geo_schema_open', 'geo_summary_open', 'geo_llms_open'] as $key) {
        if (array_key_exists($key, $options)) {
            $options[$key] = in_array($options[$key], [true, 1, '1', 'true', 'on'], true);
        }
    }
    foreach (['geo_ai_training', 'geo_ai_search'] as $key) {
        if (isset($options[$key]) && !in_array($options[$key], ['default', 'allow', 'disallow'], true)) {
            $options[$key] = 'default';
        }
    }
    if (isset($options['geo_publisher'])) {
        $options['geo_publisher'] = is_scalar($options['geo_publisher']) ? sanitize_text_field($options['geo_publisher']) : '';
    }
    if (isset($options['geo_publisher_logo'])) {
        $options['geo_publisher_logo'] = wy_geo_safe_url($options['geo_publisher_logo']);
    }
    if (isset($options['geo_site_topics'])) {
        $options['geo_site_topics'] = wy_geo_clean_multiline($options['geo_site_topics'], 1000);
    }
    if (isset($options['geo_llms_description'])) {
        $options['geo_llms_description'] = wy_geo_clean_multiline($options['geo_llms_description'], 1500);
    }
    if (isset($options['geo_llms_posts'])) {
        $options['geo_llms_posts'] = min(20, max(0, (int)$options['geo_llms_posts']));
    }
    return $options;
}

add_filter('wy_sanitize_theme_options', 'wy_geo_sanitize_options', 10, 2);

function wy_geo_add_rewrite_rule()
{
    add_rewrite_rule('^llms\.txt$', 'index.php?wayu_llms=1', 'top');
}

function wy_geo_query_vars($vars)
{
    $vars[] = 'wayu_llms';
    return $vars;
}

function wy_geo_flush_rewrite_rules()
{
    wy_geo_add_rewrite_rule();
    flush_rewrite_rules();
}

function wy_geo_ensure_rewrite_rules()
{
    $rules = get_option('rewrite_rules');
    if (is_array($rules) && !array_key_exists('^llms\.txt$', $rules)) {
        wy_geo_flush_rewrite_rules();
    }
}

function wy_geo_flush_rewrite_on_option_update()
{
    $enabled = wy_geo_is_enabled() && wy_is_checked('geo_llms_open', false);
    $state = $enabled ? '1' : '0';
    if (get_option('wayu_geo_llms_state') !== $state) {
        update_option('wayu_geo_llms_state', $state, false);
        wy_geo_flush_rewrite_rules();
    }
}

add_action('init', 'wy_geo_add_rewrite_rule');
add_action('init', 'wy_geo_ensure_rewrite_rules', 20);
add_filter('query_vars', 'wy_geo_query_vars');
add_action('after_switch_theme', 'wy_geo_flush_rewrite_rules');
add_action('wy_option_updated', 'wy_geo_flush_rewrite_on_option_update');

function wy_geo_markdown_text($text, $limit = 300)
{
    return str_replace(['[', ']'], ['\\[', '\\]'], wy_seo_clean_text($text, $limit));
}

function wy_geo_llms_content()
{
    $description = wy_seo_clean_text(wy_get_option('geo_llms_description'), 1500);
    if ($description === '') {
        $description = wy_seo_clean_text(wy_get_option('description') ?: get_bloginfo('description'), 500);
    }
    $lines = [
        '# ' . wy_geo_markdown_text(wy_get_web_title(), 200),
        '',
        '> ' . $description,
        '',
        '- [官方网站](' . home_url('/') . ')',
    ];
    $topics = wy_geo_topics();
    if (!empty($topics)) {
        $lines[] = '';
        $lines[] = '## 核心主题';
        foreach ($topics as $topic) {
            $lines[] = '- ' . wy_geo_markdown_text($topic, 100);
        }
    }
    $count = min(20, max(0, (int)wy_get_option('geo_llms_posts', 10)));
    if ($count > 0) {
        $posts = get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'has_password' => false,
            'posts_per_page' => $count,
            'no_found_rows' => true,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
        if (!empty($posts)) {
            $lines[] = '';
            $lines[] = '## 最新内容';
            foreach ($posts as $post) {
                if (!wy_geo_public_post($post)) {
                    continue;
                }
                $lines[] = '- [' . wy_geo_markdown_text(get_the_title($post), 200) . '](' . get_permalink($post) . '): ' . wy_geo_markdown_text(wy_geo_summary($post), 240);
            }
        }
    }
    return implode("\n", $lines) . "\n";
}

function wy_geo_render_llms()
{
    if ((int)get_query_var('wayu_llms') !== 1) {
        return;
    }
    if (!wy_geo_is_enabled() || !wy_is_checked('geo_llms_open', false)) {
        status_header(404);
        nocache_headers();
        include get_404_template();
        exit;
    }
    status_header(200);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo wy_geo_llms_content();
    exit;
}

add_action('template_redirect', 'wy_geo_render_llms');
