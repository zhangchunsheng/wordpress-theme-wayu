<?php

if (is_single()):

    $relevant_cats = get_the_category();

    if ($relevant_cats && count($relevant_cats) > 0) {

        $relevant_cat_ids = '';

        foreach ($relevant_cats as $relevant_cat) {
            $relevant_cat_ids .= $relevant_cat->term_id . ',';
        }

        $relevant_cat_ids = substr($relevant_cat_ids, 0, strlen($relevant_cat_ids) - 1);

        $_cache_key = sprintf(WYC_CAT_RELEVANT_POSTS, $relevant_cat_ids);
        $relevants = wy_cache_get($_cache_key);
        if (!$relevants) {
            $relevants = query_posts(array('cat' => $relevant_cat_ids, 'ignore_sticky_posts' => true,
                'posts_per_page' => wy_get_option('page_b_recommend_num', 4), 'orderby' => 'rand'));
            wy_cache_set($_cache_key, $relevants);
        }

        if ($relevants && count($relevants) > 0): ?>

            <div class="p-block pb-0">
                <div class="row wayu-text post-relevant">
                    <?php foreach ($relevants as $post): setup_postdata($post) ?>
                        <a <?php wy_link_target() ?> href="<?php the_permalink() ?>"
                                                     class="col-6 col-md-3 post-relevant-item ww">
                            <!--                    --><?php //the_title() ?>
                            <div style="background:url('<?php echo wy_get_img_thumbnail_src(get_post_images(), 160, 140); ?>')">
                                <div class="title"><?php the_title(); ?></div>
                            </div>
                        </a>
                        <?php wp_reset_postdata();endforeach; ?>
                </div>
            </div>

        <?php
        endif;
        wp_reset_query();
    }


endif;
