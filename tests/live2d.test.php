<?php

define('WAYU', 'wayu');
define('WAYU_CUR_VER_STR', 'test');
$options = [];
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
function wp_enqueue_script($handle, $src, $deps = [], $version = null, $footer = false) { global $enqueued; $enqueued[$handle] = compact('src', 'deps', 'version', 'footer'); }
function wp_add_inline_script($handle, $code, $position = 'after') { global $inline; $inline[$handle][$position] = $code; }

require __DIR__ . '/../inc/live2d.php';
require __DIR__ . '/../inc/setting/options/BaseOptionItem.php';
require __DIR__ . '/../inc/setting/options/OptionLive2d.php';

live2d_assert(wy_live2d_config() === [], 'Live2D must be disabled by default.');
wy_live2d_enqueue_assets();
live2d_assert($enqueued === [], 'No scripts should be enqueued while Live2D is disabled.');

$options['live2d_open'] = true;
$config = wy_live2d_config();
live2d_assert($config['modelJsonPath'] === 'https://example.test/wp-content/themes/wayu/assets/libs/live2d/models/shizuku/shizuku.model.json', 'The default model should use local theme assets.');
live2d_assert($config['position'] === 'right' && $config['width'] === 200 && $config['height'] === 400, 'Default display configuration is incorrect.');
live2d_assert($config['mobileShow'] === false && $config['respectReducedMotion'] === true, 'Mobile and reduced-motion defaults are incorrect.');
live2d_assert($config['dialog'] === true, 'Chinese dialog should be enabled by default when Live2D is enabled.');
live2d_assert(in_array('你好呀，我是蛙鱼，欢迎来到我的博客！', $config['welcomeMessages'], true), 'Default Chinese welcome messages are missing.');
live2d_assert(in_array('嘻嘻，再点我就要害羞啦！', $config['tapMessages'], true), 'Default Chinese tap messages are missing.');
live2d_assert($config['loadingText'] === '正在召唤蛙鱼，请稍候…', 'Chinese loading text is incorrect.');

wy_live2d_enqueue_assets();
live2d_assert(isset($enqueued['wayu-live2d-engine'], $enqueued['wayu-live2d']), 'Both the runtime and loader should be enqueued.');
live2d_assert(in_array('wayu-live2d-engine', $enqueued['wayu-live2d']['deps'], true), 'The loader must depend on the Live2D runtime.');
$json = $inline['wayu-live2d-engine']['before'];
live2d_assert(strpos($json, 'window.WAYU_LIVE2D_CONFIG=') === 0, 'Inline configuration should be attached before the runtime.');
$decoded = json_decode(substr($json, strlen('window.WAYU_LIVE2D_CONFIG='), -1), true);
live2d_assert($decoded['modelJsonPath'] === $config['modelJsonPath'], 'Inline configuration should be valid JSON.');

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
]);
live2d_assert($sanitized['live2d_open'] === false, 'Array input must not enable Live2D.');
live2d_assert($sanitized['live2d_position'] === 'right', 'Invalid positions should use the default.');
live2d_assert($sanitized['live2d_width'] === 500 && $sanitized['live2d_height'] === 120, 'Dimensions should be clamped.');
live2d_assert($sanitized['live2d_opacity'] === 0.1 && $sanitized['live2d_scale'] === 1, 'Opacity and scale should be normalized.');
live2d_assert($sanitized['live2d_model_url'] === '', 'Unsafe model URLs should be removed.');
live2d_assert($sanitized['live2d_welcome_messages'] === "你好alert(1)\n第二条欢迎语", 'Dialog messages should be plain text and preserve multiple lines.');
live2d_assert($sanitized['live2d_dialog_duration'] === 15000, 'Dialog duration should be clamped.');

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

$release = file_get_contents(__DIR__ . '/../scripts/package-release.sh');
live2d_assert(strpos($release, 'assets/dist/js/live2d.min.js') !== false, 'Release package must include the compiled loader.');
live2d_assert(strpos($release, 'assets/libs/live2d') !== false, 'Release package must include runtime and model assets.');

$fields = (new \Wayu\Theme\setting\options\OptionLive2d())->get_fields();
$defaults = [];
foreach ($fields['fields'] as $field) {
    $defaults[$field['id']] = $field['sdt'] ?? null;
}
live2d_assert($defaults['live2d_open'] === false, 'Live2D settings must be opt-in.');
live2d_assert($defaults['live2d_mobile_show'] === false, 'Mobile Live2D must be opt-in.');
live2d_assert($defaults['live2d_dialog'] === true, 'Chinese dialog should default to enabled.');
live2d_assert(strpos($defaults['live2d_welcome_messages'], '你好呀，我是蛙鱼') !== false, 'Settings should provide Chinese welcome defaults.');

$wayu_source = file_get_contents(__DIR__ . '/../assets/js/wayu.js');
$live2d_source = file_get_contents(__DIR__ . '/../assets/js/live2d.js');
live2d_assert(strpos($wayu_source, "CustomEvent('wayu:page-change')") !== false, 'PJAX navigation should announce page changes.');
live2d_assert(strpos($live2d_source, "addEventListener('wayu:page-change'") !== false, 'Live2D should restore a canvas removed by PJAX navigation.');
live2d_assert(strpos($live2d_source, "on('create-dialog'") !== false, 'Chinese loading and welcome messages should use the dialog lifecycle.');
live2d_assert(strpos($live2d_source, "on('tap', showTapMessage)") !== false, 'Chinese tap messages should use the runtime tap event.');
live2d_assert(strpos($live2d_source, 'dialog.innerText = message') !== false, 'Dialog content must be written as plain text.');
live2d_assert(strpos($live2d_source, 'hitokoto: false') !== false, 'Third-party hitokoto requests must remain disabled.');

echo "Live2D tests passed\n";
