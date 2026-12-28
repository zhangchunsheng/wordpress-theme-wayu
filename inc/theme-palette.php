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
        'luomo-xuzhou' => [
            'label' => __('烙馍主题', WAYU),
            'color' => '#b86b32',
        ],
        'china-red' => [
            'label' => __('中国红', WAYU),
            'color' => '#c81623',
        ],
        'new-year' => [
            'label' => __('过年啦', WAYU),
            'color' => '#d92d20',
        ],
    ];
}

function wy_theme_default_palette()
{
    $default = wy_get_option('theme_light_palette', 'default');
    return is_string($default) && array_key_exists($default, wy_theme_palette_options()) ? $default : 'default';
}

function wy_theme_light_palette()
{
    $default = wy_theme_default_palette();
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

function wy_theme_palette_preload_images()
{
    $images = [];
    if (wy_is_checked('effects_menu_image_open', false)) {
        $images = array_merge($images, array_values(wy_effects_decoration_presets('menu')));
    }
    if (wy_is_checked('effects_cursor_open', false)) {
        $images = array_merge($images, array_values(wy_effects_decoration_presets('cursor')));
        $images = array_merge($images, array_values(wy_effects_decoration_presets('cursor-pointer')));
    }
    if (wy_effects_border_open()) {
        $images[] = wy_get_static_url() . '/assets/img/decorations/generated/han-sachet.png';
        $images[] = wy_get_static_url() . '/assets/img/decorations/generated/luomo-aozi.png';
        $images[] = wy_get_static_url() . '/assets/img/decorations/generated/china-knot.png';
        $images[] = wy_get_static_url() . '/assets/img/decorations/generated/new-year-fu.png';
        $image = wy_effects_border_image_url();
        if ($image !== '') {
            $images[] = $image;
        }
    }
    $images = array_values(array_unique(array_filter($images)));
    return $images;
}

function wy_theme_palette_icon($class = '')
{
    $class = trim('wayu-icon wayu-icon-palette ' . $class);
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3a9 9 0 0 0 0 18c1.5 0 2.2-.9 1.6-2-.5-.9-.1-1.9.9-2.1 1.1-.2 2.2-.5 3.1-1.2A9 9 0 0 0 12 3Z"/><circle cx="7.5" cy="10" r="1.2"/><circle cx="10" cy="7" r="1.2"/><circle cx="14" cy="7.5" r="1.2"/><circle cx="16.5" cy="11" r="1.2"/></svg>';
}

add_filter('wy_sanitize_theme_options', 'wy_sanitize_theme_palette_options', 10, 2);
