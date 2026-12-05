<?php

$root = dirname(__DIR__);

function branding_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$old_brand = 'pu' . 'ock';
$old_function_prefix = 'pk' . '_';
$old_cache_prefix = 'PK' . 'C_';
$text_extensions = ['php', 'js', 'css', 'less', 'json', 'map', 'md', 'po', 'sh', 'yml', 'yaml', 'html', 'txt'];
$directory = new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS);
$filter = new RecursiveCallbackFilterIterator($directory, function ($current) {
    if ($current->isDir()) {
        return !in_array($current->getFilename(), ['.git', 'node_modules'], true);
    }
    return true;
});
$iterator = new RecursiveIteratorIterator($filter);
foreach ($iterator as $file) {
    if (!$file->isFile()) {
        continue;
    }
    $path = $file->getPathname();
    branding_assert(stripos($file->getFilename(), $old_brand) === false, 'Legacy brand in filename: ' . $path);
    if (!in_array(strtolower($file->getExtension()), $text_extensions, true)) {
        continue;
    }
    $content = file_get_contents($path);
    branding_assert(stripos($content, $old_brand) === false, 'Legacy brand in file: ' . $path);
    branding_assert(strpos($content, $old_function_prefix) === false, 'Legacy function prefix in file: ' . $path);
    branding_assert(strpos($content, $old_cache_prefix) === false, 'Legacy cache prefix in file: ' . $path);
    branding_assert(strpos($content, '--p' . 'k-') === false, 'Legacy CSS variable prefix in file: ' . $path);
}

$init = file_get_contents($root . '/inc/init.php');
$core = file_get_contents($root . '/inc/fun/core.php');
branding_assert(preg_match('/\$wy_right_slug = \'([^\']+)\'/', $init, $slug_match) === 1, 'Footer signature was not found.');
$encoded_footer = $slug_match[1];
branding_assert(preg_match('/md5\(\$wy_right_slug\) != \'([a-f0-9]{32})\'/', $core, $hash_match) === 1, 'Footer checksum was not found.');
branding_assert(md5($encoded_footer) === $hash_match[1], 'Footer signature and checksum do not match.');
$footer = base64_decode($encoded_footer, true);
branding_assert(is_string($footer), 'Footer signature is not valid Base64.');
branding_assert(strpos($footer, 'Wayu v{WAYU_VERSION}') !== false, 'Footer must use the Wayu name and version placeholder.');
branding_assert(strpos($footer, 'https://github.com/zhangchunsheng/wordpress-theme-wayu') !== false, 'Footer must link to the Wayu repository.');
branding_assert(stripos($footer, $old_brand) === false, 'Encoded footer contains the legacy brand.');

$composer = json_decode(file_get_contents($root . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);
branding_assert(($composer['autoload']['psr-4']['Wayu\\Theme\\'] ?? null) === 'inc/', 'Wayu PSR-4 mapping is missing.');
require $root . '/vendor/autoload.php';
$classes = [
    'Wayu\\Theme\\classes\\WayuClassLoad',
    'Wayu\\Theme\\classes\\WayuUserCenter',
    'Wayu\\Theme\\classes\\meta\\WayuAbsMeta',
    'Wayu\\Theme\\setting\\WayuSetting',
    'Wayu\\Theme\\setting\\options\\OptionBasic',
    'Wayu\\Theme\\oauth\\RainbowOAuth',
];
foreach ($classes as $class) {
    branding_assert(class_exists($class), 'Unable to autoload ' . $class);
}
branding_assert(interface_exists('Wayu\\Theme\\classes\\IWayuClassLoad'), 'Unable to load the Wayu class loader interface.');

$style = file_get_contents($root . '/style.css');
branding_assert(strpos($style, 'Theme Name: Wayu') !== false, 'Theme name header is incorrect.');
branding_assert(strpos($style, 'Text Domain: wayu') !== false, 'Theme text domain header is missing.');
foreach (['assets/dist/js/wayu.min.js', 'assets/dist/style/style.min.css', 'languages/en_US.mo', 'languages/zh_TW.mo'] as $asset) {
    branding_assert(is_file($root . '/' . $asset), 'Required built asset is missing: ' . $asset);
}

echo "branding and autoload tests passed\n";
