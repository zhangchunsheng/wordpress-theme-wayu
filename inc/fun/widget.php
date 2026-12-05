<?php

abstract class wayuWidgetBase extends WP_Widget{

    public static $wayu = 'Wayu';

    protected $title = "";

    protected $pre_title = '';

    function __construct() {
        WP_Widget::__construct($this->get_class_name(), self::$wayu." ".__($this->title, WAYU),
            array('description' => __($this->pre_title, WAYU).__($this->title, WAYU)));
    }

    public function html_gen($instance, $title, $key, $type='input', $showLabel=true){
        $fid = $this->get_field_id($key);
        $fname = $this->get_field_name($key);
        $out = "<p>";
        if($showLabel){
            $out .= "<label for='{$fid}'>{$title}：</label>";
        }
        if($type=='input'){
            $out .= "<input class='widefat' id='{$fid}' type='text' name='{$fname}'
                   value='".esc_attr((string)($instance[$key] ?? ''))."' />";
        }
        if($type=='cats'){
            $out .= wp_dropdown_categories(array('name' => $fname,'echo'=>0,
                'show_option_all' => __('全部分类', WAYU), 'hide_empty'=>0, 'hierarchical'=>1, 'selected'=>@$instance[$key]));
        }
        if($type=='text'){
            $out .= '<textarea class="monospace widefat" rows="10" cols="40" id="'.($fid).'"
                name="'.$fname.'">'.esc_textarea((string)($instance[$key] ?? '')).'</textarea>';
        }
        if($type=='checkbox'){
            $use = (isset($instance[$key]) && $instance[$key]=='on') ? 'checked' : '';
            $out .= "<input id='{$fid}'
                name='{$fname}' type='checkbox' ".$use."/>
                <label for='{$fid}'>&nbsp;{$title}</label>";
        }
        $out .= "</p>";
        echo $out;
    }

    public function default_value($instance){
        $args = array();
        foreach ($this->get_fields() as $val){
            if(isset($val['val']) && !empty($val['val'])){
                $args[$val['id']] = $val['val'];
            }
        }
        return wp_parse_args( (array) $instance, $args);
    }

    public function get_fields(){
        return array();
    }

    /**
     * 合并公用字段
     * @param $array
     * @return array
     */
    public function merge_common_fields($array){
        return array_merge($array,array(
            array('id'=>'hide_title', 'val'=>0),
            array('id'=>'icon', 'val'=>'fa fa-chart-simple'),
            array('id'=>'classes', 'val'=>''),
        ));
    }

    /**
     * 合并公用form表单
     * @param $instance
     */
    public function merge_common_form($instance){
        $this->html_gen($instance, __('隐藏标题', WAYU), 'hide_title','checkbox',false);
        $this->html_gen($instance, __('图标类', WAYU), 'icon');
        $this->html_gen($instance, __('区块class类', WAYU), 'classes');
    }

    function update( $cur, $old ) {
        foreach ($this->get_fields() as $val){
            if(isset($val['strip']) && $val['strip']){
                $old[$val['id']] = strip_tags($cur[$val['id']]);
            }else{
                $old[$val['id']] = $cur[$val['id']];
            }
        }
        return $old;
    }

    //获取类名
    abstract function get_class_name();

    //是否勾选
    public function is_checked($val){
        return 'on' === $val;
    }

    //获取icon
    public function get_icon($val,$default='fa fa-chart-simple'){
        if(!empty($val)){
            return $val;
        }
        return $default;
    }

    /**
     * 获取公用区块顶部代码
     * @param $instance
     */
    public function get_common_widget_header($instance){
        $show_title = !array_key_exists('hide_title',$instance) || !$this->is_checked($instance['hide_title'])
        ?>

        <div class="wy-widget p-block <?php echo $instance['classes'] ?>">
            <?php if($show_title): ?>
                <div>
                <span class="t-lg border-bottom border-primary
                wayu-text pb-2"><i class="<?php echo $this->get_icon($instance['icon']) ?> me-1"></i><?php echo $instance['title'] ?></span>
                </div>
            <?php endif; ?>
            <div class="<?php if($show_title): ?>mt20<?php endif; ?>">

        <?php
    }

    /**
     * 获取公用区块底部代码
     * @param $instance
     */
    public function get_common_widget_footer($instance){
        echo '</div></div>';
    }

    /**
    * 获取数字值
    * @param $instance
    * @param $key
    * @param int $default
     * @return int
     */
    public function get_num_val($instance, $key, $default=0){
        if(isset($instance[$key]) && !empty($instance[$key]) && is_numeric($instance[$key])){
            return $instance[$key];
        }
        foreach ($this->get_fields() as $f){
            if($f['id']==$key && !empty($f[$key]) && is_numeric($f[$key])){
                return $f[$key];
            }
        }
        return $default;
    }


    /**
    * 通用文章输出
    * @param $instance
    * @param $posts
    * @return void
    */
    public function comment_post_output($instance, $posts){
        $out = "";
        $is_simple_style = isset($instance['simple']) && $instance['simple'];
        $target = wy_link_target(false);
        foreach ($posts as $post){
            $title = get_the_title($post);
            $title_attr = the_title_attribute(['echo' => false, 'post' => $post]);
            $link = get_permalink($post);
            if($is_simple_style){
                $out .= '<div class="media-link mt20">
                    <h2 class="t-lg t-line-1" title="'.$title_attr.'">
                        <i class="fa fa-angle-right t-sm c-sub me-1"></i>
                        <a class="a-link t-w-400 t-md" title="'.$title_attr.'" '.$target.'
                         href="'.$link.'">'.$title.'</a>
                    </h2>
                </div>';
            }else{
                $img = wy_get_lazy_img_info(get_post_images($post), '', 120,80);
                $out .= '<div class="mt10">
                    <div class="widget-common-media-post">
                        <a class="img ww" title="'.$title_attr.'" '.$target.' href="'.$link.'"><img '.$img.' alt="'.$title_attr.'"/></a>
                        <div class="info">
                        <h2 class="t-lg t-line-1"><a class="a-link t-w-400 t-md" title="'.$title_attr.'" '.$target.'
                         href="'.$link.'">'.$title.'</a></h2>
                         <div class="description t-sm c-sub text-3line">'.get_the_excerpt($post).'</div>
                        </div>
                    </div>
                </div>';
            }
        }
        $this->get_common_widget_header($instance);
        echo $out;
        $this->get_common_widget_footer($instance);
        wp_reset_postdata();
    }

    /**
    * 公共文章列表类型字段
    * @return array
    */
    public function common_post_list_fields($args=array()){
        return $this->merge_common_fields(array_merge(array(
            array('id'=>'title','strip'=>true, 'val'=>$this->title),
            array('id'=>'nums', 'val'=>5),
            array('id'=>'days', 'val'=>31),
            array('id'=>'simple', 'val'=>false),
            array('id'=>'categories','strip'=>true, 'val'=>''),
        ), $args));
    }

    /**
    * 公共文章列表类型表单
    * @return void
    */
    public function common_post_list_form($instance,$callback=null){
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('显示篇数', WAYU), 'nums');
        $this->html_gen($instance, __('最近N天内', WAYU), 'days');
        $this->html_gen($instance, __('指定分类ID（多个ID之间使用,进行分隔）', WAYU), 'categories');
        $this->html_gen($instance, __('简洁风格', WAYU), 'simple','checkbox',false);
        if($callback){
            $callback();
        }
        $this->merge_common_form($instance);
    }


}

//热门文章
class wayuHotPost extends wayuWidgetBase {


    protected $title = '';

    protected $pre_title = '';

    function __construct() {
        $this->title = __('热门文章', WAYU);
        $this->pre_title = __('根据阅读量显示最近的', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->common_post_list_fields();
    }

    function form( $instance ) {
        $this->common_post_list_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_HOT_POSTS);
        return $cur;
    }

    function widget( $args, $instance ){
        $posts = wy_cache_get(WYC_WIDGET_HOT_POSTS);
        if(!$posts){
            $days = $this->get_num_val($instance, 'days');
            $nums = $this->get_num_val($instance, 'nums');
            $posts = query_posts(array(
                'post_type'=>'post',
                'post_status'=>'publish',
                'showposts'=>$nums,
                'cat'=>@$instance['categories'],
                'ignore_sticky_posts'=>1,
                'orderby' => 'meta_value_num',
                'meta_type' => 'NUMERIC',
                'meta_query'=> array(
                        'relation' => 'OR',
                        array(
                                'key'=>'views',
                                'compare' => 'EXISTS',
                        ),
                ),
                'date_query'=>array(
                    array(
                        'after'=>date('Y-m-d', strtotime("-{$days} days")),
                        'inclusive'=>true
                    )
                ),
            ));
            wp_reset_query();
            wy_cache_set(WYC_WIDGET_HOT_POSTS, $posts);
        }
        $this->comment_post_output($instance, $posts);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuHotPost'); });

//最新文章
class wayuNewPost extends wayuWidgetBase {

    protected $title = '';

    function __construct() {
        $this->title = __('最新文章', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return $this->common_post_list_fields();
    }

    function form( $instance ) {
        $this->common_post_list_form($instance);
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_NEW_POSTS);
        return $cur;
    }

    function widget( $args, $instance ){
        $posts = wy_cache_get(WYC_WIDGET_NEW_POSTS);
        if(!$posts){
            $days = $this->get_num_val($instance, 'days');
            $nums = $this->get_num_val($instance, 'nums');
            $posts = query_posts(array(
                'post_type'=>'post',
                'post_status'=>'publish',
                'showposts'=>$nums,
                'cat'=>@$instance['categories'],
                'ignore_sticky_posts'=>1,
                'date_query'=>array(
                    array(
                        'after'=>date('Y-m-d', strtotime("-{$days} days")),
                        'inclusive'=>true
                    )
                ),
            ));
            wp_reset_query();
            wy_cache_set(WYC_WIDGET_NEW_POSTS, $posts);
        }
        $this->comment_post_output($instance, $posts);
     }

}
add_action( 'widgets_init', function (){ register_widget('wayuNewPost'); });

//热评文章
class wayuHotCommentPost extends wayuWidgetBase {

    protected $title = '';

    function __construct() {
        $this->title = __('热评文章', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return $this->common_post_list_fields();
    }

    function form( $instance ) {
        $this->common_post_list_form($instance);
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_HOT_COMMENTS);
        return $cur;
    }

    function widget( $args, $instance ){
        $posts = wy_cache_get(WYC_WIDGET_HOT_COMMENTS);
        if(!$posts){
            $days = $this->get_num_val($instance, 'days');
            $nums = $this->get_num_val($instance, 'nums');
            $posts = query_posts(array(
                'post_type'=>'post',
                'post_status'=>'publish',
                'showposts'=>$nums,
                'cat'=>@$instance['categories'],
                'ignore_sticky_posts'=>1,
                'orderby'=>'comment_count',
                'order' => 'DESC',
                'date_query'=>array(
                    array(
                        'after'=>date('Y-m-d', strtotime("-{$days} days")),
                        'inclusive'=>true
                    )
                ),
            ));
            wp_reset_query();
            wy_cache_set(WYC_WIDGET_HOT_COMMENTS, $posts);
        }
        $this->comment_post_output($instance, $posts);
    }
}
add_action( 'widgets_init', function (){ register_widget('wayuHotCommentPost'); });

//读者墙
class wayuReadPerson extends wayuWidgetBase {

    protected $title = '';

    protected $pre_title = '';

    function __construct() {
        $this->title = __('读者墙', WAYU);
        $this->pre_title = __('展示网站的读者形成', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('读者墙', WAYU)),
            array('id'=>'nums', 'val'=>10),
            array('id'=>'days', 'val'=>31),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('显示数量', WAYU), 'nums');
        $this->html_gen($instance, __('最近N天内', WAYU), 'days');
        $this->merge_common_form($instance);
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_READ_PERSONS);
        return $cur;
    }

    function widget( $args, $instance ){
        global $wpdb;
        $authors = wy_cache_get(WYC_WIDGET_READ_PERSONS);
        if(!$authors){
            $days = $this->get_num_val($instance, 'days',31);
            $nums = $this->get_num_val($instance, 'nums');
            $sql = "SELECT count(comment_ID) as num, comment_author_email as mail,comment_author as `name`,comment_author_url as url
                    FROM $wpdb->comments WHERE user_id !=1 AND comment_approved = '1' AND TO_DAYS(now()) - TO_DAYS(comment_date) < {$days}
                     group by comment_author_email order by num desc limit 0,{$nums}";
            $authors = $wpdb->get_results($sql);
            wy_cache_set(WYC_WIDGET_READ_PERSONS, $authors);
        }
        $this->get_common_widget_header($instance); ?>
        <div class="row wayu-text">
            <?php foreach ($authors as $author): ?>
             <div class="col col-12 col-lg-6 ps-0">
                 <div class="p-2 text-truncate text-nowrap">
                    <a href="<?php echo empty($author->url) ? 'javascript:void(0)':esc_url(wy_go_link($author->url)) ?>" class="a-link"
                        <?php echo empty($author->url) ? '':'target="_blank"' ?> rel="nofollow">
                        <img <?php echo wy_get_lazy_img_info(get_avatar_url($author->mail),'md-avatar') ?> alt="<?php echo esc_attr($author->name)?>">
                        <span class="t-sm"><?php echo esc_html($author->name)?></span>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php  $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuReadPerson'); });

//最新评论
class wayuNewComment extends wayuWidgetBase {

    protected $title = '';

    protected $pre_title = '';

    function __construct() {
        $this->title = __('最新评论', WAYU);
        $this->pre_title = __('展示网站的', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('最新评论', WAYU)),
            array('id'=>'nums', 'val'=>10),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('显示数量', WAYU), 'nums');
        $this->merge_common_form($instance);
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_NEW_COMMENTS);
        return $cur;
    }

    function widget( $args, $instance ){
        global $wpdb;
        $comments = wy_cache_get(WYC_WIDGET_NEW_COMMENTS);
        if(!$comments){
            // $sql = "SELECT comment_ID as id,comment_post_ID as pid,comment_author_email as mail,comment_author as `name`,comment_author_url as url,comment_content as text
            //         FROM $wpdb->comments WHERE user_id !=1 and comment_approved=1 order by comment_date desc limit 0,{$nums}";
            $nums = $this->get_num_val($instance, 'nums');
            $args = array(
                'number' => $nums,
                'status'  => 'approve',
                'post_status' => 'publish',
                'date_query' => array(
                    'before' => 'tomorrow',
                    'inclusive' => true,
                ),    
            );
            $comments = array_values(array_filter(get_comments($args), function ($comment) {
                return empty(get_post_field('post_password', $comment->comment_post_ID))
                    && !wy_comment_is_author_only($comment);
            }));
            wy_cache_set(WYC_WIDGET_NEW_COMMENTS, $comments);
        }
        $this->get_common_widget_header($instance); ?>
        <div class="min-comments t-md">
            <?php foreach ($comments as $comment): ?>
            <div class="comment t-md t-line-1">
                <img <?php echo wy_get_lazy_img_info(get_avatar_url($comment->comment_author_email),'min-avatar') ?> alt="<?php echo esc_attr($comment->comment_author) ?>">
                <a class="wayu-link" <?php wy_link_target() ?> href="<?php echo esc_url(get_permalink($comment->comment_post_ID).'#comment-'.$comment->comment_ID) ?>">
                <span class="ta3 link-hover"><?php echo esc_html($comment->comment_author) ?></span></a>
                <span class="c-sub t-w-400"><?php echo strip_tags(convert_smilies($comment->comment_content),['img']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php  $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuNewComment'); });

//增强文本
class wayuStrongText extends wayuWidgetBase {

    protected $title = '';

    protected $pre_title = '';

    function __construct() {
        $this->title = __('HTML文本', WAYU);
        $this->pre_title = __('支持HTML/JS/CSS', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('HTML文本', WAYU)),
            array('id'=>'content', 'val'=>''),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('内容', WAYU), 'content','text');
        $this->merge_common_form($instance);
    }

    function update($cur, $old) {
        $instance = parent::update($cur, $old);
        // 兼容旧版本或第三方编辑器保存为 HTML 实体的内容。
        $content = html_entity_decode((string)($cur['content'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $instance['content'] = current_user_can('unfiltered_html') ? $content : wp_kses_post($content);
        return $instance;
    }

    function widget( $args, $instance ){
        $this->get_common_widget_header($instance);
        $content = (string)($instance['content'] ?? '');
        $content = apply_filters('wayu_html_widget_content', $content, $instance, $this);
        echo '<div class="wayu-text t-md">'.do_shortcode($content).'</div>';
        $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuStrongText'); });

//搜索框
class wayuSearch extends wayuWidgetBase {

    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('搜索框', WAYU);
        $this->pre_title = __('提供便捷快速的', WAYU);
        parent::__construct();
    }


    function get_class_name()
    {
        return __CLASS__;
    }

    function get_fields(){
        return array(
            array('id'=>'title','strip'=>true, 'val'=>__('文章搜索', WAYU)),
            array('id'=>'pl', 'val'=>__('输入关键字回车搜索', WAYU)),
            array('id'=>'hide_title', 'val'=>0),
        );
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('搜索框预留文字', WAYU), 'pl');
        $this->html_gen($instance, __('隐藏标题', WAYU), 'hide_title','checkbox',false);
    }

    function widget( $args, $instance ){ ?>
        <div class="p-block">
            <?php if(!$this->is_checked($instance['hide_title'])): ?>
            <div>
                <span class="t-lg border-bottom border-primary
                wayu-text pb-2"><i class="fa fa-search me-1"></i><?php echo $instance['title'] ?></span>
            </div>
            <?php endif; ?>
            <div class="<?php if(!$this->is_checked($instance['hide_title'])): ?>mt20<?php endif; ?>">
                <form class="global-search-form" action="<?php echo home_url() ?>" method="get">
                    <div class="input-group">
                        <input type="text" name="s" class="form-control t-md" placeholder="<?php echo $instance['pl'] ?>">
                    </div>
                </form>
            </div>
        </div>
   <?php }
}
add_action( 'widgets_init', function (){ register_widget('wayuSearch'); });

//随机文章
class wayuRandomPost extends wayuWidgetBase {

    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('随机文章', WAYU);
        $this->pre_title = __('显示指定范围内的', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->common_post_list_fields();
    }

    function form( $instance ) {
        $this->common_post_list_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    function widget( $args, $instance ){
        global $wpdb;
        $days = $this->get_num_val($instance, 'days');
        $nums = $this->get_num_val($instance, 'nums');
        $sql = "SELECT * FROM $wpdb->posts WHERE post_type = 'post'
                AND post_status = 'publish' AND TO_DAYS(now()) - TO_DAYS(post_date) < {$days}
                ORDER BY rand() DESC LIMIT 0 , {$nums} ";
        $posts = $wpdb->get_results($sql);
        $this->comment_post_output($instance, $posts);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuRandomPost'); });

//关于博主
class wayuAboutAuthor extends wayuWidgetBase {

    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('关于博主', WAYU);
        $this->pre_title = __('显示博客的主人-', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('关于博主', WAYU)),
            array('id'=>'name', 'val'=>get_bloginfo('name')),
            array('id'=>'email', 'val'=>get_bloginfo('admin_email')),
            array('id'=>'des', 'val'=>get_bloginfo('description')),
            array('id'=>'cover', 'val'=>wy_get_static_url().'/assets/img/show/head-cover.jpg'),
            array('id'=>'show_views', 'val'=>'on'),
            array('id'=>'show_comments', 'val'=>'on'), 
            array('id'=>'show_posts', 'val'=>'on'),
            array('id'=>'show_users', 'val'=>'on'),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('博主名字', WAYU), 'name');
        $this->html_gen($instance, __('介绍(支持html/js)', WAYU), 'des','text');
        $this->html_gen($instance, __('邮箱(用于获取头像)', WAYU), 'email');
        $this->html_gen($instance, __('顶部背景图url', WAYU), 'cover');
        $this->html_gen($instance, __('显示用户数', WAYU), 'show_users','checkbox',false);
        $this->html_gen($instance, __('显示文章数', WAYU), 'show_posts','checkbox',false);
        $this->html_gen($instance, __('显示评论数', WAYU), 'show_comments','checkbox',false);
        $this->html_gen($instance, __('显示阅读量', WAYU), 'show_views','checkbox',false);
        $this->merge_common_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    function widget( $args, $instance ){
        global $wpdb;
        $name = $instance['name'];
        $des = $instance['des'];
        $email = $instance['email'];
        $cover = $instance['cover'];
        $show_views = isset($instance['show_views']) && $instance['show_views'] === 'on';
        $show_comments = isset($instance['show_comments']) && $instance['show_comments'] === 'on';
        $show_posts = isset($instance['show_posts']) && $instance['show_posts'] === 'on';
        $show_users = isset($instance['show_users']) && $instance['show_users'] === 'on';

        // 获取评论数
        $comment_num = wy_cache_get(WYC_TOTAL_COMMENTS);
        if(!$comment_num){
            $comment_num = $wpdb->get_var("SELECT COUNT(comment_ID) FROM $wpdb->comments WHERE comment_approved =1");
            wy_cache_set(WYC_TOTAL_COMMENTS, $comment_num);
        }

        // 获取文章数
        $posts_count = wp_count_posts()->publish;

        // 获取用户数
        $users_count = count_users()['total_users'];

        // 计算要显示的统计项数量
        $stats_count = 0;
        if($show_views) $stats_count++;
        if($show_comments) $stats_count++;
        if($show_posts) $stats_count++;
        if($show_users) $stats_count++;

        // 根据显示的统计项数量计算列宽
        $col_width = 12 / ($stats_count > 0 ? $stats_count : 1);
        ?>
        <div class="widget-wayu-author widget">
            <div class="header" style="background-image: url('<?php echo $cover ?>')">
                <img <?php echo wy_get_lazy_img_info(wy_get_gravatar($email,false),'avatar') ?>
                 alt="<?php echo $name ?>" title="<?php echo $name ?>">
            </div>
            <div class="content t-md wayu-text">
                <div class="text-center p-2">
                    <div class="t-lg"><?php echo $name ?></div>
                    <div class="mt10 t-sm"><?php echo $des ?></div>
                </div>
                <div class="row mt10">
                    <?php if($show_users): ?>
                    <div class="col-<?php echo $col_width ?> text-center">
                        <div class="c-sub t-sm"><?php _e('用户数', WAYU) ?></div>
                        <div><?php echo $users_count ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if($show_posts): ?>
                    <div class="col-<?php echo $col_width ?> text-center">
                        <div class="c-sub t-sm"><?php _e('文章数', WAYU) ?></div>
                        <div><?php echo $posts_count ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if($show_comments): ?>
                    <div class="col-<?php echo $col_width ?> text-center">
                        <div class="c-sub t-sm"><?php _e('评论数', WAYU) ?></div>
                        <div><?php echo $comment_num ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if($show_views): ?>
                    <div class="col-<?php echo $col_width ?> text-center">
                        <div class="c-sub t-sm"><?php _e('阅读量', WAYU) ?></div>
                        <div><?php echo get_total_views() ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php }
}
add_action( 'widgets_init', function (){ register_widget('wayuAboutAuthor'); });


//分类目录
class wayuCategory extends wayuWidgetBase {


    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('分类目录', WAYU);
        $this->pre_title = __('显示博客的所有', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('分类目录', WAYU)),
            array('id'=>'categories','strip'=>true, 'val'=>''),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('指定分类ID（多个ID之间使用,进行分隔）', WAYU), 'categories');
        $this->merge_common_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_CATEGORIES);
        return $cur;
    }

    function widget( $args, $instance ){
        $cat_ids= @$instance['categories'];
        $cats = wy_cache_get(WYC_WIDGET_CATEGORIES);
        if(!$cats){
            $cats = get_categories(array(
                'include'=>$cat_ids
            ));
            wy_cache_set(WYC_WIDGET_CATEGORIES, $cats);
        }
        $this->get_common_widget_header($instance);
        echo '<div class="row t-md">';
        foreach ($cats as $cat){ ?>
            <div class="col col-lg-6 text-center p-2">
            <a href="<?php echo get_category_link($cat) ?>" class="wayu-bg p-2 abhl
             d-inline-block w-100" title="<?php echo $cat->name ?>"><?php echo $cat->name ?></a>
            </div>
        <?php }
        echo '</div>';
        $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuCategory'); });

//标签云
class wayuTagCloud extends wayuWidgetBase {


    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('标签云', WAYU);
        $this->pre_title = __('集成博客的标签为', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('标签云', WAYU)),
            array('id'=>'max_count','strip'=>true, 'val'=>0),
            array('id'=>'random_sort', 'strip'=>true, 'val'=>0),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('最大显示数量（0为不限制）', WAYU), 'max_count');
        $this->html_gen($instance, __('随机显示标签', WAYU), 'random_sort', 'checkbox');
        $this->merge_common_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    public function update($cur,$old){
        wy_cache_delete(WYC_WIDGET_TAGS);
        return $cur;
    }

    function widget( $args, $instance ){
        $this->get_common_widget_header($instance);
        echo '<div class="widget-wayu-tag-cloud">';
        $is_random_checked = isset($instance['random_sort']) && $instance['random_sort'] === 'on';
        $tags = wy_cache_get(WYC_WIDGET_TAGS);
        if(!$tags){
            $tags = get_tags();
            wy_cache_set(WYC_WIDGET_TAGS,$tags);
        }
        if ($is_random_checked) {
            shuffle($tags);
        }
        $max_count = $this->get_num_val($instance, 'max_count');
        if(count($tags) > 0){
            $count = 0;
            foreach ($tags as $tag){
                if ($max_count > 0 && $count >= $max_count){
                    break;
                }
                $link = get_tag_link($tag);
                echo "<a href='{$link}' class='badge d-none d-md-inline-block bg-".wy_get_color_tag()." ahfff'>{$tag->name}</a>";
                $count++;
            }
        }else{
            echo "<span class='c-sub fs14'>" . __('暂无标签', WAYU) . "</span>";
        }
        echo '</div>';
        $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuTagCloud'); });


//一言一句话
class wayuTagHitokoto extends wayuWidgetBase {


    protected $title = '';
    
    protected $pre_title = '';

    function __construct() {
        $this->title = __('一言一句话', WAYU);
        $this->pre_title = __('随机展示', WAYU);
        parent::__construct();
    }


    function get_fields(){
        return $this->merge_common_fields(array(
            array('id'=>'title','strip'=>true, 'val'=>__('一言一句话', WAYU)),
            array('id'=>'api','strip'=>true, 'val'=>''),
        ));
    }

    function form( $instance ) {
        $instance = $this->default_value($instance);
        $this->html_gen($instance, __('标题', WAYU), 'title');
        $this->html_gen($instance, __('自定义API', WAYU), 'api');
        $this->merge_common_form($instance);
    }

    function get_class_name()
    {
        return __CLASS__;
    }

    function widget( $args, $instance ){
        $api = $instance['api'] ?? '';
        $this->get_common_widget_header($instance); ?>
        <div class="widget-wayu-hitokoto" data-api="<?php echo $api; ?>">
            <div class="t wayu-text">
                <?php echo wy_skeleton() ?>
            </div>
            <div class="fb d-none">-「<span class="f"></span>」</div>
        </div>
       <?php $this->get_common_widget_footer($instance);
     }
}
add_action( 'widgets_init', function (){ register_widget('wayuTagHitokoto'); });
