<?php

function wy_live2d_number($value, $min, $max, $default, $float = false)
{
    if (!is_numeric($value)) {
        return $default;
    }
    $value = $float ? (float)$value : (int)$value;
    return min($max, max($min, $value));
}

function wy_live2d_safe_model_url($url)
{
    if (!is_scalar($url)) {
        return '';
    }
    $url = trim((string)$url);
    if ($url === '') {
        return '';
    }
    if (preg_match('#^/(?!/)#', $url) === 1) {
        return esc_url_raw($url);
    }
    $scheme = strtolower((string)wp_parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? esc_url_raw($url) : '';
}

function wy_live2d_message_lines($value, $defaults = [])
{
    if ($value === null) {
        $value = $defaults;
    }
    if (is_array($value)) {
        $value = implode("\n", array_filter($value, 'is_scalar'));
    }
    if (!is_scalar($value)) {
        return [];
    }
    $messages = [];
    foreach (preg_split('/\r\n|\r|\n/', (string)$value) as $line) {
        $line = sanitize_text_field($line);
        if ($line === '') {
            continue;
        }
        if (function_exists('mb_substr')) {
            $line = mb_substr($line, 0, 120, 'UTF-8');
        } else {
            $line = substr($line, 0, 120);
        }
        $messages[] = $line;
        if (count($messages) >= 10) {
            break;
        }
    }
    return $messages;
}

function wy_live2d_default_messages($type)
{
    if ($type === 'welcome') {
        return ['你好呀，我是蛙鱼，欢迎来到我的博客！', '今天也要保持好心情哦！', '想找什么内容？从搜索开始吧。'];
    }
    return ['嘻嘻，再点我就要害羞啦！', '别忘了看看最新文章哦！', '愿你今天有所收获！'];
}

function wy_live2d_models()
{
    $base = wy_get_static_url() . '/assets/libs/live2d/models/';
    return [
        'shizuku' => ['label' => 'Shizuku（雫）', 'url' => $base . 'shizuku/shizuku.model.json'],
        'koharu' => ['label' => 'Koharu（小春）', 'url' => $base . 'koharu/koharu.model.json'],
        'haruto' => ['label' => 'Haruto（晴人）', 'url' => $base . 'haruto/haruto.model.json'],
    ];
}

function wy_live2d_selected_model()
{
    $model = wy_get_option('live2d_model');
    if ($model === null) {
        $model = wy_live2d_safe_model_url(wy_get_option('live2d_model_url')) !== '' ? 'custom' : 'shizuku';
    }
    $presets = wy_live2d_models();
    return is_string($model) && ($model === 'custom' || isset($presets[$model])) ? $model : 'shizuku';
}

function wy_live2d_default_voice_map()
{
    $base = wy_get_static_url() . '/assets/libs/live2d/voice/zh-CN/';
    return [
        '正在召唤蛙鱼，请稍候…' => $base . 'loading.mp3',
        '你好呀，我是蛙鱼，欢迎来到我的博客！' => $base . 'welcome-01.mp3',
        '今天也要保持好心情哦！' => $base . 'welcome-02.mp3',
        '想找什么内容？从搜索开始吧。' => $base . 'welcome-03.mp3',
        '嘻嘻，再点我就要害羞啦！' => $base . 'tap-01.mp3',
        '别忘了看看最新文章哦！' => $base . 'tap-02.mp3',
        '愿你今天有所收获！' => $base . 'tap-03.mp3',
    ];
}

function wy_live2d_custom_voice_map($value)
{
    if (!is_scalar($value)) {
        return [];
    }
    $map = [];
    foreach (preg_split('/\r\n|\r|\n/', (string)$value) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) {
            continue;
        }
        list($text, $url) = explode('|', $line, 2);
        $text = sanitize_text_field($text);
        $url = wy_live2d_safe_model_url($url);
        if ($text !== '' && $url !== '') {
            $map[$text] = $url;
        }
        if (count($map) >= 20) {
            break;
        }
    }
    return $map;
}

function wy_live2d_enabled()
{
    return wy_is_checked('live2d_open', false)
        && (!wy_is_checked('live2d_home_only', false) || is_home() || is_front_page());
}

function wy_live2d_config()
{
    if (!wy_live2d_enabled()) {
        return [];
    }
    $selected_model = wy_live2d_selected_model();
    if ($selected_model === 'custom') {
        $model_url = wy_live2d_safe_model_url(wy_get_option('live2d_model_url'));
        if ($model_url === '') {
            $selected_model = 'shizuku';
        }
    }
    if ($selected_model !== 'custom') {
        $presets = wy_live2d_models();
        $model_url = $presets[$selected_model]['url'];
    }
    $voice_map = array_merge(wy_live2d_default_voice_map(), wy_live2d_custom_voice_map(wy_get_option('live2d_voice_map')));
    return [
        'model' => $selected_model,
        'modelJsonPath' => $model_url,
        'homeOnly' => wy_is_checked('live2d_home_only', false),
        'lazyLoad' => wy_is_checked('live2d_lazy_load', true),
        'position' => wy_get_option('live2d_position', 'right') === 'left' ? 'left' : 'right',
        'width' => wy_live2d_number(wy_get_option('live2d_width', 200), 80, 500, 200),
        'height' => wy_live2d_number(wy_get_option('live2d_height', 400), 120, 800, 400),
        'hOffset' => wy_live2d_number(wy_get_option('live2d_h_offset', 0), -500, 500, 0),
        'vOffset' => wy_live2d_number(wy_get_option('live2d_v_offset', -20), -500, 500, -20),
        'scale' => wy_live2d_number(wy_get_option('live2d_scale', 1), 0.5, 3, 1, true),
        'opacity' => wy_live2d_number(wy_get_option('live2d_opacity', 0.9), 0.1, 1, 0.9, true),
        'zIndex' => wy_live2d_number(wy_get_option('live2d_z_index', 998), 1, 9999, 998),
        'mobileShow' => wy_is_checked('live2d_mobile_show', false),
        'mobileScale' => wy_live2d_number(wy_get_option('live2d_mobile_scale', 0.8), 0.5, 1.5, 0.8, true),
        'dialog' => wy_is_checked('live2d_dialog', true),
        'welcomeMessages' => wy_live2d_message_lines(wy_get_option('live2d_welcome_messages'), wy_live2d_default_messages('welcome')),
        'tapMessages' => wy_live2d_message_lines(wy_get_option('live2d_tap_messages'), wy_live2d_default_messages('tap')),
        'loadingText' => wy_live2d_message_lines(wy_get_option('live2d_loading_text', '正在召唤蛙鱼，请稍候…'), [])[0] ?? '',
        'dialogDuration' => wy_live2d_number(wy_get_option('live2d_dialog_duration', 5000), 2000, 15000, 5000),
        'voiceEnabled' => wy_is_checked('live2d_voice_open', true),
        'muteModelAudio' => wy_is_checked('live2d_voice_open', true) && wy_is_checked('live2d_mute_model_audio', true),
        'voiceVolume' => wy_live2d_number(wy_get_option('live2d_voice_volume', 0.8), 0, 1, 0.8, true),
        'voiceMap' => $voice_map,
        'respectReducedMotion' => wy_is_checked('live2d_respect_reduced_motion', true),
    ];
}

function wy_live2d_sanitize_options($options, $old = null)
{
    if (!is_array($options)) {
        return $options;
    }
    foreach (['live2d_open', 'live2d_home_only', 'live2d_lazy_load', 'live2d_mobile_show', 'live2d_dialog', 'live2d_voice_open', 'live2d_mute_model_audio', 'live2d_respect_reduced_motion'] as $key) {
        if (array_key_exists($key, $options)) {
            $options[$key] = in_array($options[$key], [true, 1, '1', 'true', 'on'], true);
        }
    }
    if (isset($options['live2d_model_url'])) {
        $options['live2d_model_url'] = wy_live2d_safe_model_url($options['live2d_model_url']);
    }
    if (isset($options['live2d_model'])) {
        $presets = wy_live2d_models();
        if (!is_string($options['live2d_model']) || ($options['live2d_model'] !== 'custom' && !isset($presets[$options['live2d_model']]))) {
            $options['live2d_model'] = 'shizuku';
        }
    }
    if (isset($options['live2d_voice_map'])) {
        $custom_voices = [];
        foreach (wy_live2d_custom_voice_map($options['live2d_voice_map']) as $text => $url) {
            $custom_voices[] = $text . ' | ' . $url;
        }
        $options['live2d_voice_map'] = implode("\n", $custom_voices);
    }
    if (isset($options['live2d_position']) && !in_array($options['live2d_position'], ['left', 'right'], true)) {
        $options['live2d_position'] = 'right';
    }
    foreach (['live2d_welcome_messages', 'live2d_tap_messages'] as $key) {
        if (array_key_exists($key, $options)) {
            $options[$key] = implode("\n", wy_live2d_message_lines($options[$key], []));
        }
    }
    if (isset($options['live2d_loading_text'])) {
        $options['live2d_loading_text'] = wy_live2d_message_lines($options['live2d_loading_text'], [])[0] ?? '';
    }
    $rules = [
        'live2d_width' => [80, 500, 200, false],
        'live2d_height' => [120, 800, 400, false],
        'live2d_h_offset' => [-500, 500, 0, false],
        'live2d_v_offset' => [-500, 500, -20, false],
        'live2d_scale' => [0.5, 3, 1, true],
        'live2d_opacity' => [0.1, 1, 0.9, true],
        'live2d_z_index' => [1, 9999, 998, false],
        'live2d_mobile_scale' => [0.5, 1.5, 0.8, true],
        'live2d_dialog_duration' => [2000, 15000, 5000, false],
        'live2d_voice_volume' => [0, 1, 0.8, true],
    ];
    foreach ($rules as $key => $rule) {
        if (array_key_exists($key, $options)) {
            $options[$key] = wy_live2d_number($options[$key], $rule[0], $rule[1], $rule[2], $rule[3]);
        }
    }
    return $options;
}

add_filter('wy_sanitize_theme_options', 'wy_live2d_sanitize_options', 10, 2);

function wy_live2d_enqueue_assets()
{
    $config = wy_live2d_config();
    if (empty($config)) {
        return;
    }
    wp_enqueue_script(
        'wayu-live2d-engine',
        wy_get_static_url() . '/assets/libs/live2d/L2Dwidget.min.js',
        [],
        '3.1.4',
        true
    );
    wp_add_inline_script(
        'wayu-live2d-engine',
        'window.WAYU_LIVE2D_CONFIG=' . wp_json_encode(
            $config,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ) . ';',
        'before'
    );
    wp_enqueue_script(
        'wayu-live2d',
        wy_get_static_url() . '/assets/dist/js/live2d.min.js',
        ['wayu-live2d-engine'],
        WAYU_CUR_VER_STR,
        true
    );
}

add_action('wp_enqueue_scripts', 'wy_live2d_enqueue_assets', 30);
