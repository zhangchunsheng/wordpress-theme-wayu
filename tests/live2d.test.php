<?php

define('WAYU', 'wayu');
define('WAYU_CUR_VER_STR', 'test');
$options = [];
$home = false;
$enqueued = [];
$inline = [];

function live2d_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

function add_action(...$args) {}
function add_filter(...$args) {}
function __($text, $domain = null) { return $text; }
function esc_url_raw($url) { return trim((string)$url); }
function sanitize_text_field($text) { return trim(preg_replace('/\s+/', ' ', strip_tags((string)$text))); }
function wp_parse_url($url, $component = -1) { return $component === -1 ? parse_url($url) : parse_url($url, $component); }
function wp_json_encode($data, $flags = 0) { return json_encode($data, $flags); }
function wy_get_static_url() { return 'https://example.test/wp-content/themes/wayu'; }
function wy_get_option($key, $default = null) { global $options; return $options[$key] ?? $default; }
function wy_is_checked($key, $default = false) { global $options; $value = $options[$key] ?? $default; return in_array($value, [true, 1, '1', 'true', 'on'], true); }
function is_home() { global $home; return $home; }
function is_front_page() { global $home; return $home; }
function wp_enqueue_script($handle, $src, $deps = [], $version = null, $footer = false) { global $enqueued; $enqueued[$handle] = compact('src', 'deps', 'version', 'footer'); }
function wp_add_inline_script($handle, $code, $position = 'after') { global $inline; $inline[$handle][$position] = $code; }

require __DIR__ . '/../inc/live2d.php';
require __DIR__ . '/../inc/setting/options/BaseOptionItem.php';
require __DIR__ . '/../inc/setting/options/OptionLive2d.php';

live2d_assert(wy_live2d_config() === [], 'Live2D must be disabled by default.');
$options['live2d_open'] = true;
$options['live2d_home_only'] = true;
live2d_assert(wy_live2d_config() === [], 'Home-only Live2D should be disabled on non-home pages.');
$home = true;
live2d_assert(wy_live2d_config() !== [], 'Home-only Live2D should be enabled on the homepage.');
$home = false;
unset($options['live2d_home_only']);
$options['live2d_open'] = false;
wy_live2d_enqueue_assets();
live2d_assert($enqueued === [], 'No scripts should be enqueued while Live2D is disabled.');

$options['live2d_open'] = true;
$config = wy_live2d_config();
live2d_assert($config['modelJsonPath'] === 'https://example.test/wp-content/themes/wayu/assets/libs/live2d/models/shizuku/shizuku.model.json', 'The default model should use local theme assets.');
live2d_assert($config['position'] === 'right' && $config['width'] === 200 && $config['height'] === 400, 'Default display configuration is incorrect.');
live2d_assert($config['mobileShow'] === false && $config['respectReducedMotion'] === true, 'Mobile and reduced-motion defaults are incorrect.');
live2d_assert($config['lazyLoad'] === true, 'Live2D should defer heavy initialization until user interaction by default.');
live2d_assert($config['dialog'] === true, 'Chinese dialog should be enabled by default when Live2D is enabled.');
live2d_assert(in_array('你好呀，我是蛙鱼，欢迎来到我的博客！', $config['welcomeMessages'], true), 'Default Chinese welcome messages are missing.');
live2d_assert(in_array('嘻嘻，再点我就要害羞啦！', $config['tapMessages'], true), 'Default Chinese tap messages are missing.');
live2d_assert($config['loadingText'] === '正在召唤蛙鱼，请稍候…', 'Chinese loading text is incorrect.');
live2d_assert($config['voiceEnabled'] === true && count($config['voiceMap']) === 7, 'Built-in Chinese voice map should be enabled and complete.');
live2d_assert($config['muteModelAudio'] === true, 'Native model audio should be muted while Chinese voice is enabled.');
live2d_assert($config['voiceMap'][$config['loadingText']] === 'https://example.test/wp-content/themes/wayu/assets/libs/live2d/voice/zh-CN/loading.mp3', 'Loading text and voice should match exactly.');

$options['live2d_model'] = 'koharu';
live2d_assert(strpos(wy_live2d_config()['modelJsonPath'], '/models/koharu/koharu.model.json') !== false, 'Koharu preset should use its local model JSON.');
$options['live2d_model'] = 'haruto';
live2d_assert(strpos(wy_live2d_config()['modelJsonPath'], '/models/haruto/haruto.model.json') !== false, 'Haruto preset should use its local model JSON.');
$options['live2d_model'] = 'shizuku';

wy_live2d_enqueue_assets();
live2d_assert(isset($enqueued['wayu-live2d-engine'], $enqueued['wayu-live2d']), 'Both the runtime and loader should be enqueued.');
live2d_assert(in_array('wayu-live2d-engine', $enqueued['wayu-live2d']['deps'], true), 'The loader must depend on the Live2D runtime.');
$json = $inline['wayu-live2d-engine']['before'];
live2d_assert(strpos($json, 'window.WAYU_LIVE2D_CONFIG=') === 0, 'Inline configuration should be attached before the runtime.');
$decoded = json_decode(substr($json, strlen('window.WAYU_LIVE2D_CONFIG='), -1), true);
live2d_assert($decoded['modelJsonPath'] === $config['modelJsonPath'], 'Inline configuration should be valid JSON.');

$options['live2d_model'] = 'custom';
$options['live2d_voice_open'] = false;
live2d_assert(wy_live2d_config()['muteModelAudio'] === false, 'Native model audio should be restored when Chinese voice is disabled.');
$options['live2d_voice_open'] = true;
$options['live2d_model_url'] = '/models/custom/model.json';
live2d_assert(wy_live2d_config()['modelJsonPath'] === '/models/custom/model.json', 'Site-relative custom model paths should be supported.');
live2d_assert(wy_live2d_safe_model_url('//evil.test/model.json') === '', 'Protocol-relative external URLs must be rejected.');
live2d_assert(wy_live2d_safe_model_url('javascript:alert(1)') === '', 'Script URLs must be rejected.');
live2d_assert(wy_live2d_safe_model_url(['bad']) === '', 'Non-scalar model URLs must be rejected.');

$sanitized = wy_live2d_sanitize_options([
    'live2d_open' => ['true'], 'live2d_position' => 'invalid',
    'live2d_width' => 9999, 'live2d_height' => -1,
    'live2d_opacity' => -1, 'live2d_scale' => 'invalid',
    'live2d_model_url' => 'javascript:alert(1)',
    'live2d_welcome_messages' => "你好<script>alert(1)</script>\n第二条欢迎语",
    'live2d_dialog_duration' => 99999,
    'live2d_model' => 'invalid',
    'live2d_voice_open' => ['true'],
    'live2d_mute_model_audio' => ['true'],
    'live2d_voice_map' => "自定义语音 | https://example.test/custom.mp3\n非法语音 | javascript:alert(1)",
]);
live2d_assert($sanitized['live2d_open'] === false, 'Array input must not enable Live2D.');
live2d_assert($sanitized['live2d_position'] === 'right', 'Invalid positions should use the default.');
live2d_assert($sanitized['live2d_width'] === 500 && $sanitized['live2d_height'] === 120, 'Dimensions should be clamped.');
live2d_assert($sanitized['live2d_opacity'] === 0.1 && $sanitized['live2d_scale'] === 1, 'Opacity and scale should be normalized.');
live2d_assert($sanitized['live2d_model_url'] === '', 'Unsafe model URLs should be removed.');
live2d_assert($sanitized['live2d_welcome_messages'] === "你好alert(1)\n第二条欢迎语", 'Dialog messages should be plain text and preserve multiple lines.');
live2d_assert($sanitized['live2d_dialog_duration'] === 15000, 'Dialog duration should be clamped.');
live2d_assert($sanitized['live2d_model'] === 'shizuku', 'Invalid model presets should use Shizuku.');
live2d_assert($sanitized['live2d_voice_open'] === false, 'Array input must not enable voice.');
live2d_assert($sanitized['live2d_mute_model_audio'] === false, 'Array input must not enable native audio muting.');
live2d_assert($sanitized['live2d_voice_map'] === '自定义语音 | https://example.test/custom.mp3', 'Custom voice map should keep valid text/URL pairs only.');

$base = __DIR__ . '/../assets/libs/live2d';
foreach (['L2Dwidget.min.js', 'L2Dwidget.0.min.js', 'LICENSE-Live2DWidget.txt', 'NOTICE.md'] as $file) {
    live2d_assert(is_file($base . '/' . $file), 'Required Live2D runtime or license file is missing: ' . $file);
}
$model_base = $base . '/models/shizuku';
$model = json_decode(file_get_contents($model_base . '/shizuku.model.json'), true, 512, JSON_THROW_ON_ERROR);
$required = [$model['model'], $model['physics'], $model['pose']];
$required = array_merge($required, $model['textures']);
foreach ($model['expressions'] as $expression) {
    $required[] = $expression['file'];
}
foreach ($model['motions'] as $motions) {
    foreach ($motions as $motion) {
        $required[] = $motion['file'];
        if (isset($motion['sound'])) {
            $required[] = $motion['sound'];
        }
    }
}
foreach ($required as $file) {
    live2d_assert(is_file($model_base . '/' . $file), 'Model reference is missing: ' . $file);
}
foreach (['koharu', 'haruto'] as $preset) {
    $preset_base = $base . '/models/' . $preset;
    $preset_model = json_decode(file_get_contents($preset_base . '/' . $preset . '.model.json'), true, 512, JSON_THROW_ON_ERROR);
    $preset_files = array_merge([$preset_model['model'], $preset_model['physics']], $preset_model['textures']);
    foreach ($preset_model['motions'] as $motions) {
        foreach ($motions as $motion) {
            $preset_files[] = $motion['file'];
        }
    }
    foreach ($preset_files as $file) {
        live2d_assert(is_file($preset_base . '/' . $file), 'Preset model reference is missing: ' . $preset . '/' . $file);
    }
}
foreach (['loading', 'welcome-01', 'welcome-02', 'welcome-03', 'tap-01', 'tap-02', 'tap-03'] as $voice) {
    live2d_assert(is_file($base . '/voice/zh-CN/' . $voice . '.mp3') && filesize($base . '/voice/zh-CN/' . $voice . '.mp3') > 1000, 'Chinese voice file is missing or empty: ' . $voice);
}

$release = file_get_contents(__DIR__ . '/../scripts/package-release.sh');
live2d_assert(strpos($release, 'assets/dist/js/live2d.min.js') !== false, 'Release package must include the compiled loader.');
live2d_assert(strpos($release, 'assets/libs/live2d') !== false, 'Release package must include runtime and model assets.');

$fields = (new \Wayu\Theme\setting\options\OptionLive2d())->get_fields();
$defaults = [];
foreach ($fields['fields'] as $field) {
    $defaults[$field['id']] = $field['sdt'] ?? null;
}
live2d_assert($defaults['live2d_open'] === false, 'Live2D settings must be opt-in.');
live2d_assert($defaults['live2d_home_only'] === false, 'Home-only Live2D should be disabled by default.');
live2d_assert($defaults['live2d_lazy_load'] === true, 'Live2D lazy loading should default to interaction-based initialization.');
live2d_assert($defaults['live2d_mobile_show'] === false, 'Mobile Live2D must be opt-in.');
live2d_assert($defaults['live2d_dialog'] === true, 'Chinese dialog should default to enabled.');
live2d_assert($defaults['live2d_model'] === 'shizuku', 'Model selector should default to Shizuku.');
live2d_assert($defaults['live2d_voice_open'] === true, 'Chinese voice should default to enabled when Live2D is enabled.');
live2d_assert($defaults['live2d_mute_model_audio'] === true, 'Native model audio muting should default to enabled.');
live2d_assert(strpos($defaults['live2d_welcome_messages'], '你好呀，我是蛙鱼') !== false, 'Settings should provide Chinese welcome defaults.');

$wayu_source = file_get_contents(__DIR__ . '/../assets/js/wayu.js');
$live2d_source = file_get_contents(__DIR__ . '/../assets/js/live2d.js');
live2d_assert(strpos($wayu_source, "CustomEvent('wayu:page-change')") !== false, 'PJAX navigation should announce page changes.');
live2d_assert(strpos($live2d_source, "addEventListener('wayu:page-change'") !== false, 'Live2D should restore a canvas removed by PJAX navigation.');
live2d_assert(strpos($live2d_source, "on('create-dialog'") !== false, 'Chinese loading and welcome messages should use the dialog lifecycle.');
live2d_assert(strpos($live2d_source, "on('tap', showTapMessage)") !== false, 'Chinese tap messages should use the runtime tap event.');
live2d_assert(strpos($live2d_source, 'dialog.innerText = message') !== false, 'Dialog content must be written as plain text.');
live2d_assert(strpos($live2d_source, 'hitokoto: false') !== false, 'Third-party hitokoto requests must remain disabled.');
live2d_assert(strpos($live2d_source, 'function live2dAvailable') !== false, 'Live2D should support home-only visibility.');
live2d_assert(strpos($live2d_source, 'config.homeOnly') !== false, 'Home-only configuration should be exposed to the loader.');
live2d_assert(strpos($live2d_source, 'config.lazyLoad') !== false, 'Lazy initialization should be exposed to the loader.');
live2d_assert(strpos($live2d_source, 'isLive2dControlInteraction') !== false, 'Theme controls should not trigger Live2D initialization.');
live2d_assert(strpos($live2d_source, '.themePalette, .wayu-theme-palette') !== false, 'Palette clicks should not load Live2D.');
live2d_assert(strpos($live2d_source, 'new Audio(config.voiceMap[message])') !== false, 'Chinese voice should play the audio mapped to the visible text.');
live2d_assert(strpos($live2d_source, "addEventListener('pointerdown'") !== false, 'Voice playback should retry after the first user interaction.');
live2d_assert(strpos($live2d_source, 'audioPlayer.pause()') !== false, 'Previous voice playback should stop before navigation or replay.');
live2d_assert(strpos($live2d_source, 'function isNativeModelAudio') !== false, 'Native model sounds should be identified separately from Wayu voice.');
live2d_assert(strpos($live2d_source, 'media === audioPlayer') !== false, 'Wayu Chinese audio must be exempt from native model audio muting.');

echo "Live2D tests passed\n";
