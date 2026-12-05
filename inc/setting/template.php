<?php
global $_wp_admin_css_colors;
$wayu_admin_color_key = get_user_option('admin_color');
if (empty($wayu_admin_color_key) || !is_array($_wp_admin_css_colors) || !isset($_wp_admin_css_colors[$wayu_admin_color_key])) {
    $wayu_admin_color_key = 'modern';
}
$wayu_admin_color_info = is_array($_wp_admin_css_colors) && isset($_wp_admin_css_colors[$wayu_admin_color_key])
    ? $_wp_admin_css_colors[$wayu_admin_color_key]
    : null;
$wayu_admin_color_scheme = [
    'key' => $wayu_admin_color_key,
    'name' => $wayu_admin_color_info->name ?? __('默认', WAYU),
    'colors' => array_values($wayu_admin_color_info->colors ?? ['#1d2327', '#2c3338', '#72aee6', '#2271b1']),
    'iconColors' => $wayu_admin_color_info->icon_colors ?? (object)[],
];
$wayu_admin_primary_color = $wayu_admin_color_scheme['colors'][3] ?? ($wayu_admin_color_scheme['colors'][2] ?? '#2271b1');
$wayu_config_debug_entry = \Wayu\Theme\setting\WayuSetting::get_config_debug_entry();
$wayu_setting_asset_version = static function ($relative_path) {
    $version = WAYU_CUR_VER_STR;
    $file_path = get_template_directory() . $relative_path;
    if (is_readable($file_path)) {
        $version .= '-' . filemtime($file_path);
    }
    return esc_attr($version);
};
$wayu_smtp_test_mail_labels = [
    'recipient' => __('收件人', WAYU),
    'admin' => __('站点管理员邮箱', WAYU),
    'current' => __('当前登录用户邮箱', WAYU),
    'custom' => __('自定义邮箱', WAYU),
    'customPlaceholder' => __('请输入收件人邮箱', WAYU),
    'send' => __('发送测试邮件', WAYU),
    'sending' => __('正在发送...', WAYU),
    'success' => __('测试邮件发送成功，请检查收件箱', WAYU),
    'failed' => __('测试邮件发送失败', WAYU),
    'missingUrl' => __('缺少测试邮件接口地址', WAYU),
    'requestFailed' => __('请求失败，请检查网络或控制台错误', WAYU),
    'tips' => __('测试会使用当前表单中的 SMTP 配置，不会自动保存。测试通过后仍需点击右上角保存配置。', WAYU),
];
$wayu_theme_options_nonce = wp_create_nonce('wy_theme_options');
?>
<?php if ($wayu_config_debug_entry === ''): ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/assets/dist/setting/index.css?ver=<?php echo $wayu_setting_asset_version('/assets/dist/setting/index.css') ?>">
<?php endif; ?>
<style id="wy-options-style"></style>
<div id="app">
    <div style="padding: 40px;font-size: 30px">loading...</div>
</div>

<script>
    jQuery(function () {
        var wpAdminBarEl = jQuery("#wpadminbar")
        var wpFooterEl = jQuery("#wpfooter")
        var wyOptionsStyleEl = jQuery("#wy-options-style")

        function loadWpContentHeight() {
            var h = window.innerHeight - wpAdminBarEl.height() - wpFooterEl.height() - 50
            wyOptionsStyleEl.html("#wpbody-content{height:" + h + "px;padding:0;}#wy-options-box{height:" + (window.innerHeight - wpAdminBarEl.height()) + "px}")
        }

        window.addEventListener("resize", loadWpContentHeight)

        loadWpContentHeight()
    })

    window.wayuSettingId = "wayu-theme-options-global";
    window.wayuSettingMetaInfo = {
        version: "V<?php echo WAYU_CUR_VER_STR ?>",
        adminColorScheme: <?php echo wp_json_encode($wayu_admin_color_scheme, JSON_UNESCAPED_SLASHES); ?>,
        language:"<?php echo get_user_locale() ?>",
        description:"<?php _e('简单/方便/高颜值', WAYU) ?>",
        tag: {text: "<?php _e('主题', WAYU) ?>", color: '<?php echo esc_js($wayu_admin_primary_color); ?>'},
        github: "https://github.com/zhangchunsheng/wordpress-theme-wayu",
        qq: "https://github.com/zhangchunsheng/wordpress-theme-wayu/issues",
        license: "GPL V3",
        donate: "https://github.com/zhangchunsheng/wordpress-theme-wayu",
        update_url: <?php echo wp_json_encode(admin_url('admin-ajax.php?action=update_theme_options&nonce=' . $wayu_theme_options_nonce), JSON_UNESCAPED_SLASHES); ?>,
        reset_url: <?php echo wp_json_encode(admin_url('admin-ajax.php?action=reset_theme_options&nonce=' . $wayu_theme_options_nonce), JSON_UNESCAPED_SLASHES); ?>,
        smtp_test_url: <?php echo wp_json_encode(admin_url('admin-ajax.php?action=wy_smtp_test_mail&nonce=' . wp_create_nonce('wy_smtp_test_mail')), JSON_UNESCAPED_SLASHES); ?>,
        smtpTestMailLabels: <?php echo wp_json_encode($wayu_smtp_test_mail_labels, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        fields:<?php echo json_encode($fields); ?>,
        data:<?php echo json_encode(get_option(WAYU_OPT)); ?>,
    }
</script>
<script type="text/javascript" crossorigin src="<?php echo get_template_directory_uri() ?>/assets/dist/setting/language/<?php echo get_user_locale() ?>.js?ver=<?php echo $wayu_setting_asset_version('/assets/dist/setting/language/' . get_user_locale() . '.js') ?>"></script>
<?php if ($wayu_config_debug_entry !== ''): ?>
    <script type="module" src="<?php echo esc_url($wayu_config_debug_entry . '/@vite/client'); ?>"></script>
    <script type="module" src="<?php echo esc_url($wayu_config_debug_entry . '/src/main.ts'); ?>"></script>
<?php else: ?>
    <script type="module" crossorigin
            src="<?php echo get_template_directory_uri() ?>/assets/dist/setting/index.js?ver=<?php echo $wayu_setting_asset_version('/assets/dist/setting/index.js') ?>"></script>
<?php endif; ?>
