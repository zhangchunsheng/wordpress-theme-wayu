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
    'palette_switch' => wy_is_checked('theme_palette_s', true),
    'palette_options' => wy_theme_palette_options(),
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
