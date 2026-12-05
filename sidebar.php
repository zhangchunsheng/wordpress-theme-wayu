<?php if (!wy_hide_sidebar()): ?>
    <div id="sidebar" class="<?php wy_open_box_animated('animated fadeInRight') ?> col-lg-4 d-none d-lg-block">
        <div class="sidebar-main">
            <?php
            if (is_home()):
                wy_sidebar_check_has('sidebar_home');
            elseif (is_single()):
                wy_sidebar_check_has('sidebar_single');
            elseif (is_search()):
                wy_sidebar_check_has('sidebar_search');
            elseif (is_category() || is_tag()):
                wy_sidebar_check_has('sidebar_cat');
            elseif (is_page()):
                wy_sidebar_check_has('sidebar_page');
            else:
                wy_sidebar_check_has('sidebar_other');
            endif;
            ?>
        </div>
    </div>
<?php endif; ?>
