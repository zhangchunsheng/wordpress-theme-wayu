<?php

define('WAYU', 'wayu');

$GLOBALS['unfiltered_html'] = true;
$GLOBALS['kses_input'] = null;

function html_widget_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

function __($text, $domain = null)
{
    return $text;
}

function add_action(...$args) {}

function wp_parse_args($args, $defaults)
{
    return array_merge($defaults, (array)$args);
}

function esc_attr($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esc_textarea($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_user_can($capability)
{
    return $capability === 'unfiltered_html' && $GLOBALS['unfiltered_html'];
}

function wp_kses_post($content)
{
    $GLOBALS['kses_input'] = $content;
    $content = preg_replace('#<script\b[^>]*>.*?</script>#is', '', (string)$content);
    return strip_tags($content, '<a><strong><em><img>');
}

function apply_filters($hook, $value, ...$args)
{
    return $value;
}

function do_shortcode($content)
{
    return str_replace('[wayu_test]', '<em>Shortcode rendered</em>', $content);
}

class WP_Widget
{
    public $widget_options = [];

    public function __construct(...$args) {}

    public function get_field_id($key)
    {
        return 'widget-wayu-' . $key;
    }

    public function get_field_name($key)
    {
        return 'widget-wayu[' . $key . ']';
    }
}

require __DIR__ . '/../inc/fun/widget.php';

$widget = new wayuStrongText();
$old = ['title' => 'HTML文本', 'content' => ''];
$common = ['hide_title' => '', 'icon' => '', 'classes' => ''];

$raw = '<strong class="notice">Rendered HTML</strong><script>window.wayuTest = true;</script>';
$saved = $widget->update(['title' => 'HTML文本', 'content' => $raw] + $common, $old);
html_widget_assert($saved['content'] === $raw, 'Administrators with unfiltered_html should retain raw HTML/JS.');

$encoded = '&lt;strong class=&quot;legacy&quot;&gt;Decoded HTML&lt;/strong&gt;';
$saved = $widget->update(['title' => 'HTML文本', 'content' => $encoded] + $common, $old);
html_widget_assert($saved['content'] === '<strong class="legacy">Decoded HTML</strong>', 'Entity-encoded HTML should be normalized when saved.');

$GLOBALS['unfiltered_html'] = false;
$saved = $widget->update([
    'title' => 'HTML文本',
    'content' => '<strong>Allowed</strong><script>alert(1)</script>',
] + $common, $old);
html_widget_assert($saved['content'] === '<strong>Allowed</strong>', 'Users without unfiltered_html should use the safe HTML allowlist.');
html_widget_assert(strpos($GLOBALS['kses_input'], '<script>') !== false, 'KSES should receive the HTML before unsafe tags are removed.');

$GLOBALS['unfiltered_html'] = true;
ob_start();
$widget->form([
    'title' => 'HTML "title"',
    'content' => '</textarea><script>alert(1)</script>',
]);
$form = ob_get_clean();
html_widget_assert(strpos($form, '</textarea><script>') === false, 'Widget content must not break out of the admin textarea.');
html_widget_assert(strpos($form, '&lt;/textarea&gt;&lt;script&gt;') !== false, 'The admin textarea should escape HTML for editing.');
html_widget_assert(strpos($form, 'HTML &quot;title&quot;') !== false, 'Widget input values should be attribute-escaped.');

$instance = [
    'title' => '',
    'content' => '<strong>Rendered HTML</strong>[wayu_test]',
    'hide_title' => 'on',
    'icon' => '',
    'classes' => '',
];
ob_start();
$widget->widget([], $instance);
$output = ob_get_clean();
html_widget_assert(strpos($output, '<strong>Rendered HTML</strong>') !== false, 'HTML should be rendered as markup, not escaped text.');
html_widget_assert(strpos($output, '&lt;strong&gt;') === false, 'Frontend output must not contain escaped HTML tags.');
html_widget_assert(strpos($output, '<em>Shortcode rendered</em>') !== false, 'HTML widget content should support shortcodes.');

echo "HTML widget tests passed\n";
