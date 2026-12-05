<?php

get_header();

?>

    <div id="content" class="mt20 container min-height-container">

        <?php echo wy_breadcrumbs() ?>

        <div class="text-center p-block wayu-text">
            <h3 class="mt20"><?php _e('你访问的资源不存在！', WAYU) ?></h3>
            <h5 class="mt20"><span id="time-count-down">3</span><?php _e('秒后即将跳转至首页', WAYU) ?></h5>
            <div class="text-center mt20">
                <a class="a-link" href="<?php echo home_url() ?>"><i class="fa fa-home"></i>&nbsp;<?php _e('返回首页', WAYU) ?></a>
            </div>
        </div>
        <script>
            var timeCountDownS = 3;
            var timeCountDownVal = 3;
            timeCountDownVal = setInterval(function () {
                $("#time-count-down").text(--timeCountDownS);
            },1000);
            setTimeout(function () {
                window.clearInterval(timeCountDownVal);
                window.location = '/';
            },3000);
        </script>
    </div>



<?php get_footer() ?>
