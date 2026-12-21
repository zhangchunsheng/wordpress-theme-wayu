# Wayu（蛙鱼）WordPress 主题

[中文](./README.md) | [English](./README_EN.md)

<div align="center">
  <img alt="Wayu logo" height="120" src="./assets/img/logo/wayu.png" width="120"/>
  <p>一款支持白天与黑夜模式、无刷新加载和多种布局的高颜值自适应主题。</p>
</div>

## 主题预览

![Wayu（蛙鱼）主题预览](./screenshot.png)

## 环境要求

- WordPress `>= 6.0`
- PHP `>= 7.4`
- Node.js `>= 14`（仅开发构建需要）

## 安装

1. 从 [Releases](https://github.com/zhangchunsheng/wordpress-theme-wayu/releases) 下载对应版本的 `Wayu-VX.Y.Z.zip`。
2. 在 WordPress 后台进入「外观」→「主题」→「添加」→「上传主题」。
3. 上传安装包，安装并启用 Wayu（蛙鱼）。

安装前请备份网站和数据库。GitHub 自动生成的 `Source code` 压缩包是源码快照，不是主题安装包。

## 功能

- 白天、暗黑及跟随系统模式，全局无刷新加载与首页加载更多。
- 博客、CMS、企业三种布局，响应式侧边栏和移动端适配。
- 前台用户中心，以及 QQ、GitHub、Gitee、微博和彩虹聚合登录。
- 评论 Ajax 加载、邮件通知、点赞、打赏、海报生成与分享。
- SEO、阅读统计、文章多级目录、代码复制及图片懒加载。
- 页面模板、短代码、小工具、广告位、友情链接和公告。
- 图形/极验验证码、自定义 SMTP、前台登录/注册/找回密码。
- ChatGPT、AI 绘画、DPlayer、Twemoji 和 Gutenberg 提示框区块。
- Vue 3 + Naive UI 后台设置、缓存、自定义主色和主题在线更新。非关键效果脚本延迟加载，Live2D 默认在用户首次交互后初始化，减少详情页首屏阻塞；调色板沿用 Font Awesome 图标。

## 页面效果

「页面效果」面板提供可独立开关的前台增强功能：

- **背景音乐**：内置《徐州味道》《汉风雅韵》《清新清晨》《温暖原声》随机歌单，后台已移除旧的单音乐地址字段，仅保留动态歌单：可追加多条「标题＋URL」音乐并逐项选择是否加入前台歌单，内置曲目默认全部勾选显示，取消勾选后不会进入前台列表，重复链接自动去重；新增原创歌曲《烙馍卷起徐州香》《汉风穿过户部山》《云龙湖畔的日子》《大席飘香》，由大模型作词、音乐接口作曲，支持音量、循环、首次交互播放和 `p-block` 播放/暂停按钮；可开启「仅首页播放背景音乐」，其它页面自动停止并隐藏控制；前台「音乐设置」弹窗支持用户选曲、随机/顺序/单曲循环、循环开关、音量调节及播放状态本地保存。
- **代码阅读**：紧凑等宽字体与行号、语言标识、复制和可选自动换行；默认保留缩进并支持横向滚动，适配深色模式和移动端。
- **页面美化**：上浮淡入、侧向淡入、轻微缩放、菜单悬浮效果；每个菜单项可配置边框图片，鼠标使用带热点坐标的箭头指针，文章列表和卡片支持回纹、叶子、樱花、实线、虚线及自定义边框预设，均可跟随主题切换。
- **汉文化与烙馍视觉**：仅在选中的 `li.menu-item` 上显示文字左侧的 40×40px 透明 `<img>` 图标，图片已生成 40px 优化文件以减小下载体积；未选中项不显示装饰，`div.p-block` 不参与边框装饰。汉文化在区块右上角显示香包，烙馍主题显示鏊子，高度均为区块的 50%，透明度约 30%；烙馍鼠标使用烙馍卷馓子箭头。
- **下雪效果**：使用旋转六枝雪花，大小可在 2–12px 间配置（默认 6px），密度、速度、移动端开关和最大积雪厚度可调，积雪会在屏幕底部累积，并提供一键清雪按钮。
- 动画与下雪尊重系统“减少动态效果”设置，默认均不启用。

音乐和自定义图片请使用自己拥有或获得授权的资源。

## 主题配色

后台「全局设置」可分别配置浅色与深色模式。浅色模式除默认主题外，新增：

- **柔和绿**：参考 [Soft Green](https://marketplace.visualstudio.com/items?itemName=lainbo.soft-green) 的米白背景与橄榄绿风格。
- **浅粉**：参考 [Light Pink Theme](https://marketplace.visualstudio.com/items?itemName=mgwg.light-pink-theme) 的灰粉背景与玫粉风格，并调整文字对比度。
- **徐州汉文化**：采用汉代常见的朱红、玄墨、米金与宣纸色，搭配低调纹理和边框细节。
- **烙馍主题**：采用麦香米白、烙饼金与暖陶棕配色；选中菜单使用锅炝子图标，区块右上角使用鏊子装饰，鼠标使用烙馍卷馓子箭头。

开启「允许用户选择主题配色」后，前台会显示调色板按钮，用户可即时切换并保存选择一年；未选择的访客始终使用后台设置的默认浅色主题，旧的默认主题存储不会覆盖该设置。配色选择独立于白天/暗黑模式，不影响管理员设置的深色方案，PJAX 导航后也会保留。使用「跟随当前主题」装饰预设时，菜单图片、32×32 鼠标图标和区块装饰会随配色同步切换；文章列表及卡片均使用对应的区块边框或右上角装饰。

## SEO 与 GEO

主题内置按页面类型生成的 canonical、description、Open Graph、Twitter Card 和 robots 规则，并支持文章自定义 SEO 描述。使用第三方 SEO 插件时，请关闭「SEO搜索优化」，主题会自动停止相关输出。

「GEO生成式优化」用于生成式搜索与 AI 答案引擎，默认关闭，可按需启用：

- 在文章编辑页填写真实的内容摘要、核心实体和参考文献。
- 开启可见摘要后，正文前会显示与 JSON-LD 一致的内容摘要。
- 结构化数据包含作者、发布方、时间、原文链接、实体和引用；检测到常见 SEO 插件时自动跳过。
- 可分别配置 AI 训练爬虫和 AI 搜索/用户触发爬虫，默认遵循现有 robots 规则。
- 开启 `llms.txt` 后，通过 `https://你的站点/llms.txt` 提供站点简介和有限数量的公开文章链接。该功能为实验性能力，不保证被 AI 平台采用。

`llms.txt` 需同时开启「GEO生成式优化」和「启用 llms.txt」。若 Nginx 将 `.txt` 作为静态文件并直接返回 404，请在对应站点的 `server` 中添加以下规则，再执行 `nginx -t` 并重载：

```nginx
location = /llms.txt {
    rewrite ^ /index.php?wayu_llms=1 last;
}
```

该规则直接进入 WordPress 查询入口，无需依赖固定链接重写缓存。主题也会检测并修复被其它插件移除的 `llms.txt` WordPress 重写规则。

GEO 不调用在线 AI 服务，不生成虚构内容；摘要和引用需要人工维护。

## Live2D 看板娘

「Live2D 看板娘」默认关闭，可在 Wayu 主题配置中启用并调整：

- Shizuku、Koharu、Haruto 预设模型，或自定义模型 JSON 地址。
- 左右位置、画布尺寸、偏移、缩放、透明度和显示层级。
- 移动端显示与缩放。
- 中文加载提示、随机欢迎语、点击回复和显示时长，内容均可按行自定义。
- 本地中文普通话语音、音量调节及“显示文本｜音频 URL”自定义映射。
- 中文语音开启时可屏蔽模型自带的日语等动作音效，关闭中文语音后自动恢复。
- 尊重操作系统“减少动态效果”设置。
- 预设模型、运行库和默认语音均从本站加载，不依赖第三方 CDN。

第三方运行库和模型的来源及许可证声明见 `assets/libs/live2d/NOTICE.md`。自定义模型需自行确认资源可访问性和使用许可。

更多功能与使用方法见 [功能使用指南](./USAGE.md)。

## 开发

```bash
npm ci
composer install
npm run build
```

- Less 源码位于 `assets/style/`，编译输出位于 `assets/dist/style/`。
- JavaScript 源码位于 `assets/js/`，编译输出位于 `assets/dist/js/`。
- PHP 命名空间为 `Wayu\Theme`，函数和 Ajax action 使用 `wy_` 前缀。
- 缓存常量为 `WYC_`，主题常量为 `WAYU`，选项名为 `wayu_options`。

监听源文件并自动构建：

```bash
npm run dev
```

## 验证

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
for test in tests/*.test.php; do php "$test"; done
npm run build
```

## 项目地址

- [蛙鱼官方网站](https://wayu.luomor.com/)
- [使用文档](./USAGE.md)
- [问题反馈](https://github.com/zhangchunsheng/wordpress-theme-wayu/issues)
- [版本发布](https://github.com/zhangchunsheng/wordpress-theme-wayu/releases)

## 开源协议

本项目基于原 GPL-3.0 主题开发，继续使用 [GPL-3.0](./LICENSE) 协议。请遵守开源协议并保留相关版权与署名信息。
