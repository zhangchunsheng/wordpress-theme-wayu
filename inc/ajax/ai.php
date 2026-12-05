<?php

use Orhanerday\OpenAi\OpenAi;
use Rahul900day\Gpt3Encoder\Encoder;

function wy_openai_token_len($text): int
{
    return count(Encoder::encode($text));
}

function wy_ai_die($msg)
{
    wp_die('<code>' . esc_html($msg) . '</code>');
}

function wy_ai_rate_limited(int $uid): bool
{
    $client = $uid > 0 ? 'u:' . $uid : 'ip:' . wy_get_client_ip();
    $key = 'wy_ai_ask_' . md5($client);
    $limit = $uid > 0 ? 12 : 6;
    $count = (int)get_transient($key);
    if ($count >= $limit) {
        return true;
    }
    set_transient($key, $count + 1, MINUTE_IN_SECONDS);
    return false;
}

function wy_ai_get_enabled_model(string $model): ?array
{
    $models = wy_get_option('ai_chat_models', []);
    if (!is_array($models)) {
        return null;
    }
    foreach ($models as $item) {
        if (!is_array($item) || empty($item['enable']) || empty($item['name'])) {
            continue;
        }
        if ((string)$item['name'] === $model) {
            return $item;
        }
    }
    return null;
}

function wy_ai_request_max_tokens(array $model_config, int $used_tokens): int
{
    $model_limit = max(0, (int)($model_config['max_tokens'] ?? 0));
    $site_limit = max(0, (int)wy_get_option('openai_max_tokens', 0));
    $limit = $model_limit > 0 ? $model_limit : 4096;
    if ($site_limit > 0) {
        $limit = min($limit, $site_limit);
    }
    if ($used_tokens >= $limit) {
        return 0;
    }
    return min(1024, $limit - $used_tokens);
}

function wy_ajax_ai_ask()
{
    if (!wy_is_checked('ai_chat_enable')) {
        wy_ai_die(__('未启用AI助手', WAYU));
    }
    $uid = get_current_user_id();
    if (!$uid && !wy_is_checked('ai_guest_use')) {
        wy_ai_die(__('游客不允许使用AI助手', WAYU));
    }
    // 仅接受 JSON 请求：跨站表单无法发送 application/json，会触发 CORS 预检而被拦截
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        wy_ai_die(__('请求格式错误', WAYU));
    }
    if (wy_ai_rate_limited((int)$uid)) {
        wy_ai_die(__('请求过于频繁，请稍后再试', WAYU));
    }
    $json_body = file_get_contents('php://input');
    if (strlen($json_body) > 65536) {
        wy_ai_die(__('请求内容过长', WAYU));
    }
    $body = json_decode($json_body, true);
    if (!is_array($body)) {
        wy_ai_die(__('请求格式错误', WAYU));
    }
    $text = trim((string)($body['text'] ?? ''));
    $model = (string)($body['model'] ?? '');
    if (empty($text)) {
        wy_ai_die(__('请输入描述', WAYU));
    }
    if (strlen($text) > 20000) {
        wy_ai_die(__('描述内容过长', WAYU));
    }
    $ai_platform = wy_get_option('ai_chat_platform','gptnb');
    switch ($ai_platform){
        case 'gptnb': $openai_url='https://goapi.gptnb.ai';break;
        case 'openai': $openai_url='https://api.openai.com';break;
        default:$openai_url=wy_get_option('ai_chat_agent', 'https://api.openai.com');
    }
    $openai_api_key = wy_get_option('ai_chat_key');
    if (empty($openai_api_key)) {
        wy_ai_die(__('请先配置OpenAI API Key', WAYU));
    }
    $openaiClient = new OpenAi($openai_api_key);
    $openaiClient->setBaseURL($openai_url);
    $use_img_mode = $body['imgMode'] ?? false;
    if ($use_img_mode) {
        if (!wy_is_checked('ai_draw_dall_e')) {
            wy_ai_die(__('暂未启用AI绘图', WAYU));
        }
        try {
            $chat_res = $openaiClient->image([
                'model'=> wy_get_option('ai_draw_dall_e_model', 'dall-e-2'),
                'prompt' => $text,
                'n' => 1,
                'size' => wy_get_option('ai_draw_dall_e_size', '512x512'),
                'response_format' => 'url',
            ]);
            $res = json_decode($chat_res);
            if (!$res) {
                wy_ai_die(__('AI绘图失败：解析响应错误', WAYU));
            }
            $answer = esc_url_raw($res->data[0]->url ?? '');
            if (empty($answer)) {
                wy_ai_die(__('AI绘图失败：响应图片地址无效', WAYU));
            }
            wp_die('![img](' . $answer . ')');
        } catch (Exception $e) {
            wy_ai_die(sprintf(__('AI绘图失败：%s', WAYU), $e->getMessage()));
        }
    }
    $model_config = wy_ai_get_enabled_model($model);
    if (!$model_config) {
        wy_ai_die(__('模型不可用或未启用', WAYU));
    }
    $use_stream = wy_is_checked('ai_chat_stream');
    if ($use_stream) {
        set_time_limit(120);
        header('Content-Type: text/event-stream');
        header('X-Accel-Buffering: no');
    }
    $sys_content = wy_get_option('ai_chat_model_sys_prompt');
    $messages = [];
    $use_total_token = wy_openai_token_len($text);
    if (!empty($sys_content)) {
        $messages[] = ['role' => 'system', 'content' => $sys_content];
        $use_total_token += wy_openai_token_len($sys_content);
    }
    $messages[] = ['role' => 'user', 'content' => $text];
    $max_tokens = wy_ai_request_max_tokens($model_config, $use_total_token);
    if ($max_tokens <= 0) {
        wy_ai_die(__('输入内容超过模型可用 Tokens 限制', WAYU));
    }
    $temperature = wy_get_option('openai_temperature', 0.9);
    $args = [
        'model' => $model,
        'messages' => $messages,
        'temperature' => $temperature,
        'max_tokens' => $max_tokens,
    ];
    if ($use_stream) {
        $args['stream'] = true;
    }
    try {
        if ($use_stream) {
            $openaiClient->chat($args, function ($curl_info, $data) {
                echo $data;
                ob_flush();
                flush();
                return strlen($data);
            });
        } else {
            $chat_res = $openaiClient->chat($args);
            $res = json_decode($chat_res);
            if (!$res) {
                wy_ai_die(sprintf(__('AI问答解析：%s', WAYU), $chat_res));
            }
            if (isset($res->error)) {
                wy_ai_die(sprintf(__('AI问答异常：%s', WAYU), is_string($res->error) ? $res->error : wp_json_encode($res->error)));
            }
            $answer = $res->choices[0]->message->content;
            // 回答由前端按 Markdown 渲染并过滤，这里不能以 HTML 输出
            header('Content-Type: text/plain; charset=utf-8');
            header('X-Content-Type-Options: nosniff');
            echo $answer;
        }
        wp_die();
    } catch (Exception $e) {
        wy_ai_die(sprintf(__('AI问答出错：%s', WAYU), $e->getMessage()));
    }
}

wy_ajax_register('wy_ai_ask', 'wy_ajax_ai_ask', true);
