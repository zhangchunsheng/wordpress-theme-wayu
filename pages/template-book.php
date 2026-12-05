<?php
/*
Template Name: 书籍推荐
*/

$cats = get_post_meta($post->ID,'page_books_id',true);

$books = wy_get_wp_links($cats);

get_header();

?>

<div id="page" class="container mt20">
    <?php get_template_part('templates/box', 'global-top') ?>
    <?php echo wy_breadcrumbs(); while (have_posts()):the_post();?>
        <div id="page-books">
            <div id="page-<?php the_ID() ?>" class="row row-cols-1">
                <div id="posts" class="col-lg-<?php wy_hide_sidebar_out('12','8') ?> col-md-12 <?php wy_open_box_animated('animated fadeInLeft') ?> ">
                    <?php if(!empty(get_the_content())): ?>
                        <div class="mt20 p-block wayu-text <?php get_entry_content_class() ?>">
                            <?php the_content() ?>
                        </div>
                    <?php endif;if($books!=null): ?>
                    <div class="wayu-text no-style p-block pb-2">
                        <ul id="books-main" class="ps-3 row">
                            <?php foreach ($books as $book): ?>
                            <li class="col-6 col-sm-4 col-md-3 col-lg-auto">
                                <a class="shadow" title="<?php echo $book->link_name ?>" data-bs-toggle="tooltip" href="<?php echo wy_go_link($book->link_url) ?>" target="_blank" rel="nofollow">
                                    <img <?php echo wy_get_lazy_img_info($book->link_description,'cover') ?> alt="<?php echo $book->link_name ?>">
                                    <p class="wayu-text text-nowrap text-truncate t-sm mt-1 w-100 mb-0"><?php echo $book->link_name ?></p>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif;comments_template() ?>
                </div>
                <?php get_sidebar() ?>
            </div>
        </div>
    <?php endwhile; ?>
    <?php get_template_part('templates/box', 'global-bottom') ?>
</div>

<?php get_footer() ?>
