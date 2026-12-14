(function () {
    'use strict';

    var initialized = false;
    var config = window.WAYU_LIVE2D_CONFIG || {};
    var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

    function reducedMotionEnabled() {
        return config.respectReducedMotion && motionQuery && motionQuery.matches;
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
        widget.style.display = hiddenOnMobile || reducedMotionEnabled() ? 'none' : '';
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

    function initLive2d() {
        if (initialized || reducedMotionEnabled() || !config.modelJsonPath) {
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
            window.L2Dwidget.on('config', function () {
                window.setTimeout(applyWidgetAttributes, 0);
                window.setTimeout(applyWidgetAttributes, 1000);
            });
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

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, {once: true});
    } else {
        boot();
    }

    window.addEventListener('resize', function () {
        initLive2d();
        updateVisibility();
    });

    document.addEventListener('wayu:page-change', function () {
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
