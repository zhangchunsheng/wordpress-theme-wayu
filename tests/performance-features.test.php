<?php

define('WAYU', 'wayu');
define('WAYU_ABS_DIR', dirname(__DIR__));

function performance_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$options = ['basic_img_lazy_s' => true, 'basic_img_lazy_z' => true];
function wy_is_checked($key, $default = false) { global $options; return $options[$key] ?? $default; }
function wy_get_option($key, $default = '') { return ''; }
function wy_get_static_url() { return 'https://example.test/assets'; }
function wy_get_img_thumbnail_src($src, $width, $height) { return $src; }
function add_filter(...$args) {}

$source = file_get_contents(__DIR__ . '/../inc/fun/core.php');
$start = strpos($source, 'function wy_get_lazy_pl_img');
$end = strpos($source, 'function wy_get_img_thumbnail_src', $start);
eval(substr($source, $start, $end - $start));

$info = wy_get_lazy_img_info('https://example.test/image.jpg', 'thumb');
performance_assert(strpos($info, "loading='lazy'") !== false, 'Lazy image helper should include loading=lazy.');
performance_assert(strpos($info, "decoding='async'") !== false, 'Lazy image helper should include async decoding.');

$html = wy_content_img_lazy('<p><img src="https://example.test/a.jpg" alt="A"><img src="https://example.test/b.jpg" loading="eager" alt="B"></p>');
performance_assert(strpos($html, 'loading="lazy"') !== false, 'Content images should be lazy-loaded.');
performance_assert(strpos($html, 'decoding="async"') !== false, 'Content images should use async decoding.');
performance_assert(substr_count($html, 'loading="eager"') === 1, 'Existing loading attributes should be preserved.');

$init = file_get_contents(__DIR__ . '/../inc/init.php');
performance_assert(strpos($init, "['wayu-effects', 'wayu-live2d', 'wayu-live2d-engine']") !== false, 'Heavy effect scripts should be deferred.');
performance_assert(strpos($init, 'defer data-no-instant src') !== false, 'Deferred scripts should retain PJAX marker.');

$effects = file_get_contents(__DIR__ . '/../assets/js/effects.js');
performance_assert(strpos($effects, 'config.music.autoplay && isMusicAvailable()') !== false, 'Music should resume after PJAX navigation when home-only mode allows it.');
$live2d = file_get_contents(__DIR__ . '/../assets/js/live2d.js');
performance_assert(strpos($live2d, 'requestIdleCallback') !== false, 'Live2D should initialize during browser idle time.');
$style = file_get_contents(__DIR__ . '/../assets/style/polish.less');
performance_assert(strpos($style, '#sidebar .widget') !== false && strpos($style, '#sidebar .p-block') !== false, 'Sidebar should be excluded from decorative borders.');
performance_assert(strpos($style, 'border-image: none') !== false, 'Sidebar should disable decorative border images.');
performance_assert(strpos($style, 'content: none') !== false && strpos($style, 'background-image: none') !== false, 'Sidebar should disable sachet pseudo-element decoration.');

echo "Performance and music navigation tests passed\n";
