(function () {
    'use strict';

    var initialized = false;
    var eventsBound = false;
    var dialogTimer = null;
    var welcomeTimer = null;
    var audioPlayer = null;
    var pendingVoice = '';
    var config = window.WAYU_LIVE2D_CONFIG || {};
    var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    var originalMediaPlay = window.HTMLMediaElement ? window.HTMLMediaElement.prototype.play : null;
    var mediaPlayPatched = false;

    function modelAudioBase() {
        if (!config.modelJsonPath) {
            return '';
        }
        try {
            var modelUrl = new URL(config.modelJsonPath, window.location.href).href;
            return modelUrl.substring(0, modelUrl.lastIndexOf('/') + 1);
        } catch (error) {
            return '';
        }
    }

    function isNativeModelAudio(media) {
        if (!config.muteModelAudio || !media || media === audioPlayer || !media.src) {
            return false;
        }
        var base = modelAudioBase();
        return base !== '' && media.src.indexOf(base) === 0;
    }

    function installModelAudioMute() {
        if (mediaPlayPatched || !originalMediaPlay) {
            return;
        }
        mediaPlayPatched = true;
        window.HTMLMediaElement.prototype.play = function () {
            if (isNativeModelAudio(this)) {
                this.pause();
                return Promise.resolve();
            }
            return originalMediaPlay.apply(this, arguments);
        };
    }

    installModelAudioMute();

    function reducedMotionEnabled() {
        return config.respectReducedMotion && motionQuery && motionQuery.matches;
    }

    function live2dAvailable() {
        return !config.homeOnly || (window.wayu_metas && window.wayu_metas.music_is_home);
    }

    function widgetElement() {
        return document.getElementById('wayu-live2d-widget');
    }

    function updateVisibility() {
        var widget = widgetElement();
        if (!widget) {
            return;
        }
        var hiddenOnMobile = !config.mobileShow && window.innerWidth < 768;
        widget.style.display = hiddenOnMobile || reducedMotionEnabled() || !live2dAvailable() ? 'none' : '';
    }

    function applyWidgetAttributes() {
        var widget = widgetElement();
        var canvas = document.getElementById('wayu-live2d-canvas');
        if (widget) {
            widget.style.zIndex = String(config.zIndex || 998);
            widget.setAttribute('aria-hidden', 'true');
        }
        if (canvas) {
            canvas.setAttribute('aria-hidden', 'true');
        }
        updateVisibility();
    }

    function randomMessage(messages) {
        if (!Array.isArray(messages) || messages.length === 0) {
            return '';
        }
        return messages[Math.floor(Math.random() * messages.length)];
    }

    function playVoice(message) {
        if (!config.voiceEnabled || !config.voiceMap || !config.voiceMap[message]) {
            return;
        }
        try {
            if (audioPlayer) {
                audioPlayer.pause();
            }
            audioPlayer = new Audio(config.voiceMap[message]);
            audioPlayer.preload = 'auto';
            audioPlayer.volume = typeof config.voiceVolume === 'number' ? config.voiceVolume : 0.8;
            pendingVoice = '';
            var playback = audioPlayer.play();
            if (playback && typeof playback.catch === 'function') {
                playback.catch(function () {
                    pendingVoice = message;
                });
            }
        } catch (error) {
            pendingVoice = message;
        }
    }

    document.addEventListener('pointerdown', function () {
        if (pendingVoice) {
            var message = pendingVoice;
            pendingVoice = '';
            playVoice(message);
        }
    });

    function showMessage(message, duration) {
        var dialog = document.querySelector('#wayu-live2d-widget .live2d-widget-dialog');
        if (!dialog || !message) {
            return;
        }
        window.clearTimeout(dialogTimer);
        dialog.innerText = message;
        dialog.style.opacity = '1';
        playVoice(message);
        dialogTimer = window.setTimeout(function () {
            dialog.style.opacity = '0';
        }, duration || config.dialogDuration || 5000);
    }

    function showTapMessage(event) {
        var canvas = document.getElementById('wayu-live2d-canvas');
        if (!canvas || !event) {
            return;
        }
        var rect = canvas.getBoundingClientRect();
        var inside = event.clientX >= rect.left && event.clientX <= rect.right
            && event.clientY >= rect.top && event.clientY <= rect.bottom;
        if (inside) {
            showMessage(randomMessage(config.tapMessages));
        }
    }

    function bindEvents() {
        if (eventsBound) {
            return;
        }
        eventsBound = true;
        window.L2Dwidget.on('config', function () {
            window.setTimeout(applyWidgetAttributes, 0);
            window.setTimeout(applyWidgetAttributes, 1000);
        });
        window.L2Dwidget.on('create-dialog', function (container) {
            if (config.position === 'left') {
                container.style.right = 'auto';
                container.style.left = '0';
                container.style.transformOrigin = 'left';
            }
            if (config.loadingText) {
                showMessage(config.loadingText, 1500);
            }
            window.clearTimeout(welcomeTimer);
            var welcome = randomMessage(config.welcomeMessages);
            if (welcome) {
                welcomeTimer = window.setTimeout(function () {
                    showMessage(welcome);
                }, config.loadingText ? 1600 : 300);
            }
        });
        window.L2Dwidget.on('tap', showTapMessage);
    }

    function initLive2d() {
        if (initialized || reducedMotionEnabled() || !config.modelJsonPath || !live2dAvailable()) {
            return;
        }
        if (!config.mobileShow && window.innerWidth < 768) {
            return;
        }
        if (typeof window.L2Dwidget === 'undefined' || typeof window.L2Dwidget.init !== 'function') {
            return;
        }

        initialized = true;
        try {
            bindEvents();
            window.L2Dwidget.init({
                model: {
                    jsonPath: config.modelJsonPath,
                    scale: config.scale
                },
                display: {
                    superSample: 2,
                    width: config.width,
                    height: config.height,
                    position: config.position,
                    hOffset: config.hOffset,
                    vOffset: config.vOffset
                },
                mobile: {
                    show: config.mobileShow,
                    scale: config.mobileScale,
                    motion: !reducedMotionEnabled()
                },
                name: {
                    canvas: 'wayu-live2d-canvas',
                    div: 'wayu-live2d-widget'
                },
                react: {
                    opacity: config.opacity
                },
                dev: {
                    border: false
                },
                dialog: {
                    enable: config.dialog,
                    hitokoto: false
                }
            });
            applyWidgetAttributes();
        } catch (error) {
            initialized = false;
            console.error('[Wayu Live2D]', error);
        }
    }

    function boot() {
        initLive2d();
    }

    function isLive2dControlInteraction(target) {
        return target && typeof target.closest === 'function'
            && target.closest('a, button, input, select, textarea, [role="button"], .themePalette, .wayu-theme-palette, .wayu-music-control-group, .wayu-music-settings');
    }

    function scheduleLive2dInit() {
        if (config.lazyLoad) {
            document.addEventListener('pointerdown', function (event) {
                if (!initialized && !isLive2dControlInteraction(event.target)) {
                    initLive2d();
                }
            });
            return;
        }
        if (window.requestIdleCallback) {
            window.requestIdleCallback(boot, {timeout: 1200});
        } else {
            window.setTimeout(boot, 500);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scheduleLive2dInit, {once: true});
    } else {
        scheduleLive2dInit();
    }

    window.addEventListener('resize', function () {
        initLive2d();
        updateVisibility();
    });

    document.addEventListener('wayu:page-change', function () {
        if (audioPlayer) {
            audioPlayer.pause();
        }
        pendingVoice = '';
        if (!live2dAvailable()) {
            updateVisibility();
            return;
        }
        if (!widgetElement()) {
            initialized = false;
        }
        initLive2d();
        updateVisibility();
    });

    if (motionQuery) {
        var onMotionChange = function () {
            initLive2d();
            updateVisibility();
        };
        if (typeof motionQuery.addEventListener === 'function') {
            motionQuery.addEventListener('change', onMotionChange);
        } else if (typeof motionQuery.addListener === 'function') {
            motionQuery.addListener(onMotionChange);
        }
    }
})();
