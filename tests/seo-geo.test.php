<?php

define('WAYU', 'wayu');
$WP = [];

function seo_geo_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

function reset_wp_state()
{
    global $WP;
    $WP = [
        'condition' => 'singular', 'paged' => 1, 'page' => 1, 'queried_id' => 42,
        'theme' => [
            'seo_open' => true, 'seo_social_open' => true, 'seo_noindex_search' => true,
            'description' => 'Site description', 'keyword' => 'site,keyword',
            'geo_open' => false, 'geo_schema_open' => true, 'geo_summary_open' => false,
            'geo_llms_open' => false, 'geo_llms_posts' => 10,
            'geo_ai_training' => 'default', 'geo_ai_search' => 'default',
        ],
        'options' => ['permalink_structure' => '/%postname%/', 'page_on_front' => 0, 'page_for_posts' => 0],
        'external' => false, 'preview' => false, 'search' => 'wordpress',
        'image' => 'https://example.test/image.jpg', 'meta' => [], 'tags' => [], 'categories' => [],
        'posts' => [], 'llms' => null, 'shortcodes_stripped' => false,
        'post' => (object)[
            'ID' => 42, 'post_author' => 3, 'post_type' => 'post', 'post_status' => 'publish',
            'post_password' => '', 'post_title' => 'Example post', 'post_excerpt' => '',
            'post_content' => 'A real introduction [test_shortcode] with enough content.',
        ],
        'term' => (object)['term_id' => 7, 'name' => 'News', 'description' => 'News description'],
    ];
}

function add_action(...$args) {}
function add_filter(...$args) {}
function apply_filters($hook, $value, ...$args) { global $WP; return $hook === 'wy_seo_external_plugin_active' ? $WP['external'] : $value; }
function __($text, $domain = null) { return $text; }
function _e($text, $domain = null) { echo $text; }
function esc_html_e($text, $domain = null) { echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function esc_html($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function esc_attr($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function esc_url($url) { return (string)$url; }
function esc_url_raw($url) { return trim((string)$url); }
function wp_strip_all_tags($text) { return strip_tags(preg_replace('@<(script|style)[^>]*?>.*?</\\1>@si', '', (string)$text)); }
function strip_shortcodes($text) { global $WP; $WP['shortcodes_stripped'] = true; return str_replace('[test_shortcode]', '', $text); }
function sanitize_text_field($text) { return trim(preg_replace('/\s+/', ' ', strip_tags((string)$text))); }
function sanitize_textarea_field($text) { return trim((string)$text); }
function wp_parse_url($url, $component = -1) { return $component === -1 ? parse_url($url) : parse_url($url, $component); }
function wp_json_encode($data, $flags = 0) { return json_encode($data, $flags); }
function wp_list_pluck($list, $field) { return array_map(function ($item) use ($field) { return is_array($item) ? $item[$field] : $item->$field; }, $list); }
function home_url($path = '/') { return 'https://example.test' . $path; }
function trailingslashit($url) { return rtrim($url, '/') . '/'; }
function add_query_arg($key, $value, $url) { return $url . (strpos($url, '?') === false ? '?' : '&') . $key . '=' . $value; }
function get_option($name, $default = false) { global $WP; return $WP['options'][$name] ?? $default; }
function update_option(...$args) {}
function wy_get_option($key, $default = '') { global $WP; return $WP['theme'][$key] ?? $default; }
function wy_is_checked($key, $default = false) { global $WP; $value = $WP['theme'][$key] ?? $default; return !($value === false || $value === 'false' || $value === '0' || $value === '' || $value === 0); }
function wy_get_web_title() { return 'Example Site'; }
function wy_get_seo_title_text() { return 'Example title'; }
function wy_get_post_cover_image() { global $WP; return $WP['image']; }
function get_query_var($key, $default = '') { global $WP; return $WP[$key] ?? $default; }
function get_queried_object_id() { global $WP; return $WP['queried_id']; }
function get_queried_object() { global $WP; return $WP['condition'] === 'singular' ? $WP['post'] : $WP['term']; }
function get_permalink($post = null) { $id = is_object($post) ? $post->ID : ($post ?: 42); return $id === 42 ? 'https://example.test/posts/example/' : 'https://example.test/pages/' . $id . '/'; }
function get_term_link($term) { return 'https://example.test/category/news/'; }
function get_author_posts_url($id) { return 'https://example.test/author/' . $id . '/'; }
function get_search_link() { global $WP; return 'https://example.test/search/' . rawurlencode($WP['search']) . '/'; }
function get_year_link($year) { return 'https://example.test/' . $year . '/'; }
function get_month_link($year, $month) { return 'https://example.test/' . $year . '/' . $month . '/'; }
function get_day_link($year, $month, $day) { return 'https://example.test/' . $year . '/' . $month . '/' . $day . '/'; }
function get_post_type_archive_link($type) { return 'https://example.test/' . $type . '/'; }
function get_post($id = null) { global $WP; return $WP['post']; }
function get_post_meta($id, $key, $single = true) { global $WP; return $WP['meta'][$key] ?? ''; }
function get_the_tags($id = 0) { global $WP; return $WP['tags']; }
function get_the_category($id = 0) { global $WP; return $WP['categories']; }
function get_the_title($post) { return $post->post_title; }
function get_the_author_meta($field, $id = 0) { return $field === 'description' ? 'Author biography' : 'Test Author'; }
function get_site_icon_url() { return 'https://example.test/icon.png'; }
function get_locale() { return 'zh_CN'; }
function get_bloginfo($key) { return $key === 'description' ? 'Blog description' : 'Example Site'; }
function get_post_time($format, $gmt = false, $post = null) { return $format === 'U' ? '1767222245' : '2026-01-01T03:04:05+00:00'; }
function get_post_modified_time($format, $gmt = false, $post = null) { return $format === 'U' ? '1767308645' : '2026-01-02T03:04:05+00:00'; }
function is_preview() { global $WP; return $WP['preview']; }
function is_post_publicly_viewable($post) { $post = is_object($post) ? $post : get_post($post); return $post && $post->post_status === 'publish'; }
function post_password_required($post) { $post = is_object($post) ? $post : get_post($post); return !empty($post->post_password); }
function is_wp_error($value) { return false; }
function is_singular() { global $WP; return $WP['condition'] === 'singular'; }
function is_single() { global $WP; return $WP['condition'] === 'singular' && $WP['post']->post_type === 'post'; }
function is_front_page() { global $WP; return $WP['condition'] === 'front'; }
function is_home() { global $WP; return $WP['condition'] === 'home'; }
function is_category() { global $WP; return $WP['condition'] === 'category'; }
function is_tag() { global $WP; return $WP['condition'] === 'tag'; }
function is_tax() { return false; }
function is_author() { global $WP; return $WP['condition'] === 'author'; }
function is_search() { global $WP; return $WP['condition'] === 'search'; }
function is_year() { global $WP; return $WP['condition'] === 'year'; }
function is_month() { global $WP; return $WP['condition'] === 'month'; }
function is_day() { global $WP; return $WP['condition'] === 'day'; }
function is_404() { global $WP; return $WP['condition'] === '404'; }
function is_post_type_archive() { return false; }
function get_search_query($escaped = true) { global $WP; return $WP['search']; }
function get_posts($args) { global $WP; $WP['llms_query'] = $args; return $WP['posts']; }
function add_rewrite_rule(...$args) {}
function flush_rewrite_rules() { global $WP; $WP['flush_rewrite'] = ($WP['flush_rewrite'] ?? 0) + 1; }
function get_404_template() { return '404.php'; }

require __DIR__ . '/../inc/seo.php';
require __DIR__ . '/../inc/geo.php';
require __DIR__ . '/../inc/setting/options/BaseOptionItem.php';
require __DIR__ . '/../inc/setting/options/OptionGeo.php';

reset_wp_state();
$WP['condition'] = 'category';
$WP['paged'] = 2;
seo_geo_assert(wy_seo_canonical_url() === 'https://example.test/category/news/page/2/', 'Category pagination must use the category archive URL.');

reset_wp_state();
$WP['page'] = 3;
seo_geo_assert(wy_seo_canonical_url() === 'https://example.test/posts/example/3/', 'Singular multi-page content must use its numbered page URL.');
$description = wy_seo_description();
seo_geo_assert(strpos($description, '[test_shortcode]') === false, 'Description must strip shortcode tags.');
seo_geo_assert($WP['shortcodes_stripped'], 'Description should strip rather than execute shortcodes.');

$WP['condition'] = 'search';
seo_geo_assert(wy_seo_canonical_url() === 'https://example.test/search/wordpress/', 'Search canonical must be the search URL.');
seo_geo_assert(wy_seo_robots() === 'noindex, follow', 'Search results should be noindex,follow.');
$WP['condition'] = '404';
seo_geo_assert(wy_seo_canonical_url() === '', '404 pages must not emit a canonical URL.');

reset_wp_state();
ob_start();
wy_seo_render_head();
$head = ob_get_clean();
seo_geo_assert(substr_count($head, 'rel="canonical"') === 1, 'Exactly one canonical tag should be emitted.');
seo_geo_assert(strpos($head, 'property="og:title"') !== false, 'Open Graph metadata should be emitted.');
seo_geo_assert(strpos($head, 'name="twitter:card"') !== false, 'Twitter Card metadata should be emitted.');
$WP['post']->post_status = 'private';
seo_geo_assert(wy_seo_robots() === 'noindex, nofollow, noarchive', 'Private posts must not be indexed.');

reset_wp_state();
ob_start();
wy_geo_render_schema();
$schema = ob_get_clean();
seo_geo_assert($schema === '', 'GEO must not emit schema by default.');
seo_geo_assert(wy_geo_robots("User-agent: *\nDisallow: /private/") === "User-agent: *\nDisallow: /private/", 'GEO must not change robots.txt by default.');

$WP['theme']['geo_open'] = true;
$WP['theme']['geo_summary_open'] = true;
$WP['meta']['geo_summary'] = 'A concise and factual summary.';
$WP['meta']['geo_about'] = "WordPress | https://www.wikidata.org/wiki/Q13166\nInvalid | javascript:alert(1)";
$WP['meta']['geo_references'] = "WordPress source | https://wordpress.org/support/\nBad | javascript:alert(1)";
ob_start();
wy_geo_render_summary();
$summary = ob_get_clean();
seo_geo_assert(strpos($summary, 'A concise and factual summary.') !== false, 'Visible GEO summary should use editor content.');
seo_geo_assert(strpos($summary, 'https://www.wikidata.org/wiki/Q13166') !== false, 'Visible entities should preserve valid authority links.');
seo_geo_assert(strpos($summary, 'javascript:') === false, 'Unsafe entity URLs must be rejected.');
ob_start();
wy_geo_render_references();
$references = ob_get_clean();
seo_geo_assert(strpos($references, 'https://wordpress.org/support/') !== false, 'Visible references should include valid citations.');
$article = wy_geo_article_schema($WP['post']);
seo_geo_assert($article['abstract'] === 'A concise and factual summary.', 'Schema abstract and visible summary must match.');
seo_geo_assert($article['about'][0]['sameAs'] === 'https://www.wikidata.org/wiki/Q13166', 'Entity sameAs should match visible entity data.');
seo_geo_assert($article['citation'][0]['url'] === 'https://wordpress.org/support/', 'Schema citation should match visible references.');
seo_geo_assert($article['inLanguage'] === 'zh-CN', 'Schema language should use BCP 47 format.');
ob_start();
wy_geo_render_schema();
$json = ob_get_clean();
seo_geo_assert(strpos($json, 'application/ld+json') !== false, 'GEO schema should be emitted when enabled.');
$decoded = json_decode(preg_replace('/^<script[^>]*>|<\/script>\s*$/', '', trim($json)), true);
seo_geo_assert(is_array($decoded) && $decoded['@context'] === 'https://schema.org', 'JSON-LD should be valid JSON with a schema context.');
$WP['external'] = true;
ob_start();
wy_geo_render_schema();
seo_geo_assert(ob_get_clean() === '', 'External SEO plugins should suppress duplicate GEO schema.');
$WP['external'] = false;

$WP['theme']['geo_ai_training'] = 'disallow';
$WP['theme']['geo_ai_search'] = 'allow';
$robots = wy_geo_robots('User-agent: *');
seo_geo_assert(strpos($robots, "User-agent: GPTBot\nDisallow: /") !== false, 'Training bots should honor the disallow setting.');
seo_geo_assert(strpos($robots, "User-agent: OAI-SearchBot\nAllow: /") !== false, 'Search bots should honor the allow setting.');
seo_geo_assert(strpos($robots, "User-agent: Googlebot") === false, 'Unrelated crawlers must not be changed.');

$sanitized = wy_geo_sanitize_options([
    'geo_ai_training' => 'invalid', 'geo_publisher_logo' => 'javascript:alert(1)',
    'geo_llms_posts' => 500, 'geo_site_topics' => ['bad'], 'geo_open' => 'false',
]);
seo_geo_assert($sanitized['geo_ai_training'] === 'default', 'Invalid crawler settings should fall back to default.');
seo_geo_assert($sanitized['geo_publisher_logo'] === '', 'Invalid publisher logo URLs must be removed.');
seo_geo_assert($sanitized['geo_llms_posts'] === 20, 'llms post count must be capped.');
seo_geo_assert($sanitized['geo_site_topics'] === '', 'Non-scalar GEO input must be normalized.');
seo_geo_assert($sanitized['geo_open'] === false, 'String false must be normalized to boolean false.');
seo_geo_assert(wy_geo_sanitize_options(['geo_open' => ['true']])['geo_open'] === false, 'Array input must not enable GEO.');

$public = clone $WP['post'];
$public->ID = 42;
$private = clone $WP['post'];
$private->post_status = 'private';
$password = clone $WP['post'];
$password->post_password = 'secret';
$WP['posts'] = [$public, $private, $password];
$WP['theme']['geo_llms_open'] = true;
$WP['theme']['geo_llms_posts'] = 20;
$llms = wy_geo_llms_content();
seo_geo_assert(strpos($llms, '# Example Site') !== false, 'llms.txt should identify the site.');
seo_geo_assert(strpos($llms, 'https://example.test/posts/example/') !== false, 'llms.txt should include public content.');
seo_geo_assert(substr_count($llms, 'https://example.test/posts/example/') === 1, 'Private and password posts must be excluded from llms.txt.');
seo_geo_assert($WP['llms_query']['posts_per_page'] === 20, 'llms query must honor the configured upper bound.');
$WP['options']['rewrite_rules'] = [];
wy_geo_ensure_rewrite_rules();
seo_geo_assert(($WP['flush_rewrite'] ?? 0) === 1, 'A missing llms rewrite rule should be restored once.');
$WP['options']['rewrite_rules'] = ['^llms\.txt$' => 'index.php?wayu_llms=1'];
wy_geo_ensure_rewrite_rules();
seo_geo_assert(($WP['flush_rewrite'] ?? 0) === 1, 'Existing llms rewrite rules must not be flushed on every request.');

$fields = (new \Wayu\Theme\setting\options\OptionGeo())->get_fields();
$defaults = [];
foreach ($fields['fields'] as $field) {
    $defaults[$field['id']] = $field['sdt'] ?? null;
}
seo_geo_assert($defaults['geo_open'] === false && $defaults['geo_llms_open'] === false, 'GEO and llms.txt must be opt-in.');
seo_geo_assert(strpos(json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'rewrite ^ /index.php?wayu_llms=1 last;') !== false, 'llms settings should document the Nginx direct query rule.');

$header = file_get_contents(__DIR__ . '/../header.php');
$init = file_get_contents(__DIR__ . '/../inc/init.php');
seo_geo_assert(strpos($header, 'user-scalable=no') === false, 'Viewport must allow user zoom.');
seo_geo_assert(strpos($init, "add_theme_support('title-tag')") !== false, 'Native title-tag support must remain enabled.');
seo_geo_assert(strpos($header, 'wy_get_seo_title()') === false, 'Header must not print a duplicate manual title.');

echo "SEO and GEO tests passed\n";
