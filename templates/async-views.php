<?php
if (wy_is_checked('async_view')) {
    $async_view_id = get_the_ID();
    if ($async_view_id) {
        echo '<script ' . (wy_is_pjax() ? 'data-instant' : '') . '>$(function() {window.Wayu.asyncCacheViews(' . $async_view_id . ')})</script>';
    }
}
