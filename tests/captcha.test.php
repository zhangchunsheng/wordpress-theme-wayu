<?php

define('WAYU_ABS_DIR', dirname(__DIR__));
define('WAYU', 'wayu');

function __($text, $domain = null)
{
    return $text;
}

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

require WAYU_ABS_DIR . '/inc/php-captcha.php';

function captcha_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

// 默认构造会先初始化空配置，不能依赖不存在的 inc/fonts 目录。
$captcha = new CaptchaBuilder();
$captcha->initialize([
    'width' => 100,
    'height' => 28,
    'curve' => true,
    'noise' => 1,
    'fonts' => [WAYU_ABS_DIR . '/assets/fonts/G8321-Bold.ttf'],
]);
$captcha->create();
captcha_assert(strlen($captcha->getText()) === 4, 'Captcha should contain four characters.');
ob_start();
$captcha->output();
$png = ob_get_clean();
captcha_assert(substr($png, 0, 8) === "\x89PNG\r\n\x1a\n", 'Captcha output should be a valid PNG.');
captcha_assert(strlen($png) > 500, 'Captcha PNG should contain rendered content.');
$captcha->destroy();

// 奇数尺寸和干扰线也应在 PHP 8.5 下保持无警告。
$odd = new CaptchaBuilder();
$odd->initialize([
    'width' => 101,
    'height' => 29,
    'line' => true,
    'curve' => true,
    'noise' => 1,
    'fonts' => [WAYU_ABS_DIR . '/assets/fonts/G8321-Bold.ttf'],
]);
$odd->create();
ob_start();
$odd->output();
$oddPng = ob_get_clean();
captcha_assert(substr($oddPng, 0, 8) === "\x89PNG\r\n\x1a\n", 'Odd-sized captcha should render correctly.');
$odd->destroy();

restore_error_handler();
echo "Captcha tests passed\n";
