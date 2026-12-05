<?php
/*
Template Name: 标签概览
*/

get_header();

?>

<div id="page" class="container mt20">
    <?php get_template_part('templates/box', 'global-top') ?>
    <?php echo wy_breadcrumbs(); while (have_posts()):the_post();?>
        <div id="page-tags">
            <div id="page-<?php the_ID() ?>" class="row row-cols-1">
                <div id="posts" class="col-lg-<?php wy_hide_sidebar_out('12','8') ?> col-md-12 <?php wy_open_box_animated('animated fadeInLeft') ?> ">
                    <?php if(!empty(get_the_content())): ?>
                        <div class="mt20 p-block wayu-text entry-content">
                            <?php the_content() ?>
                        </div>
                    <?php endif ?>
                    <div class="wayu-text p-block no-style pb-2">
                        <?php specs_show_tags() ?>
                    </div>
                    <?php comments_template() ?>
                </div>
                <?php get_sidebar() ?>
            </div>
        </div>
    <?php endwhile; ?>
    <?php get_template_part('templates/box', 'global-bottom') ?>
</div>

<?php get_footer() ?>
