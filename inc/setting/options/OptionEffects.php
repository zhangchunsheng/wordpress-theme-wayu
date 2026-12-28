<?php

namespace Wayu\Theme\setting\options;

class OptionEffects extends BaseOptionItem
{
    function get_fields(): array
    {
        $base = wy_get_static_url();
        $default_tracks = [
            ['title' => '徐州味道', 'url' => $base . '/assets/music/' . rawurlencode('徐州味道.mp3'), 'enable' => true],
            ['title' => '汉风雅韵', 'url' => $base . '/assets/music/xuzhou-han-ambient.mp3', 'enable' => true],
            ['title' => '清新清晨', 'url' => $base . '/assets/music/fresh-morning.mp3', 'enable' => true],
            ['title' => '温暖原声', 'url' => $base . '/assets/music/warm-acoustic.mp3', 'enable' => true],
            ['title' => '烙馍卷起徐州香', 'url' => $base . '/assets/music/xuzhou-food.mp3', 'enable' => true],
            ['title' => '汉风穿过户部山', 'url' => $base . '/assets/music/xuzhou-han-culture.mp3', 'enable' => true],
            ['title' => '云龙湖畔的日子', 'url' => $base . '/assets/music/xuzhou-city-life.mp3', 'enable' => true],
            ['title' => '大席飘香', 'url' => $base . '/assets/music/xuzhou-feast.mp3', 'enable' => true],
        ];
        $saved_tracks = wy_get_option('effects_music_tracks');
        if (!is_array($saved_tracks)) {
            $saved_tracks = [];
        }
        $saved_urls = array_column($saved_tracks, 'url');
        foreach ($default_tracks as $track) {
            if (!in_array($track['url'], $saved_urls, true)) {
                $saved_tracks[] = $track;
            }
        }
        return [
            'key' => 'effects',
            'label' => __('页面效果', WAYU),
            'icon' => 'dashicons-art',
            'fields' => [
                [
                    'id' => 'effects_music_open',
                    'label' => __('启用背景音乐', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('使用 assets/music/徐州味道.mp3；浏览器可能要求首次交互后才能播放', WAYU),
                ],
                [
                    'id' => 'effects_music_home_only',
                    'label' => __('仅首页播放背景音乐', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('开启后，仅首页播放背景音乐，其它页面自动停止并隐藏音乐控制；关闭则全站播放', WAYU),
                ],
                [
                    'id' => 'effects_music_tracks',
                    'label' => __('自定义音乐歌单', WAYU),
                    'type' => 'dynamic-list',
                    'sdt' => $default_tracks,
                    'value' => $saved_tracks,
                    'draggable' => true,
                    'showRefId' => 'effects_music_open',
                    'dynamicModel' => [
                        ['id' => 'title', 'label' => __('音乐标题', WAYU), 'std' => ''],
                        ['id' => 'url', 'label' => __('音乐地址 URL', WAYU), 'std' => '', 'tips' => __('支持 HTTP/HTTPS 或站内绝对路径', WAYU)],
                        ['id' => 'enable', 'label' => __('加入前台歌单', WAYU), 'type' => 'switch', 'sdt' => true],
                    ],
                    'tips' => __('可追加多首音乐，只有勾选「加入前台歌单」的项目才会显示；与内置四首音乐合并，支持随机和顺序播放', WAYU),
                ],
                [
                    'id' => 'effects_music_volume',
                    'label' => __('音乐音量', WAYU),
                    'type' => 'number',
                    'sdt' => 0.5,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('0–1', WAYU),
                ],
                [
                    'id' => 'effects_music_loop',
                    'label' => __('循环播放', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                ],
                [
                    'id' => 'effects_music_random',
                    'label' => __('随机播放歌单', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('内置《徐州味道》《汉风雅韵》《清新清晨》《温暖原声》，随机模式下单曲结束后切换下一首；自定义地址时仅播放该音乐', WAYU),
                ],
                [
                    'id' => 'effects_music_autoplay',
                    'label' => __('首次交互后自动播放', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                    'tips' => __('关闭后仅在用户点击音乐按钮时播放', WAYU),
                ],
                [
                    'id' => 'effects_music_button',
                    'label' => __('显示播放/暂停按钮', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_music_open',
                ],
                [
                    'id' => 'effects_animation_open',
                    'label' => __('启用页面进入动画', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'tips' => __('为文章卡片、正文和侧边栏增加进入与菜单悬浮动画，尊重减少动态效果设置', WAYU),
                ],
                [
                    'id' => 'effects_animation_type',
                    'label' => __('进入动画样式', WAYU),
                    'type' => 'radio',
                    'sdt' => 'fade-up',
                    'showRefId' => 'effects_animation_open',
                    'options' => [
                        ['label' => __('上浮淡入', WAYU), 'value' => 'fade-up'],
                        ['label' => __('侧向淡入', WAYU), 'value' => 'fade-side'],
                        ['label' => __('轻微缩放', WAYU), 'value' => 'zoom-in'],
                    ],
                ],
                [
                    'id' => 'effects_menu_image_open',
                    'label' => __('启用菜单装饰图片', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_menu_preset',
                    'label' => __('菜单装饰预设', WAYU),
                    'type' => 'select',
                    'sdt' => 'theme',
                    'showRefId' => 'effects_menu_image_open',
                    'options' => [
                        ['label' => __('跟随当前主题', WAYU), 'value' => 'theme'],
                        ['label' => __('汉文化祥云', WAYU), 'value' => 'han-cloud'],
                        ['label' => __('清新叶子', WAYU), 'value' => 'leaf'],
                        ['label' => __('浅粉樱花', WAYU), 'value' => 'blossom'],
                        ['label' => __('蛙鱼小鱼', WAYU), 'value' => 'fish'],
                        ['label' => __('烙馍锅炝子', WAYU), 'value' => 'luomo-rack'],
                        ['label' => __('中国剪纸', WAYU), 'value' => 'china-papercut'],
                        ['label' => __('春节鞭炮', WAYU), 'value' => 'new-year-firecrackers'],
                        ['label' => __('自定义图片地址', WAYU), 'value' => 'custom'],
                    ],
                    'tips' => __('徐州汉文化主题自动使用祥云，烙馍主题使用锅炝子，中国红使用中国剪纸，过年啦使用鞭炮，柔和绿使用叶子，浅粉使用樱花，默认主题使用小鱼', WAYU),
                ],
                [
                    'id' => 'effects_menu_image_url',
                    'label' => __('自定义菜单装饰图片', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'showRefId' => 'func:(function(args){return args.data.effects_menu_image_open && args.data.effects_menu_preset==="custom"})(args)',
                    'tips' => __('建议使用透明背景 PNG/WebP，移动端自动隐藏', WAYU),
                ],
                [
                    'id' => 'effects_menu_border_width',
                    'label' => __('菜单边框宽度', WAYU),
                    'type' => 'number',
                    'sdt' => 4,
                    'showRefId' => 'effects_menu_image_open',
                    'tips' => __('1–12 px，应用于 #menus 中的每个菜单项', WAYU),
                ],
                [
                    'id' => 'effects_cursor_open',
                    'label' => __('启用自定义鼠标图片', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_cursor_preset',
                    'label' => __('鼠标装饰预设', WAYU),
                    'type' => 'select',
                    'sdt' => 'theme',
                    'showRefId' => 'effects_cursor_open',
                    'options' => [
                        ['label' => __('跟随当前主题', WAYU), 'value' => 'theme'],
                        ['label' => __('汉文化印章', WAYU), 'value' => 'han-seal'],
                        ['label' => __('蛙鱼小鱼', WAYU), 'value' => 'fish'],
                        ['label' => __('清新叶子', WAYU), 'value' => 'leaf'],
                        ['label' => __('浅粉樱花', WAYU), 'value' => 'blossom'],
                        ['label' => __('烙馍卷馓子', WAYU), 'value' => 'luomo-wrap'],
                        ['label' => __('中国毛笔', WAYU), 'value' => 'china-brush'],
                        ['label' => __('春节春联', WAYU), 'value' => 'new-year-couplet'],
                        ['label' => __('自定义图片地址', WAYU), 'value' => 'custom'],
                    ],
                    'tips' => __('预设图标均为 32×32，普通区域使用主题装饰，链接和按钮自动使用手型指针；烙馍主题为卷馓子，中国红为毛笔，过年啦为春联', WAYU),
                ],
                [
                    'id' => 'effects_cursor_url',
                    'label' => __('自定义鼠标图片', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'showRefId' => 'func:(function(args){return args.data.effects_cursor_open && args.data.effects_cursor_preset==="custom"})(args)',
                    'tips' => __('建议使用不超过 32×32 的透明 PNG，浏览器是否支持取决于图片格式和大小', WAYU),
                ],
                [
                    'id' => 'effects_border_open',
                    'label' => __('启用边框装饰', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'tips' => __('为文章列表、卡片和普通区块设置边框装饰，与菜单边框分开配置', WAYU),
                ],
                [
                    'id' => 'effects_border_preset',
                    'label' => __('区块边框预设', WAYU),
                    'type' => 'select',
                    'sdt' => 'theme',
                    'showRefId' => 'effects_border_open',
                    'options' => [
                        ['label' => __('跟随当前主题', WAYU), 'value' => 'theme'],
                        ['label' => __('汉代香包右上角装饰', WAYU), 'value' => 'han'],
                        ['label' => __('烙馍鏊子右上角装饰', WAYU), 'value' => 'luomo'],
                        ['label' => __('中国结右上角装饰', WAYU), 'value' => 'china'],
                        ['label' => __('春节福字右上角装饰', WAYU), 'value' => 'new-year'],
                        ['label' => __('清新叶子边框', WAYU), 'value' => 'leaf'],
                        ['label' => __('浅粉樱花边框', WAYU), 'value' => 'blossom'],
                        ['label' => __('经典实线', WAYU), 'value' => 'solid'],
                        ['label' => __('经典虚线', WAYU), 'value' => 'dashed'],
                        ['label' => __('自定义边框图片', WAYU), 'value' => 'custom'],
                    ],
                    'tips' => __('跟随主题时，默认主题保留原边框，柔和绿为叶子，浅粉为樱花；徐州汉文化、烙馍主题、中国红和过年啦分别仅在区块右上角显示香包、鏊子、中国结或福字（高度为区块的 50%，约 30% 透明度）', WAYU),
                ],
                [
                    'id' => 'effects_border_image_url',
                    'label' => __('自定义边框图片', WAYU),
                    'type' => 'img',
                    'sdt' => '',
                    'showRefId' => 'func:(function(args){return args.data.effects_border_open && args.data.effects_border_preset==="custom"})(args)',
                    'tips' => __('选择自定义边框图片时使用，将与所有区块的 border-image 联动', WAYU),
                ],
                [
                    'id' => 'effects_snow_open',
                    'label' => __('启用下雪效果', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                ],
                [
                    'id' => 'effects_snow_density',
                    'label' => __('雪花密度', WAYU),
                    'type' => 'number',
                    'sdt' => 80,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('10–300，数值越大同屏雪花越多', WAYU),
                ],
                [
                    'id' => 'effects_snow_speed',
                    'label' => __('下落速度', WAYU),
                    'type' => 'number',
                    'sdt' => 1,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('0.2–3 倍', WAYU),
                ],
                [
                    'id' => 'effects_snow_size',
                    'label' => __('雪花大小', WAYU),
                    'type' => 'number',
                    'sdt' => 6,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('2–12 px，默认 6px，数值越大雪花越明显', WAYU),
                ],
                [
                    'id' => 'effects_snow_accumulate',
                    'label' => __('屏幕底部累积积雪', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_open',
                ],
                [
                    'id' => 'effects_snow_max_depth',
                    'label' => __('最大积雪厚度', WAYU),
                    'type' => 'number',
                    'sdt' => 64,
                    'showRefId' => 'effects_snow_accumulate',
                    'tips' => __('10–120 px', WAYU),
                ],
                [
                    'id' => 'effects_snow_clear',
                    'label' => __('显示一键清雪按钮', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_accumulate',
                ],
                [
                    'id' => 'effects_snow_mobile',
                    'label' => __('移动端显示下雪', WAYU),
                    'type' => 'switch',
                    'sdt' => false,
                    'showRefId' => 'effects_snow_open',
                ],
                [
                    'id' => 'effects_respect_reduced_motion',
                    'label' => __('尊重减少动态效果设置', WAYU),
                    'type' => 'switch',
                    'sdt' => true,
                    'showRefId' => 'effects_snow_open',
                    'tips' => __('系统开启减少动态效果时停用雪花动画', WAYU),
                ],
            ],
        ];
    }
}
