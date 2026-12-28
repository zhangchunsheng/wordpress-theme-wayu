Wayu Live2D third-party notices
================================

Runtime: live2d-widget 3.1.4
Source: https://www.npmjs.com/package/live2d-widget/v/3.1.4
Project: https://github.com/xiazeyu/live2d-widget.js
License declared in the upstream package.json: GPL-2.0
License text bundled by upstream: AGPL-3.0 (see LICENSE-Live2DWidget.txt)
Note: These upstream declarations differ. Both the metadata statement and the
original license file are preserved here for review.
Files: L2Dwidget.min.js, L2Dwidget.0.min.js

Default model: live2d-widget-model-shizuku 1.0.5
Source: https://www.npmjs.com/package/live2d-widget-model-shizuku/v/1.0.5
Project: https://github.com/xiazeyu/live2d-widget-models
License declared by the package: GPL-2.0
Files: models/shizuku/**
Original package metadata: models/shizuku/package.json

Additional preset model: live2d-widget-model-koharu 1.0.5
Source: https://www.npmjs.com/package/live2d-widget-model-koharu/v/1.0.5
Project: https://github.com/xiazeyu/live2d-widget-models
License declared by the package: GPL-2.0
Files and original metadata: models/koharu/**

Additional preset model: live2d-widget-model-haruto 1.0.5
Source: https://www.npmjs.com/package/live2d-widget-model-haruto/v/1.0.5
Project: https://github.com/xiazeyu/live2d-widget-models
License declared by the package: GPL-2.0
Files and original metadata: models/haruto/**

Chinese voice examples: voice/zh-CN/*.mp3
These seven short Mandarin audio files were generated with qwen3-tts-voice-design
using an adult female Mandarin voice from Wayu's own Chinese UI text. They do
not contain third-party character recordings or downloaded voice packs. They
are examples only; sites should replace them with their own recordings or
properly licensed audio if their use case requires different voice terms.

Additional background music: assets/music/xuzhou-han-ambient.mp3,
assets/music/fresh-morning.mp3, assets/music/warm-acoustic.mp3
These instrumental tracks were generated with ace-step-1.5-turbo from original
Wayu prompts. They are used for the optional random playlist.

Additional Xuzhou songs: assets/music/xuzhou-food.mp3,
assets/music/xuzhou-han-culture.mp3, assets/music/xuzhou-city-life.mp3,
assets/music/xuzhou-feast.mp3
These songs use original Wayu lyrics about Xuzhou food, Han culture, landmarks,
folk arts, and local feasts. Composition and vocal audio were generated with
yue2-3b, then converted to MP3 for the playlist.

Generated decoration images: assets/img/decorations/generated/**
The menu, cursor, and Han border PNG assets were generated with
qwen-image-2.1-turbo from original Wayu prompts. Background transparency was
processed with utility-birefnet-remove-background. Images are resized for the
theme. The original SVG decoration files are retained as fallback resources.
Arrow cursors in generated/small use an upper-left pointer tip and lower-right
tail, with a 2 2 CSS hotspot for natural clicking.
Luomo guoqiangzi, aozi, and wrap-cursor SVG decorations are original vector
drawings created for Wayu and rasterized locally to transparent PNG files.
China Red papercut and Chinese knot SVG decorations are also original vector
drawings created for Wayu and rasterized locally to transparent PNG files.
The luomo wrap, China calligraphy brush, and themed index-finger hand cursors
are original vector drawings with separate normal and interaction hotspots.
New Year firecracker, Fu-character, spring-couplet, and hand-cursor artwork is
also original vector artwork created for Wayu and rasterized locally.

The files are bundled without source modifications so Wayu can serve the runtime
and default model locally instead of relying on a third-party CDN. Live2D itself
is subject to the respective upstream terms and model/SDK licenses.
