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
captcha_assert(preg_match('/^[2346789abcdefghjmnpqrtuxyz]+$/i', $captcha->getText()) === 1, 'Captcha should only contain the supported character set.');
ob_start();
$captcha->output();
$png = ob_get_clean();
captcha_assert(substr($png, 0, 8) === "\x89PNG\r\n\x1a\n", 'Captcha output should be a valid PNG.');
captcha_assert(strlen($png) > 500, 'Captcha PNG should contain rendered content.');
$captchaImage = imagecreatefromstring($png);
captcha_assert(imagesx($captchaImage) === 100 && imagesy($captchaImage) === 28, 'Captcha should preserve the configured dimensions.');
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
$oddImage = imagecreatefromstring($oddPng);
captcha_assert(imagesx($oddImage) === 101 && imagesy($oddImage) === 29, 'Odd-sized captcha should preserve its dimensions.');
$odd->destroy();

$source = file_get_contents(WAYU_ABS_DIR . '/inc/php-captcha.php');
captcha_assert(strpos($source, 'mt_rand(') === false, 'Captcha generation should use CSPRNG instead of mt_rand.');
captcha_assert(strpos($source, 'random_int(') !== false, 'Captcha generation should use random_int.');
captcha_assert(strpos($source, 'self::randomInt(-18, 18)') !== false, 'Captcha rotation should be limited for readability.');
$commentTemplate = file_get_contents(WAYU_ABS_DIR . '/comments.php');
captcha_assert(strpos($commentTemplate, "wy_captcha_url('comment', 100, 42)") !== false, 'Comment captcha should match the input height.');
$style = file_get_contents(WAYU_ABS_DIR . '/assets/style/style.less');
captcha_assert(strpos($style, 'height: 42px') !== false && strpos($style, 'object-fit: contain') !== false, 'Captcha image should align with the input height without distortion.');

restore_error_handler();
echo "Captcha tests passed\n";
