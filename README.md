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
- Vue 3 + Naive UI 后台设置、缓存、自定义主色和主题在线更新。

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
