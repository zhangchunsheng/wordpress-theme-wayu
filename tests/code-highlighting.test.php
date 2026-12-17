<?php

function code_highlighting_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$script = file_get_contents(__DIR__ . '/../assets/js/wayu.js');
$style = file_get_contents(__DIR__ . '/../assets/style/markdown.less');

code_highlighting_assert(strpos($script, 'window.hljs.highlightBlock(codeElement)') !== false, 'Highlighting should target the code element, not the pre container.');
code_highlighting_assert(strpos($script, 'window.hljs.lineNumbersBlock(codeElement, {singleLine: true})') !== false, 'Line numbers should use the code element and support single-line blocks.');
code_highlighting_assert(strpos($script, "class='wy-code-action wy-code-copy'") !== false, 'Code copy control should be present.');
code_highlighting_assert(strpos($script, "<button type='button' class='wy-code-action") !== false, 'Code actions should be keyboard-accessible buttons.');
code_highlighting_assert(strpos($script, "class='wy-code-language'") !== false, 'Code toolbar should expose its language.');
code_highlighting_assert(strpos($script, "languageName = 'javascript'") !== false, 'Common default-language JavaScript snippets should be recognized.');
code_highlighting_assert(strpos($script, 'aria-label') !== false, 'Code actions should have accessible labels.');

code_highlighting_assert(strpos($style, 'table.hljs-ln') !== false, 'Line-number table should have dedicated layout styles.');
code_highlighting_assert(strpos($style, 'margin: 0 !important') !== false, 'Line-number table should not inherit large article table margins.');
code_highlighting_assert(strpos($style, 'padding: 0 18px !important') !== false, 'Code cells should not inherit vertical padding.');
code_highlighting_assert(strpos($style, 'line-height: 1.65') !== false, 'Code should use compact, readable line height.');
code_highlighting_assert(strpos($style, 'white-space: pre;') !== false, 'Code should preserve indentation and use horizontal scrolling by default.');
code_highlighting_assert(strpos($style, '&.wy-code-wrapped') !== false, 'Optional code wrapping should remain available.');
code_highlighting_assert(strpos($style, '@media (max-width: 575.98px)') !== false, 'Code blocks should include mobile styles.');
code_highlighting_assert(strpos($style, 'overflow-wrap: anywhere') !== false, 'Long inline code and wrapped lines should not overflow.');

echo "Code highlighting tests passed\n";
