<?php
$link_cid = wy_get_option('index_link_id', '');
if (!empty($link_cid)):
    ?>
    <div class="p-block index-links">
        <div>
        <span class="t-lg wayu-text pb-2 d-inline-block border-bottom border-primary">
            <i class="fa fa-link"></i><?php _e('友情链接', WAYU) ?>
        </span>
        </div>
        <div class="mt20 t-md index-links-box">
            <?php
            $links = wy_cache_get(WYC_FOOTER_LINKS);
            if(!$links){
                $order = wy_get_option('index_link_order', 'ASC');
                $orderby = wy_get_option('index_link_order_by', 'link_id');
                $links = get_bookmarks(array(
                    'category' => $link_cid,
                    'orderby' => $orderby,
                    'order' => $order,
                    'category_before' => '',
                    'title_li' => '',
                    'echo' => 0,
                    'class' => ''
                ));
                wy_cache_set(WYC_FOOTER_LINKS, $links);
            }
            foreach ($links as $link) {
                if ($link->link_visible != 'Y') {
                    continue;
                }
                echo "<a href='$link->link_url' title='$link->link_name'
                    class='badge links-item'
                    rel='$link->link_rel' target='$link->link_target'>$link->link_name</a>";
            }
            $link_page_id = wy_get_option('link_page', '');
            if (!empty($link_page_id)) {
                echo '<a target="_blank" class="badge links-item" href="' . get_page_link($link_page_id) . '">' . __('更多链接', WAYU) . '</a>';
            }
            ?>
        </div>

    </div>
<?php endif; ?>
