# Wayu WordPress Theme

[中文](./README.md) | English

<div align="center">
  <img alt="Wayu logo" height="120" src="./assets/img/logo/wayu.png" width="120"/>
  <p>Wayu (蛙鱼) is a responsive WordPress theme with dark/light modes, instant loading, and multiple layouts.</p>
</div>

## Requirements

- WordPress `>= 6.0`
- PHP `>= 7.4`
- Node.js `>= 14` for development builds

## Installation

1. Download `Wayu-VX.Y.Z.zip` from [Releases](https://github.com/zhangchunsheng/wordpress-theme-wayu/releases).
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload the package, then install and activate Wayu.

Back up your site and database first. GitHub's automatically generated `Source code` archives are source snapshots, not installable release packages.

## Features

- Light, dark, and system color modes; instant navigation and Ajax post loading.
- Blog, CMS, and company layouts with responsive sidebars.
- Frontend user center and QQ, GitHub, Gitee, Weibo, and Rainbow OAuth login.
- Ajax comments, notifications, likes, rewards, poster generation, and sharing.
- SEO tools, reading statistics, article TOC, code copy, and lazy-loaded images.
- Page templates, shortcodes, widgets, ad slots, links, and announcements.
- Captcha, custom SMTP, frontend login/registration/password recovery.
- ChatGPT, AI painting, DPlayer, Twemoji, and a Gutenberg alert block.
- Vue 3 + Naive UI settings, caching, custom colors, and online theme updates. Non-critical effects use deferred loading, Live2D initializes after the first interaction by default, and the palette picker uses the original Font Awesome icon.

## Page effects

The optional **Page Effects** panel includes a four-track random playlist, configurable entry animations, menu decoration and cursor presets, and a canvas snow effect with rotating six-branch snowflakes. The legacy single music URL field has been removed. Administrators can append multiple title/URL tracks and enable or disable each item for the frontend playlist. Built-in tracks are selected by default, unchecked tracks are excluded from the frontend, and duplicate URLs are removed. A **home-only music** option stops playback and hides controls on non-home pages. New original songs include “烙馍卷起徐州香”, “汉风穿过户部山”, “云龙湖畔的日子”, and “大席飘香”, with lyrics written by the model and composition generated through the music API. A frontend **Music Settings** dialog lets visitors choose tracks, random/ordered/single-loop modes, looping on/off, volume, and play/pause state with preferences stored locally. Menus use per-item border images, cursors use arrow pointers with hotspot coordinates, and article cards support Han, leaf, blossom, solid, dashed, or custom borders that can follow the active palette. Snowflake size (2–12px), density, speed, mobile behavior, accumulation depth, and one-click clearing are configurable. Animations and snow respect reduced-motion preferences and are disabled by default.

## Color palettes

Light mode includes the default palette, Soft Green, Light Pink, Xuzhou Han Culture, a Luomo palette with warm wheat and pottery-brown tones, and China Red with ivory and gold accents. The New Year palette uses firecracker menu icons, a top-right Fu character, spring-couplet cursors, and a matching hand pointer. China Red uses a papercut icon on the selected menu, a Chinese knot only at each block's top-right, and a diagonal calligraphy-brush cursor. Links and buttons automatically use a matching index-finger hand cursor with its own hotspot. Luomo menus use a guoqiangzi cooking-rack icon on the selected item, blocks show an aozi griddle only at the top-right, and the cursor is a luomo-and-sanzi wrap arrow with an upper-left hotspot. Han menus show a transparent `<img>` icon at 40×40px and full opacity to the left of the text only on selected `li.menu-item` elements; inactive items have no decoration. Optimized 40px files are used to reduce image download size. `div.p-block` containers are excluded from border decoration. Han sachets and Luomo aozi use transparent borders, size to 50% of each block's height, and sit at roughly 30% opacity at the top-right. Administrators can set the default light palette and allow visitors to choose from the frontend palette dialog. The selection persists for one year, works with PJAX navigation, and remains independent of the existing dark-mode palettes. When decoration presets follow the active palette, menu images, cursor icons, border images, and article card decorations switch immediately without saving settings again.

## SEO and GEO

Wayu generates route-aware canonical URLs, descriptions, Open Graph, Twitter Cards, and robots rules. Disable the built-in SEO panel when using a third-party SEO plugin.

The optional **Generative Engine Optimization (GEO)** panel provides editor-controlled summaries, named entities, references, Article/WebSite JSON-LD, separate AI crawler policies, and an experimental `/llms.txt` endpoint. GEO is disabled by default. Visible summaries and structured data use the same content, and common SEO plugins suppress duplicate schema.

Wayu does not call an online AI service or invent citations. Maintain summaries and references manually with accurate sources.

## Live2D

The optional **Live2D** panel provides Shizuku, Koharu, and Haruto presets or a custom model JSON URL, plus placement, canvas size, offsets, scale, opacity, z-index, and mobile behavior. Configurable Chinese loading text, random welcome messages, tap replies, dialog duration, local Mandarin audio, volume, and text-to-audio mappings are included without calling a third-party quote or TTS API. Native model sound effects can be muted while Chinese voice is enabled, preventing overlapping languages. Live2D is disabled by default and respects the operating system's reduced-motion preference.

The bundled Shizuku model and runtime are served locally, so no third-party CDN is required. See `assets/libs/live2d/NOTICE.md` for upstream package and license information. Custom models require accessible assets and appropriate usage rights.

See the [feature usage guide](./USAGE_EN.md) for details.

## Development

```bash
npm ci
composer install
npm run build
```

- Less sources: `assets/style/`; output: `assets/dist/style/`.
- JavaScript sources: `assets/js/`; output: `assets/dist/js/`.
- PHP namespace: `Wayu\Theme`; function and Ajax action prefix: `wy_`.
- Cache constants: `WYC_`; theme constant: `WAYU`; option name: `wayu_options`.

Run `npm run dev` to watch and rebuild frontend assets.

## Verification

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
for test in tests/*.test.php; do php "$test"; done
npm run build
```

## Links

- [Official website](https://wayu.luomor.com/)
- [Usage guide](./USAGE_EN.md)
- [Issue tracker](https://github.com/zhangchunsheng/wordpress-theme-wayu/issues)
- [Releases](https://github.com/zhangchunsheng/wordpress-theme-wayu/releases)

## License

Wayu is derived from a GPL-3.0 theme and remains licensed under [GPL-3.0](./LICENSE). Please preserve the applicable copyright and attribution notices.
