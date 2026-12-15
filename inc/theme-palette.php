<?php

function wy_theme_palette_options()
{
    return [
        'default' => [
            'label' => __('默认主题', WAYU),
            'color' => '#1c60f3',
        ],
        'soft-green' => [
            'label' => __('柔和绿', WAYU),
            'color' => '#577909',
        ],
        'light-pink' => [
            'label' => __('浅粉', WAYU),
            'color' => '#e17092',
        ],
        'han-xuzhou' => [
            'label' => __('徐州汉文化', WAYU),
            'color' => '#9e2b25',
        ],
    ];
}

function wy_theme_light_palette()
{
    $default = wy_get_option('theme_light_palette', 'default');
    if (!is_string($default) || !array_key_exists($default, wy_theme_palette_options())) {
        $default = 'default';
    }
    $palette = wy_is_checked('theme_palette_s', true) && isset($_COOKIE['wayu_palette'])
        ? $_COOKIE['wayu_palette']
        : $default;
    return is_string($palette) && array_key_exists($palette, wy_theme_palette_options()) ? $palette : $default;
}

function wy_sanitize_theme_palette_options($options, $old = null)
{
    if (!is_array($options)) {
        return $options;
    }
    if (isset($options['theme_light_palette']) && (!is_string($options['theme_light_palette']) || !array_key_exists($options['theme_light_palette'], wy_theme_palette_options()))) {
        $options['theme_light_palette'] = 'default';
    }
    if (array_key_exists('theme_palette_s', $options)) {
        $options['theme_palette_s'] = in_array($options['theme_palette_s'], [true, 1, '1', 'true', 'on'], true);
    }
    return $options;
}

add_filter('wy_sanitize_theme_options', 'wy_sanitize_theme_palette_options', 10, 2);
