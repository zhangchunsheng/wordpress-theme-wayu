<?php

function roundabout_skill_assert($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$skill_path = __DIR__ . '/../.claude/skills/roundabout-api/SKILL.md';
$reference_path = __DIR__ . '/../.claude/skills/roundabout-api/references/api.md';
$skill = file_get_contents($skill_path);
$reference = file_get_contents($reference_path);

roundabout_skill_assert(strpos($skill, "---\nname: roundabout-api\n") === 0, 'Roundabout skill needs valid frontmatter.');
roundabout_skill_assert(strpos($skill, 'description:') !== false, 'Roundabout skill needs a discovery description.');
roundabout_skill_assert(strpos($skill, 'references/api.md') !== false && is_file($reference_path), 'Detailed API reference should be linked and present.');

foreach ([
    '/v1/images/generations',
    '/v1/images/edits',
    '/v1/images/remove-background',
    '/v1/videos/generations',
    '/v1/audio/speech',
    '/v1/audio/music',
] as $endpoint) {
    roundabout_skill_assert(strpos($skill . $reference, $endpoint) !== false, 'Missing Roundabout endpoint: ' . $endpoint);
}

foreach ([
    'qwen-image-2.1-turbo',
    'qwen-image-2.1',
    'flux2-klein-image-edit-turbo',
    'utility-birefnet-remove-background',
    'utility-seedvr2-upscale',
    'utility-sam3-segment',
    'minimax-h3',
    'minimax-h3-edit',
    'minimax-h3-lift',
    'minimax-h3-lift-edit',
    'qwen3-tts-voice-design',
    'ace-step-1.5-turbo',
    'yue2-3b',
] as $model) {
    roundabout_skill_assert(strpos($reference, $model) !== false, 'Missing Roundabout model: ' . $model);
}

roundabout_skill_assert(strpos($skill, 'ROUNDABOUT_API_KEY') !== false, 'Credentials should be read from the environment.');
roundabout_skill_assert(strpos($skill, 'ROUNDABOUT_BASE_URL:-http://chat3.wepromo.cn:8115') !== false, 'The default Roundabout base URL should use the configured gateway.');
roundabout_skill_assert(strpos($skill, 'curl -fsS "$base/health"') === false, 'Connection checks must not use /health.');
roundabout_skill_assert(strpos($skill, 'curl -fsS "$base/v1/models"') !== false, 'Connection checks should use /v1/models.');
roundabout_skill_assert(strpos($skill, '--form-string') !== false, 'Multipart text should use --form-string.');
roundabout_skill_assert(strpos($skill, 'response_format') !== false && strpos($reference, '不是编码') !== false, 'Audio response format must not be confused with codecs.');
roundabout_skill_assert(strpos($reference, '至少 10 个字符') !== false, 'TTS minimum input length should be documented.');
roundabout_skill_assert(strpos($reference, '`duration`') !== false && strpos($reference, '`max_duration`') !== false, 'Music duration parameters should be distinguished.');
roundabout_skill_assert(strpos($skill, '不要把生成文件当代码执行') !== false, 'Generated downloads must be treated as untrusted files.');

echo "Roundabout skill tests passed\n";
