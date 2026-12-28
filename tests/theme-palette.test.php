<?php

define('WAYU', 'wayu');
$options = [];

function palette_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

function __($text, $domain = null) { return $text; }
function add_filter(...$args) {}
function get_template() { return 'wayu'; }
function wy_get_option($key, $default = null) { global $options; return $options[$key] ?? $default; }
function wy_is_checked($key, $default = false) { global $options; $value = $options[$key] ?? $default; return in_array($value, [true, 1, '1', 'true', 'on'], true); }

require __DIR__ . '/../inc/theme-palette.php';
require __DIR__ . '/../inc/setting/options/BaseOptionItem.php';
require __DIR__ . '/../inc/setting/options/OptionGlobal.php';

$palettes = wy_theme_palette_options();
palette_assert(array_keys($palettes) === ['default', 'soft-green', 'light-pink', 'han-xuzhou', 'luomo-xuzhou', 'china-red', 'new-year'], 'Palette presets should include all light themes and New Year.');
palette_assert($palettes['soft-green']['color'] === '#577909', 'Soft green accent should use the reference-inspired olive color.');
palette_assert($palettes['light-pink']['color'] === '#e17092', 'Light pink swatch should use the reference-inspired pink color.');
palette_assert($palettes['han-xuzhou']['color'] === '#9e2b25', 'Xuzhou Han culture should use a Han-vermilion accent.');
palette_assert($palettes['luomo-xuzhou']['color'] === '#b86b32', 'Luomo palette should use a warm baked-wheat accent.');
palette_assert($palettes['china-red']['color'] === '#c81623', 'China Red should use a traditional vivid red accent.');
palette_assert($palettes['new-year']['color'] === '#d92d20', 'New Year should use a festive red accent.');
palette_assert(wy_theme_light_palette() === 'default', 'Default palette should preserve the original theme.');

$_COOKIE['wayu_palette'] = 'soft-green';
palette_assert(wy_theme_light_palette() === 'soft-green', 'Valid user palette should be read from the cookie.');
$_COOKIE['wayu_palette'] = 'invalid';
palette_assert(wy_theme_light_palette() === 'default', 'Invalid cookie palette should fall back to default.');
$_COOKIE['wayu_palette'] = 'light-pink';
$options['theme_palette_s'] = false;
$options['theme_light_palette'] = 'soft-green';
palette_assert(wy_theme_light_palette() === 'soft-green', 'Disabling user selection should force the administrator palette.');

$sanitized = wy_sanitize_theme_palette_options([
    'theme_light_palette' => 'invalid',
    'theme_palette_s' => ['true'],
]);
palette_assert($sanitized['theme_light_palette'] === 'default', 'Invalid saved palette should be normalized.');
palette_assert($sanitized['theme_palette_s'] === false, 'Array input must not enable user palette switching.');
palette_assert(wy_sanitize_theme_palette_options(['theme_light_palette' => ['soft-green']])['theme_light_palette'] === 'default', 'Array palette input must be rejected.');

$options['theme_light_palette'] = 'soft-green';
$_COOKIE['wayu_palette'] = 'invalid';
palette_assert(wy_theme_light_palette() === 'soft-green', 'Invalid cookie should fall back to the administrator palette.');
$options['theme_light_palette'] = 'han-xuzhou';
unset($_COOKIE['wayu_palette']);
palette_assert(wy_theme_default_palette() === 'han-xuzhou', 'The administrator default palette should be read independently.');
palette_assert(wy_theme_light_palette() === 'han-xuzhou', 'A visitor without a saved choice should use the Han administrator default.');

$fields = (new \Wayu\Theme\setting\options\OptionGlobal())->get_fields();
$defaults = [];
foreach ($fields['fields'] as $field) {
    $defaults[$field['id']] = $field;
}
palette_assert(isset($defaults['theme_light_palette'], $defaults['theme_palette_s']), 'Global settings should expose palette options.');
palette_assert($defaults['theme_light_palette']['sdt'] === 'default', 'Default light palette setting is incorrect.');
palette_assert($defaults['theme_palette_s']['sdt'] === true, 'User palette switching should be configurable.');

$style = file_get_contents(__DIR__ . '/../assets/style/polish.less');
palette_assert(strpos($style, 'body.wayu-palette-soft-green:not(.wayu-dark)') !== false, 'Soft green should only override light mode variables.');
palette_assert(strpos($style, 'body.wayu-palette-light-pink:not(.wayu-dark)') !== false, 'Light pink should only override light mode variables.');
palette_assert(strpos($style, '--wy-bg-body: #fffae8') !== false, 'Soft green should include the reference-inspired warm background.');
palette_assert(strpos($style, '--wy-c-primary: #b63f68') !== false, 'Light pink should use a readable primary color.');
palette_assert(strpos($style, 'body.wayu-palette-han-xuzhou:not(.wayu-dark)') !== false, 'Xuzhou Han culture should have a dedicated light palette.');
palette_assert(strpos($style, '--wy-bg-body: #f5efe1') !== false, 'Xuzhou Han culture should use a rice-paper background.');
palette_assert(strpos($style, 'repeating-linear-gradient') !== false, 'Xuzhou Han culture should include subtle decorative texture.');
palette_assert(strpos($style, 'body.wayu-palette-luomo-xuzhou:not(.wayu-dark)') !== false, 'Luomo should have a dedicated warm light palette.');
palette_assert(strpos($style, 'body.wayu-border-luomo') !== false && strpos($style, 'luomo-aozi.png') !== false, 'Luomo blocks should use the aozi decoration.');
palette_assert(strpos($style, 'top: 6px') !== false && strpos($style, 'right: 6px') !== false, 'Luomo aozi should stay at the top-right corner.');
palette_assert(strpos($style, 'body.wayu-palette-china-red:not(.wayu-dark)') !== false, 'China Red should have a dedicated light palette.');
palette_assert(strpos($style, 'body.wayu-border-china') !== false && strpos($style, 'china-knot.png') !== false, 'China Red blocks should use the top-right Chinese knot.');
palette_assert(strpos($style, 'body.wayu-palette-new-year:not(.wayu-dark)') !== false, 'New Year should have a dedicated festive light palette.');
palette_assert(strpos($style, 'body.wayu-border-new-year') !== false && strpos($style, 'new-year-fu.png') !== false, 'New Year blocks should use the top-right Fu decoration.');

$script = file_get_contents(__DIR__ . '/../assets/js/wayu.js');
palette_assert(strpos($script, 'themePaletteInit()') !== false, 'Palette picker should be implemented in the theme script.');
palette_assert(strpos($script, "Cookies.set('wayu_palette', palette, {expires: 365})") !== false, 'User palette should persist for one year.');
palette_assert(strpos($script, 'this.themePaletteInit();') !== false, 'Palette should be restored after PJAX navigation.');
palette_assert(strpos($script, 'aria-pressed') !== false, 'Palette options should expose pressed state.');

$header = file_get_contents(__DIR__ . '/../header.php');
palette_assert(strpos($header, 'wayu-palette-') !== false, 'Header should render the selected palette class.');
palette_assert(strpos($header, 'fa fa-palette') !== false, 'Theme picker should use the original Font Awesome palette icon.');
$palette_metas = file_get_contents(__DIR__ . '/../inc/metas.php');
palette_assert(strpos($palette_metas, "'palette_options' => wy_theme_palette_options()") !== false, 'Palette options should be exposed to the frontend.');
palette_assert(strpos($palette_metas, "'default_palette' => wy_theme_default_palette()") !== false, 'Administrator default should be exposed separately from the resolved palette.');
palette_assert(strpos($palette_metas, "'effect_decorations'") !== false, 'Decoration presets should be exposed for live palette switching.');
palette_assert(strpos($palette_metas, "'preloadImages' => wy_theme_palette_preload_images()") !== false, 'Decoration images should be preloaded after first paint.');
palette_assert(strpos($script, 'getSavedPalette()') !== false, 'Palette preference should support persistent storage fallback.');
palette_assert(strpos($script, "localStorage.setItem('wayu_palette', palette)") !== false, 'Palette preference should persist across logout.');
palette_assert(strpos($script, "localStorage.setItem('wayu_palette_user_selected', '1')") !== false, 'Explicit user choices should be distinguished from stale defaults.');
palette_assert(strpos($script, "selected || storedPalette !== 'default'") !== false, 'A stale default storage value must not override the administrator palette.');
palette_assert(strpos($header, 'wy_theme_default_palette()') !== false, 'First paint should use the administrator default when no choice exists.');
palette_assert(strpos($header, "localStorage.getItem('wayu_palette')") !== false, 'First paint should restore the saved palette when cookies are cleared.');
palette_assert(strpos($script, 'preloadPaletteImages()') !== false && strpos($script, 'requestIdleCallback') !== false, 'Decoration images should preload during browser idle time.');
palette_assert(strpos($script, 'const changed = document.documentElement.getAttribute') !== false, 'Global palette classes should only change when the palette changes.');
palette_assert(strpos($script, "let style = $('#wayu-dynamic-cursor')") !== false, 'Cursor styles should be reused instead of recreated on every switch.');
palette_assert(strpos($script, "'han-xuzhou': 'han-stone'") !== false && strpos($script, "'han-xuzhou': 'han-seal'") !== false, 'Han palette should map to stone and seal decorations.');
palette_assert(strpos($script, "'luomo-xuzhou': 'luomo-rack'") !== false && strpos($script, "'luomo-xuzhou': 'luomo-wrap'") !== false, 'Luomo palette should map to rack and wrap cursor decorations.');
palette_assert(strpos($script, "'luomo-xuzhou': 'luomo'") !== false, 'Luomo palette should switch to the aozi border decoration.');
palette_assert(strpos($script, "'china-red': 'china-papercut'") !== false && strpos($script, "'china-red': 'china'") !== false, 'China Red should map to papercut menus and Chinese knot borders.');
palette_assert(strpos($script, "'china-red': 'china-brush'") !== false, 'China Red should use the calligraphy brush cursor.');
palette_assert(strpos($script, 'decorations.cursorPointers') !== false && strpos($script, '10 2,pointer') !== false, 'Interactive elements should use the hand cursor hotspot.');
palette_assert(strpos($script, "'new-year': 'new-year-firecrackers'") !== false && strpos($script, "'new-year': 'new-year-couplet'") !== false, 'New Year should map to firecracker menus and couplet cursors.');
palette_assert(strpos($script, "'new-year': 'new-year'") !== false, 'New Year should map to the Fu border decoration.');
palette_assert(strpos($script, "addClass('wayu-han-decor')") !== false, 'Han border class should update with the selected palette.');
palette_assert(strpos($script, 'wayu-dynamic-cursor') !== false, 'Cursor image should update dynamically with the palette.');
palette_assert(strpos($script, '--wy-border-image') !== false, 'Border images should update dynamically with the palette.');
palette_assert(strpos($script, 'decorations.menuBorders[palette]') !== false, 'Han menu border image should update with the selected palette.');
palette_assert(strpos($script, "className = 'wayu-menu-icon'") !== false, 'Selected menu items should use an actual icon image.');
palette_assert(strpos($script, 'link.prepend(image)') !== false, 'Menu icon should be inserted before the menu text.');
palette_assert(strpos($script, "'default': 'none'") !== false, 'Follow-theme border should preserve the default appearance.');

echo "Theme palette tests passed\n";
