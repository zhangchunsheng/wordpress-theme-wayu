<?php
/*
Template Name: AI助手
*/
wp_enqueue_script('wayu-md', wy_get_static_url() . '/assets/libs/marked.js', ['wayu-libs'], WAYU_CUR_VER_STR, true);
wp_enqueue_script('wayu-page-ai', wy_get_static_url() . '/assets/dist/js/page-ai.min.js', ['wayu-md'], WAYU_CUR_VER_STR, true);

get_header();

$gc_user_id = get_current_user_id();
if (!$gc_user_id) {
    $gc_user_id = 'null@null.com';
}
$gc_ai_avatar = wy_get_option('favicon');
$gc_ai_avatar = empty($gc_ai_avatar) ? get_avatar_url(1) : $gc_ai_avatar;
$gc_ai_chat_models = wy_get_option('ai_chat_models', []);
$gc_ai_meta_info = [
    'userAvatar' => esc_url_raw(get_avatar_url($gc_user_id)),
    'aiAvatar' => esc_url_raw($gc_ai_avatar),
    'url' => esc_url_raw(wy_ajax_url('wy_ai_ask')),
];
?>
<script>
    const aiMetaInfo = <?php echo wp_json_encode($gc_ai_meta_info); ?>;
</script>
<div id="page" class="container mt20">
    <div id="page-cg">
        <?php get_template_part('templates/box', 'global-top') ?>
        <?php echo wy_breadcrumbs();
        while (have_posts()):the_post(); ?>
            <div id="page-<?php the_ID() ?>" class="row row-cols-1">
                <div id="posts"
                     class="col-lg-<?php wy_hide_sidebar_out('12', '8') ?> col-md-12 <?php wy_open_box_animated('animated fadeInLeft') ?> ">
                    <?php if (!empty(get_the_content())): ?>
                        <div class="mt20 p-block wayu-text <?php get_entry_content_class() ?>">
                            <?php the_content() ?>
                        </div>
                    <?php endif; ?>
                    <div class="mt20 p-block wayu-text">
                        <div class="chats">
                            <?php if (!empty(wy_get_option('ai_chat_welcome'))): ?>
                                <div class="chat-item is-ai chat-template">
                                    <div class="row">
                                        <div class="col-auto">
                                            <img alt="ai_avatar" src="<?php echo esc_url($gc_ai_avatar) ?>"
                                                 class="avatar md-avatar">
                                        </div>
                                        <div class="col">
                                            <div class="fs14 content-box"><?php echo wp_kses_post(wy_get_option('ai_chat_welcome')) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mt-20 p-block wayu-text">
                        <textarea class="form-control fs14 chat-input" rows="3"
                                  placeholder="<?php _e('请在此处描述您的问题', WAYU) ?>"></textarea>
                        <div class="chat-btn-init d-flex justify-content-end mt10">
                            <div class="spinner-grow text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt10 d-none chat-btn-box">
                            <div class="d-flex align-items-center">
                                <select id="chat-model" class="form-control me-3">
                                    <?php if (is_array($gc_ai_chat_models)): foreach ($gc_ai_chat_models as $chat_val): if (!empty($chat_val['enable']) && !empty($chat_val['name'])): ?>
                                        <option value="<?php echo esc_attr($chat_val['name']) ?>"><?php echo esc_html($chat_val['alias'] ?? strtoupper($chat_val['name'])) ?></option>
                                    <?php endif;endforeach; endif; ?>
                                </select>
                                <div class="form-check form-switch flex-shrink-0">
                                    <?php if (wy_is_checked('ai_draw_dall_e')): ?>
                                        <input class="form-check-input" name="remember" type="checkbox" role="switch"
                                               id="chat-use-img-mode">
                                        <label class="form-check-label fs14" for="chat-use-img-mode"><?php _e('AI绘画', WAYU) ?></label>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-sm me-2 chat-submit"><i
                                            class="fa-regular fa-paper-plane me-1"></i><?php _e('立即提问', WAYU) ?>
                                </button>
                                <button class="btn btn-dark btn-sm chat-clear-history"><i
                                            class="fa-solid fa-broom me-1"></i><?php _e('清屏', WAYU) ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php get_sidebar() ?>
            </div>
        <?php endwhile; ?>
        <?php get_template_part('templates/box', 'global-bottom') ?>
    </div>
</div>

<?php get_footer() ?>
