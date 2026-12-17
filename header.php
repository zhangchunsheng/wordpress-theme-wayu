<!doctype html>
<html lang="<?php echo esc_attr(str_replace('_', '-', get_locale())) ?>" data-bs-theme="<?php echo wy_theme_light() ? 'light' : 'dark'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            var match = document.cookie.match(/(?:^|;\s*)mode=([^;]*)/);
            var mode = match ? decodeURIComponent(match[1]) : '<?php echo esc_js(wy_theme_mode()); ?>';
            var theme = mode === 'dark' ? 'dark' : 'light';
            if (mode === 'auto' && window.matchMedia) {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-bs-theme', theme);
            var paletteMatch = document.cookie.match(/(?:^|;\s*)wayu_palette=([^;]*)/);
            var defaultPalette = '<?php echo esc_js(wy_theme_default_palette()); ?>';
            var paletteSwitch = <?php echo wy_is_checked('theme_palette_s', true) ? 'true' : 'false'; ?>;
            var storedPalette = '';
            var storedPaletteSelected = false;
            try {
                storedPalette = window.localStorage.getItem('wayu_palette') || '';
                storedPaletteSelected = window.localStorage.getItem('wayu_palette_user_selected') === '1';
            } catch (error) {
                storedPalette = '';
            }
            var storedPaletteIsChoice = storedPalette && (storedPaletteSelected || storedPalette !== 'default');
            var palette = !paletteSwitch ? defaultPalette : (paletteMatch ? decodeURIComponent(paletteMatch[1]) : (storedPaletteIsChoice ? storedPalette : defaultPalette));
            window.wayuInitialPalette = palette;
            document.documentElement.setAttribute('data-wayu-palette', palette);
        })();
    </script>
    <?php echo wy_icon_mate(); ?>
    <?php wp_head(); ?>
    <?php if (!empty(wy_get_option('tj_code_header', ''))): ?>
        <?php echo wy_get_option('tj_code_header', ''); ?>
    <?php endif; ?>
</head>
<?php $wayu_effect_body_classes = wy_effects_body_class([]); ?>
<body class="wayu-<?php echo esc_attr(wy_theme_mode()); ?> wayu-dark-palette-<?php echo esc_attr(wy_theme_dark_palette()); ?> wayu-palette-<?php echo esc_attr(wy_theme_light_palette());
echo current_theme_supports('custom-background') ? ' custom-background' : '';
echo !empty($wayu_effect_body_classes) ? ' ' . esc_attr(implode(' ', $wayu_effect_body_classes)) : '';
?>">
<script>
    if (window.wayuInitialPalette) {
        document.body.className = document.body.className.replace(/wayu-palette-[\w-]+/g, '').trim() + ' wayu-palette-' + window.wayuInitialPalette;
    }
</script>
<div>
    <?php if (is_single()): ?>
        <div class="progress" id="page-read-progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" aria-valuenow="0" aria-valuemin="0"
                 aria-valuemax="100" role="progressbar"></div>
        </div>
    <?php endif; ?>
    <div id="header-box" class="<?php wy_open_box_animated('animated fadeInDown') ?>"></div>
    <header id="header"
            class="<?php wy_open_box_animated('animated fadeInDown') ?> <?php if (wy_is_checked('nav_blur')) {
                echo 'blur';
            } ?>">
        <div class="navbar navbar-dark shadow-sm">
            <div class="container">
                <a href="<?php echo esc_url(home_url()) ?>" id="logo" class="navbar-brand <?php if(wy_is_checked('logo_loop_light')) echo 'logo-loop-light'; ?>">
                    <?php if (wy_is_checked('on_txt_logo') || empty(wy_get_option('light_logo')) || empty(wy_get_option('dark_logo'))): ?>
                        <span class="wayu-text txt-logo"><?php echo esc_html(wy_get_web_title()) ?></span>
                    <?php else: ?>
                        <img id="logo-light" alt="logo" class="w-100 <?php echo wy_theme_light() ? '' : 'd-none' ?>"
                             src="<?php echo esc_url(wy_get_option('light_logo')) ?>">
                        <img id="logo-dark" alt="logo" class="w-100 <?php echo wy_theme_light() ? 'd-none' : '' ?>"
                             src="<?php echo esc_url(wy_get_option('dark_logo')) ?>">
                    <?php endif; ?>
                </a>
                <div class="d-none d-lg-block wayu-links">
                    <div id="menus" class="t-md ">
                        <?php echo wy_get_main_menu() ?>
                    </div>
                </div>
                <div class="mobile-menus d-block d-lg-none p-1 wayu-text">
                    <i class="fa fa-bars t-md me-2 mobile-menu-s"></i>
                    <?php if (wy_is_checked('theme_palette_s', true)): ?>
                        <i class="fa fa-palette themePalette t-md me-2" role="button" tabindex="0" title="<?php esc_attr_e('选择主题配色', WAYU) ?>"></i>
                    <?php endif; ?>
                    <?php if (wy_is_checked('theme_mode_s')): ?>
                        <i class="fa fa-<?php echo((wy_theme_mode() === 'auto' ? 'circle-half-stroke' : (wy_theme_light() ? 'sun' : 'moon'))); ?> colorMode t-md me-2"></i>
                    <?php endif; ?>
                    <?php if (wy_is_checked('cn_sc_tc_toggle')): ?>
                        <i class="fa fa-language sc-tc-toggle t-md me-2" style="cursor:pointer"></i>
                    <?php endif; ?>
                    <i class="search-modal-btn fa fa-search t-md position-relative" style="top:0.5px"></i>
                </div>
            </div>
        </div>
    </header>
    <div id="search" class="d-none">
        <div class="w-100 d-flex justify-content-center">
            <div id="search-main" class="container p-block">
                <form class="global-search-form" action="<?php echo esc_url(home_url()) ?>">
                    <div class="search-layout">
                        <div class="search-input">
                            <input required type="text" name="s" class="form-control"
                                   placeholder="<?php _e('请输入搜索关键字', WAYU) ?>">
                        </div>
                        <div class="search-start">
                            <button type="submit" class="btn-dark btn"><i
                                        class="fa fa-search me-1"></i><?php _e('搜索', WAYU) ?></button>
                        </div>
                        <div class="search-close-btn">
                            <button type="button" class="btn-danger btn ms-1 search-modal-btn"><i
                                        class="fa fa-close"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="mobile-menu" class="d-none">
        <div class="menus">
            <div class="p-block">
                <div class="text-end"><i class="fa fa-close t-xl wayu-link mobile-menu-close ta3"></i></div>
                <nav>
                    <?php echo wy_get_main_menu(true) ?>
                </nav>
            </div>
        </div>
    </div>
    <div id="mobile-menu-backdrop" class="modal-backdrop d-none"></div>
    <div id="search-backdrop" class="modal-backdrop d-none"></div>
