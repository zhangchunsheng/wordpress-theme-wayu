<?php

function wy_metas_get_async_view_id()
{
    if (wy_is_checked('async_view') && (is_page() || is_single())) {
        return get_the_ID();
    }
    return null;
}

$headMetas = [
    'home' => home_url(),
    'vd_comment' => wy_is_checked('vd_comment'),
    'vd_gt_id' => wy_get_option('vd_gt_id'),
    'vd_type' => wy_get_option('vd_type', 'img'),
    'use_post_menu' => wy_is_checked('use_post_menu'),
    'use_post_menu_open' => wy_is_checked('use_post_menu_open'),
    'is_single' => is_single(),
    'is_pjax' => wy_is_checked('page_ajax_load'),
    'main_lazy_img' => wy_is_checked('basic_img_lazy_z'),
    'link_blank_open' => wy_is_checked('link_blank_content'),
    'async_view_id' => wy_metas_get_async_view_id(),
    'theme_mode' => wy_theme_mode(),
    'mode_switch' => wy_is_checked('theme_mode_s'),
    'theme_palette' => wy_theme_light_palette(),
    'default_palette' => wy_theme_default_palette(),
    'music_is_home' => is_home() || is_front_page(),
    'palette_switch' => wy_is_checked('theme_palette_s', true),
    'palette_options' => wy_theme_palette_options(),
    'effect_decorations' => [
        'preloadImages' => wy_theme_palette_preload_images(),
        'menuOpen' => wy_is_checked('effects_menu_image_open', false),
        'cursorOpen' => wy_is_checked('effects_cursor_open', false),
        'menuPreset' => wy_effects_decoration_preset('menu'),
        'cursorPreset' => wy_effects_decoration_preset('cursor'),
        'menu' => wy_effects_decoration_presets('menu'),
        'menuCustom' => wy_effects_decoration_url('menu'),
        'cursor' => wy_effects_decoration_presets('cursor'),
        'cursorPointers' => wy_effects_decoration_presets('cursor-pointer'),
        'menuBorders' => ['han-xuzhou' => wy_get_static_url() . '/assets/img/decorations/generated/small/han-stone-40.png'],
        'menuBorderWidth' => wy_effects_number(wy_get_option('effects_menu_border_width', 4), 1, 12, 4),
        'border' => [
            'enabled' => wy_effects_border_open(),
            'preset' => wy_effects_border_preset_value(),
            'image' => wy_effects_border_image_url(),
            'images' => [
                'han' => wy_get_static_url() . '/assets/img/decorations/generated/han-stone.png',
                'luomo' => wy_get_static_url() . '/assets/img/decorations/generated/luomo-aozi.png',
                'china' => wy_get_static_url() . '/assets/img/decorations/generated/china-knot.png',
                'new-year' => wy_get_static_url() . '/assets/img/decorations/generated/new-year-fu.png',
                'leaf' => wy_get_static_url() . '/assets/img/decorations/generated/leaf-menu.png',
                'blossom' => wy_get_static_url() . '/assets/img/decorations/generated/blossom-menu.png',
            ],
        ],
    ],
    'off_img_viewer'=>wy_is_checked('off_img_viewer'),
    'off_code_highlighting'=>wy_is_checked('off_code_highlighting'),
    'mobile_sidebar_enable' => wy_is_checked('mobile_sidebar_enable'),
    'cn_sc_tc_toggle' => wy_is_checked('cn_sc_tc_toggle'),
    'cn_sc_tc_default' => wy_get_option('cn_sc_tc_default', 'sc'),
];
if($headMetas['async_view_id']){
    $headMetas['async_view_generate_time'] = time();
}
?>
<script data-instant>var wayu_metas =<?php echo json_encode($headMetas) ?>;</script>
