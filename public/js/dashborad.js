(() => {
    'use strict';

    const $ = id => document.getElementById(id);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const userKey = String(document.body.dataset.user || 'guest');
    const userName = String(document.body.dataset.name || 'Pengguna');
    const storagePrefix = 'webdev_lms_' + userKey + '_';

    // Key yang sama dengan halaman Target & Refleksi, Game Zone, dan Leaderboard.
    const POINTS_KEY = 'webdev_lms_points';
    const STATS_KEY = 'webdev_lms_game_zone_stats';
    const targetKey = storagePrefix + 'targets';
    const customGoalKey = storagePrefix + 'srl_custom_goals';
    const historyKey = storagePrefix + 'reflection_history';

    // Key progres materi / kuis / challenge (ditulis oleh js/progress.js).
    const progressKey = storagePrefix + 'progress';
    const topicIds = ['html', 'css', 'javascript'];

    // Dashboard menggunakan tanggal UTC untuk key refleksi (sama dengan halaman refleksi).
    const todayKey = new Date().toISOString().slice(0, 10);
    const reflectionKey = storagePrefix + 'reflection_' + todayKey;
    const moodKey = storagePrefix + 'reflection_mood_' + todayKey;
    const promptKey = storagePrefix + 'reflection_prompt_' + todayKey;
    const defaultPrompt = 'Apa hal baru yang kamu pahami hari ini?';

    // Data contoh peserta (sama dengan halaman Leaderboard).
    const demoParticipants = [
        { name: 'Peserta A', points: 980 },
        { name: 'Peserta B', points: 850 },
        { name: 'Peserta C', points: 720 },
        { name: 'Peserta D', points: 650 },
        { name: 'Peserta E', points: 540 },
        { name: 'Peserta F', points: 360 },
        { name: 'Peserta G', points: 280 }
    ];

    const levelTitles = ['Newbie Coder', 'Script Kid', 'Junior Dev', 'Code Ninja', 'Web Wizard'];

    let selectedMood = '';
    let toastTimer = null;

    /* ==========================
       UTIL
    ========================== */
    function readJSON(key, fallback) {
        try {
            const value = JSON.parse(localStorage.getItem(key) || 'null');
            return value === null ? fallback : value;
        } catch (error) {
            return fallback;
        }
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
    }

    // Helper aman: tidak error jika elemen tidak ada.
    function setText(id, text) {
        const el = $(id);
        if (el) el.textContent = text;
    }

    function on(id, eventName, handler) {
        const el = $(id);
        if (el) el.addEventListener(eventName, handler);
        else console.warn('[Dashboard] Elemen #' + id + ' tidak ditemukan di HTML.');
    }

    function showToast(message) {
        const toast = $('dashboardToast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2700);
    }

    function setNumber(el, value) {
        if (!el) return;
        const target = Number(value);
        const from = parseInt(String(el.textContent).replace(/\D/g, ''), 10) || 0;

        if (reduced || from === target) {
            el.textContent = target.toLocaleString('id-ID');
            return;
        }

        const start = performance.now();
        const step = now => {
            const t = Math.min(1, (now - start) / 600);
            el.textContent = Math.round(from + (target - from) * t).toLocaleString('id-ID');
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }

    function readPoints() {
        const value = Number(localStorage.getItem(POINTS_KEY) || 0);
        return Number.isFinite(value) && value > 0 ? value : 0;
    }

    function readHistory() {
        const history = readJSON(historyKey, []);
        return Array.isArray(history) ? history : [];
    }

    function readProgress() {
        const value = readJSON(progressKey, {});
        return value && typeof value === 'object' && !Array.isArray(value) ? value : {};
    }

    /* ==========================
       CONFETTI
    ========================== */
    const cv = $('confetti');
    const cx = cv ? cv.getContext('2d') : null;
    let parts = [];
    let raf = null;

    function sizeCanvas() {
        if (!cv) return;
        cv.width = window.innerWidth;
        cv.height = window.innerHeight;
    }

    function confetti(count, x, y) {
        if (reduced || !cv) return;
        sizeCanvas();
        const colors = ['#7b2343', '#c16c8b', '#481327', '#f2c9d8', '#e0a73a', '#ffffff'];

        for (let i = 0; i < count; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 4 + Math.random() * 8;
            parts.push({
                x: x === undefined ? window.innerWidth / 2 : x,
                y: y === undefined ? window.innerHeight / 3 : y,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 5,
                size: 5 + Math.random() * 6,
                color: colors[i % colors.length],
                rot: Math.random() * 6,
                life: 90 + Math.random() * 40
            });
        }

        if (!raf) loopConfetti();
    }

    function loopConfetti() {
        cx.clearRect(0, 0, cv.width, cv.height);
        parts = parts.filter(p => p.life > 0 && p.y < cv.height + 20);

        parts.forEach(p => {
            p.vy += 0.25;
            p.vx *= 0.99;
            p.x += p.vx;
            p.y += p.vy;
            p.rot += 0.15;
            p.life--;

            cx.save();
            cx.translate(p.x, p.y);
            cx.rotate(p.rot);
            cx.globalAlpha = Math.min(1, p.life / 30);
            cx.fillStyle = p.color;
            cx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
            cx.restore();
        });

        if (parts.length) {
            raf = requestAnimationFrame(loopConfetti);
        } else {
            raf = null;
            cx.clearRect(0, 0, cv.width, cv.height);
        }
    }

    /* ==========================
       SAPAAN & TANGGAL
    ========================== */
    function renderGreeting() {
        const hour = new Date().getHours();
        const greeting = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 19 ? 'Selamat sore' : 'Selamat malam';

        setText('greeting', greeting + '! Ayo lanjutkan belajarmu.');

        setText('todayLabel', new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long'
        }).format(new Date()));
    }

    /* ==========================
       STATISTIK & LEVEL
    ========================== */
    function renderPoints() {
        const points = readPoints();
        const level = Math.floor(points / 100) + 1;
        const into = points % 100;

        setNumber($('statPoints'), points);
        setText('statPointsNote', 'Level ' + level + ' · ' + levelTitles[Math.min(level - 1, levelTitles.length - 1)]);

        setText('heroLevel', 'Level ' + level);
        requestAnimationFrame(() => {
            const xp = $('heroXp');
            if (xp) xp.style.width = into + '%';
        });
    }

    function renderGames() {
        const stats = readJSON(STATS_KEY, {}) || {};
        const played = Array.isArray(stats.played) ? stats.played.length : 0;
        const stars = Object.values(stats.stars || {}).reduce((sum, v) => sum + Number(v || 0), 0);

        setNumber($('statGames'), played);
        setText('statStars', stars + ' bintang terkumpul');
    }

    function renderStreak() {
        const dates = new Set(readHistory().map(item => item.date));
        const cursor = new Date(todayKey + 'T00:00:00Z');

        if (!dates.has(todayKey)) cursor.setUTCDate(cursor.getUTCDate() - 1);

        let streak = 0;

        while (dates.has(cursor.toISOString().slice(0, 10))) {
            streak++;
            cursor.setUTCDate(cursor.getUTCDate() - 1);
        }

        setNumber($('statStreak'), streak);
    }

    /* ==========================
       PROGRES MATERI, KUIS, CHALLENGE
    ========================== */
    function renderProgress() {
        const p = readProgress();

        topicIds.forEach(topic => {
            const el = document.querySelector('[data-topic-status="' + topic + '"]');
            if (!el) return;

            const materi = !!p['materi:' + topic];
            const kuis = !!p['kuis:' + topic];

            el.textContent = (materi ? '✓ Materi selesai' : 'Materi belum selesai') +
                ' · ' + (kuis ? '✓ Kuis selesai' : 'Kuis belum');
            el.classList.toggle('is-done', materi && kuis);
        });
    }

    /* ==========================
       TARGET
    ========================== */
    const checkboxes = [...document.querySelectorAll('.target-checkbox')];

    function readTargets() {
        const value = readJSON(targetKey, {});
        return value && typeof value === 'object' ? value : {};
    }

    function renderTargets() {
        const p = readProgress();

        // Target default otomatis selesai berdasarkan progres nyata.
        const auto = {
            html: !!p['materi:html'],
            quiz: !!p['kuis:html'],
            challenge: Object.keys(p).some(k => k.indexOf('challenge:') === 0)
        };

        const saved = readTargets();
        let changed = false;

        checkboxes.forEach(box => {
            const key = box.dataset.target;

            if (auto[key] && saved[key] !== true) {
                saved[key] = true; // simpan agar halaman Target & Refleksi ikut sinkron
                changed = true;
            }

            box.checked = saved[key] === true;
            box.disabled = !!auto[key]; // yang selesai otomatis tidak bisa di-uncheck
        });

        if (changed) {
            try { localStorage.setItem(targetKey, JSON.stringify(saved)); } catch (error) { /* abaikan */ }
        }

        const custom = readJSON(customGoalKey, []);
        const customList = Array.isArray(custom) ? custom : [];

        const defaultDone = checkboxes.filter(box => box.checked).length;
        const customDone = customList.filter(goal => goal && goal.completed).length;

        const completed = defaultDone + customDone;
        const total = checkboxes.length + customList.length;
        const percent = total ? Math.round(completed / total * 100) : 0;

        setNumber($('targetCompleted'), completed);
        setText('targetTotal', total);
        setText('targetCounter', completed + ' dari ' + total + ' selesai');
        setText('targetProgressText', percent + '%');

        requestAnimationFrame(() => {
            const bar = $('targetProgressBar');
            const statBar = $('statTargetBar');
            if (bar) bar.style.width = percent + '%';
            if (statBar) statBar.style.width = percent + '%';
        });

        checkboxes.forEach(box => {
            const item = box.closest('.target-item');
            const tag = item ? item.querySelector('.target-tag') : null;

            if (item) item.classList.toggle('completed', box.checked);
            if (tag) {
                tag.textContent = box.checked ? 'Selesai' : 'Prioritas';
                tag.classList.toggle('done-tag', box.checked);
                tag.classList.toggle('active-tag', !box.checked);
            }
        });

        return { completed, total };
    }

    checkboxes.forEach(box => {
        box.addEventListener('change', () => {
            const current = readTargets();
            current[box.dataset.target] = box.checked;

            try {
                localStorage.setItem(targetKey, JSON.stringify(current));
            } catch (error) {
                showToast('Target tidak dapat disimpan di browser.');
                return;
            }

            const { completed, total } = renderTargets();

            if (box.checked) {
                const rect = box.getBoundingClientRect();
                confetti(35, rect.left + rect.width / 2, rect.top + rect.height / 2);
            }

            if (box.checked && completed === total) {
                confetti(140);
                showToast('Luar biasa! Semua targetmu selesai.');
            } else {
                showToast(box.checked ? 'Target ditandai selesai. Kerja bagus!' : 'Target dikembalikan ke daftar.');
            }
        });
    });

    /* ==========================
       LEADERBOARD MINI
    ========================== */
    function renderLeaderboard() {
        const list = $('leaderList');
        if (!list) return;

        const participants = [
            ...demoParticipants.map(person => ({ ...person, me: false })),
            { name: userName, points: readPoints(), me: true }
        ];

        participants.sort((a, b) => b.points - a.points || a.name.localeCompare(b.name));

        const myIndex = participants.findIndex(p => p.me);
        const leaderUrl = list.dataset.url || '#';

        const row = (person, index) => {
            const level = Math.floor(person.points / 100) + 1;
            const rankClass = index === 0 ? 'rank-gold' : index === 1 ? 'rank-silver' : index === 2 ? 'rank-bronze' : '';

            return `
                <a href="${escapeHTML(leaderUrl)}"
                    class="leader-item ${person.me ? 'current-user' : ''}">
                    <span class="leader-rank ${rankClass}">${index + 1}</span>
                    <span class="leader-avatar">${escapeHTML(person.name.charAt(0).toUpperCase())}</span>
                    <span class="leader-copy">
                        <strong>${escapeHTML(person.name)}</strong>
                        <small>${person.me ? 'Kamu · ' : ''}Level ${level}</small>
                    </span>
                    <span class="leader-points">${person.points.toLocaleString('id-ID')} <small>pts</small></span>
                </a>`;
        };

        let html;

        if (myIndex < 4) {
            html = participants.slice(0, 4).map(row).join('');
        } else {
            html = participants.slice(0, 3).map(row).join('') +
                '<div class="leader-gap">···</div>' + row(participants[myIndex], myIndex);
        }

        list.innerHTML = html;
    }

    /* ==========================
       REFLEKSI
    ========================== */
    function updateLength() {
        const input = $('reflectionInput');
        if (input) setText('reflectionLength', input.value.length);
    }

    function selectMood(mood) {
        selectedMood = mood;
        document.querySelectorAll('.mood-btn').forEach(btn => {
            btn.classList.toggle('selected', btn.dataset.mood === mood);
        });
    }

    document.querySelectorAll('.mood-btn').forEach(btn => {
        btn.addEventListener('click', () => selectMood(btn.dataset.mood));
    });

    function loadReflection() {
        try {
            const input = $('reflectionInput');
            if (input) input.value = localStorage.getItem(reflectionKey) || '';
            const mood = localStorage.getItem(moodKey);
            if (mood) selectMood(mood);
        } catch (error) {
            // Form tetap dapat digunakan tanpa localStorage.
        }

        updateLength();
    }

    on('reflectionInput', 'input', updateLength);

    on('reflectionButton', 'click', () => {
        const input = $('reflectionInput');
        const text = input.value.trim();
        const feedback = $('reflectionFeedback');

        if (!text) {
            feedback.style.color = '#b94d4d';
            feedback.textContent = 'Tulis refleksimu terlebih dahulu.';
            input.focus();
            return;
        }

        if (!selectedMood) {
            feedback.style.color = '#b94d4d';
            feedback.textContent = 'Pilih dulu perasaanmu hari ini.';
            return;
        }

        try {
            const prompt = localStorage.getItem(promptKey) || defaultPrompt;

            localStorage.setItem(reflectionKey, text);
            localStorage.setItem(moodKey, selectedMood);
            localStorage.setItem(promptKey, prompt);

            const history = readHistory();
            const index = history.findIndex(item => item.date === todayKey);
            const entry = { date: todayKey, text, mood: selectedMood, prompt, updatedAt: new Date().toISOString() };

            if (index >= 0) history[index] = entry;
            else history.unshift(entry);

            history.sort((a, b) => b.date.localeCompare(a.date));
            localStorage.setItem(historyKey, JSON.stringify(history.slice(0, 30)));

            feedback.style.color = '';
            feedback.textContent = 'Refleksi hari ini berhasil disimpan.';

            renderStreak();
            renderWeek();
            confetti(60);
            showToast('Refleksi berhasil disimpan.');
        } catch (error) {
            feedback.style.color = '#b94d4d';
            feedback.textContent = 'Browser tidak dapat menyimpan refleksi.';
        }
    });

    /* ==========================
       MINGGU INI
    ========================== */
    function renderWeek() {
        const box = $('weekDays');
        if (!box) return;

        const dates = new Set(readHistory().map(item => item.date));
        const names = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        const base = new Date(todayKey + 'T00:00:00Z');
        const dow = (base.getUTCDay() + 6) % 7;

        let doneCount = 0;
        let html = '';

        for (let i = 0; i < 7; i++) {
            const day = new Date(base);
            day.setUTCDate(base.getUTCDate() - dow + i);

            const done = dates.has(day.toISOString().slice(0, 10));
            const isToday = i === dow;
            const future = i > dow;

            if (done) doneCount++;

            html += `
                <div class="day-item ${future ? 'is-future' : ''}">
                    <span>${names[i]}</span>
                    <i class="${done ? 'day-done' : isToday ? 'day-today' : ''}">${done ? '✓' : isToday ? '•' : '·'}</i>
                </div>`;
        }

        box.innerHTML = html;
        setText('weekNote', doneCount === 0
            ? 'Belum ada refleksi minggu ini. Mulai hari ini!'
            : doneCount + ' hari dengan refleksi minggu ini. Pertahankan!');
    }

    /* ==========================
       FOKUS TIMER
    ========================== */
    let timerTotal = 25 * 60;
    let timerLeft = timerTotal;
    let timerId = null;
    let endTime = 0;
    let alarmId = null;
    let alarmCount = 0;
    let audioCtx = null;

    // AudioContext harus dibuat/diaktifkan saat pengguna menekan tombol.
    function getAudio() {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return null;
        if (!audioCtx) audioCtx = new Ctx();
        if (audioCtx.state === 'suspended') audioCtx.resume();
        return audioCtx;
    }

    function tone(freq, offset, duration, volume) {
        const c = getAudio();
        if (!c) return;

        const t = c.currentTime + offset;
        const osc = c.createOscillator();
        const gain = c.createGain();

        osc.type = 'square';
        osc.frequency.value = freq;
        gain.gain.setValueAtTime(0.0001, t);
        gain.gain.exponentialRampToValueAtTime(volume, t + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, t + duration);

        osc.connect(gain);
        gain.connect(c.destination);
        osc.start(t);
        osc.stop(t + duration + 0.05);
    }

    function alarmBurst() {
        try {
            tone(988, 0, 0.16, 0.2);
            tone(1319, 0.22, 0.16, 0.2);
            tone(988, 0.44, 0.16, 0.2);
            tone(1319, 0.66, 0.3, 0.2);
        } catch (error) { /* abaikan */ }
    }

    function startAlarm() {
        stopAlarm(true);
        alarmCount = 0;
        alarmBurst();

        // Berulang tiap 1,6 detik, berhenti otomatis setelah ±20 detik.
        alarmId = setInterval(() => {
            alarmCount++;
            if (alarmCount >= 12) stopAlarm();
            else alarmBurst();
        }, 1600);

        renderTimer();
    }

    function stopAlarm(silent) {
        if (alarmId) clearInterval(alarmId);
        alarmId = null;
        if (!silent) renderTimer();
    }

    function fmtTime(s) {
        return String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    }

    function renderTimer() {
        const running = timerId !== null;
        const ringing = alarmId !== null;

        setText('timerTime', fmtTime(timerLeft));

        const bar = $('timerBar');
        if (bar) bar.style.width = ((timerTotal - timerLeft) / timerTotal * 100) + '%';

        const box = $('timerBox');
        if (box) {
            box.classList.toggle('running', running);
            box.classList.toggle('alarm', ringing);
        }

        // Isi tombol dibangun ulang, tidak bergantung struktur HTML.
        const toggle = $('timerToggle');
        if (toggle) {
            const label = ringing ? 'Matikan alarm'
                : running ? 'Jeda'
                : (timerLeft < timerTotal && timerLeft > 0 ? 'Lanjut' : 'Mulai fokus');
            const icon = ringing ? '■' : running ? '❚❚' : '▶';
            toggle.innerHTML = label + ' <span aria-hidden="true">' + icon + '</span>';
        }

        document.title = ringing
            ? '⏰ Waktu habis! | WebDev LMS'
            : running ? fmtTime(timerLeft) + ' · Fokus | WebDev LMS' : 'Dashboard | WebDev LMS';
    }

    function stopTimer() {
        if (timerId) clearInterval(timerId);
        timerId = null;
    }

    function finishTimer() {
        stopTimer();
        timerLeft = 0;
        setText('timerLabel', 'Waktu habis! Sesi selesai, hebat!');
        confetti(110);
        showToast('Waktu habis! Matikan alarm lalu istirahat sebentar.');
        startAlarm();
    }

    function tick() {
        const remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));

        if (remaining !== timerLeft) {
            timerLeft = remaining;
            renderTimer();
        }

        if (remaining <= 0) finishTimer();
    }

    function setDuration(minutes) {
        stopTimer();
        stopAlarm(true);

        timerTotal = minutes * 60;
        timerLeft = timerTotal;
        setText('timerLabel', 'Durasi ' + minutes + ' menit. Tekan mulai!');

        document.querySelectorAll('.timer-preset').forEach(btn => {
            btn.classList.toggle('active', Number(btn.dataset.min) === minutes);
        });

        renderTimer();
    }

    function applyCustomTime() {
        const input = $('timerCustom');
        if (!input) return;
        const minutes = Math.floor(Number(input.value));

        if (!Number.isFinite(minutes) || minutes < 1 || minutes > 180) {
            showToast('Masukkan durasi 1 sampai 180 menit.');
            input.focus();
            return;
        }

        setDuration(minutes);
        showToast('Timer diatur ke ' + minutes + ' menit.');
    }

    on('timerToggle', 'click', () => {
        getAudio();

        // Alarm berbunyi: matikan dan siapkan sesi baru.
        if (alarmId !== null) {
            stopAlarm(true);
            timerLeft = timerTotal;
            setText('timerLabel', 'Pilih durasi lalu mulai');
            renderTimer();
            return;
        }

        // Sedang berjalan: jeda.
        if (timerId !== null) {
            stopTimer();
            setText('timerLabel', 'Dijeda. Tekan lanjut kapan saja.');
            renderTimer();
            return;
        }

        if (timerLeft <= 0) timerLeft = timerTotal;

        endTime = Date.now() + timerLeft * 1000;
        timerId = setInterval(tick, 250);
        setText('timerLabel', 'Fokus! Jangan buka tab lain ✦');
        renderTimer();
    });

    on('timerReset', 'click', () => {
        stopTimer();
        stopAlarm(true);
        timerLeft = timerTotal;
        setText('timerLabel', 'Pilih durasi lalu mulai');
        renderTimer();
    });

    on('timerPresets', 'click', event => {
        const btn = event.target.closest('[data-min]');
        if (btn) setDuration(Number(btn.dataset.min));
    });

    on('timerSet', 'click', applyCustomTime);

    on('timerCustom', 'keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            applyCustomTime();
        }
    });

    /* ==========================
       HERO: EFEK MENGETIK
    ========================== */
    const snippets = [
        '<h1>Hello, Developer!</h1>',
        '<p>Belajar tiap hari.</p>',
        '<a href="#">Mulai</a>'
    ];
    let snipIndex = 0;
    let charIndex = 0;

    function typeLoop() {
        const el = $('typeCode');
        if (!el) return;
        const text = snippets[snipIndex];

        if (charIndex <= text.length) {
            el.textContent = text.slice(0, charIndex++);
            setTimeout(typeLoop, 70);
        } else {
            setTimeout(() => {
                snipIndex = (snipIndex + 1) % snippets.length;
                charIndex = 0;
                typeLoop();
            }, 1800);
        }
    }

    /* ==========================
       NAVIGASI MOBILE
    ========================== */
    on('menuButton', 'click', () => {
        const sidebar = $('sidebar');
        if (sidebar) sidebar.classList.toggle('sidebar-open');
    });

    document.addEventListener('click', event => {
        if (
            window.innerWidth <= 850 &&
            !event.target.closest('#sidebar') &&
            !event.target.closest('#menuButton')
        ) {
            const sidebar = $('sidebar');
            if (sidebar) sidebar.classList.remove('sidebar-open');
        }
    });

    /* ==========================
       SINKRONISASI DATA
    ========================== */
    function refreshAll() {
        renderPoints();
        renderGames();
        renderStreak();
        renderLeaderboard();
        renderWeek();
        renderTargets();
        renderProgress();
    }

    window.addEventListener('storage', refreshAll);        // perubahan dari tab lain
    window.addEventListener('pageshow', refreshAll);       // tombol Back / bfcache
    document.addEventListener('visibilitychange', () => {  // kembali ke tab ini
        if (!document.hidden) {
            refreshAll();
            if (timerId !== null) tick();
        }
    });

    window.addEventListener('resize', sizeCanvas);

    /* ==========================
       INISIALISASI
    ========================== */
    sizeCanvas();
    renderGreeting();
    refreshAll();
    loadReflection();
    renderTimer();
    typeLoop();
})();