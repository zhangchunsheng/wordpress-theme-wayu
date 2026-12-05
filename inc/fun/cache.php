<?php

const WYC_WIDGET_NEW_POSTS = 'widget_new_posts';
const WYC_WIDGET_HOT_POSTS = 'widget_hot_posts';
const WYC_WIDGET_HOT_COMMENTS = 'widget_hot_comments';
const WYC_WIDGET_NEW_COMMENTS = 'widget_new_comments';
const WYC_WIDGET_READ_PERSONS = 'widget_read_persons';
const WYC_WIDGET_CATEGORIES = 'widget_categories';
const WYC_WIDGET_TAGS = 'widget_tags';
const WYC_TOTAL_VIEWS = 'total_views';
const WYC_TOTAL_COMMENTS = 'total_comments';
const WYC_CMS_2BOX_POSTS = 'cms_2box_posts_%d';
const WYC_FOOTER_LINKS = 'footer_links';
const WYC_CAT_RELEVANT_POSTS = 'cat_relevant_posts_%d';
const WYC_POST_VIEWS = 'post_views_%d';
const WYC_AUTHOR_COMMENTS = 'author_comments_%s';
const WYC_MOMENTS = 'moments_%s';

function wy_cache_key_load($key){
    return "wp:wayu:".$key;
}

// 缓存获取
function wy_cache_get($key, $force = false, &$found = null)
{
    return wp_cache_get($key, WAYU, $force, $found);
}

// 缓存设置
function wy_cache_set($key, $value, $expiration = null)
{
    $expiration = $expiration == null ? wy_get_option('cache_expire_second', 0) : $expiration;
    return wp_cache_set($key, $value, WAYU, $expiration);
}

// 缓存删除
function wy_cache_delete($key, $time = 0)
{
    return wp_cache_delete($key, WAYU, $time);
}

// 缓存删除
function wy_cache_delete_multiple($keys)
{
    return wp_cache_delete_multiple($keys, WAYU);
}

// 缓存删除
function wy_cache_delete_find_keys($find_key){
    wy_cache_roc_call(function($redis) use($find_key){
        $keys = $redis->keys($find_key);
        if($keys && is_array($keys)){
            foreach ($keys as $key){
                $redis->del($key);
            }
        }
    });
}

// 清除缓存注册
function wy_cache_del_register()
{
    add_action('comment_post', 'wy_cache_del_comments_post', 10, 3);
    add_action('transition_comment_status', 'wy_cache_del_comment', 10, 3);
    add_action('wy_option_updated', 'wy_cache_del_options_updated', 10, 1);
    add_action('save_post', 'wy_cache_del_save_post', 10, 3);
}

add_action('init', 'wy_cache_del_register');

function wy_cache_del_comments_post($comment_ID, $comment_approved, $commentdata)
{
    if ($comment_approved) {
        wy_cache_delete(sprintf(WYC_AUTHOR_COMMENTS, md5($commentdata['comment_author_email'])));
        wy_cache_delete(WYC_TOTAL_COMMENTS);
        wy_cache_delete(WYC_WIDGET_NEW_COMMENTS);
    }
}

function wy_cache_del_comment($new_status, $old_status, $comment)
{
    wy_cache_delete(sprintf(WYC_AUTHOR_COMMENTS, $comment->comment_author_email));
    wy_cache_delete(WYC_TOTAL_COMMENTS);
    wy_cache_delete(WYC_WIDGET_NEW_COMMENTS);
}

function wy_cache_del_options_updated($opts)
{
    wp_cache_flush();
}

function wy_cache_del_save_post($post_id, $post, $is_update)
{
    if ($post->post_type == 'moments') {
        wy_cache_delete_find_keys(wy_cache_key_load(sprintf(WYC_MOMENTS, '*')));
    }
}


function wy_cache_roc_call($function){
    if(function_exists('redis_object_cache')){
        if(redis_object_cache()->get_status()=='Connected'){
            global $wp_object_cache;
            $function($wp_object_cache->redis_instance());
        }
    }
}
