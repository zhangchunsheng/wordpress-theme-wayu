<?php

require_once dirname(__DIR__) . '/../../../../../wp-load.php';

$type = sanitize_key($_GET['wy_type'] ?? '');
$redirect = $_GET['redirect'] ?? '';
if (empty($redirect)) {
    $redirect = home_url('/');
}

wy_oauth_callback_execute($type, $redirect);
wp_die();
