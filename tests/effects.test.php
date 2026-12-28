<?php

define('WAYU', 'wayu');
define('WAYU_CUR_VER_STR', 'test');
$options = [];
$home = false;
$palette = 'default';
$scripts = [];
$inline_scripts = [];
$inline_styles = [];

function effects_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

function __($text, $domain = null) { return $text; }
function esc_html__($text, $domain = null) { return $text; }
function esc_attr__($text, $domain = null) { return $text; }
function esc_attr($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function esc_html($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function esc_url($url) { return (string)$url; }
function esc_url_raw($url) { return trim((string)$url); }
function sanitize_text_field($text) { return trim(preg_replace('/\s+/', ' ', strip_tags((string)$text))); }
function wp_parse_url($url, $component = -1) { return $component === -1 ? parse_url($url) : parse_url($url, $component); }
function wp_json_encode($data, $flags = 0) { return json_encode($data, $flags); }
function add_action(...$args) {}
function add_filter(...$args) {}
function wy_get_static_url() { return 'https://example.test/wp-content/themes/wayu'; }
function wy_get_option($key, $default = null) { global $options; return $options[$key] ?? $default; }
function wy_is_checked($key, $default = false) { global $options; $value = $options[$key] ?? $default; return !in_array($value, [false, 0, '0', 'false', '', null], true); }
function wy_theme_light_palette() { global $palette; return $palette; }
function is_home() { global $home; return $home; }
function is_front_page() { global $home; return $home; }
function wp_enqueue_script($handle, $src, $deps = [], $version = null, $footer = false) { global $scripts; $scripts[$handle] = compact('src', 'deps', 'version', 'footer'); }
function wp_add_inline_script($handle, $code, $position = 'after') { global $inline_scripts; $inline_scripts[$handle][$position] = $code; }
function wp_add_inline_style($handle, $code) { global $inline_styles; $inline_styles[$handle][] = $code; }

require __DIR__ . '/../inc/effects.php';
require __DIR__ . '/../inc/setting/options/BaseOptionItem.php';
require __DIR__ . '/../inc/setting/options/OptionEffects.php';

$config = wy_effects_config();
effects_assert($config['music']['enabled'] === false && $config['snow']['enabled'] === false, 'Music and snow must be disabled by default.');
$options['effects_music_home_only'] = true;
$options['effects_music_open'] = true;
effects_assert(wy_effects_music_enabled() === false, 'Home-only music should be disabled on non-home pages.');
$home = true;
effects_assert(wy_effects_music_enabled() === true, 'Home-only music should remain enabled on the homepage.');
$home = false;
unset($options['effects_music_home_only']);
$options['effects_music_open'] = false;
wy_effects_enqueue_assets();
effects_assert($scripts === [], 'No effect script should load while music and snow are disabled.');

$options['effects_music_open'] = true;
$options['effects_snow_open'] = true;
$config = wy_effects_config();
effects_assert(strpos($config['music']['url'], rawurlencode('徐州味道.mp3')) !== false, 'Bundled music filename should be URL encoded.');
effects_assert($config['music']['volume'] === 0.5 && $config['music']['loop'] === true, 'Music defaults are incorrect.');
effects_assert($config['music']['random'] === true && count($config['music']['playlist']) === 8, 'Music should include eight tracks in random mode.');
effects_assert($config['music']['playlist'][1]['url'] === 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-han-ambient.mp3', 'Playlist should include the Han ambience track.');
effects_assert($config['music']['playlist'][4]['title'] === '烙馍卷起徐州香' && $config['music']['playlist'][7]['title'] === '大席飘香', 'New Xuzhou songs should be enabled in the default playlist.');
$options['effects_music_tracks'] = [
    ['title' => 'Track A', 'url' => '/music/a.mp3', 'enable' => true],
    ['title' => 'Bad URL', 'url' => 'javascript:alert(1)', 'enable' => true],
    ['title' => 'Track C', 'url' => '/music/c.mp3', 'enable' => false],
    ['title' => 'Track D', 'url' => 'https://example.test/d.mp3', 'enable' => true],
];
$config = wy_effects_config();
effects_assert(count($config['music']['playlist']) === 10, 'Custom music tracks should be appended to the built-in playlist.');
effects_assert($config['music']['playlist'][8]['title'] === 'Track A' && $config['music']['playlist'][9]['title'] === 'Track D', 'Only enabled valid custom tracks should be included.');
$options['effects_music_tracks'] = [];
$options['effects_music_tracks'][] = ['title' => 'Duplicate', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-han-ambient.mp3', 'enable' => true];
$config = wy_effects_config();
effects_assert(count($config['music']['playlist']) === 8, 'Default tracks should not be duplicated in the playlist.');
$options['effects_music_tracks'] = [];
$options['effects_music_tracks'] = [
    ['title' => '徐州味道', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/' . rawurlencode('徐州味道.mp3'), 'enable' => false],
    ['title' => 'Track D', 'url' => 'https://example.test/d.mp3', 'enable' => true],
];
$config = wy_effects_config();
effects_assert(count($config['music']['playlist']) === 8 && $config['music']['playlist'][7]['title'] === 'Track D', 'Disabled built-in tracks must not override the dynamic playlist.');
$options['effects_music_tracks'] = [
    ['title' => '徐州味道', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/' . rawurlencode('徐州味道.mp3'), 'enable' => false],
    ['title' => '汉风雅韵', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-han-ambient.mp3', 'enable' => false],
    ['title' => '清新清晨', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/fresh-morning.mp3', 'enable' => false],
    ['title' => '温暖原声', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/warm-acoustic.mp3', 'enable' => false],
    ['title' => '烙馍卷起徐州香', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-food.mp3', 'enable' => false],
    ['title' => '汉风穿过户部山', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-han-culture.mp3', 'enable' => false],
    ['title' => '云龙湖畔的日子', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-city-life.mp3', 'enable' => false],
    ['title' => '大席飘香', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/xuzhou-feast.mp3', 'enable' => false],
];
$config = wy_effects_config();
effects_assert($config['music']['playlist'] === [] && $config['music']['url'] === '', 'Disabling every track should produce an empty playlist.');
$options['effects_music_tracks'] = [];
effects_assert($config['snow']['density'] === 80 && $config['snow']['maxDepth'] === 64, 'Snow defaults are incorrect.');
effects_assert($config['snow']['size'] === 6, 'Snowflakes should use a larger configurable default size.');
wy_effects_enqueue_assets();
effects_assert(isset($scripts['wayu-effects']), 'Effects loader should be enqueued when enabled.');
effects_assert(isset($inline_scripts['wayu-effects']['before']), 'Effects configuration should be inline JSON.');

ob_start();
wy_effects_footer();
$footer = ob_get_clean();
effects_assert(strpos($footer, 'id="wayu-music-toggle"') !== false, 'Music control button is missing.');
effects_assert(strpos($footer, '音乐设置') !== false && strpos($footer, 'aria-haspopup="dialog"') !== false, 'Music button should open the settings dialog.');
effects_assert(strpos($footer, 'id="wayu-snow-clear"') !== false, 'Snow clear button is missing.');
effects_assert(strpos($footer, 'wayu-music-prev-float') !== false && strpos($footer, 'wayu-music-next-float') !== false && strpos($footer, 'wayu-music-play-float') !== false, 'Floating playback controls are missing.');
effects_assert(substr_count($footer, 'wayu-effect-icon') === 3, 'Effect controls should use p-block styling.');

$options['effects_animation_open'] = true;
$options['effects_cursor_open'] = true;
$options['effects_cursor_url'] = '/images/cursor.png';
$options['effects_menu_image_open'] = true;
$options['effects_menu_image_url'] = '/images/menu.png';
$classes = wy_effects_body_class([]);
effects_assert(in_array('wayu-effects-fade-up', $classes, true), 'Animation body class is missing.');
effects_assert(in_array('wayu-effects-custom-cursor', $classes, true), 'Custom cursor body class is missing.');
effects_assert(in_array('wayu-snow-no-mobile', $classes, true), 'Mobile snow fallback class is missing.');
effects_assert(in_array('wayu-menu-decor', $classes, true), 'Menu border class is missing.');
$options['effects_menu_image_open'] = true;
$options['effects_menu_preset'] = 'theme';
$palette = 'han-xuzhou';
$icon_html = wy_effects_menu_icon_html();
effects_assert(strpos($icon_html, 'han-stone-40.png') !== false && strpos($icon_html, 'loading="eager"') !== false, 'First-paint menu icons should use the optimized eager image.');
effects_assert(strpos($icon_html, 'fetchpriority="high"') !== false && strpos($icon_html, 'width="40"') !== false, 'First-paint icon should reserve a 40px box and priority.');
ob_start();
wy_effects_menu_preload();
$preload = ob_get_clean();
effects_assert(strpos($preload, 'rel="preload"') !== false && strpos($preload, 'as="image"') !== false, 'The selected decoration should preload in the document head.');
$menu_html = wy_effects_menu_icons('<ul><li class="menu-item current-menu-item"><a href="#">Home</a></li><li class="menu-item"><a href="#">Other</a></li></ul>');
effects_assert(substr_count($menu_html, 'wayu-menu-icon') === 1, 'Only the selected menu item should receive a first-paint icon.');
$options['effects_menu_preset'] = 'custom';
wy_effects_enqueue_assets();
effects_assert(strpos(implode('', $inline_styles['wayu']), '--wy-menu-decoration-image') !== false && strpos(implode('', $inline_styles['wayu']), '/images/menu.png') !== false, 'Menu border image should be registered as a CSS variable.');
effects_assert(strpos(implode('', $inline_styles['wayu']), '--wy-menu-border-width:4px') !== false, 'Menu border width should be registered.');
$options['effects_menu_preset'] = 'han-cloud';
effects_assert(strpos(wy_effects_decoration_url('menu'), 'han-menu-cloud-40.png') !== false, 'Menu presets should support Han cloud decoration.');
$options['effects_cursor_preset'] = 'han-seal';
effects_assert(strpos(wy_effects_decoration_url('cursor'), 'cursor-han.png') !== false, 'Cursor presets should support the Han seal icon.');
$options['effects_menu_preset'] = 'theme';
$options['effects_cursor_preset'] = 'theme';
$palette = 'han-xuzhou';
effects_assert(strpos(wy_effects_decoration_url('menu'), 'han-menu-cloud-40.png') !== false, 'Han culture palette should automatically use the cloud menu image.');
effects_assert(strpos(wy_effects_decoration_url('cursor'), 'cursor-han.png') !== false, 'Han culture palette should automatically use the seal cursor.');
effects_assert(in_array('wayu-han-decor', wy_effects_body_class([]), true), 'Han culture border class should be enabled.');
effects_assert(in_array('wayu-border-han', wy_effects_body_class([]), true), 'General border preset class should be enabled.');
effects_assert(in_array('wayu-border-image', wy_effects_body_class([]), true), 'Image border preset should include the shared image class.');
$palette = 'luomo-xuzhou';
effects_assert(strpos(wy_effects_decoration_url('menu'), 'luomo-guoqiangzi-40.png') !== false, 'Luomo palette should automatically use the guoqiangzi menu icon.');
effects_assert(strpos(wy_effects_decoration_url('cursor'), 'cursor-luomo.png') !== false, 'Luomo palette should automatically use the wrap cursor.');
effects_assert(wy_effects_border_preset() === 'luomo', 'Luomo palette should automatically use the aozi border preset.');
effects_assert(strpos(wy_effects_border_image_url(), 'luomo-aozi.png') !== false, 'Luomo border should use the aozi image.');
effects_assert(in_array('wayu-border-luomo', wy_effects_body_class([]), true), 'Luomo border class should be enabled.');
effects_assert(strpos(wy_effects_menu_icon_html(), 'luomo-guoqiangzi-40.png') !== false, 'Luomo first-paint menu should include its icon directly.');
$palette = 'china-red';
effects_assert(strpos(wy_effects_decoration_url('menu'), 'china-papercut-40.png') !== false, 'China Red should automatically use the papercut menu icon.');
effects_assert(wy_effects_border_preset() === 'china', 'China Red should automatically use the Chinese knot border preset.');
effects_assert(strpos(wy_effects_border_image_url(), 'china-knot.png') !== false, 'China Red should use the Chinese knot image.');
effects_assert(in_array('wayu-border-china', wy_effects_body_class([]), true), 'China Red border class should be enabled.');
effects_assert(strpos(wy_effects_menu_icon_html(), 'china-papercut-40.png') !== false, 'China Red first-paint menu should include the papercut icon.');
effects_assert(strpos(wy_effects_decoration_url('cursor'), 'cursor-china-brush.png') !== false, 'China Red should automatically use the calligraphy brush cursor.');
effects_assert(strpos(wy_effects_cursor_pointer_url(), 'cursor-hand-china.png') !== false, 'China Red links should use the matching hand cursor.');
$cursor_css = wy_effects_cursor_css();
effects_assert(strpos($cursor_css, 'cursor-china-brush.png') !== false && strpos($cursor_css, 'cursor-hand-china.png') !== false, 'Cursor CSS should include both normal and hand states.');
effects_assert(strpos($cursor_css, '2 2,auto') !== false && strpos($cursor_css, '10 2,pointer') !== false, 'Normal and hand cursors should use their own hotspots.');
$palette = 'new-year';
effects_assert(strpos(wy_effects_decoration_url('menu'), 'new-year-firecrackers-40.png') !== false, 'New Year should use the firecracker menu icon.');
effects_assert(wy_effects_border_preset() === 'new-year' && strpos(wy_effects_border_image_url(), 'new-year-fu.png') !== false, 'New Year should use the Fu border decoration.');
effects_assert(in_array('wayu-border-new-year', wy_effects_body_class([]), true), 'New Year border class should be enabled.');
effects_assert(strpos(wy_effects_decoration_url('cursor'), 'cursor-new-year-couplet.png') !== false, 'New Year should use the spring couplet cursor.');
effects_assert(strpos(wy_effects_cursor_pointer_url(), 'cursor-hand-new-year.png') !== false, 'New Year links should use the matching hand cursor.');
effects_assert(strpos(wy_effects_menu_icon_html(), 'new-year-firecrackers-40.png') !== false, 'New Year first-paint menu should include the firecracker icon.');
$palette = 'default';
effects_assert(wy_effects_border_preset() === 'none', 'Default palette should preserve the original border.');
$palette = 'han-xuzhou';
$options['effects_border_preset'] = 'leaf';
effects_assert(wy_effects_border_preset() === 'leaf' && strpos(wy_effects_border_image_url(), 'leaf-menu.png') !== false, 'Border presets should support leaf decoration.');
$options['effects_border_preset'] = 'blossom';
effects_assert(wy_effects_border_preset() === 'blossom' && strpos(wy_effects_border_image_url(), 'blossom-menu.png') !== false, 'Border presets should support blossom decoration.');
$options['effects_border_preset'] = 'theme';
$palette = 'soft-green';
effects_assert(wy_effects_border_preset() === 'leaf', 'Follow-theme border should select the leaf preset.');
$palette = 'han-xuzhou';
wy_effects_enqueue_assets();
effects_assert(strpos(implode('', $inline_styles['wayu']), 'cursor-han.png') !== false, 'Han cursor CSS should use the selected preset.');
$options['effects_cursor_preset'] = 'custom';
wy_effects_enqueue_assets();
effects_assert(strpos(implode('', $inline_styles['wayu']), 'cursor.png') !== false, 'Custom cursor CSS should be registered.');

$sanitized = wy_effects_sanitize_options([
    'effects_music_open' => ['true'], 'effects_music_volume' => 2,
    'effects_music_url' => 'javascript:alert(1)',
    'effects_animation_type' => 'invalid', 'effects_menu_border_width' => 99,
    'effects_menu_image_position' => 'invalid', 'effects_snow_density' => 999,
    'effects_snow_speed' => -1, 'effects_snow_max_depth' => 0, 'effects_snow_size' => 99,
    'effects_music_tracks' => [
        ['title' => '<b>A</b>', 'url' => '/a.mp3', 'enable' => 'true'],
        ['title' => 'Bad', 'url' => 'javascript:alert(1)', 'enable' => true],
        ['title' => 'Off', 'url' => '/off.mp3', 'enable' => false],
    ],
]);
effects_assert($sanitized['effects_music_open'] === false, 'Array input must not enable music.');
effects_assert($sanitized['effects_music_volume'] === 1, 'Music volume should be clamped.');
effects_assert($sanitized['effects_music_url'] === '', 'Unsafe music URLs must be rejected.');
effects_assert($sanitized['effects_animation_type'] === 'fade-up', 'Invalid animation should use the default.');
effects_assert($sanitized['effects_menu_border_width'] === 12, 'Menu border width should be clamped.');
effects_assert($sanitized['effects_menu_image_position'] === 'right', 'Invalid menu image position should use default.');
effects_assert($sanitized['effects_snow_density'] === 300, 'Snow density should be capped.');
effects_assert($sanitized['effects_snow_speed'] === 0.2 && $sanitized['effects_snow_max_depth'] === 10, 'Snow speed and depth should be clamped.');
effects_assert($sanitized['effects_snow_size'] === 12, 'Snowflake size should be clamped.');
effects_assert(count($sanitized['effects_music_tracks']) === 2 && $sanitized['effects_music_tracks'][0]['title'] === 'A' && $sanitized['effects_music_tracks'][1]['enable'] === false, 'Music track input should be sanitized and retain enabled states.');
effects_assert(wy_effects_sanitize_options(['effects_border_preset' => 'luomo'])['effects_border_preset'] === 'luomo', 'Luomo border preset should survive settings sanitization.');

effects_assert(is_file(__DIR__ . '/../assets/music/徐州味道.mp3') && filesize(__DIR__ . '/../assets/music/徐州味道.mp3') > 1000000, 'Bundled music file is missing or empty.');
foreach (['xuzhou-han-ambient', 'fresh-morning', 'warm-acoustic', 'xuzhou-food', 'xuzhou-han-culture', 'xuzhou-city-life', 'xuzhou-feast'] as $track) {
    effects_assert(is_file(__DIR__ . '/../assets/music/' . $track . '.mp3') && filesize(__DIR__ . '/../assets/music/' . $track . '.mp3') > 100000, 'Generated music track is missing: ' . $track);
}
foreach (['han-menu-cloud-40.png', 'han-stone-40.png', 'leaf-menu-40.png', 'blossom-menu-40.png', 'wayu-fish-cursor-40.png', 'luomo-guoqiangzi-40.png', 'china-papercut-40.png', 'new-year-firecrackers-40.png'] as $decoration) {
    effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/small/' . $decoration), 'Optimized menu icon is missing: ' . $decoration);
}
foreach (['cursor-han.png', 'cursor-default.png', 'cursor-leaf.png', 'cursor-blossom.png', 'cursor-luomo.png', 'cursor-china-brush.png', 'cursor-new-year-couplet.png'] as $decoration) {
    effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/small/' . $decoration), 'Arrow cursor resource is missing: ' . $decoration);
}
foreach (['cursor-han', 'cursor-default', 'cursor-leaf', 'cursor-blossom'] as $cursor) {
    $svg = file_get_contents(__DIR__ . '/../assets/img/decorations/generated/' . $cursor . '.svg');
    effects_assert(strpos($svg, 'M6 2 6 25') !== false && strpos($svg, 'stroke-linejoin="round"') !== false, 'Cursor should use an upper-left arrow shape, not a square icon.');
}
$luomoCursor = file_get_contents(__DIR__ . '/../assets/img/decorations/generated/cursor-luomo.svg');
effects_assert(strpos($luomoCursor, 'M3 2c6 1') !== false && strpos($luomoCursor, 'a95e1e') !== false, 'Luomo cursor should depict a diagonal wrap with sanzi texture.');
$chinaCursor = file_get_contents(__DIR__ . '/../assets/img/decorations/generated/cursor-china-brush.svg');
effects_assert(strpos($chinaCursor, 'M2 2c4') !== false && strpos($chinaCursor, '#a91824') !== false, 'China Red cursor should depict a diagonal calligraphy brush.');
foreach (['cursor-hand-default.png', 'cursor-hand-leaf.png', 'cursor-hand-blossom.png', 'cursor-hand-han.png', 'cursor-hand-luomo.png', 'cursor-hand-china.png', 'cursor-hand-new-year.png'] as $hand) {
    effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/small/' . $hand), 'Hand cursor resource is missing: ' . $hand);
}
effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/luomo-aozi.png'), 'Luomo aozi image is missing.');
effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/china-knot.png'), 'Chinese knot image is missing.');
effects_assert(is_file(__DIR__ . '/../assets/img/decorations/generated/new-year-fu.png'), 'New Year Fu image is missing.');
effects_assert(wy_effects_sanitize_options(['effects_border_preset' => 'new-year'])['effects_border_preset'] === 'new-year', 'New Year border preset should survive settings sanitization.');
effects_assert(wy_effects_sanitize_options(['effects_border_preset' => 'china'])['effects_border_preset'] === 'china', 'China border preset should survive settings sanitization.');
$release = file_get_contents(__DIR__ . '/../scripts/package-release.sh');
effects_assert(strpos($release, 'assets/dist/js/effects.min.js') !== false, 'Release must include the effects loader.');
effects_assert(strpos($release, 'assets/music') !== false, 'Release must include music assets.');
$script = file_get_contents(__DIR__ . '/../assets/js/effects.js');
effects_assert(strpos($script, 'new Audio()') !== false && strpos($script, 'setMusicTrack(true)') !== false, 'Music should initialize a reusable playlist player.');
effects_assert(strpos($script, 'setMusicTrack(false)') !== false && strpos($script, 'Math.random() * playlist.length') !== false, 'Music should rotate randomly when a track ends.');
effects_assert(strpos($script, 'function openMusicSettings()') !== false, 'Music settings dialog should be available.');
effects_assert(strpos($script, "'random', 'order', 'single'") !== false, 'Music settings should support random, ordered and single-loop modes.');
effects_assert(strpos($script, 'wayu_music_settings') !== false, 'Frontend music preferences should persist locally.');
effects_assert(strpos($script, 'wayu-music-loop') !== false, 'Music settings should include an independent loop toggle.');
effects_assert(strpos($script, 'wayu-music-prev') !== false && strpos($script, 'wayu-music-next') !== false, 'Music settings should include previous and next icon buttons.');
effects_assert(strpos($script, 'function changeMusicTrack') !== false, 'Previous and next buttons should change tracks.');
effects_assert(strpos($script, 'isMusicControlInteraction') !== false, 'Theme and control clicks should not autoplay music.');
effects_assert(strpos($script, 'function clearSnow()') !== false && strpos($script, 'snow.depth = 0') !== false, 'Snow clear should reset accumulated depth.');
effects_assert(strpos($script, 'snow.flakes = snow.flakes.map') !== false, 'Snow clear should respawn flakes above the viewport instead of instantly rebuilding snow.');
effects_assert(strpos($script, 'requestAnimationFrame') !== false && strpos($script, 'prefers-reduced-motion') !== false, 'Snow should animate and respect reduced motion.');
effects_assert(strpos($script, 'function drawSnowflake') !== false && strpos($script, 'flake.rotation') !== false, 'Snow should use rotating six-branch snowflakes instead of circles.');
effects_assert(strpos($script, 'config.snow.size || 6') !== false, 'Snowflake size should be configurable and larger by default.');
$style = file_get_contents(__DIR__ . '/../assets/style/polish.less');
effects_assert(strpos($style, '@keyframes wayu-effect-fade-up') !== false, 'Fade-up animation is missing.');
effects_assert(strpos($style, '.wayu-music-settings-dialog') !== false, 'Music settings dialog styles are missing.');
effects_assert(strpos($style, '#wayu-snow-canvas') !== false && strpos($style, '#menus li.menu-item > a') !== false, 'Snow or per-menu border styles are missing.');
effects_assert(strpos($style, 'body.wayu-border-image') !== false && strpos($style, 'body.wayu-han-decor') !== false, 'Han culture should include a real border image style.');
effects_assert(strpos($style, 'body.wayu-border-image') !== false && strpos($style, 'body.wayu-border-dashed') !== false, 'Border presets should include image and dashed styles.');
$borderStyleStart = strpos($style, 'body.wayu-border-image');
effects_assert(strpos(substr($style, $borderStyleStart, 500), '.p-block') === false, 'Border decoration should exclude p-block containers.');
effects_assert(strpos($style, 'han-sachet.png') !== false && strpos($style, 'background: url("../../img/decorations/generated/han-sachet.png")') !== false, 'Han decoration should use the sachet image.');
effects_assert(strpos($style, '.wayu-menu-icon') !== false && strpos($style, 'object-fit: contain') !== false, 'Menu decoration should use an actual icon image.');
effects_assert(strpos($style, 'width: 40px') !== false && strpos($style, 'height: 40px') !== false && strpos($style, 'opacity: 1') !== false, 'Menu icon should be larger and fully opaque.');
effects_assert(strpos($style, 'border: 0') !== false, 'Menu decoration should use background images instead of borders.');
effects_assert(strpos($style, 'height: 50%') !== false && strpos($style, 'opacity: .3') !== false, 'Han sachet should use block-height sizing and lower opacity.');
effects_assert(strpos($style, 'border: 1px solid transparent') !== false, 'Han blocks should keep borders transparent.');
effects_assert(strpos($style, '#posts .post-item,') !== false && strpos($style, '#posts .post-item-block,') !== false, 'Han border should cover every article list item and card.');
$header = file_get_contents(__DIR__ . '/../header.php');
effects_assert(strpos($header, 'wy_effects_body_class([])') !== false, 'Header should merge effect classes for cursor and Han decoration.');
effects_assert(strpos($header, "implode(' ', \$wayu_effect_body_classes)") !== false, 'Header should output the merged effect classes.');
effects_assert(strpos($style, 'right: 24px') !== false && strpos($style, 'top: 90px') !== false && strpos($style, 'z-index: 100001') !== false, 'Effect controls should stay visible on the upper right without covering bottom controls.');
effects_assert(strpos($style, '#wayu-snow-clear') !== false && strpos($style, 'top: 180px') !== false, 'Snow clear should be grouped below the music control without covering other buttons.');

$fields = (new \Wayu\Theme\setting\options\OptionEffects())->get_fields();
$defaults = [];
foreach ($fields['fields'] as $field) {
    $defaults[$field['id']] = $field['sdt'] ?? null;
}
effects_assert($defaults['effects_music_open'] === false && $defaults['effects_snow_open'] === false, 'Music and snow settings must be opt-in.');
effects_assert($defaults['effects_animation_open'] === false, 'Animations must be opt-in.');
effects_assert($defaults['effects_snow_accumulate'] === true && $defaults['effects_snow_clear'] === true, 'Accumulation and clearing should be available by default when snow is enabled.');
effects_assert($defaults['effects_music_random'] === true, 'Random playlist should be available by default when music is enabled.');
effects_assert($defaults['effects_menu_preset'] === 'theme' && $defaults['effects_cursor_preset'] === 'theme', 'Decorations should follow the active palette by default.');
effects_assert($defaults['effects_border_open'] === true, 'Border decoration should be available by default for the Han palette.');
effects_assert($defaults['effects_border_preset'] === 'theme', 'Border decoration should follow the active theme by default.');
effects_assert($defaults['effects_snow_size'] === 6, 'Snowflake size should default to 6px.');
effects_assert($defaults['effects_music_home_only'] === false, 'Home-only playback should be disabled by default.');
effects_assert(is_array($defaults['effects_music_tracks']) && count($defaults['effects_music_tracks']) === 8, 'Default music tracks should be visible and enabled in settings.');
effects_assert(count(array_filter($defaults['effects_music_tracks'], function ($track) { return $track['enable']; })) === 8, 'All built-in tracks should be selected by default.');
effects_assert(strpos(file_get_contents(__DIR__ . '/../inc/setting/options/OptionEffects.php'), "'id' => 'effects_music_url'") === false, 'Legacy single music URL field should be removed from settings.');

$music_field = null;
foreach ($fields['fields'] as $field) {
    if ($field['id'] === 'effects_music_tracks') {
        $music_field = $field;
        break;
    }
}
effects_assert(is_array($music_field) && count($music_field['value']) === 8, 'Existing installations should also display default tracks.');
$options['effects_music_tracks'] = [
    ['title' => 'Custom song', 'url' => '/custom.mp3', 'enable' => true],
    ['title' => '徐州味道', 'url' => 'https://example.test/wp-content/themes/wayu/assets/music/' . rawurlencode('徐州味道.mp3'), 'enable' => false],
];
$fields = (new \Wayu\Theme\setting\options\OptionEffects())->get_fields();
$music_field = null;
foreach ($fields['fields'] as $field) {
    if ($field['id'] === 'effects_music_tracks') {
        $music_field = $field;
        break;
    }
}
effects_assert(is_array($music_field) && count($music_field['value']) === 9, 'Existing custom tracks and missing built-in tracks should be merged.');
effects_assert($music_field['value'][1]['enable'] === false, 'Existing disabled state should be preserved when merging default tracks.');
effects_assert($music_field['value'][8]['title'] === '大席飘香', 'New Xuzhou songs should be appended to the admin playlist.');
$options['effects_music_tracks'] = [];

echo "Effects tests passed\n";
