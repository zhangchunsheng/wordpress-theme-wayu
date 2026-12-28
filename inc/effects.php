<?php

function wy_effects_safe_asset_url($url)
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

function wy_effects_number($value, $min, $max, $default, $float = false)
{
    if (!is_numeric($value)) {
        return $default;
    }
    $value = $float ? (float)$value : (int)$value;
    return min($max, max($min, $value));
}

function wy_effects_decoration_presets($type)
{
    $base = wy_get_static_url() . '/assets/img/decorations/generated/small/';
    if ($type === 'menu') {
        return [
            'han-cloud' => $base . 'han-menu-cloud-40.png',
            'leaf' => $base . 'leaf-menu-40.png',
            'blossom' => $base . 'blossom-menu-40.png',
            'fish' => $base . 'wayu-fish-cursor-40.png',
            'luomo-rack' => $base . 'luomo-guoqiangzi-40.png',
            'china-papercut' => $base . 'china-papercut-40.png',
            'new-year-firecrackers' => $base . 'new-year-firecrackers-40.png',
        ];
    }
    if ($type === 'cursor-pointer') {
        return [
            'han-seal' => $base . 'cursor-hand-han.png',
            'fish' => $base . 'cursor-hand-default.png',
            'leaf' => $base . 'cursor-hand-leaf.png',
            'blossom' => $base . 'cursor-hand-blossom.png',
            'luomo-wrap' => $base . 'cursor-hand-luomo.png',
            'china-brush' => $base . 'cursor-hand-china.png',
            'new-year-couplet' => $base . 'cursor-hand-new-year.png',
        ];
    }
    return [
        'han-seal' => $base . 'cursor-han.png',
        'fish' => $base . 'cursor-default.png',
        'leaf' => $base . 'cursor-leaf.png',
        'blossom' => $base . 'cursor-blossom.png',
        'luomo-wrap' => $base . 'cursor-luomo.png',
        'china-brush' => $base . 'cursor-china-brush.png',
        'new-year-couplet' => $base . 'cursor-new-year-couplet.png',
    ];
}

function wy_effects_decoration_preset($type)
{
    $key = 'effects_' . $type . '_preset';
    $url_key = $type === 'menu' ? 'effects_menu_image_url' : 'effects_cursor_url';
    $preset = wy_get_option($key);
    if ($preset === null) {
        $preset = wy_effects_safe_asset_url(wy_get_option($url_key)) !== '' ? 'custom' : 'theme';
    }
    $allowed = array_merge(['theme', 'custom'], array_keys(wy_effects_decoration_presets($type)));
    return in_array($preset, $allowed, true) ? $preset : 'theme';
}

function wy_effects_decoration_url($type)
{
    $preset = wy_effects_decoration_preset($type);
    if ($preset === 'custom') {
        return wy_effects_safe_asset_url(wy_get_option($type === 'menu' ? 'effects_menu_image_url' : 'effects_cursor_url'));
    }
    if ($preset === 'theme') {
        $palette = wy_theme_light_palette();
        if ($type === 'menu') {
            $map = ['han-xuzhou' => 'han-cloud', 'soft-green' => 'leaf', 'light-pink' => 'blossom', 'luomo-xuzhou' => 'luomo-rack', 'china-red' => 'china-papercut', 'new-year' => 'new-year-firecrackers', 'default' => 'fish'];
            $preset = $map[$palette] ?? 'fish';
        } else {
            $map = ['han-xuzhou' => 'han-seal', 'soft-green' => 'leaf', 'light-pink' => 'blossom', 'luomo-xuzhou' => 'luomo-wrap', 'china-red' => 'china-brush', 'new-year' => 'new-year-couplet', 'default' => 'fish'];
            $preset = $map[$palette] ?? 'fish';
        }
    }
    $presets = wy_effects_decoration_presets($type);
    return $presets[$preset] ?? '';
}

function wy_effects_cursor_pointer_url()
{
    $preset = wy_effects_decoration_preset('cursor');
    if ($preset === 'theme') {
        $map = ['han-xuzhou' => 'han-seal', 'soft-green' => 'leaf', 'light-pink' => 'blossom', 'luomo-xuzhou' => 'luomo-wrap', 'china-red' => 'china-brush', 'new-year' => 'new-year-couplet', 'default' => 'fish'];
        $preset = $map[wy_theme_light_palette()] ?? 'fish';
    }
    $presets = wy_effects_decoration_presets('cursor-pointer');
    return $presets[$preset] ?? $presets['fish'];
}

function wy_effects_cursor_css()
{
    $cursor = wy_effects_decoration_url('cursor');
    if ($cursor === '') {
        return '';
    }
    $cursor_css = str_replace(['"', '\\'], ['%22', '%5C'], $cursor);
    $css = 'body.wayu-effects-custom-cursor{cursor:url("' . $cursor_css . '") 2 2,auto}';
    $pointer = wy_effects_cursor_pointer_url();
    if ($pointer !== '') {
        $pointer_css = str_replace(['"', '\\'], ['%22', '%5C'], $pointer);
        $css .= 'body.wayu-effects-custom-cursor a,body.wayu-effects-custom-cursor button,body.wayu-effects-custom-cursor [role="button"],body.wayu-effects-custom-cursor input[type="button"],body.wayu-effects-custom-cursor input[type="submit"],body.wayu-effects-custom-cursor input[type="reset"],body.wayu-effects-custom-cursor select,body.wayu-effects-custom-cursor summary{cursor:url("' . $pointer_css . '") 10 2,pointer}';
    }
    return $css;
}

function wy_effects_border_open()
{
    return wy_is_checked('effects_border_open', wy_is_checked('effects_han_decor_open', true));
}

function wy_effects_border_preset_value()
{
    $preset = wy_get_option('effects_border_preset', 'theme');
    $allowed = ['theme', 'han', 'luomo', 'china', 'new-year', 'leaf', 'blossom', 'solid', 'dashed', 'custom'];
    return in_array($preset, $allowed, true) ? $preset : 'theme';
}

function wy_effects_border_preset()
{
    $preset = wy_effects_border_preset_value();
    if ($preset !== 'theme') {
        return $preset;
    }
    $map = ['default' => 'none', 'soft-green' => 'leaf', 'light-pink' => 'blossom', 'han-xuzhou' => 'han', 'luomo-xuzhou' => 'luomo', 'china-red' => 'china', 'new-year' => 'new-year'];
    return $map[wy_theme_light_palette()] ?? 'solid';
}

function wy_effects_border_image_url()
{
    $preset = wy_effects_border_preset();
    if ($preset === 'custom') {
        return wy_effects_safe_asset_url(wy_get_option('effects_border_image_url'));
    }
    $images = [
        'han' => 'han-stone.png',
        'luomo' => 'luomo-aozi.png',
        'china' => 'china-knot.png',
        'new-year' => 'new-year-fu.png',
        'leaf' => 'leaf-menu.png',
        'blossom' => 'blossom-menu.png',
    ];
    if (!isset($images[$preset])) {
        return '';
    }
    return wy_get_static_url() . '/assets/img/decorations/generated/' . $images[$preset];
}

function wy_effects_menu_border_url()
{
    $preset = wy_effects_decoration_preset('menu');
    $palette = wy_theme_light_palette();
    if ($preset === 'han-cloud' || ($preset === 'theme' && $palette === 'han-xuzhou')) {
        return wy_get_static_url() . '/assets/img/decorations/generated/small/han-stone-40.png';
    }
    return wy_effects_decoration_url('menu');
}

function wy_effects_music_enabled()
{
    if (!wy_is_checked('effects_music_open', false)) {
        return false;
    }
    return !wy_is_checked('effects_music_home_only', false) || is_home() || is_front_page();
}

function wy_effects_config()
{
    $custom_music_url = wy_effects_safe_asset_url(wy_get_option('effects_music_url'));
    $base = wy_get_static_url();
    $custom_tracks = wy_get_option('effects_music_tracks', []);
    $playlist = [
        ['title' => '徐州味道', 'url' => $base . '/assets/music/' . rawurlencode('徐州味道.mp3')],
        ['title' => '汉风雅韵', 'url' => $base . '/assets/music/xuzhou-han-ambient.mp3'],
        ['title' => '清新清晨', 'url' => $base . '/assets/music/fresh-morning.mp3'],
        ['title' => '温暖原声', 'url' => $base . '/assets/music/warm-acoustic.mp3'],
        ['title' => '烙馍卷起徐州香', 'url' => $base . '/assets/music/xuzhou-food.mp3'],
        ['title' => '汉风穿过户部山', 'url' => $base . '/assets/music/xuzhou-han-culture.mp3'],
        ['title' => '云龙湖畔的日子', 'url' => $base . '/assets/music/xuzhou-city-life.mp3'],
        ['title' => '大席飘香', 'url' => $base . '/assets/music/xuzhou-feast.mp3'],
    ];
    if ($custom_music_url !== '') {
        $playlist[] = ['title' => __('自定义音乐', WAYU), 'url' => $custom_music_url];
    }
    if (is_array($custom_tracks)) {
        foreach ($custom_tracks as $track) {
            if (!is_array($track)) {
                continue;
            }
            $enabled = !isset($track['enable']) || in_array($track['enable'], [true, 1, '1', 'true', 'on'], true);
            $url = wy_effects_safe_asset_url($track['url'] ?? '');
            if ($url === '') {
                continue;
            }
            if (!$enabled) {
                $playlist = array_values(array_filter($playlist, function ($item) use ($url) {
                    return $item['url'] !== $url;
                }));
                continue;
            }
            $title = isset($track['title']) && is_scalar($track['title']) ? sanitize_text_field($track['title']) : '';
            $playlist[] = [
                'title' => $title !== '' ? $title : __('自定义音乐', WAYU),
                'url' => $url,
            ];
        }
    }
    $unique = [];
    foreach ($playlist as $track) {
        if (!isset($unique[$track['url']])) {
            $unique[$track['url']] = $track;
        }
    }
    $playlist = array_values($unique);
    $music_url = $playlist[0]['url'] ?? '';
    return [
        'music' => [
            'enabled' => wy_effects_music_enabled(),
            'homeOnly' => wy_is_checked('effects_music_home_only', false),
            'url' => $music_url,
            'volume' => wy_effects_number(wy_get_option('effects_music_volume', 0.5), 0, 1, 0.5, true),
            'loop' => wy_is_checked('effects_music_loop', true),
            'random' => wy_is_checked('effects_music_random', true),
            'playlist' => $playlist,
            'autoplay' => wy_is_checked('effects_music_autoplay', true),
        ],
        'snow' => [
            'enabled' => wy_is_checked('effects_snow_open', false),
            'density' => wy_effects_number(wy_get_option('effects_snow_density', 80), 10, 300, 80),
            'speed' => wy_effects_number(wy_get_option('effects_snow_speed', 1), 0.2, 3, 1, true),
            'size' => wy_effects_number(wy_get_option('effects_snow_size', 6), 2, 12, 6),
            'accumulate' => wy_is_checked('effects_snow_accumulate', true),
            'maxDepth' => wy_effects_number(wy_get_option('effects_snow_max_depth', 64), 10, 120, 64),
            'mobile' => wy_is_checked('effects_snow_mobile', false),
            'respectReducedMotion' => wy_is_checked('effects_respect_reduced_motion', true),
        ],
    ];
}

function wy_effects_sanitize_options($options, $old = null)
{
    if (!is_array($options)) {
        return $options;
    }
    $switches = [
        'effects_music_open', 'effects_music_loop', 'effects_music_random', 'effects_music_autoplay', 'effects_music_button', 'effects_music_home_only',
        'effects_animation_open', 'effects_menu_image_open', 'effects_cursor_open', 'effects_border_open',
        'effects_snow_open', 'effects_snow_accumulate', 'effects_snow_clear',
        'effects_snow_mobile', 'effects_respect_reduced_motion',
    ];
    foreach ($switches as $key) {
        if (array_key_exists($key, $options)) {
            $options[$key] = in_array($options[$key], [true, 1, '1', 'true', 'on'], true);
        }
    }
    foreach (['effects_music_url', 'effects_menu_image_url', 'effects_cursor_url', 'effects_border_image_url'] as $key) {
        if (isset($options[$key])) {
            $options[$key] = wy_effects_safe_asset_url($options[$key]);
        }
    }
    if (isset($options['effects_animation_type']) && !in_array($options['effects_animation_type'], ['fade-up', 'fade-side', 'zoom-in'], true)) {
        $options['effects_animation_type'] = 'fade-up';
    }
    foreach (['menu', 'cursor'] as $type) {
        $key = 'effects_' . $type . '_preset';
        if (isset($options[$key])) {
            $allowed = array_merge(['theme', 'custom'], array_keys(wy_effects_decoration_presets($type)));
            if (!in_array($options[$key], $allowed, true)) {
                $options[$key] = 'theme';
            }
        }
    }
    if (isset($options['effects_border_preset']) && !in_array($options['effects_border_preset'], ['theme', 'han', 'luomo', 'china', 'new-year', 'leaf', 'blossom', 'solid', 'dashed', 'custom'], true)) {
        $options['effects_border_preset'] = 'theme';
    }
    if (isset($options['effects_menu_image_position']) && !in_array($options['effects_menu_image_position'], ['left', 'right'], true)) {
        $options['effects_menu_image_position'] = 'right';
    }
    $rules = [
        'effects_music_volume' => [0, 1, 0.5, true],
        'effects_menu_border_width' => [1, 12, 4, false],
        'effects_snow_density' => [10, 300, 80, false],
        'effects_snow_speed' => [0.2, 3, 1, true],
        'effects_snow_size' => [2, 12, 6, false],
        'effects_snow_max_depth' => [10, 120, 64, false],
    ];
    foreach ($rules as $key => $rule) {
        if (array_key_exists($key, $options)) {
            $options[$key] = wy_effects_number($options[$key], $rule[0], $rule[1], $rule[2], $rule[3]);
        }
    }
    if (isset($options['effects_music_tracks'])) {
        $tracks = [];
        if (is_array($options['effects_music_tracks'])) {
            foreach ($options['effects_music_tracks'] as $track) {
                if (!is_array($track)) {
                    continue;
                }
                $url = wy_effects_safe_asset_url($track['url'] ?? '');
                if ($url === '') {
                    continue;
                }
                $title = isset($track['title']) && is_scalar($track['title']) ? sanitize_text_field($track['title']) : '';
                $tracks[] = [
                    'title' => $title,
                    'url' => $url,
                    'enable' => !isset($track['enable']) || in_array($track['enable'], [true, 1, '1', 'true', 'on'], true),
                ];
                if (count($tracks) >= 20) {
                    break;
                }
            }
        }
        $options['effects_music_tracks'] = $tracks;
    }
    return $options;
}

add_filter('wy_sanitize_theme_options', 'wy_effects_sanitize_options', 10, 2);

function wy_effects_body_class($classes)
{
    if (wy_is_checked('effects_animation_open', false)) {
        $animation = wy_get_option('effects_animation_type', 'fade-up');
        $classes[] = 'wayu-effects-' . (in_array($animation, ['fade-up', 'fade-side', 'zoom-in'], true) ? $animation : 'fade-up');
    }
    if (wy_is_checked('effects_menu_image_open', false) && wy_effects_menu_border_url() !== '') {
        $classes[] = 'wayu-menu-decor';
    }
    if (wy_is_checked('effects_cursor_open', false) && wy_effects_decoration_url('cursor') !== '') {
        $classes[] = 'wayu-effects-custom-cursor';
    }
    if (!wy_is_checked('effects_snow_mobile', false)) {
        $classes[] = 'wayu-snow-no-mobile';
    }
    if (wy_effects_border_open()) {
        $preset = wy_effects_border_preset();
        $classes[] = 'wayu-border-' . $preset;
        if (in_array($preset, ['han', 'leaf', 'blossom', 'custom'], true)) {
            $classes[] = 'wayu-border-image';
        }
        if ($preset === 'han') {
            $classes[] = 'wayu-han-decor';
        }
    }
    return $classes;
}

add_filter('body_class', 'wy_effects_body_class');

function wy_effects_enqueue_assets()
{
    if (wy_effects_border_open()) {
        $border_image = wy_effects_border_image_url();
        if ($border_image !== '') {
            $border_css = str_replace(['"', '\\'], ['%22', '%5C'], $border_image);
            wp_add_inline_style('wayu', 'body{--wy-border-image:url("' . $border_css . '")}');
        } else {
            wp_add_inline_style('wayu', 'body{--wy-border-image:none}');
        }
    }
    $menu = wy_effects_menu_border_url();
    if (wy_is_checked('effects_menu_image_open', false) && $menu !== '') {
        $menu_css = str_replace(['"', '\\'], ['%22', '%5C'], $menu);
        $border_width = wy_effects_number(wy_get_option('effects_menu_border_width', 4), 1, 12, 4);
        wp_add_inline_style('wayu', 'body.wayu-menu-decor{--wy-menu-decoration-image:url("' . $menu_css . '");--wy-menu-border-width:' . $border_width . 'px}');
    }
    if (wy_is_checked('effects_cursor_open', false)) {
        $cursor_css = wy_effects_cursor_css();
        if ($cursor_css !== '') {
            wp_add_inline_style('wayu', $cursor_css);
        }
    }
    $config = wy_effects_config();
    if (!$config['music']['enabled'] && !$config['snow']['enabled']) {
        return;
    }
    wp_enqueue_script('wayu-effects', wy_get_static_url() . '/assets/dist/js/effects.min.js', [], WAYU_CUR_VER_STR, true);
    wp_add_inline_script(
        'wayu-effects',
        'window.WAYU_EFFECTS_CONFIG=' . wp_json_encode(
            $config,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ) . ';',
        'before'
    );
}

add_action('wp_enqueue_scripts', 'wy_effects_enqueue_assets', 35);

function wy_effects_menu_icon_url()
{
    $preset = wy_effects_decoration_preset('menu');
    if ($preset === 'theme') {
        $palette = wy_theme_light_palette();
        if ($palette === 'han-xuzhou') {
            return wy_get_static_url() . '/assets/img/decorations/generated/small/han-stone-40.png';
        }
        $map = ['default' => 'fish', 'soft-green' => 'leaf', 'light-pink' => 'blossom', 'luomo-xuzhou' => 'luomo-rack', 'china-red' => 'china-papercut', 'new-year' => 'new-year-firecrackers'];
        $preset = $map[$palette] ?? 'fish';
    }
    if ($preset === 'custom') {
        return wy_effects_decoration_url('menu');
    }
    $presets = wy_effects_decoration_presets('menu');
    return $presets[$preset] ?? '';
}

function wy_effects_menu_icon_html()
{
    $url = wy_effects_menu_icon_url();
    if ($url === '') {
        return '';
    }
    return '<img class="wayu-menu-icon" src="' . esc_url($url) . '" alt="" aria-hidden="true" width="40" height="40" loading="eager" decoding="async" fetchpriority="high">';
}

function wy_effects_menu_preload()
{
    if (!wy_is_checked('effects_menu_image_open', false)) {
        return;
    }
    $url = wy_effects_menu_icon_url();
    if ($url !== '') {
        echo '<link rel="preload" as="image" href="' . esc_url($url) . '" fetchpriority="high">' . "\n";
    }
}

add_action('wp_head', 'wy_effects_menu_preload', 1);

function wy_effects_menu_icons($menu_html)
{
    if (!wy_is_checked('effects_menu_image_open', false)) {
        return $menu_html;
    }
    return preg_replace_callback(
        '/(<li\b[^>]*class=([\'"])[^\'"]*\b(?:current-menu-item|current_page_item|menu-current)\b[^\'"]*\2[^>]*>\s*<a\b[^>]*>)/i',
        function ($matches) {
            return $matches[1] . wy_effects_menu_icon_html();
        },
        $menu_html,
        1
    );
}

function wy_effects_menu_image()
{
    // 菜单装饰已改为每个菜单项的边框图片，不再输出右上角独立图片。
}

function wy_effects_footer()
{
    $config = wy_effects_config();
    if ($config['music']['enabled'] && wy_is_checked('effects_music_button', true)) {
        echo '<div class="wayu-music-control-group">';
        echo '<button type="button" id="wayu-music-toggle" class="p-block wayu-effect-control" aria-haspopup="dialog" title="' . esc_attr__('背景音乐设置', WAYU) . '"><i class="fa-solid fa-gear" aria-hidden="true"></i><span class="wayu-effect-control-label">' . esc_html__('音乐设置', WAYU) . '</span></button>';
        echo '<div class="wayu-music-playback-controls">';
        echo '<button type="button" id="wayu-music-prev-float" class="p-block wayu-effect-control wayu-effect-icon" aria-label="' . esc_attr__('上一首', WAYU) . '" title="' . esc_attr__('上一首', WAYU) . '"><i class="fa-solid fa-backward" aria-hidden="true"></i></button>';
        echo '<button type="button" id="wayu-music-play-float" class="p-block wayu-effect-control wayu-effect-icon" aria-label="' . esc_attr__('播放', WAYU) . '" title="' . esc_attr__('播放', WAYU) . '" aria-pressed="false"><i class="fa-solid fa-play" aria-hidden="true"></i></button>';
        echo '<button type="button" id="wayu-music-next-float" class="p-block wayu-effect-control wayu-effect-icon" aria-label="' . esc_attr__('下一首', WAYU) . '" title="' . esc_attr__('下一首', WAYU) . '"><i class="fa-solid fa-forward" aria-hidden="true"></i></button>';
        echo '</div></div>';
    }
    if ($config['snow']['enabled'] && $config['snow']['accumulate'] && wy_is_checked('effects_snow_clear', true)) {
        echo '<button type="button" id="wayu-snow-clear" class="p-block wayu-effect-control" title="' . esc_attr__('清除屏幕上的积雪', WAYU) . '"><i class="fa-solid fa-broom" aria-hidden="true"></i><span class="wayu-effect-control-label">' . esc_html__('清除积雪', WAYU) . '</span></button>';
    }
}

add_action('wp_footer', 'wy_effects_footer', 15);
