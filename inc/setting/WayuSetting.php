<?php

namespace Wayu\Theme\setting;

use Wayu\Theme\setting\options\OptionAbout;
use Wayu\Theme\setting\options\OptionAd;
use Wayu\Theme\setting\options\OptionAi;
use Wayu\Theme\setting\options\OptionBasic;
use Wayu\Theme\setting\options\OptionCache;
use Wayu\Theme\setting\options\OptionCarousel;
use Wayu\Theme\setting\options\OptionCms;
use Wayu\Theme\setting\options\OptionCompany;
use Wayu\Theme\setting\options\OptionDebug;
use Wayu\Theme\setting\options\OptionEmail;
use Wayu\Theme\setting\options\OptionEffects;
use Wayu\Theme\setting\options\OptionExtend;
use Wayu\Theme\setting\options\OptionGlobal;
use Wayu\Theme\setting\options\OptionGeo;
use Wayu\Theme\setting\options\OptionLive2d;
use Wayu\Theme\setting\options\OptionAuth;
use Wayu\Theme\setting\options\OptionResource;
use Wayu\Theme\setting\options\OptionScript;
use Wayu\Theme\setting\options\OptionSeo;
use Wayu\Theme\setting\options\OptionValidate;

class WayuSetting
{
    const CONFIG_DEBUG_ENTRY_OPTION = 'wayu_theme_config_debug_entry';

    public function init()
    {
        add_action("admin_menu", array($this, '__wp_reg_menu'));
        add_action('admin_init', array($this, '__wp_admin_init'));
    }

    public function option_menus_register()
    {
        $classes = [];
        $classes[] = ['class' => OptionGlobal::class, 'sort' => 1];
        $classes[] = ['class' => OptionBasic::class, 'sort' => 2];
        $classes[] = ['class' => OptionCarousel::class, 'sort' => 3];
        $classes[] = ['class' => OptionCms::class, 'sort' => 4];
        $classes[] = ['class' => OptionCompany::class, 'sort' => 5];
        $classes[] = ['class' => OptionAuth::class, 'sort' => 6];
        $classes[] = ['class' => OptionAi::class, 'sort' => 7];
        $classes[] = ['class' => OptionValidate::class, 'sort' => 7];
        $classes[] = ['class' => OptionAd::class, 'sort' => 8];
        $classes[] = ['class' => OptionEmail::class, 'sort' => 9];
        $classes[] = ['class' => OptionSeo::class, 'sort' => 10];
        $classes[] = ['class' => OptionGeo::class, 'sort' => 10];
        $classes[] = ['class' => OptionLive2d::class, 'sort' => 11];
        $classes[] = ['class' => OptionEffects::class, 'sort' => 11];
        $classes[] = ['class' => OptionExtend::class, 'sort' => 10];
        $classes[] = ['class' => OptionScript::class, 'sort' => 11];
        $classes[] = ['class' => OptionCache::class, 'sort' => 12];
        $classes[] = ['class' => OptionDebug::class, 'sort' => 13];
        $classes[] = ['class' => OptionResource::class, 'sort' => 14];
        $classes[] = ['class' => OptionAbout::class, 'sort' => 99];
        $classes = apply_filters('wy_theme_option_menus_register', $classes, 10, 1);
        array_multisort(array_column($classes, 'sort'), SORT_ASC, $classes);
        return $classes;
    }

    public function __wp_admin_init()
    {
        register_setting('general', self::CONFIG_DEBUG_ENTRY_OPTION, array(
            'type' => 'string',
            'sanitize_callback' => array($this, 'sanitize_config_debug_entry'),
            'default' => '',
        ));

        add_settings_field(
            self::CONFIG_DEBUG_ENTRY_OPTION,
            __('Wayu主题配置调试入口', WAYU),
            array($this, 'render_config_debug_entry_field'),
            'general'
        );
    }

    public function sanitize_config_debug_entry($value): string
    {
        $value = trim((string)$value);
        // 调试入口会在设置页加载任意脚本，仅允许拥有 unfiltered_html 权限的用户配置
        if ($value === '' || !current_user_can('unfiltered_html')) {
            return '';
        }
        return untrailingslashit(esc_url_raw($value));
    }

    public function render_config_debug_entry_field()
    {
        $value = esc_attr(self::get_config_debug_entry());
        ?>
        <input
                name="<?php echo esc_attr(self::CONFIG_DEBUG_ENTRY_OPTION); ?>"
                type="url"
                class="regular-text code"
                value="<?php echo $value; ?>"
                placeholder="http://127.0.0.1:3333"
        />
        <p class="description">
            <?php _e('开发配置框架时填写 Vite dev server 地址，例如 http://127.0.0.1:3333。留空则使用主题内置的正式构建产物。', WAYU); ?>
        </p>
        <?php
    }

    public static function get_config_debug_entry(): string
    {
        if (!current_user_can('unfiltered_html')) {
            return '';
        }
        return untrailingslashit(trim((string)get_option(self::CONFIG_DEBUG_ENTRY_OPTION, '')));
    }

    public function __wp_reg_menu()
    {
        add_menu_page(
            __('Wayu主题配置', WAYU),
            __('Wayu主题配置', WAYU),
            "manage_options",
            "wayu-options",
            array($this, 'setting_page'),
            WAYU_ABS_URI . '/assets/img/logo/wayu-20.png',
        );
    }

    function setting_page()
    {
        $menus = $this->option_menus_register();
        if (!current_user_can('edit_theme_options')) {
            wp_send_json_error(__('权限不足', WAYU));
        }
        $fields = [];
        foreach ($menus as $menu) {
            $f = (new $menu['class']())->get_fields();
            $fields[] = apply_filters('wy_load_theme_option_fields_'.$f['key'], $f);
        }
        do_action('wy_get_theme_option_fields', $fields);
        require_once dirname(__FILE__) . '/template.php';
    }

    /**
     * 从字段定义中提取默认值
     *
     * @return array
     */
    public function get_default_options(): array
    {
        $menus = $this->option_menus_register();
        $defaults = [];
        foreach ($menus as $menu) {
            $f = (new $menu['class']())->get_fields();
            $f = apply_filters('wy_load_theme_option_fields_' . $f['key'], $f);
            if (isset($f['fields']) && is_array($f['fields'])) {
                $this->extract_defaults_from_fields($f['fields'], $defaults);
            }
        }
        return $defaults;
    }

    /**
     * 递归提取字段默认值
     *
     * @param array $fields 字段数组
     * @param array $defaults 默认值数组（引用传递）
     * @return void
     */
    private function extract_defaults_from_fields(array $fields, array &$defaults): void
    {
        foreach ($fields as $field) {
            // 如果字段有id和sdt（默认值），则提取
            if (isset($field['id']) && array_key_exists('sdt', $field)) {
                $defaults[$field['id']] = $field['sdt'];
            }
            // 递归处理子字段（如panel类型）
            if (isset($field['children']) && is_array($field['children'])) {
                $this->extract_defaults_from_fields($field['children'], $defaults);
            }
            // 处理嵌套的fields
            if (isset($field['fields']) && is_array($field['fields'])) {
                $this->extract_defaults_from_fields($field['fields'], $defaults);
            }
        }
    }
}
