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

function wy_live2d_config()
{
    if (!wy_is_checked('live2d_open', false)) {
        return [];
    }
    $model_url = wy_live2d_safe_model_url(wy_get_option('live2d_model_url'));
    if ($model_url === '') {
        $model_url = wy_get_static_url() . '/assets/libs/live2d/models/shizuku/shizuku.model.json';
    }
    return [
        'modelJsonPath' => $model_url,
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
        'dialog' => wy_is_checked('live2d_dialog', false),
        'respectReducedMotion' => wy_is_checked('live2d_respect_reduced_motion', true),
    ];
}

function wy_live2d_sanitize_options($options, $old = null)
{
    if (!is_array($options)) {
        return $options;
    }
    foreach (['live2d_open', 'live2d_mobile_show', 'live2d_dialog', 'live2d_respect_reduced_motion'] as $key) {
        if (array_key_exists($key, $options)) {
            $options[$key] = in_array($options[$key], [true, 1, '1', 'true', 'on'], true);
        }
    }
    if (isset($options['live2d_model_url'])) {
        $options['live2d_model_url'] = wy_live2d_safe_model_url($options['live2d_model_url']);
    }
    if (isset($options['live2d_position']) && !in_array($options['live2d_position'], ['left', 'right'], true)) {
        $options['live2d_position'] = 'right';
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
