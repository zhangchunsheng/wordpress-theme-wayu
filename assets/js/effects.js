(function () {
    'use strict';

    var config = window.WAYU_EFFECTS_CONFIG || {};
    var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    var music = null;
    var autoplayStarted = false;
    var currentTrackIndex = -1;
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

    var musicPreferences = loadMusicPreferences();

    function getPlaylist() {
        var playlist = config.music.playlist || [];
        if (playlist.length === 0 && config.music.url) {
            playlist = [{title: '', url: config.music.url}];
        }
        return playlist;
    }

    function loadMusicPreferences() {
        var preferences = {
            track: -1,
            mode: config.music && config.music.random ? 'random' : 'order',
            volume: config.music && typeof config.music.volume === 'number' ? config.music.volume : 0.5,
            loop: config.music && typeof config.music.loop === 'boolean' ? config.music.loop : true
        };
        try {
            var saved = JSON.parse(window.localStorage.getItem('wayu_music_settings') || 'null');
            if (saved && typeof saved === 'object') {
                if (Number.isInteger(saved.track)) {
                    preferences.track = saved.track;
                }
                if (['random', 'order', 'single'].includes(saved.mode)) {
                    preferences.mode = saved.mode;
                }
                if (typeof saved.volume === 'number') {
                    preferences.volume = Math.min(1, Math.max(0, saved.volume));
                }
                if (typeof saved.loop === 'boolean') {
                    preferences.loop = saved.loop;
                }
            }
        } catch (error) {
            // Storage may be unavailable in private browsing.
        }
        return preferences;
    }

    function saveMusicPreferences() {
        try {
            window.localStorage.setItem('wayu_music_settings', JSON.stringify(musicPreferences));
        } catch (error) {
            // Keep the current in-memory settings when storage is unavailable.
        }
    }

    function isMusicAvailable() {
        return !config.music.homeOnly || (window.wayu_metas && window.wayu_metas.music_is_home);
    }

    function updateMusicAvailability() {
        var group = document.querySelector('.wayu-music-control-group');
        var available = isMusicAvailable();
        if (group) {
            group.style.display = available ? '' : 'none';
        }
        if (!available && music) {
            music.pause();
        }
        return available;
    }

    function isMusicControlInteraction(target) {
        return target && typeof target.closest === 'function'
            && target.closest('a, button, input, select, textarea, [role="button"], .themePalette, .wayu-theme-palette, .wayu-music-control-group, .wayu-music-settings');
    }

    function musicButton() {
        return document.getElementById('wayu-music-toggle');
    }

    function updateMusicButton() {
        if (!updateMusicAvailability()) {
            return;
        }
        var button = musicButton();
        if (!button) {
            return;
        }
        button.setAttribute('aria-haspopup', 'dialog');
        button.title = '背景音乐设置';
        var icon = button.querySelector('i');
        var label = button.querySelector('.wayu-effect-control-label');
        if (icon) {
            icon.className = 'fa-solid fa-gear';
        }
        if (label) {
            label.textContent = '音乐设置';
        }
        updateMusicSettingsUI();
    }

    function updateMusicSettingsUI() {
        var trackSelect = document.getElementById('wayu-music-track');
        var modeSelect = document.getElementById('wayu-music-mode');
        var volume = document.getElementById('wayu-music-volume');
        var output = document.getElementById('wayu-music-volume-value');
        var playToggle = document.getElementById('wayu-music-play-toggle');
        if (trackSelect) {
            trackSelect.value = String(currentTrackIndex);
        }
        if (modeSelect) {
            modeSelect.value = musicPreferences.mode;
        }
        if (volume) {
            volume.value = String(Math.round(musicPreferences.volume * 100));
        }
        if (output) {
            output.textContent = Math.round(musicPreferences.volume * 100) + '%';
        }
        var loop = document.getElementById('wayu-music-loop');
        if (loop) {
            loop.checked = !!musicPreferences.loop;
        }
        if (playToggle && music) {
            var playing = !music.paused && !music.ended;
            playToggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
            playToggle.setAttribute('aria-label', playing ? '暂停' : '播放');
            playToggle.title = playing ? '暂停' : '播放';
            playToggle.innerHTML = '<i class="fa-solid ' + (playing ? 'fa-pause' : 'fa-play') + '" aria-hidden="true"></i>';
        }
        var playFloat = document.getElementById('wayu-music-play-float');
        if (playFloat && music) {
            var floatPlaying = !music.paused && !music.ended;
            playFloat.setAttribute('aria-pressed', floatPlaying ? 'true' : 'false');
            playFloat.setAttribute('aria-label', floatPlaying ? '暂停' : '播放');
            playFloat.title = floatPlaying ? '暂停' : '播放';
            playFloat.innerHTML = '<i class="fa-solid ' + (floatPlaying ? 'fa-pause' : 'fa-play') + '" aria-hidden="true"></i>';
        }
    }

    function setMusicTrack(initial, forceIndex) {
        var playlist = getPlaylist();
        if (playlist.length === 0) {
            return false;
        }
        if (Number.isInteger(forceIndex)) {
            currentTrackIndex = Math.max(0, Math.min(playlist.length - 1, forceIndex));
        } else if (initial || currentTrackIndex < 0) {
            if (musicPreferences.track >= 0 && musicPreferences.track < playlist.length) {
                currentTrackIndex = musicPreferences.track;
            } else {
                currentTrackIndex = musicPreferences.mode === 'random' ? Math.floor(Math.random() * playlist.length) : 0;
            }
        } else if (musicPreferences.mode === 'random' && playlist.length > 1) {
            var next = currentTrackIndex;
            while (next === currentTrackIndex) {
                next = Math.floor(Math.random() * playlist.length);
            }
            currentTrackIndex = next;
        } else if (musicPreferences.mode === 'order') {
            currentTrackIndex = (currentTrackIndex + 1) % playlist.length;
        }
        music.src = playlist[currentTrackIndex].url;
        music.loop = musicPreferences.loop && (musicPreferences.mode === 'single' || playlist.length === 1);
        music.load();
        musicPreferences.track = currentTrackIndex;
        saveMusicPreferences();
        updateMusicSettingsUI();
        return true;
    }

    function changeMusicTrack(direction) {
        var playlist = getPlaylist();
        if (playlist.length <= 1) {
            return;
        }
        var next = currentTrackIndex;
        if (musicPreferences.mode === 'random') {
            while (next === currentTrackIndex) {
                next = Math.floor(Math.random() * playlist.length);
            }
        } else {
            next = (next + direction + playlist.length) % playlist.length;
        }
        setMusicTrack(true, next);
        playMusic();
    }

    function playMusic() {
        if (!music) {
            return;
        }
        var playback = music.play();
        autoplayStarted = true;
        if (playback && typeof playback.catch === 'function') {
            playback.catch(function () {
                updateMusicSettingsUI();
            });
        }
    }

    function pauseMusic() {
        if (!music) {
            return;
        }
        music.pause();
        updateMusicSettingsUI();
    }

    function closeMusicSettings() {
        var dialog = document.getElementById('wayu-music-settings');
        if (dialog) {
            dialog.remove();
        }
        document.body.classList.remove('wayu-music-dialog-open');
        var button = musicButton();
        if (button) {
            button.focus();
        }
    }

    function openMusicSettings() {
        if (!isMusicAvailable()) {
            return;
        }
        closeMusicSettings();
        var playlist = getPlaylist();
        var dialog = document.createElement('div');
        dialog.id = 'wayu-music-settings';
        dialog.className = 'wayu-music-settings';
        dialog.setAttribute('role', 'dialog');
        dialog.setAttribute('aria-modal', 'true');
        dialog.setAttribute('aria-labelledby', 'wayu-music-settings-title');
        dialog.innerHTML = '<div class="wayu-music-settings-backdrop" aria-hidden="true"></div>'
            + '<div class="wayu-music-settings-dialog p-block">'
            + '<div class="wayu-music-settings-header"><strong id="wayu-music-settings-title">背景音乐设置</strong><button type="button" class="wayu-music-settings-close" data-music-close aria-label="关闭音乐设置">×</button></div>'
            + '<label class="wayu-music-field" for="wayu-music-track"><span>选择音乐</span><select id="wayu-music-track" class="form-select"></select></label>'
            + '<label class="wayu-music-field" for="wayu-music-mode"><span>播放模式</span><select id="wayu-music-mode" class="form-select"><option value="random">随机播放</option><option value="order">顺序播放</option><option value="single">单曲循环</option></select></label>'
            + '<label class="wayu-music-loop"><input id="wayu-music-loop" type="checkbox"> 循环播放</label>'
            + '<label class="wayu-music-field" for="wayu-music-volume"><span>音量 <output id="wayu-music-volume-value" for="wayu-music-volume"></output></span><input id="wayu-music-volume" type="range" min="0" max="100" step="1"></label>'
            + '<div class="wayu-music-settings-actions"><button type="button" id="wayu-music-prev" class="btn btn-icon" aria-label="上一首" title="上一首"><i class="fa-solid fa-backward" aria-hidden="true"></i></button><button type="button" id="wayu-music-play-toggle" class="btn btn-primary btn-icon" aria-pressed="false"></button><button type="button" id="wayu-music-next" class="btn btn-icon" aria-label="下一首" title="下一首"><i class="fa-solid fa-forward" aria-hidden="true"></i></button><button type="button" class="btn btn-outline-secondary" data-music-close>完成</button></div>'
            + '</div>';
        var trackSelect = dialog.querySelector('#wayu-music-track');
        playlist.forEach(function (track, index) {
            trackSelect.add(new Option(track.title || '背景音乐 ' + (index + 1), index));
        });
        trackSelect.addEventListener('change', function () {
            setMusicTrack(true, Number(trackSelect.value));
            playMusic();
        });
        dialog.querySelector('#wayu-music-mode').addEventListener('change', function (event) {
            musicPreferences.mode = event.target.value;
            saveMusicPreferences();
            setMusicTrack(true);
            playMusic();
        });
        dialog.querySelector('#wayu-music-loop').addEventListener('change', function (event) {
            musicPreferences.loop = !!event.target.checked;
            saveMusicPreferences();
            setMusicTrack(true);
            updateMusicSettingsUI();
        });
        dialog.querySelector('#wayu-music-volume').addEventListener('input', function (event) {
            musicPreferences.volume = Number(event.target.value) / 100;
            if (music) {
                music.volume = musicPreferences.volume;
            }
            saveMusicPreferences();
            updateMusicSettingsUI();
        });
        dialog.querySelector('#wayu-music-prev').addEventListener('click', function () {
            changeMusicTrack(-1);
        });
        dialog.querySelector('#wayu-music-next').addEventListener('click', function () {
            changeMusicTrack(1);
        });
        dialog.querySelector('#wayu-music-play-toggle').addEventListener('click', function () {
            if (music.paused || music.ended) {
                playMusic();
            } else {
                pauseMusic();
            }
        });
        dialog.addEventListener('click', function (event) {
            if (event.target.classList.contains('wayu-music-settings-backdrop') || event.target.closest('[data-music-close]')) {
                closeMusicSettings();
            }
        });
        document.body.appendChild(dialog);
        document.body.classList.add('wayu-music-dialog-open');
        updateMusicSettingsUI();
        trackSelect.focus();
    }

    function initMusic() {
        if (!config.music || !config.music.enabled || music) {
            updateMusicButton();
            return;
        }
        music = new Audio();
        music.preload = 'metadata';
        music.volume = musicPreferences.volume;
        setMusicTrack(true);
        music.addEventListener('play', updateMusicSettingsUI);
        music.addEventListener('pause', updateMusicSettingsUI);
        music.addEventListener('ended', function () {
            if (musicPreferences.mode === 'single' || !musicPreferences.loop) {
                updateMusicSettingsUI();
            } else {
                setMusicTrack(false);
                playMusic();
            }
        });
        if (config.music.autoplay) {
            document.addEventListener('pointerdown', function (event) {
                if (!autoplayStarted && !isMusicControlInteraction(event.target)) {
                    playMusic();
                }
            });
        }
        updateMusicButton();
    }

    document.addEventListener('click', function (event) {
        if (event.target.closest('#wayu-music-prev-float')) {
            event.preventDefault();
            changeMusicTrack(-1);
        }
        if (event.target.closest('#wayu-music-next-float')) {
            event.preventDefault();
            changeMusicTrack(1);
        }
        if (event.target.closest('#wayu-music-play-float')) {
            event.preventDefault();
            if (music.paused || music.ended) {
                playMusic();
            } else {
                pauseMusic();
            }
        }
        var button = event.target.closest('#wayu-music-toggle');
        if (button) {
            event.preventDefault();
            openMusicSettings();
        }
        if (event.target.closest('#wayu-snow-clear')) {
            event.preventDefault();
            clearSnow();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && document.getElementById('wayu-music-settings')) {
            closeMusicSettings();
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
            radius: (config.snow.size || 6) * (0.65 + Math.random() * 0.7),
            speedY: (0.45 + Math.random() * 0.9) * config.snow.speed,
            speedX: -0.35 + Math.random() * 0.7,
            swing: 0.4 + Math.random() * 1.1,
            phase: Math.random() * Math.PI * 2,
            rotation: Math.random() * Math.PI,
            spin: -0.02 + Math.random() * 0.04,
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

    function drawSnowflake(context, flake) {
        context.save();
        context.globalAlpha = flake.opacity;
        context.strokeStyle = '#ffffff';
        context.lineWidth = Math.max(0.7, flake.radius / 2.8);
        context.lineCap = 'round';
        context.shadowColor = 'rgba(255,255,255,0.65)';
        context.shadowBlur = 3;
        for (var branch = 0; branch < 6; branch++) {
            var angle = flake.rotation + branch * Math.PI / 3;
            var cos = Math.cos(angle);
            var sin = Math.sin(angle);
            var endX = flake.x + cos * flake.radius;
            var endY = flake.y + sin * flake.radius;
            context.beginPath();
            context.moveTo(flake.x, flake.y);
            context.lineTo(endX, endY);
            context.stroke();
            for (var side = -1; side <= 1; side += 2) {
                var baseX = flake.x + cos * flake.radius * 0.58;
                var baseY = flake.y + sin * flake.radius * 0.58;
                var twigAngle = angle + side * Math.PI / 3;
                context.beginPath();
                context.moveTo(baseX, baseY);
                context.lineTo(baseX + Math.cos(twigAngle) * flake.radius * 0.38, baseY + Math.sin(twigAngle) * flake.radius * 0.38);
                context.stroke();
            }
        }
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
            flake.rotation += flake.spin * delta;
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
            drawSnowflake(context, flake);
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
        if (config.music && config.music.enabled && config.music.autoplay && isMusicAvailable()) {
            playMusic();
        }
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
