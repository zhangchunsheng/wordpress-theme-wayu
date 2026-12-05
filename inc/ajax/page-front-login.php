<?php


/**
 * @throws Exception
 */
function wy_front_form_validate_code_check($type = '', $code = '')
{
    $vd_type = wy_get_option('vd_type', 'img');
    if ($vd_type === 'img') {
        if (!wy_captcha_validate($type, $code)) {
            throw new Exception(__('验证码错误', WAYU));
        }
        return;
    }
    if ($vd_type === 'turnstile') {
        wy_vd_turnstile_validate();
        return;
    }
    wy_vd_gt_validate();
}

function wy_front_form_turnstile_html($validate_type)
{
    if ($validate_type !== 'turnstile') {
        return;
    }
    $site_key = wy_get_option('vd_turnstile_site_key');
    if (empty($site_key)) {
        return;
    }
    ?>
    <div class="mb15">
        <div class="cf-turnstile" data-sitekey="<?php echo esc_attr($site_key); ?>"></div>
    </div>
    <?php
}

function wy_front_login_exec()
{
    if (is_string($data = wy_get_req_data([
            'username' => ['name' => __('用户名', WAYU), 'required' => true],
            'password' => ['name' => __('密码', WAYU), 'required' => true],
            'vd' => ['name' => __('验证码', WAYU), 'required' => false],
            'remember' => ['name' => __('记住我', WAYU), 'required' => false],
        ])) === true) {
        echo wy_ajax_resp_error($data);
        wp_die();
    }
    try {
        wy_front_form_validate_code_check('login', $data['vd']);
    } catch (Exception $e) {
        echo wy_ajax_resp_error($e->getMessage());
        wp_die();
    }
    $try_open = wy_is_checked('quick_login_try_max_open');
    $try_num = $try_open ? wy_get_option('quick_login_try_max_num', 3) : 0;
    $try_ban_time = $try_open ? wy_get_option('quick_login_try_max_ban_time', 10) : 0;
    if ($try_open) {
        $ip = wy_get_client_ip();
        if (!empty(get_transient('wy_login_ban_' . $ip))) {
            echo wy_ajax_resp_error(sprintf(__('登录失败次数过多，请%d分钟后再试', WAYU), $try_ban_time));
            wp_die();
        }
    }
    $user = wp_signon([
        'user_login' => $data['username'],
        'user_password' => $data['password'],
        'remember' => $data['remember'] === 'on',
    ], is_ssl());
    if ($user instanceof WP_User) {
        wp_set_auth_cookie($user->ID, true, is_ssl());
        echo wy_ajax_resp([
            'action' => 'reload',
        ], __('登录成功', WAYU));
    } else {
        if ($try_open) {
            $try = (int)get_transient('wy_login_try_' . $ip) + 1;
            if ($try >= $try_num) {
                set_transient('wy_login_ban_' . $ip, 1, $try_ban_time * 60);
            echo wy_ajax_resp_error(sprintf(__('登录失败次数过多，请%d分钟后再试', WAYU), $try_ban_time));
                wp_die();
            } else {
                set_transient('wy_login_try_' . $ip, $try, $try_ban_time * 60);
            }
        }
        echo wy_ajax_resp_error(__('账号或密码错误', WAYU));
    }
    wp_die();
}


function wy_front_register_exec()
{
    if (is_string($data = wy_get_req_data([
            'username' => ['name' => __('用户名', WAYU), 'required' => true],
            'email' => ['email' => __('邮箱', WAYU), 'required' => true],
            'password' => ['name' => __('密码', WAYU), 'required' => true],
            'vd' => ['name' => __('验证码', WAYU), 'required' => false],
        ])) === true) {
        echo wy_ajax_resp_error($data);
        wp_die();
    }
    if (strlen($data['username']) < 5 || strlen($data['username']) > 10) {
        echo wy_ajax_resp_error(__('用户名不合法', WAYU));
        wp_die();
    }
    if (strlen($data['password']) < 6 || strlen($data['password']) > 18) {
        echo wy_ajax_resp_error(__('密码不合法', WAYU));
        wp_die();
    }
    if (!is_email($data['email'])) {
        echo wy_ajax_resp_error(__('邮箱不合法', WAYU));
        wp_die();
    }
    try {
        wy_front_form_validate_code_check('register', $data['vd']);
    } catch (Exception $e) {
        echo wy_ajax_resp_error($e->getMessage());
        wp_die();
    }
    $user_id = wp_create_user($data['username'], $data['password'], $data['email']);
    if ($user_id instanceof WP_Error) {
        echo wy_ajax_resp_error($user_id->get_error_message());
    } else {
        wp_set_auth_cookie($user_id, true, is_ssl());
        echo wy_ajax_resp([
            'action' => 'reload',
        ], __('注册成功，已自动登录', WAYU));
    }
    wp_die();
}

function wy_front_forget_password_exec()
{
    if (is_string($data = wy_get_req_data([
            'email' => ['email' => __('邮箱', WAYU), 'required' => true],
            'vd' => ['name' => __('验证码', WAYU), 'required' => false],
        ])) === true) {
        echo wy_ajax_resp_error($data);
        wp_die();
    }
    if (!is_email($data['email'])) {
        echo wy_ajax_resp_error(__('邮箱不合法', WAYU));
        wp_die();
    }
    try {
        wy_front_form_validate_code_check('forget-password', $data['vd']);
    } catch (Exception $e) {
        echo wy_ajax_resp_error($e->getMessage());
        wp_die();
    }
    // 新密码只能由收到邮件的用户在核心的重置页面中设置；无论邮箱是否存在都返回相同提示，避免枚举
    $user = get_user_by('email', $data['email']);
    if ($user instanceof WP_User) {
        $key = get_password_reset_key($user);
        if (!is_wp_error($key)) {
            $url = network_site_url('wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode($user->user_login), 'login');
            wp_mail($user->user_email, __('密码重置', WAYU) . ' - ' . wy_get_web_title(), sprintf(__('您的密码重置链接为：%s，请点击链接设置新密码，如非本人操作请忽略此邮件', WAYU), $url));
        }
    }
    echo wy_ajax_resp(null, __('如果该邮箱已注册，重置密码链接将发送至邮箱', WAYU));
    wp_die();
}


if (wy_is_checked('open_quick_login')) {
    if (!wy_is_checked('only_quick_oauth')) {
        wy_ajax_register('wy_front_login_exec', 'wy_front_login_exec', true);
        if (get_option('users_can_register') == 1) {
            wy_ajax_register('wy_front_register_exec', 'wy_front_register_exec', true);
        }
        if (wy_is_checked('quick_login_forget_password')) {
            wy_ajax_register('wy_front_forget_password_exec', 'wy_front_forget_password_exec', true);
        }
    }
    wy_ajax_register('wy_font_login_page', 'wy_front_login_page_callback', true);
}


function wy_front_login_page_callback()
{
    $redirect = $_GET['redirect'] ?? get_edit_profile_url();
    $forget_password_url = wy_ajax_url('wy_font_login_page', ['redirect' => $redirect]);
    $open_register = get_option('users_can_register') == 1;
    $only_quick_oauth = wy_is_checked('only_quick_oauth');
    $validate_type = wy_get_option('vd_type', 'img');
    ?>
    <div class="min-width-modal">
        <?php
        if (!$only_quick_oauth):
            ?>

            <form id="front-login-form" action="<?php echo wy_ajax_url('wy_front_login_exec'); ?>" method="post"
                  class="ajax-form" data-validate="<?php echo $validate_type; ?>">
                <div class="mb15">
                    <label for="_front_login_username" class="form-label"><?php _e('用户名/邮箱', WAYU); ?></label>
                    <input type="text" name="username" class="form-control form-control-sm" id="_front_login_username"
                           data-required
                           placeholder="<?php esc_attr_e('请输入用户名或邮箱', WAYU); ?>">
                </div>
                <div class="mb15">
                    <label for="_front_login_password" class="form-label"><?php _e('密码', WAYU); ?></label>
                    <input type="password" name="password" class="form-control form-control-sm" data-required
                           id="_front_login_password"
                           placeholder="<?php esc_attr_e('请输入密码', WAYU); ?>">
                </div>
                <?php if ($validate_type === 'img'): ?>
                    <div class="mb15">
                        <label for="_front_login_vd" class="form-label"><?php _e('验证码', WAYU); ?></label>
                        <div class="row flex-row justify-content-end">
                            <div class="col-8 col-sm-7 text-end pl15">
                                <input type="text" data-required placeholder="<?php esc_attr_e('请输入验证码', WAYU); ?>" maxlength="4"
                                       class="form-control form-control-sm t-sm captcha-input" name="vd"
                                       autocomplete="off"
                                       id="_front_login_vd">
                            </div>
                            <div class="col-4 col-sm-5 pr15">
                                <img class="captcha lazy" data-src="<?php echo wy_captcha_url('login', 100, 28) ?>"
                                     alt="<?php esc_attr_e('验证码', WAYU); ?>">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php wy_front_form_turnstile_html($validate_type); ?>
                <div class="mb15 form-check form-switch">
                    <input class="form-check-input" name="remember" type="checkbox" role="switch"
                           id="front-login-remember-me">
                    <label class="form-check-label" for="front-login-remember-me"> <?php _e('记住我', WAYU); ?></label>
                </div>
                <div class="mb15 d-flex justify-content-center wh100">
                    <button class="btn btn-ssm btn-primary mr5" type="submit"><i class="fa fa-right-to-bracket"></i>
                        <?php _e('立即登录', WAYU); ?>
                    </button>
                </div>
                <div class="mb15 d-flex justify-content-between align-content-center fs12">
                    <?php if ($open_register): ?>
                        <a class="c-sub t-hover-primary toggle-el-show-hide" data-target="#front-register-form"
                           data-modal-title="<?php esc_attr_e('注册', WAYU); ?>"
                           data-self="#front-login-form" href="javascript:void(0)"><?php _e('还没有账号？立即注册', WAYU); ?></a>
                    <?php endif; ?>
                    <?php if (wy_is_checked('quick_login_forget_password')): ?>
                        <a class="c-sub t-hover-primary toggle-el-show-hide" data-target="#front-forget-password-form"
                           data-modal-title="<?php esc_attr_e('找回密码', WAYU); ?>"
                           data-self="#front-login-form" href="javascript:void(0)"><?php _e('忘记密码？立即找回密码', WAYU); ?></a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if ($open_register): ?>
            <form id="front-register-form" action="<?php echo wy_ajax_url('wy_front_register_exec'); ?>" method="post"
                  class="d-none ajax-form" data-validate="<?php echo $validate_type; ?>">
                <div class="mb15">
                    <label for="_front_register_username" class="form-label"><?php _e('用户名', WAYU); ?></label>
                    <input type="text" name="username" class="form-control form-control-sm" data-required
                           id="_front_register_username" placeholder="<?php esc_attr_e('请输入最少5～10位的用户名', WAYU); ?>">
                </div>
                <div class="mb15">
                    <label for="_front_register_email" class="form-label"><?php _e('邮箱', WAYU); ?></label>
                    <input type="email" name="email" class="form-control form-control-sm" data-required
                           id="_front_register_email" placeholder="<?php esc_attr_e('请输入邮箱', WAYU); ?>">
                </div>
                <div class="mb15">
                    <label for="_front_register_password" class="form-label"><?php _e('密码', WAYU); ?></label>
                    <input type="password" name="password" class="form-control form-control-sm" data-required
                           id="_front_register_password" placeholder="<?php esc_attr_e('请输入6～18位字符的密码', WAYU); ?>">
                </div>
                <?php if ($validate_type === 'img'): ?>
                    <div class="mb15">
                        <label for="_front_register_vd" class="form-label"><?php _e('验证码', WAYU); ?></label>
                        <div class="row flex-row justify-content-end">
                            <div class="col-8 col-sm-7 text-end pl15">
                                <input type="text" data-required placeholder="<?php esc_attr_e('请输入验证码', WAYU); ?>" maxlength="4"
                                       class="form-control form-control-sm t-sm" name="vd"
                                       autocomplete="off"
                                       id="_front_register_vd">
                            </div>
                            <div class="col-4 col-sm-5 pr15">
                                <img class="captcha lazy"
                                     data-src="<?php echo wy_captcha_url('register', 100, 28) ?>"
                                     alt="<?php esc_attr_e('验证码', WAYU); ?>">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php wy_front_form_turnstile_html($validate_type); ?>
                <div class="mb15 d-flex justify-content-center wh100">
                    <button class="btn btn-ssm btn-primary mr5" type="submit"><i class="fa fa-right-to-bracket"></i>
                        <?php _e('立即注册', WAYU); ?>
                    </button>
                </div>
                <div class="mb15 d-flex justify-content-end fs12">
                    <a class="c-sub t-hover-primary toggle-el-show-hide" href="javascript:void(0)"
                       data-self="#front-register-form" data-target="#front-login-form"
                       data-modal-title="<?php esc_attr_e('登入', WAYU); ?>"><?php _e('已有账号？立即登录', WAYU); ?></a>
                </div>
            </form>
        <?php endif; ?>
            <?php if (wy_is_checked('quick_login_forget_password')): ?>
            <form id="front-forget-password-form" action="<?php echo wy_ajax_url('wy_front_forget_password_exec'); ?>"
                  method="post" class="d-none ajax-form" data-validate="<?php echo $validate_type; ?>">
                <div class="mb15">
                    <label for="_front_forget_password_email" class="form-label"><?php _e('邮箱', WAYU); ?></label>
                    <input type="email" name="email" class="form-control form-control-sm" data-required
                           id="_front_forget_password_email" placeholder="<?php esc_attr_e('请输入邮箱', WAYU); ?>">
                </div>
                <?php if ($validate_type === 'img'): ?>
                    <div class="mb15">
                        <label for="_front_forget_password_vd" class="form-label"><?php _e('验证码', WAYU); ?></label>
                        <div class="row flex-row justify-content-end">
                            <div class="col-8 col-sm-7 text-end pl15">
                                <input type="text" data-required placeholder="<?php esc_attr_e('请输入验证码', WAYU); ?>" maxlength="4"
                                       class="form-control form-control-sm t-sm" name="vd"
                                       autocomplete="off"
                                       id="_front_forget_password_vd">
                            </div>
                            <div class="col-4 col-sm-5 pr15">
                                <img class="captcha lazy"
                                     data-src="<?php echo wy_captcha_url('forget-password', 100, 28) ?>"
                                     alt="<?php esc_attr_e('验证码', WAYU); ?>">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php wy_front_form_turnstile_html($validate_type); ?>
                <div class="mb15 d-flex justify-content-center wh100">
                    <button class="btn btn-ssm btn-primary mr5" type="submit"><i class="fa fa-paper-plane"></i> <?php _e('发送邮件', WAYU); ?>
                    </button>
                </div>
                <div class="mb15 d-flex justify-content-end fs12">
                    <a class="c-sub t-hover-primary toggle-el-show-hide" href="javascript:void(0)"
                       data-self="#front-forget-password-form" data-target="#front-login-form"
                       data-modal-title="<?php esc_attr_e('登入', WAYU); ?>"><?php _e('想起密码？立即登录', WAYU); ?></a>
                </div>
            </form>
        <?php endif;endif; ?>

        <div class="mb15">
            <p class="c-sub text-center fs12 t-separator"><?php _e('第三方登录', WAYU); ?></p>
            <?php wy_oauth_quick_buttons(true, $redirect) ?>
        </div>

    </div>
    <?php

    wp_die();
}
