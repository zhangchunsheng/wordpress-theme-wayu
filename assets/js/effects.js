(function () {
    'use strict';

    var config = window.WAYU_EFFECTS_CONFIG || {};
    var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    var music = null;
    var musicWanted = false;
    var snow = {
        canvas: null,
        context: null,
        flakes: [],
        width: 0,
        height: 0,
        depth: 0,
        running: false,
        frame: null,
        lastTime: 0
    };

    function musicButton() {
        return document.getElementById('wayu-music-toggle');
    }

    function ensureMusicButton() {
        if (!config.music || !config.music.enabled || !config.music.button || musicButton()) {
            return;
        }
        var button = document.createElement('button');
        button.type = 'button';
        button.id = 'wayu-music-toggle';
        button.className = 'p-block wayu-effect-control';
        button.setAttribute('aria-pressed', 'false');
        button.title = '播放背景音乐';
        var icon = document.createElement('i');
        icon.className = 'fa-solid fa-music';
        icon.setAttribute('aria-hidden', 'true');
        var label = document.createElement('span');
        label.className = 'wayu-effect-control-label';
        label.textContent = '播放音乐';
        button.appendChild(icon);
        button.appendChild(label);
        document.body.appendChild(button);
    }

    function updateMusicButton() {
        ensureMusicButton();
        var button = musicButton();
        if (!button || !music) {
            return;
        }
        var playing = !music.paused && !music.ended;
        button.setAttribute('aria-pressed', playing ? 'true' : 'false');
        button.title = playing ? '暂停背景音乐' : '播放背景音乐';
        var icon = button.querySelector('i');
        var label = button.querySelector('.wayu-effect-control-label');
        if (icon) {
            icon.className = playing ? 'fa-solid fa-pause' : 'fa-solid fa-music';
        }
        if (label) {
            label.textContent = playing ? '暂停音乐' : '播放音乐';
        }
    }

    function playMusic() {
        if (!music) {
            return;
        }
        musicWanted = true;
        var playback = music.play();
        if (playback && typeof playback.catch === 'function') {
            playback.catch(function () {
                musicWanted = false;
                updateMusicButton();
            });
        }
    }

    function pauseMusic() {
        if (!music) {
            return;
        }
        musicWanted = false;
        music.pause();
        updateMusicButton();
    }

    function initMusic() {
        if (!config.music || !config.music.enabled || music) {
            updateMusicButton();
            return;
        }
        music = new Audio(config.music.url);
        music.preload = 'metadata';
        music.loop = !!config.music.loop;
        music.volume = typeof config.music.volume === 'number' ? config.music.volume : 0.5;
        music.addEventListener('play', updateMusicButton);
        music.addEventListener('pause', updateMusicButton);
        music.addEventListener('ended', updateMusicButton);
        if (config.music.autoplay) {
            document.addEventListener('pointerdown', function (event) {
                if (!event.target.closest('#wayu-music-toggle')) {
                    playMusic();
                }
            }, {once: true});
        }
        updateMusicButton();
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('#wayu-music-toggle');
        if (button && music) {
            event.preventDefault();
            if (music.paused || music.ended) {
                playMusic();
            } else {
                pauseMusic();
            }
        }
        if (event.target.closest('#wayu-snow-clear')) {
            event.preventDefault();
            clearSnow();
        }
    });

    function shouldSnowRun() {
        if (!config.snow || !config.snow.enabled || document.hidden) {
            return false;
        }
        if (config.snow.respectReducedMotion && motionQuery && motionQuery.matches) {
            return false;
        }
        return config.snow.mobile || window.innerWidth >= 768;
    }

    function createFlake(randomY) {
        return {
            x: Math.random() * snow.width,
            y: randomY ? Math.random() * snow.height : -20 - Math.random() * 100,
            radius: 1 + Math.random() * 3,
            speedY: (0.45 + Math.random() * 0.9) * config.snow.speed,
            speedX: -0.35 + Math.random() * 0.7,
            swing: 0.4 + Math.random() * 1.1,
            phase: Math.random() * Math.PI * 2,
            opacity: 0.45 + Math.random() * 0.5
        };
    }

    function resetFlakes() {
        var density = Math.max(10, Math.min(300, config.snow.density || 80));
        snow.flakes = [];
        for (var i = 0; i < density; i++) {
            snow.flakes.push(createFlake(true));
        }
    }

    function resizeSnow() {
        if (!snow.canvas) {
            return;
        }
        var ratio = Math.min(2, window.devicePixelRatio || 1);
        snow.width = window.innerWidth;
        snow.height = window.innerHeight;
        snow.canvas.width = Math.round(snow.width * ratio);
        snow.canvas.height = Math.round(snow.height * ratio);
        snow.canvas.style.width = snow.width + 'px';
        snow.canvas.style.height = snow.height + 'px';
        snow.context = snow.canvas.getContext('2d');
        snow.context.setTransform(ratio, 0, 0, ratio, 0, 0);
        resetFlakes();
    }

    function ensureSnowCanvas() {
        if (snow.canvas && document.body.contains(snow.canvas)) {
            return;
        }
        snow.canvas = document.createElement('canvas');
        snow.canvas.id = 'wayu-snow-canvas';
        snow.canvas.setAttribute('aria-hidden', 'true');
        document.body.appendChild(snow.canvas);
        resizeSnow();
    }

    function drawAccumulation() {
        if (!config.snow.accumulate || snow.depth <= 0) {
            return;
        }
        var context = snow.context;
        context.save();
        context.globalAlpha = 0.9;
        context.fillStyle = '#ffffff';
        context.beginPath();
        context.moveTo(0, snow.height);
        context.lineTo(0, snow.height - snow.depth);
        for (var x = 0; x <= snow.width + 16; x += 16) {
            var drift = Math.sin(x * 0.018) * 3 + Math.sin(x * 0.006) * 4;
            context.lineTo(x, snow.height - snow.depth - drift);
        }
        context.lineTo(snow.width, snow.height);
        context.closePath();
        context.fill();
        context.restore();
    }

    function drawSnow(timestamp) {
        if (!snow.running) {
            return;
        }
        var delta = Math.min(2.5, (timestamp - snow.lastTime) / 16.67 || 1);
        snow.lastTime = timestamp;
        var context = snow.context;
        context.clearRect(0, 0, snow.width, snow.height);
        snow.flakes.forEach(function (flake) {
            flake.phase += 0.008 * delta;
            flake.y += flake.speedY * delta;
            flake.x += (flake.speedX + Math.sin(flake.phase) * flake.swing) * delta;
            if (flake.x < -20) {
                flake.x = snow.width + 20;
            } else if (flake.x > snow.width + 20) {
                flake.x = -20;
            }
            var ground = snow.height - snow.depth;
            if (flake.y + flake.radius >= ground) {
                if (config.snow.accumulate) {
                    snow.depth = Math.min(config.snow.maxDepth, snow.depth + flake.radius * 0.012);
                }
                Object.assign(flake, createFlake(false));
            }
            context.save();
            context.globalAlpha = flake.opacity;
            context.fillStyle = '#ffffff';
            context.shadowColor = 'rgba(255,255,255,0.65)';
            context.shadowBlur = 3;
            context.beginPath();
            context.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2);
            context.fill();
            context.restore();
        });
        drawAccumulation();
        snow.frame = window.requestAnimationFrame(drawSnow);
    }

    function startSnow() {
        if (!shouldSnowRun()) {
            stopSnow(true);
            return;
        }
        ensureSnowCanvas();
        if (snow.running) {
            return;
        }
        snow.running = true;
        snow.lastTime = performance.now();
        snow.frame = window.requestAnimationFrame(drawSnow);
    }

    function stopSnow(removeCanvas) {
        snow.running = false;
        if (snow.frame) {
            window.cancelAnimationFrame(snow.frame);
            snow.frame = null;
        }
        if (removeCanvas && snow.canvas) {
            snow.canvas.remove();
            snow.canvas = null;
            snow.context = null;
            snow.flakes = [];
        }
    }

    function clearSnow() {
        snow.depth = 0;
        snow.flakes = snow.flakes.map(function () {
            return createFlake(false);
        });
        if (snow.canvas && snow.context) {
            snow.context.clearRect(0, 0, snow.width, snow.height);
        }
    }

    function initEffects() {
        initMusic();
        startSnow();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEffects, {once: true});
    } else {
        initEffects();
    }

    window.addEventListener('resize', function () {
        if (snow.canvas) {
            resizeSnow();
        }
        startSnow();
    });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopSnow(false);
        } else {
            startSnow();
        }
    });

    document.addEventListener('wayu:page-change', function () {
        updateMusicButton();
        stopSnow(true);
        startSnow();
    });

    if (motionQuery) {
        var onMotionChange = function () {
            startSnow();
        };
        if (typeof motionQuery.addEventListener === 'function') {
            motionQuery.addEventListener('change', onMotionChange);
        } else if (typeof motionQuery.addListener === 'function') {
            motionQuery.addListener(onMotionChange);
        }
    }
})();
