```shell
根据项目../docker-wordpress/wordpress-theme-wayu的代码，开发一个wordpress主题wayu，中文名蛙鱼，保留所有功能，命名空间等包含wayu的信息均需要修改，使用Wayu/Theme的命名空间，wy_等前缀需要修改为wy_
为什么github actions没有执行？
将screenshot.png添加到README.md中
更新版本到v0.0.3
将screenshot.png调整为适合的尺寸
更新版本到v0.0.4
WordPress 7.1.5，Wayu HTML文本，无法渲染html内容
更新版本到v0.0.5
写一个网站介绍https://github.com/zhangchunsheng/wordpress-theme-wayu
蛙鱼官方网站https://wayu.luomor.com/
更新版本到v0.0.6
WordPress 主题
美化页面
优化SEO
增加GEO配置，优化GEO
更新版本到v0.0.7
WordPress 主题
增加live2d配置
更新版本到v0.0.8
live2d使用中文模型
更新版本到v0.0.9
从互联网搜索live2d模型，是否有中文模型，中文语音
live2d使用中文模型，中文语音，除了用户手动输入模型地址，增加选项让用户选择模型
更新版本到v0.0.10
点击live2d人物，除了中文，仍然能听到日语
更新版本到v0.0.11
模式切换，增加选项让用户选择主题
增加主题，参考https://marketplace.visualstudio.com/items?itemName=lainbo.soft-green&ssr=false#overview
增加主题，参考https://marketplace.visualstudio.com/items?itemName=mgwg.light-pink-theme
更新版本到v0.0.12
1.增加背景音乐《徐州味道.mp3》，assets/music/徐州味道.mp3，增加按钮可关闭，参考div class="p-block"
2.美化页面，增加动画效果，菜单、鼠标等增加图片样式，可配置
3.增加下雪效果，可配置雪的密度和速度，雪可以累积在屏幕上，用户可以点击清除雪
更新版本到v0.0.13
显示播放/暂停按钮已开启，但是页面没有看到按钮，被div id="gt_float_wrapper"挡住了，更改到页面右侧
更新版本到v0.0.14
主题使用的页面https://www.luomor.com/，显示播放/暂停按钮挡住了其它按钮
更新版本到v0.0.15
进入首页后点击页面任何地方都会播放背景音乐，为什么？
增加徐州汉文化主题
更新版本到v0.0.16
更新版本到v0.0.17
将新功能说明更新到wayu.luomor.com
图片模型已经更新
目前打开菜单、鼠标开启装饰后没有效果，汉文化回纹边框也没有效果
地址https://www.luomor.com/
切换主题，应该自动切换菜单、鼠标装饰，边框装饰，而不仅仅是在后台配置
文章列表边框都应该显示边框装饰，而不仅仅是在右上角
在前端提供选项让用户选择背景音乐，同时可以选择循环播放，顺序播放，音量大小等，将现在的播放音乐按钮改为设置按钮，点击后弹出设置窗口，里面有背景音乐的设置选项
下雪效果，雪花太小了
更新版本到v0.0.18
所有鼠标装饰应该更像鼠标，而不是正方形
菜单装饰应该是div id="menus"中的每一个菜单的边框，而不是右上角显示一个图片
后台管理
删除启用汉文化回纹边框，改为边框装饰，可以选择汉文化回纹边框，同时增加其它边框装饰，同样可以选择跟随主题
音乐设置增加循环播放选项
汉文化主题，默认边框装饰改为边框透明只有右上角显示汉画像石的边框
继续
更新版本到v0.0.19
1.bug，切换主题时，菜单装饰没有切换，需要更新页面，比如从汉文化主题切换到默认主题
2.汉文化主题的菜单装饰和边框装饰太丑了，菜单装饰改为边框透明仅左边框为汉画像石的边框，汉画像石不需要那么宽，需要区分选中和未选中状态，非选中菜单透明度高，边框装饰改为右上角汉代香包，不需要那么大，尽量根据区块大小适配，透明度0.5左右
1.菜单装饰仅为li class含menu-item的菜单，不是menus下面所有li
2.汉文化主题的菜单装饰和边框装饰太丑了，菜单没有透明度，只有菜单装饰有透明度，也就是汉画像石，而且菜单装饰边框没有更改，改为边框透明仅左边框为汉画像石的边框，汉画像石不需要那么宽，需要区分选中和未选中状态，非选中菜单透明度高
3.边框装饰确实改为了汉代香包，但是有些不在右上角，香包高度改为区块的50%，将香包透明度改为0.3左右
1.删除所有含han-border-motif.png的样式，重新生成一个汉画像石图片，如果图片过大则优化一下，和香包一样菜单装饰使用background，选中的透明度0.3，未选中的透明度0.1，body.wayu-menu-decor #menus li>a会导致所有菜单都使用菜单样式，但是之前说了仅为li class含menu-item的菜单
2.han-sachet.png图片太大了，优化一下，div class="p-block"的不需要使用边框装饰
3.音乐设置的按钮没有了什么情况？
1.菜单装饰改为左侧背景图，仅应用于 li.menu-item，没有看到，网站地址https://www.luomor.com/
2.菜单装饰全部改为选中才显示左侧背景图，透明度0.3，未选中则不使用装饰，更新目前菜单装饰的图片，不再使用边框
3.后端配置，背景音乐应该改为多选，可以输入音乐地址追加到音乐列表
1.边框装饰后台选择非香包选项没有效果
2.后端配置，默认背景音乐也需要显示在页面上，默认勾选
3.还是没有看到菜单装饰，网站地址https://www.luomor.com/
1.https://www.luomor.com/wp-admin/admin.php?page=wayu-options
页面效果没有看到被选中的默认音乐
2.背景音乐，音乐设置下方增加上一首，暂停/播放，下一首按钮，仅显示icon
3.https://www.luomor.com/
菜单“网站首页”也没有看到菜单装饰
1.后台管理删除自定义音乐地址，目前使用歌单
2.音乐设置按钮下方增加上一首，暂停/播放，下一首按钮，仅显示icon，方便操作
3.菜单装饰统一调整为在文字左侧显示图片icon，不再使用background，调整已有菜单装饰的图片以适应显示，图片需要透明背景，同样是只有选中菜单才显示图片
菜单装饰图片不需要透明度，图片太小了增大到40px
将新功能说明更新到wayu.luomor.com
加入前台歌单关闭了，但是页面仍然显示关闭的歌曲
增加几首关于徐州的歌曲，内容参考项：美食烙馍，馓子，徐州米线，徐州烧烤，把子肉，羊方藏鱼，地锅鸡，蒜爆鱼，大席小炒，盐豆炒鸡蛋，辣椒炒小鱼，八股油条，饣它（shá）汤，辣汤，沓馍，煎包，火烧，蛙鱼，小孩酥，蜜三刀，羊角蜜，彭祖，刘邦，项羽，燕子楼，户部山，戏马台，回龙窝，云龙湖，汉化石，两汉文化，徐州香包，徐州剪纸，徐州伏羊食俗，徐州汉绣、徐州面塑、草编、竹编、徐州大席、古沛鼋汁狗肉技艺、邳州花干制作技艺等
歌曲韵律乐器参考：柳琴戏，徐州梆子，徐州琴书，唢呐艺术，铜山锣鼓
适合阅读的音乐
大模型完成作词，交由music接口完成作曲
更新版本到v0.0.20
前端页面歌曲列表正确，后台管理歌曲列表缺少新制作的歌曲
1.详情页很慢，https://www.luomor.com/blog/2026/12/11/kimi-k3-%e9%83%a8%e7%bd%b2%e5%ae%9e%e6%88%98%e6%8c%87%e5%8d%97%ef%bc%9a2-8t-%e5%8f%82%e6%95%b0%e7%99%be%e4%b8%87%e4%b8%8a%e4%b8%8b%e6%96%87%e5%a4%9a%e6%a8%a1%e6%80%81%e5%a4%a7%e6%a8%a1%e5%9e%8b/
2.除了主页，其它页面没有背景音乐
3.div id="sidebar"下面的内容不使用边框装饰
除了主页，其它页面可关闭背景音乐
除了主页，其它页面可关闭live2d
1.详情页的siderbar内容还是有边框装饰，https://www.luomor.com/blog/2026/12/16/%e4%b8%80%e5%9f%8e%e4%b8%a4%e6%b1%89%ef%bc%8c%e6%bb%a1%e5%9f%8e%e7%83%9f%e7%81%ab%ef%bd%9c%e6%9d%a5%e5%be%90%e5%b7%9e%ef%bc%8c%e8%b5%b4%e4%b8%80%e5%9c%ba%e6%b1%89%e9%a3%8e%e4%b8%8e%e9%9d%9e%e9%81%97/
div class="widget widget_block"
body.wayu-border-han #posts .post-item::after, body.wayu-han-decor #posts .post-item::after, body.wayu-border-han #posts .post-item-block::after, body.wayu-han-decor #posts .post-item-block::after, body.wayu-border-han .widget::after, body.wayu-han-decor .widget::after {
background: url(../../img/decorations/generated/han-sachet.png) center center / contain no-repeat;
}
2.详情页关闭了背景音乐，live2d还是很慢
3.右上角的主题选择icon为什么显示很慢？
图片尽量使用懒加载
右上角的主题选择icon改回之前的样式
菜单装饰的图片大小改为40px，减小图片大小，提高加载速度
将新功能说明更新到wayu.luomor.com
菜单装饰的图片已经很小了，为什么切换主题时还是很慢？
为什么主题切换需要加载Live2D 资源？
#live2d改为右下角提供召唤蛙鱼按钮，点击后加载live2d资源
第一次打开页面时，菜单装饰还是显示很慢，切换时速度可以接受
点击主题切换等也不要开启背景音乐，同live2d
优化图片验证码
1.登录状态选择汉文化主题，退出登录后主题变成了默认主题
2.图片验证码和前面的输入框高度不一致，优化一下样式
鼠标装饰没有了，另外重新生成鼠标装饰图片，根据主题生成，比如汉文化主题，可以使用汉风纹样，要求鼠标装饰也必须从左上到右下倾斜，方便用户点击，符合鼠标使用习惯
更新版本到v0.0.21
增加烙馍主题，菜单装饰为锅炝子；边框装饰为鏊子，同香包一样仅右上角；鼠标装饰为烙馍卷馓子
更新版本到v0.0.22
#后台在页面效果中增加默认主题选项，可以选择默认主题、汉文化主题等，用于在用户未选择主题时，默认使用哪个主题
theme_light_palette设置了徐州汉文化，但是在用户未选择主题时，默认使用的是默认主题，而不是徐州汉文化主题，删除缓存后可以了
https://www.luomor.com/blog/2026/12/05/wordpress-%e5%b5%8c%e5%85%a5%e5%a4%a9%e6%b0%94%e7%bd%91-iframe%ef%bc%9a%e5%9b%ba%e5%ae%9a%e5%9f%8e%e5%b8%82%e5%8f%82%e6%95%b0%e5%a4%b1%e6%95%88-js-%e8%87%aa%e5%8a%a8%e8%8e%b7%e5%8f%96%e8%ae%bf/
优化代码显示
https://www.luomor.com/llms.txt
404
.gitignore没有打包到zip
github action不需要执行roundabout
PHP Warning:  file_get_contents(/home/runner/work/wordpress-theme-wayu/wordpress-theme-wayu/tests/../.claude/skills/roundabout-api/SKILL.md): failed to open stream: No such file or directory in /home/runner/work/wordpress-theme-wayu/wordpress-theme-wayu/tests/roundabout-skill.test.php on line 13
PHP Warning:  file_get_contents(/home/runner/work/wordpress-theme-wayu/wordpress-theme-wayu/tests/../.claude/skills/roundabout-api/references/api.md): failed to open stream: No such file or directory in /home/runner/work/wordpress-theme-wayu/wordpress-theme-wayu/tests/roundabout-skill.test.php on line 14
Roundabout skill needs valid frontmatter.
Error: Process completed with exit code 1.
主题增加中国红，边框装饰为中国结，同香包一样仅右上角，菜单装饰使用中国剪纸
期望的鼠标装饰参考cursor/preview/logo-1-12.png，目前鼠标装饰缺少手型鼠标，烙馍主题鼠标装饰期望为烙馍卷馓子，中国红主题鼠标装饰为毛笔
主题增加过年啦，边框装饰为福字，同香包一样仅右上角，菜单装饰使用鞭炮，鼠标装饰为春联
```