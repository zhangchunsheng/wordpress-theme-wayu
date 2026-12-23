<?php

function search_breadcrumbs_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

define('WAYU', 'wayu');
$GLOBALS['search_query'] = 'Rosetta 卸载';

function __($text, $domain = null) { return $text; }
function esc_html($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function home_url() { return 'https://example.test/'; }
function wy_get_custom_seo() { return ['title' => '']; }
function wy_open_box_animated($classes, $echo = true) { return ''; }
function is_single() { return false; }
function is_category() { return false; }
function is_search() { return true; }
function get_search_query($escaped = true) { return $GLOBALS['search_query']; }
function is_author() { return false; }
function is_date() { return false; }
function is_page() { return false; }
function is_tag() { return false; }
function is_404() { return false; }

$source = file_get_contents(__DIR__ . '/../functions.php');
$start = strpos($source, 'function wy_breadcrumbs()');
$end = strpos($source, 'function wy_icon_mate()', $start);
search_breadcrumbs_assert($start !== false && $end !== false, 'Unable to locate breadcrumb function.');
$function_source = substr($source, $start, $end - $start);
eval($function_source);

search_breadcrumbs_assert(strpos($function_source, "\$_GET['s']") === false, 'Pretty search routes must not read an undefined GET parameter directly.');
search_breadcrumbs_assert(strpos($function_source, 'get_search_query(false)') !== false, 'Breadcrumbs should use the WordPress search query.');

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
unset($_GET['s']);
$html = wy_breadcrumbs();
search_breadcrumbs_assert(strpos($html, 'Rosetta 卸载') !== false, 'Pretty search breadcrumb should display the rewritten query.');
search_breadcrumbs_assert(strpos($html, '搜索结果') !== false, 'Search result label should be present.');

$GLOBALS['search_query'] = '';
$html = wy_breadcrumbs();
search_breadcrumbs_assert(is_string($html), 'Empty search queries should render without PHP warnings.');
restore_error_handler();

echo "Search breadcrumb tests passed\n";
