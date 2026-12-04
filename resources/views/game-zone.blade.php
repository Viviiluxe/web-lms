<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Game Zone | WebDev LMS</title>
    <link rel="stylesheet" href="{{ asset('css/game-zone.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">
</head>
<body>
<div class="game-layout">

    <aside class="game-sidebar" id="gameSidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">&lt;/&gt;</span>
            <span class="brand-text">
                <strong>WebDev LMS</strong>
                <small>LEARNING SPACE</small>
            </span>
        </a>

        <div class="side-label">MENU UTAMA</div>

        <nav class="side-nav">
            <a href="{{ route('dashboard') }}" class="side-link">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('materi', ['topik' => 'html']) }}" class="side-link">
                <span>▤</span> Materi Belajar
            </a>

            <a href="{{ route('dashboard') }}#tantangan" class="side-link">
                <span>⌘</span> Kuis & Tantangan
            </a>

            <a href="{{ route('game-zone') }}" class="side-link active">
                <span>✳</span> Game Zone
            </a>

            <a href="{{ route('dashboard') }}#target" class="side-link">
                <span>◎</span> Target & Refleksi
            </a>

            <a href="{{ route('dashboard') }}#leaderboard" class="side-link">
                <span>♛</span> Leaderboard
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-tip">
                <span>✦</span>
                <strong>Belajar sambil bermain.</strong>
                <p>Asah kemampuan coding melalui tantangan yang menyenangkan.</p>
            </div>

            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name ?? 'Student' }}</strong>
                    <small>Mahasiswa</small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button" title="Keluar">↗</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="game-main">
        <header class="game-topbar">
            <button type="button" id="menuButton" class="mobile-menu">☰</button>

            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Game Zone</strong>
            </div>

            <div class="topbar-user">
                <button type="button" id="soundToggle" class="sound-toggle" aria-pressed="true">♪ Suara</button>
                <span class="online-dot"></span>
                <span>Ruang bermain</span>
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="game-content">

            <!-- HERO -->
            <section class="game-hero">
                <div class="hero-copy">
                    <span class="eyebrow">WEBDEV LMS · GAME CENTER</span>
                    <h1>Ready, Set, <em>Code!</em></h1>
                    <p>
                        Istirahat sejenak dari membaca materi.
                        Kumpulkan poin, raih bintang, dan naikkan level coding-mu.
                    </p>
                    <a href="#gameCollection" class="hero-button">
                        Pilih permainan <span>↓</span>
                    </a>
                </div>

                <div class="hero-decoration">
                    <div class="hero-circle"></div>
                    <div class="hero-code-card">
                        <span>01</span>
                        <code id="typeCode"></code><i class="caret"></i>
                        <small>✦ GAME ON</small>
                    </div>
                    <span class="hero-floating hero-floating-one">&lt;/&gt;</span>
                    <span class="hero-floating hero-floating-two">{ }</span>
                    <span class="hero-star">✦</span>
                </div>
            </section>

            <!-- PLAYER + RINGKASAN -->
            <section class="player-card">
                <div class="player-lvl"><small>LVL</small><strong id="playerLevel">1</strong></div>
                <div class="player-info">
                    <strong id="playerRank">Newbie Coder</strong>
                    <small id="playerXpText">100 poin lagi ke level 2</small>
                    <div class="xp-bar"><span id="xpBar"></span></div>
                </div>
            </section>

            <section class="game-stats">
                <article class="game-stat">
                    <span class="stat-icon stat-points">✦</span>
                    <div>
                        <small>Total poin</small>
                        <strong id="zonePoints">0 <i>pts</i></strong>
                    </div>
                </article>

                <article class="game-stat">
                    <span class="stat-icon stat-games">♧</span>
                    <div>
                        <small>Game diselesaikan</small>
                        <strong id="zoneGames">0 <i>/ 3</i></strong>
                    </div>
                </article>

                <article class="game-stat">
                    <span class="stat-icon stat-stars">★</span>
                    <div>
                        <small>Total bintang</small>
                        <strong id="zoneStars">0 <i>★</i></strong>
                    </div>
                </article>
            </section>

            <!-- DAFTAR GAME -->
            <section class="game-collection" id="gameCollection">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">CHOOSE YOUR GAME</span>
                        <h2>Pilih permainanmu</h2>
                        <p>Tiap permainan punya tantangan dan cara bermain berbeda.</p>
                    </div>
                    <span class="game-count">3 permainan tersedia</span>
                </div>

                <div class="game-cards">

                    <article class="game-card html-game-card">
                        <div class="game-card-top">
                            <div class="game-illustration html-illustration"><span>&lt;/&gt;</span></div>
                            <span class="difficulty easy">PEMULA</span>
                        </div>

                        <div class="game-category">GAME 01 · HTML</div>
                        <h3>HTML Tag Hunt</h3>
                        <p>Susun tag HTML yang berantakan menjadi struktur halaman web yang benar.</p>

                        <div class="card-stars" id="htmlStars"></div>
                        <div class="card-info">
                            <span>▤ 5 level</span>
                            <span>✦ Maks. 100 pts</span>
                        </div>

                        <div class="game-card-footer">
                            <span id="htmlBest">Belum dimainkan</span>
                            <button type="button" data-play="html">Main sekarang →</button>
                        </div>
                    </article>

                    <article class="game-card css-game-card">
                        <div class="game-card-top">
                            <div class="game-illustration css-illustration"><span>Aa</span></div>
                            <span class="difficulty medium">MENENGAH</span>
                        </div>

                        <div class="game-category">GAME 02 · CSS</div>
                        <h3>CSS Style Match</h3>
                        <p>Atur warna, ukuran, dan bentuk komponen untuk mencocokkan desain target.</p>

                        <div class="card-stars" id="cssStars"></div>
                        <div class="card-info">
                            <span>▤ 5 level</span>
                            <span>✦ Maks. 100 pts</span>
                        </div>

                        <div class="game-card-footer">
                            <span id="cssBest">Belum dimainkan</span>
                            <button type="button" data-play="css">Main sekarang →</button>
                        </div>
                    </article>

                    <article class="game-card js-game-card">
                        <div class="game-card-top">
                            <div class="game-illustration js-illustration"><span>{ }</span></div>
                            <span class="difficulty medium">MENENGAH</span>
                        </div>

                        <div class="game-category">GAME 03 · JAVASCRIPT</div>
                        <h3>JavaScript Logic Quest</h3>
                        <p>Pecahkan teka-teki logika dan lewati setiap rintangan dengan pengetahuan JavaScript.</p>

                        <div class="card-stars" id="jsStars"></div>
                        <div class="card-info">
                            <span>▤ 5 level</span>
                            <span>✦ Maks. 100 pts</span>
                        </div>

                        <div class="game-card-footer">
                            <span id="jsBest">Belum dimainkan</span>
                            <button type="button" data-play="js">Main sekarang →</button>
                        </div>
                    </article>
                </div>
            </section>

            <!-- AREA PERMAINAN -->
            <section class="game-stage" id="gameStage" hidden>
                <div class="stage-topbar">
                    <button type="button" id="backToGames" class="back-button">← Semua permainan</button>
                    <span class="stage-game-name" id="stageGameName">GAME</span>
                </div>

                <div id="stageContent"></div>
            </section>

            <!-- TIPS -->
            <section class="game-tip-section">
                <div class="tip-symbol">✦</div>
                <div>
                    <strong>Tips bermain</strong>
                    <p>
                        Jawab benar berturut-turut untuk membangun combo. Pakai petunjuk
                        saat buntu (waktu berkurang 10 detik). Di game JavaScript, tekan angka 1–3 untuk memilih jawaban.
                    </p>
                </div>
            </section>

            <footer class="game-footer">
                <span>WebDev Learning Space</span>
                <span>Learn · Play · Grow <b>✦</b></span>
            </footer>
        </div>
    </main>
</div>

<canvas id="confetti"></canvas>
<div class="game-toast" id="gameToast" role="status" aria-live="polite"></div>

<script>
(() => {
    'use strict';

    const $ = id => document.getElementById(id);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const POINTS_KEY = 'webdev_lms_points';
    const STATS_KEY = 'webdev_lms_game_zone_stats';
    const MUTE_KEY = 'webdev_lms_muted';

    const gameNames = {
        html: 'HTML TAG HUNT',
        css: 'CSS STYLE MATCH',
        js: 'JAVASCRIPT LOGIC QUEST'
    };

    const ranks = ['Newbie Coder', 'Script Kid', 'Junior Dev', 'Code Ninja', 'Web Wizard'];

    /* =========================================================
       EFEK SUARA (Web Audio API, tanpa file audio)
    ========================================================= */
    let audioCtx = null;
    let muted = localStorage.getItem(MUTE_KEY) === '1';

    function ac() {
        if (!audioCtx) {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (Ctx) audioCtx = new Ctx();
        }
        if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume();
        return audioCtx;
    }

    function tone(freq, dur, type = 'sine', vol = 0.12, delay = 0, slide = 0) {
        if (muted) return;
        const c = ac();
        if (!c) return;

        const t = c.currentTime + delay;
        const osc = c.createOscillator();
        const gain = c.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, t);
        if (slide) osc.frequency.exponentialRampToValueAtTime(Math.max(40, freq + slide), t + dur);

        gain.gain.setValueAtTime(0.0001, t);
        gain.gain.exponentialRampToValueAtTime(vol, t + 0.01);
        gain.gain.exponentialRampToValueAtTime(0.0001, t + dur);

        osc.connect(gain);
        gain.connect(c.destination);
        osc.start(t);
        osc.stop(t + dur + 0.05);
    }

    const sfx = {
        click: () => tone(520, 0.07, 'triangle', 0.1),
        pick: () => tone(700, 0.08, 'square', 0.05),
        drop: () => { tone(300, 0.09, 'triangle', 0.14); tone(450, 0.08, 'triangle', 0.1, 0.06); },
        remove: () => tone(420, 0.12, 'triangle', 0.1, 0, -180),
        tick: () => tone(950, 0.04, 'square', 0.04),
        beep: () => tone(440, 0.16, 'square', 0.07),
        go: () => { tone(660, 0.1, 'square', 0.07); tone(990, 0.3, 'square', 0.07, 0.1); },
        power: () => [400, 600, 900].forEach((f, i) => tone(f, 0.12, 'sine', 0.12, i * 0.07)),
        correct: (streak = 1) => {
            const m = 1 + Math.min(streak, 6) * 0.06;
            [523, 659, 784].forEach((f, i) => tone(f * m, 0.18, 'triangle', 0.15, i * 0.09));
        },
        wrong: () => {
            tone(230, 0.25, 'sawtooth', 0.1, 0, -110);
            tone(170, 0.3, 'sawtooth', 0.09, 0.13, -70);
        },
        win: () => [523, 659, 784, 1047, 1319].forEach((f, i) => tone(f, 0.28, 'triangle', 0.15, i * 0.11)),
        lose: () => [392, 349, 311, 262].forEach((f, i) => tone(f, 0.3, 'sawtooth', 0.09, i * 0.18)),
        levelup: () => [659, 784, 988, 1319].forEach((f, i) => tone(f, 0.2, 'square', 0.07, i * 0.08))
    };

    function renderSoundButton() {
        const btn = $('soundToggle');
        btn.classList.toggle('off', muted);
        btn.setAttribute('aria-pressed', String(!muted));
        btn.textContent = muted ? '♪ Suara mati' : '♪ Suara';
    }

    /* =========================================================
       DATA LEVEL
    ========================================================= */
    const gameLevels = {
        html: [
            { title: 'Susun Struktur HTML', instruction: 'Susun tag berikut menjadi struktur dokumen HTML yang benar.', items: ['<html>', '<head>', '</head>', '<body>', '</body>', '</html>'] },
            { title: 'Buat Judul dan Paragraf', instruction: 'Susun elemen heading dan paragraf dengan urutan yang tepat.', items: ['<body>', '<h1>', '</h1>', '<p>', '</p>', '</body>'] },
            { title: 'Susun Daftar HTML', instruction: 'Buat daftar tidak berurutan menggunakan elemen yang tepat.', items: ['<ul>', '<li>', '</li>', '<li>', '</li>', '</ul>'] },
            { title: 'Buat Tautan', instruction: 'Susun tag anchor dengan atribut href dan penutupnya.', items: ['<a href="#">', 'Buka Materi', '</a>'] },
            { title: 'Buat Formulir', instruction: 'Susun elemen form sederhana dengan label, input, dan tombol.', items: ['<form>', '<label>', '</label>', '<input>', '<button>', '</form>'] }
        ],

        css: [
            { title: 'Warna Kartu', instruction: 'Atur desain agar sama dengan kartu target. Pilih warna latar, warna teks, dan sudut kartu.', target: { bg: '#FCE8EF', color: '#7D2543', radius: '14px' } },
            { title: 'Kartu Lavender', instruction: 'Cocokkan warna dan bentuk kartu dengan desain target.', target: { bg: '#EEE8FC', color: '#654A9A', radius: '22px' } },
            { title: 'Kartu Minimalis', instruction: 'Buat kartu minimalis dengan warna terang dan sudut kecil.', target: { bg: '#F3F3F3', color: '#333333', radius: '8px' } },
            { title: 'Kartu Peach', instruction: 'Cocokkan kartu dengan kombinasi warna peach dan cokelat.', target: { bg: '#FFF0DD', color: '#89512C', radius: '18px' } },
            { title: 'Kartu Ungu', instruction: 'Bentuk kartu terakhir menggunakan warna ungu dan sudut melengkung.', target: { bg: '#E9E4FF', color: '#503C91', radius: '28px' } }
        ],

        js: [
            { title: 'Tebak Hasil Penjumlahan', story: 'Gerbang pertama terkunci. Pecahkan hasil perhitungan untuk membukanya!', question: 'Apa hasil dari kode berikut?', code: 'console.log(4 + 3);', options: ['43', '7', '12'], answer: '7', explanation: 'Operator + menjumlahkan angka 4 dan 3 sehingga hasilnya 7.' },
            { title: 'Periksa Kondisi', story: 'Kamu menemukan gerbang dengan pemeriksaan nilai. Tentukan output yang tepat!', question: 'Apa yang ditampilkan oleh kode berikut?', code: 'let nilai = 85;\n\nif (nilai >= 80) {\n  console.log("Lolos");\n} else {\n  console.log("Ulang");\n}', options: ['Lolos', 'Ulang', 'Tidak ada output'], answer: 'Lolos', explanation: 'Nilai 85 memenuhi kondisi nilai >= 80 sehingga blok if dijalankan.' },
            { title: 'Ikuti Perulangan', story: 'Untuk membuka pintu berikutnya, hitung berapa kali perulangan berjalan.', question: 'Berapa kali teks "Hi" ditampilkan?', code: 'for (let i = 0; i < 3; i++) {\n  console.log("Hi");\n}', options: ['2 kali', '3 kali', '4 kali'], answer: '3 kali', explanation: 'Perulangan berjalan untuk i bernilai 0, 1, dan 2. Jadi, perulangan berlangsung tiga kali.' },
            { title: 'Kenali Array', story: 'Temukan nilai yang tersembunyi di dalam array untuk mendapatkan kunci.', question: 'Apa hasil dari kode berikut?', code: 'const buah = ["Apel", "Jeruk", "Mangga"];\nconsole.log(buah[1]);', options: ['Apel', 'Jeruk', 'Mangga'], answer: 'Jeruk', explanation: 'Indeks array dimulai dari 0. Indeks 1 menunjuk elemen kedua, yaitu Jeruk.' },
            { title: 'Panggil Fungsi', story: 'Tantangan terakhir! Tentukan nilai yang dikembalikan oleh fungsi.', question: 'Apa hasil dari kode berikut?', code: 'function kali(a, b) {\n  return a * b;\n}\n\nconsole.log(kali(3, 4));', options: ['7', '12', '34'], answer: '12', explanation: 'Fungsi menerima nilai 3 dan 4, lalu mengalikannya sehingga menghasilkan 12.' }
        ]
    };

    const cssChoices = {
        bg: [['#FCE8EF', 'Merah muda'], ['#EEE8FC', 'Lavender'], ['#F3F3F3', 'Abu-abu'], ['#FFF0DD', 'Peach'], ['#E9E4FF', 'Ungu muda']],
        color: [['#7D2543', 'Marun'], ['#654A9A', 'Ungu'], ['#333333', 'Hitam'], ['#89512C', 'Cokelat'], ['#503C91', 'Ungu tua']],
        radius: [['8px', '8 px'], ['14px', '14 px'], ['18px', '18 px'], ['22px', '22 px'], ['28px', '28 px']]
    };

    const cssPropNames = { bg: 'Background', color: 'Warna teks', radius: 'Border radius' };

    /* =========================================================
       STATE
    ========================================================= */
    let activeGame = null;
    let currentLevel = 0;
    let lives = 3;
    let timeLeft = 120;
    let score = 0;
    let streak = 0;
    let timer = null;
    let cdTimer = null;
    let htmlTokens = [];
    let htmlSlots = [];
    let selectedToken = null;
    let cssSelection = { bg: '', color: '', radius: '' };
    let gameFinished = false;
    let locked = false;
    let counting = false;
    let hintUsed = false;
    let toastTimer = null;
    let gameStartedAt = null;

    /* =========================================================
       UTIL
    ========================================================= */
    function escapeText(text) {
        return String(text).replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
    }

    function loadStats() {
        try {
            const result = JSON.parse(localStorage.getItem(STATS_KEY) || '{}');
            return { best: result.best || {}, stars: result.stars || {}, played: result.played || [] };
        } catch (error) {
            return { best: {}, stars: {}, played: [] };
        }
    }

    function saveStats(stats) {
        localStorage.setItem(STATS_KEY, JSON.stringify(stats));
    }

    function getPoints() {
        const value = Number(localStorage.getItem(POINTS_KEY) || 0);
        return Number.isFinite(value) && value > 0 ? value : 0;
    }

    function showToast(message) {
        const toast = $('gameToast');
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2500);
    }

    function shuffle(items) {
        const result = [...items];
        for (let i = result.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [result[i], result[j]] = [result[j], result[i]];
        }
        return result;
    }

    function formatTime(seconds) {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }

    function starsHtml(count, cls) {
        let out = '';
        for (let i = 0; i < 3; i++) {
            out += i < count
                ? '<span style="animation-delay:' + (i * 0.25) + 's">★</span>'
                : '<span class="dim">★</span>';
        }
        return '<div class="' + cls + '">' + out + '</div>';
    }

    function popAt(text, el) {
        const target = el || $('stageContent');
        const rect = target.getBoundingClientRect();
        const pop = document.createElement('div');
        pop.className = 'float-pop';
        pop.textContent = text;
        pop.style.left = (rect.left + rect.width / 2 - 30) + 'px';
        pop.style.top = (rect.top + Math.min(rect.height / 2, 200)) + 'px';
        document.body.appendChild(pop);
        setTimeout(() => pop.remove(), 1000);
    }

    function shakeStage() {
        const stage = $('gameStage');
        stage.classList.remove('shake', 'flash-bad');
        void stage.offsetWidth;
        stage.classList.add('shake', 'flash-bad');
        setTimeout(() => stage.classList.remove('shake', 'flash-bad'), 500);
    }

    /* =========================================================
       CONFETTI
    ========================================================= */
    const cv = $('confetti');
    const cx = cv.getContext('2d');
    let parts = [];
    let raf = null;

    function sizeCanvas() {
        cv.width = window.innerWidth;
        cv.height = window.innerHeight;
    }

    function confetti(count, x, y) {
        if (reduced) return;
        sizeCanvas();
        const colors = ['#7d2543', '#c85b7b', '#e8a3b9', '#f8eaf0', '#e0a73a'];

        for (let i = 0; i < count; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 4 + Math.random() * 7;
            parts.push({
                x: x ?? window.innerWidth / 2,
                y: y ?? window.innerHeight / 3,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 4,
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

    /* =========================================================
       STATISTIK & PLAYER
    ========================================================= */
    function updateStats() {
        const stats = loadStats();
        const points = getPoints();
        const totalStars = Object.values(stats.stars).reduce((sum, v) => sum + Number(v || 0), 0);

        $('zonePoints').innerHTML = points + ' <i>pts</i>';
        $('zoneGames').innerHTML = stats.played.length + ' <i>/ 3</i>';
        $('zoneStars').innerHTML = totalStars + ' <i>★</i>';

        ['html', 'css', 'js'].forEach(game => {
            $(game + 'Best').textContent = stats.best[game] !== undefined
                ? 'Skor terbaik: ' + stats.best[game] + '/100'
                : 'Belum dimainkan';

            const got = Number(stats.stars[game] || 0);
            $(game + 'Stars').innerHTML = [0, 1, 2].map(i =>
                i < got ? '★' : '<span class="dim">★</span>'
            ).join('');
        });

        const level = Math.floor(points / 100) + 1;
        const into = points % 100;

        $('playerLevel').textContent = level;
        $('playerRank').textContent = ranks[Math.min(level - 1, ranks.length - 1)];
        $('playerXpText').textContent = (100 - into) + ' poin lagi ke level ' + (level + 1);
        $('xpBar').style.width = into + '%';
    }

    /* =========================================================
       ALUR GAME
    ========================================================= */
    function startGame(game) {
        if (!gameLevels[game]) return;

        stopTimer();
        stopCountdown();

        activeGame = game;
        currentLevel = 0;
        lives = 3;
        timeLeft = 120;
        score = 0;
        streak = 0;
        gameFinished = false;
        locked = false;
        gameStartedAt = Date.now();

        $('gameCollection').hidden = true;
        $('gameStage').hidden = false;
        $('stageGameName').textContent = gameNames[game];

        window.scrollTo({ top: 0, behavior: 'smooth' });

        if (game === 'html') prepareHtmlPuzzle();
        resetLevelState();
        renderGame();

        runCountdown(startTimer);
    }

    function resetLevelState() {
        hintUsed = false;
        locked = false;
        cssSelection = { bg: '', color: '', radius: '' };
    }

    function runCountdown(done) {
        counting = true;

        const box = document.createElement('div');
        box.className = 'countdown';
        $('stageContent').appendChild(box);

        const seq = ['3', '2', '1', 'GO!'];
        let i = 0;

        const step = () => {
            if (i >= seq.length) {
                box.remove();
                counting = false;
                done();
                return;
            }

            box.innerHTML = '<div><b>' + seq[i] + '</b><small>' +
                (i === 0 ? 'BERSIAPLAH' : i === 3 ? 'MULAI!' : '') + '</small></div>';

            if (i === 3) sfx.go(); else sfx.beep();

            i++;
            cdTimer = setTimeout(step, i === 4 ? 500 : 750);
        };

        step();
    }

    function stopCountdown() {
        if (cdTimer) clearTimeout(cdTimer);
        cdTimer = null;
        counting = false;
    }

    function stopTimer() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    function startTimer() {
        stopTimer();

        timer = setInterval(() => {
            if (gameFinished || counting) return;

            timeLeft = Math.max(0, timeLeft - 1);

            const display = $('gameTimer');
            if (display) {
                display.textContent = formatTime(timeLeft);
                display.parentElement.classList.toggle('low', timeLeft <= 20);
            }

            if (timeLeft <= 10 && timeLeft > 0) sfx.tick();
            if (timeLeft <= 0) finishGame(true);
        }, 1000);
    }

    function hudHtml() {
        const lost = 3 - lives;
        const lifeHtml = '♥ '.repeat(lives) + '<span class="lost">' + '♥ '.repeat(lost) + '</span>';
        let segs = '';

        for (let i = 0; i < 5; i++) {
            segs += '<span class="' + (i < currentLevel ? 'done' : i === currentLevel ? 'now' : '') + '"></span>';
        }

        return `
            <div class="hud">
                <div class="status-item"><small>LEVEL</small><strong>${Math.min(currentLevel + 1, 5)}/5</strong></div>
                <div class="status-item"><small>SKOR</small><strong>${score}</strong></div>
                <div class="status-item timer ${timeLeft <= 20 ? 'low' : ''}"><small>WAKTU</small><strong id="gameTimer">${formatTime(timeLeft)}</strong></div>
                <div class="status-item"><small>KESEMPATAN</small><strong class="lives">${lifeHtml}</strong></div>
                <div class="status-item combo ${streak >= 2 ? 'hot' : ''}"><small>COMBO</small><strong>x${streak}${streak >= 2 ? ' ✦' : ''}</strong></div>
            </div>
            <div class="level-progress">${segs}</div>`;
    }

    function updateHud() {
        const wrap = $('hudWrap');
        if (wrap) wrap.innerHTML = hudHtml();
    }

    function renderGame() {
        if (!activeGame || gameFinished) return;

        const levelData = gameLevels[activeGame][currentLevel];

        if (!levelData) {
            finishGame(false);
            return;
        }

        let body = '';
        if (activeGame === 'html') body = renderHtmlGame(levelData);
        if (activeGame === 'css') body = renderCssGame(levelData);
        if (activeGame === 'js') body = renderJsGame(levelData);

        $('stageContent').innerHTML = `
            <div id="hudWrap">${hudHtml()}</div>
            <div class="game-play-panel">${body}</div>`;

        if (activeGame === 'css') updateCssPreview();
    }

    function hintButton(label) {
        return `<div class="power-row">
            <button type="button" class="power-btn" id="hintBtn" data-hint ${hintUsed ? 'disabled' : ''}>✦ ${label} (−10 detik)</button>
        </div>`;
    }

    function useHint() {
        if (locked || counting || gameFinished || hintUsed) return;

        let used = false;

        if (activeGame === 'html') used = hintHtml();
        if (activeGame === 'css') used = hintCss();
        if (activeGame === 'js') used = hintJs();

        if (!used) return;

        hintUsed = true;
        sfx.power();
        timeLeft = Math.max(1, timeLeft - 10);
        showToast('Petunjuk dipakai. Waktu berkurang 10 detik.');
        updateHud();

        const btn = $('hintBtn');
        if (btn) btn.disabled = true;
    }

    /* =========================================================
       HTML TAG HUNT
    ========================================================= */
    function prepareHtmlPuzzle() {
        const items = gameLevels.html[currentLevel].items;
        htmlSlots = Array(items.length).fill(null);
        htmlTokens = shuffle(items.map((text, index) => ({ id: index, text })));
        selectedToken = null;
    }

    function slotsMarkup(marks) {
        return htmlSlots.map((tokenId, index) => {
            const token = tokenId === null ? null : htmlTokens.find(item => item.id === tokenId);
            const mark = marks ? marks[index] : '';

            return `<button type="button"
                class="html-slot ${token ? 'slot-filled' : ''} ${mark} ${selectedToken !== null ? 'can-drop' : ''}"
                data-slot="${index}">${token ? escapeText(token.text) : 'Slot ' + (index + 1)}</button>`;
        }).join('');
    }

    function tokensMarkup() {
        return htmlTokens.map(token => {
            const used = htmlSlots.includes(token.id);

            return `<button type="button"
                class="html-token ${used ? 'token-used' : ''} ${selectedToken === token.id ? 'token-selected' : ''}"
                draggable="${!used}" data-token="${token.id}" ${used ? 'disabled' : ''}>${escapeText(token.text)}</button>`;
        }).join('');
    }

    function renderHtmlGame(level) {
        return `
            <div class="game-instruction">
                <span class="game-large-icon html-illustration">&lt;/&gt;</span>
                <div>
                    <span class="eyebrow">HTML TAG HUNT</span>
                    <h2>${level.title}</h2>
                    <p>${level.instruction}</p>
                </div>
            </div>
            ${hintButton('Petunjuk')}

            <div class="puzzle-area">
                <div class="puzzle-heading">
                    <strong>Susun struktur HTML</strong>
                    <small>Seret tag ke kotak, atau klik tag lalu klik kotaknya. Klik kotak terisi untuk mengosongkan.</small>
                </div>

                <div class="html-slots" id="htmlSlots">${slotsMarkup()}</div>

                <div class="token-heading">Pilih potongan tag</div>
                <div class="html-token-list" id="htmlTokens">${tokensMarkup()}</div>

                <div class="game-feedback" id="puzzleFeedback" hidden></div>

                <div class="game-action-row">
                    <button type="button" class="secondary-game-button" id="resetPuzzle">↻ Ulang susunan</button>
                    <button type="button" class="primary-game-button" id="checkPuzzle">Periksa jawaban →</button>
                </div>
            </div>`;
    }

    function refreshHtmlPuzzle(marks) {
        $('htmlSlots').innerHTML = slotsMarkup(marks);
        $('htmlTokens').innerHTML = tokensMarkup();
    }

    function popSlot(index) {
        const el = document.querySelector('[data-slot="' + index + '"]');
        if (el) el.classList.add('pop');
    }

    function selectHtmlToken(id) {
        selectedToken = selectedToken === Number(id) ? null : Number(id);
        sfx.pick();
        refreshHtmlPuzzle();
    }

    function putHtmlToken(slotIndex, tokenId) {
        slotIndex = Number(slotIndex);
        tokenId = Number(tokenId);

        if (!Number.isInteger(slotIndex) || !Number.isInteger(tokenId)) return;
        if (slotIndex < 0 || slotIndex >= htmlSlots.length) return;

        const old = htmlSlots.indexOf(tokenId);
        if (old !== -1) htmlSlots[old] = null;

        htmlSlots[slotIndex] = tokenId;
        selectedToken = null;

        sfx.drop();
        refreshHtmlPuzzle();
        popSlot(slotIndex);
    }

    function clearHtmlSlot(slotIndex) {
        slotIndex = Number(slotIndex);
        if (htmlSlots[slotIndex] === null) return;

        htmlSlots[slotIndex] = null;
        sfx.remove();
        refreshHtmlPuzzle();
    }

    function hintHtml() {
        const correct = gameLevels.html[currentLevel].items;

        htmlSlots = htmlSlots.map((tokenId, i) =>
            tokenId !== null && htmlTokens.find(t => t.id === tokenId).text === correct[i] ? tokenId : null
        );

        const i = htmlSlots.findIndex(s => s === null);
        if (i < 0) return false;

        const token = htmlTokens.find(t => t.text === correct[i] && !htmlSlots.includes(t.id));
        if (!token) return false;

        htmlSlots[i] = token.id;
        selectedToken = null;
        refreshHtmlPuzzle();
        popSlot(i);
        return true;
    }

    function checkHtmlPuzzle() {
        if (locked || counting) return;

        const correct = gameLevels.html[currentLevel].items;

        if (!htmlSlots.every(item => item !== null)) {
            showToast('Isi semua kotak sebelum memeriksa jawaban.');
            sfx.beep();
            return;
        }

        const answer = htmlSlots.map(tokenId => htmlTokens.find(item => item.id === tokenId).text);
        const marks = answer.map((text, i) => text === correct[i] ? 'good' : 'bad');
        const right = marks.filter(m => m === 'good').length;

        refreshHtmlPuzzle(marks);

        const feedback = $('puzzleFeedback');
        feedback.hidden = false;

        if (right === correct.length) {
            feedback.className = 'game-feedback feedback-success';
            feedback.textContent = 'Susunan benar! Semua elemen sudah berada di urutan yang tepat.';
            completeLevel('Susunan HTML berhasil!');
        } else {
            feedback.className = 'game-feedback feedback-error';
            feedback.textContent = right + ' dari ' + correct.length + ' tag sudah di posisi benar (hijau). Perbaiki yang merah.';
            loseLife('Urutan belum tepat. Perhatikan lagi tag pembuka dan penutup.');

            setTimeout(() => {
                if (!gameFinished && activeGame === 'html' && $('htmlSlots')) refreshHtmlPuzzle();
            }, 1400);
        }
    }

    /* =========================================================
       CSS STYLE MATCH
    ========================================================= */
    function chipsMarkup(prop) {
        return cssChoices[prop].map(item => {
            const [val, label] = item;
            let style = '';
            let text = '';

            if (prop === 'bg') style = 'background:' + val + ';';
            if (prop === 'color') { style = 'color:' + val + ';'; text = 'Aa'; }
            if (prop === 'radius') text = label;

            return `<button type="button" class="chip ${cssSelection[prop] === val ? 'sel' : ''}"
                data-prop="${prop}" data-val="${val}" title="${label}" aria-label="${label}"
                style="${style}">${text}</button>`;
        }).join('');
    }

    function renderCssGame(level) {
        return `
            <div class="game-instruction">
                <span class="game-large-icon css-illustration">Aa</span>
                <div>
                    <span class="eyebrow">CSS STYLE MATCH</span>
                    <h2>${level.title}</h2>
                    <p>${level.instruction}</p>
                </div>
            </div>
            ${hintButton('Petunjuk')}

            <div class="css-match-area">
                <div class="css-preview-column">
                    <span class="preview-label">TARGET DESIGN</span>
                    <span class="preview-label">LIVE PREVIEW</span>

                    <div class="style-preview"
                        style="background:${level.target.bg};color:${level.target.color};border-radius:${level.target.radius};">
                        <span>WEBDEV</span>
                        <strong>Learn &amp; Grow</strong>
                        <small>Target tampilanmu</small>
                    </div>

                    <div class="style-preview" id="cssLivePreview">
                        <span>WEBDEV</span>
                        <strong>Learn &amp; Grow</strong>
                        <small>Hasil pilihanmu</small>
                    </div>
                </div>

                <div class="css-controls">
                    <strong>Atur properti CSS</strong>
                    <p>Klik pilihan di bawah dan lihat live preview berubah.</p>

                    <div class="css-field"><span>Background color</span><div class="chip-row" id="chipsBg">${chipsMarkup('bg')}</div></div>
                    <div class="css-field"><span>Text color</span><div class="chip-row" id="chipsColor">${chipsMarkup('color')}</div></div>
                    <div class="css-field"><span>Border radius</span><div class="chip-row" id="chipsRadius">${chipsMarkup('radius')}</div></div>

                    <div class="game-feedback" id="cssFeedback" hidden></div>

                    <button type="button" class="primary-game-button full-button" id="checkCssButton">Cocokkan desain →</button>
                </div>
            </div>`;
    }

    function updateCssPreview() {
        const preview = $('cssLivePreview');
        if (!preview) return;

        preview.style.background = cssSelection.bg || '#fffafb';
        preview.style.color = cssSelection.color || '#4b3540';
        preview.style.borderRadius = cssSelection.radius || '12px';

        document.querySelectorAll('.chip').forEach(chip => {
            chip.classList.toggle('sel', cssSelection[chip.dataset.prop] === chip.dataset.val);
        });
    }

    function hintCss() {
        const target = gameLevels.css[currentLevel].target;
        const prop = ['bg', 'color', 'radius'].find(p => cssSelection[p] !== target[p]);
        if (!prop) return false;

        const chip = document.querySelector('.chip[data-prop="' + prop + '"][data-val="' + target[prop] + '"]');
        if (chip) chip.classList.add('hint');

        showToast('Coba perhatikan bagian ' + cssPropNames[prop] + '.');
        return true;
    }

    function checkCssMatch() {
        if (locked || counting) return;

        const target = gameLevels.css[currentLevel].target;

        if (!cssSelection.bg || !cssSelection.color || !cssSelection.radius) {
            showToast('Pilih semua properti CSS terlebih dahulu.');
            sfx.beep();
            return;
        }

        const results = ['bg', 'color', 'radius'].map(p => ({ p, ok: cssSelection[p] === target[p] }));
        const feedback = $('cssFeedback');
        feedback.hidden = false;
        feedback.textContent = results.map(r => cssPropNames[r.p] + ' ' + (r.ok ? '✓' : '✗')).join('  ·  ');

        if (results.every(r => r.ok)) {
            feedback.className = 'game-feedback feedback-success';
            $('cssLivePreview').classList.add('matched');
            completeLevel('Desain berhasil dicocokkan!');
        } else {
            feedback.className = 'game-feedback feedback-error';
            loseLife('Desain belum sama. Bandingkan lagi dengan target.');
        }
    }

    /* =========================================================
       JAVASCRIPT LOGIC QUEST
    ========================================================= */
    function renderJsGame(level) {
        return `
            <div class="game-instruction">
                <span class="game-large-icon js-illustration">{ }</span>
                <div>
                    <span class="eyebrow">JAVASCRIPT LOGIC QUEST</span>
                    <h2>${level.title}</h2>
                    <p>${level.story}</p>
                </div>
            </div>
            ${hintButton('Hapus 1 jawaban salah')}

            <div class="quest-area">
                <div class="quest-scene">
                    <div class="quest-path">
                        <div class="quest-player">♟</div>
                        <div class="quest-gate">▥</div>
                    </div>
                    <span class="quest-scene-label">CODE ADVENTURE</span>
                </div>

                <div class="quest-question">
                    <span class="eyebrow">PUZZLE LEVEL ${currentLevel + 1}</span>
                    <h3>${level.question}</h3>
                    <pre class="quest-code"><code>${escapeText(level.code)}</code></pre>

                    <div class="quest-options">
                        ${level.options.map((option, index) => `
                            <button type="button" class="quest-option" data-js-option="${index}">
                                <span>${String.fromCharCode(65 + index)}</span>${escapeText(option)}
                            </button>`).join('')}
                    </div>

                    <div class="game-feedback" id="questFeedback" hidden></div>
                </div>
            </div>`;
    }

    function hintJs() {
        const level = gameLevels.js[currentLevel];
        const candidates = [...document.querySelectorAll('[data-js-option]')].filter(btn =>
            !btn.disabled && level.options[Number(btn.dataset.jsOption)] !== level.answer
        );

        if (candidates.length < 2) return false;

        const pick = candidates[Math.floor(Math.random() * candidates.length)];
        pick.disabled = true;
        pick.classList.add('removed');
        return true;
    }

    function answerJs(index) {
        if (locked || counting || gameFinished) return;

        const level = gameLevels.js[currentLevel];
        const selected = level.options[index];
        const button = document.querySelector('[data-js-option="' + index + '"]');
        const feedback = $('questFeedback');
        const scene = document.querySelector('.quest-scene');

        if (!button || button.disabled) return;

        feedback.hidden = false;

        if (selected === level.answer) {
            locked = true;

            document.querySelectorAll('[data-js-option]').forEach(b => { b.disabled = true; });
            button.classList.add('answer-correct');

            feedback.className = 'game-feedback feedback-success';
            feedback.textContent = 'Benar! ' + level.explanation;

            scene.classList.add('win');
            completeLevel('Gerbang berhasil dibuka!', 1600);
        } else {
            button.disabled = true;
            button.classList.add('answer-wrong');

            scene.classList.remove('lose');
            void scene.offsetWidth;
            scene.classList.add('lose');

            feedback.className = 'game-feedback feedback-error';
            feedback.textContent = 'Belum tepat. Coba pilihan lain!';

            loseLife('Jawaban belum tepat.');
        }
    }

    /* =========================================================
       LEVEL, SKOR, NYAWA
    ========================================================= */
    function completeLevel(title, delay = 1000) {
        if (gameFinished) return;

        locked = true;
        score += 20;
        streak++;

        sfx.correct(streak);
        popAt('+20');
        showToast('+20 poin! ' + title + (streak >= 2 ? ' Combo x' + streak + '!' : ''));
        updateHud();

        const rect = $('stageContent').getBoundingClientRect();
        confetti(streak >= 3 ? 50 : 25, rect.left + rect.width / 2, rect.top + 120);

        setTimeout(() => {
            if (gameFinished) return;

            currentLevel++;

            if (currentLevel >= 5) {
                finishGame(false);
                return;
            }

            if (activeGame === 'html') prepareHtmlPuzzle();
            resetLevelState();
            renderGame();
        }, delay);
    }

    function loseLife(message) {
        if (gameFinished) return;

        lives = Math.max(0, lives - 1);
        streak = 0;

        sfx.wrong();
        shakeStage();
        showToast(message);
        updateHud();

        if (lives <= 0) {
            locked = true;
            setTimeout(() => finishGame(false), 900);
        }
    }

    async function saveGameResult() {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const duration = gameStartedAt
        ? Math.floor((Date.now() - gameStartedAt) / 1000)
        : 0;

    try {
        const response = await fetch('/game-results', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                game_key: activeGame,
                score: score,
                total_questions: 5,
                correct_answers: Math.floor(score / 20),
                duration_seconds: duration
            })
        });

        const data = await response.json();

        if (!response.ok) {
            console.error('Gagal menyimpan hasil game:', data);
            showToast('Hasil game gagal disimpan ke database.');
            return;
        }

        console.log('Hasil game berhasil disimpan:', data);

    } catch (error) {
        console.error('Kesalahan menyimpan hasil game:', error);
        showToast('Tidak dapat terhubung ke server.');
    }
}

    function finishGame(timeUp) {
        if (gameFinished) return;

        gameFinished = true;
        stopTimer();
        stopCountdown();

        saveGameResult();

        const stats = loadStats();
        const previousBest = Number(stats.best[activeGame] || 0);
        const bestScore = Math.max(previousBest, score);
        const earnedPoints = Math.max(0, bestScore - previousBest);

        const stars = score >= 80 ? 3 : score >= 40 ? 2 : score > 0 ? 1 : 0;
        const previousStars = Number(stats.stars[activeGame] || 0);

        stats.best[activeGame] = bestScore;
        stats.stars[activeGame] = Math.max(previousStars, stars);

        if (!stats.played.includes(activeGame)) stats.played.push(activeGame);

        saveStats(stats);

        const levelBefore = Math.floor(getPoints() / 100) + 1;

        if (earnedPoints > 0) {
            localStorage.setItem(POINTS_KEY, String(getPoints() + earnedPoints));
        }

        const levelAfter = Math.floor(getPoints() / 100) + 1;
        const completed = currentLevel >= 5;

        $('stageContent').innerHTML = `
            <div class="result-panel">
                <div class="result-icon">${completed ? '🏆' : '✦'}</div>
                <span class="eyebrow">${completed ? 'MISSION COMPLETED' : 'GAME OVER'}</span>
                <h2>${completed ? 'Hebat! Tantangan selesai.' : 'Permainan berakhir!'}</h2>
                <p>${timeUp
                    ? 'Waktu permainanmu sudah habis.'
                    : completed
                        ? 'Kamu berhasil menyelesaikan semua level.'
                        : 'Kesempatan bermainmu sudah habis.'}</p>

                ${starsHtml(stars, 'result-stars')}

                <div class="result-score-grid">
                    <div><small>Skor permainan</small><strong>${score}</strong></div>
                    <div><small>Level selesai</small><strong>${currentLevel}/5</strong></div>
                    <div><small>Skor terbaik</small><strong>${bestScore}</strong></div>
                </div>

                <p class="result-reward">${earnedPoints > 0
                    ? 'Kamu mendapatkan ' + earnedPoints + ' poin baru!'
                    : 'Tidak ada poin tambahan karena skor terbaikmu tidak meningkat.'}</p>

                <div class="result-actions">
                    <button type="button" class="secondary-game-button" id="retryGame">↻ Main lagi</button>
                    <button type="button" class="primary-game-button" id="finishBack">Kembali ke Game Zone →</button>
                </div>
            </div>`;

        if (completed) {
            sfx.win();
            const rect = $('stageContent').getBoundingClientRect();
            confetti(140, rect.left + rect.width / 2, rect.top + 100);
        } else {
            sfx.lose();
        }

        if (levelAfter > levelBefore) {
            setTimeout(() => {
                sfx.levelup();
                showToast('Level up! Sekarang kamu level ' + levelAfter + '.');
                confetti(80);
            }, 900);
        }

        updateStats();
    }

    function returnToGames() {
        stopTimer();
        stopCountdown();
        activeGame = null;
        gameFinished = false;
        locked = false;

        $('gameStage').hidden = true;
        $('gameCollection').hidden = false;

        updateStats();
        window.scrollTo({ top: $('gameCollection').offsetTop - 30, behavior: 'smooth' });
    }

    /* =========================================================
       EVENT HANDLERS
    ========================================================= */
    document.querySelectorAll('[data-play]').forEach(button => {
        button.addEventListener('click', () => startGame(button.dataset.play));
    });

    $('backToGames').addEventListener('click', returnToGames);

    $('soundToggle').addEventListener('click', () => {
        muted = !muted;
        localStorage.setItem(MUTE_KEY, muted ? '1' : '0');
        renderSoundButton();
        if (!muted) sfx.click();
    });

    $('stageContent').addEventListener('click', event => {
        const target = event.target;

        if (target.closest('#hintBtn')) { useHint(); return; }

        if (target.closest('#resetPuzzle')) {
            if (locked || counting) return;
            sfx.remove();
            prepareHtmlPuzzle();
            renderGame();
            return;
        }

        if (target.closest('#checkPuzzle')) { checkHtmlPuzzle(); return; }
        if (target.closest('#checkCssButton')) { checkCssMatch(); return; }
        if (target.closest('#retryGame')) { startGame(activeGame); return; }
        if (target.closest('#finishBack')) { returnToGames(); return; }

        if (locked || counting || gameFinished) return;

        const chip = target.closest('.chip');
        if (chip && activeGame === 'css') {
            cssSelection[chip.dataset.prop] = chip.dataset.val;
            chip.classList.remove('hint');
            sfx.click();
            updateCssPreview();
            return;
        }

        const token = target.closest('[data-token]');
        if (token && !token.disabled && activeGame === 'html') {
            selectHtmlToken(token.dataset.token);
            return;
        }

        const slot = target.closest('[data-slot]');
        if (slot && activeGame === 'html') {
            if (selectedToken !== null) putHtmlToken(slot.dataset.slot, selectedToken);
            else clearHtmlSlot(slot.dataset.slot);
            return;
        }

        const jsAnswer = target.closest('[data-js-option]');
        if (jsAnswer && activeGame === 'js' && !jsAnswer.disabled) {
            answerJs(Number(jsAnswer.dataset.jsOption));
        }
    });

    $('stageContent').addEventListener('dragstart', event => {
        const token = event.target.closest('[data-token]');

        if (token && !token.disabled && !locked && !counting) {
            event.dataTransfer.setData('text/plain', token.dataset.token);
            event.dataTransfer.effectAllowed = 'move';
            sfx.pick();
        }
    });

    $('stageContent').addEventListener('dragover', event => {
        const slot = event.target.closest('[data-slot]');

        if (slot) {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            slot.classList.add('drag-over');
        }
    });

    $('stageContent').addEventListener('dragleave', event => {
        const slot = event.target.closest('[data-slot]');
        if (slot) slot.classList.remove('drag-over');
    });

    $('stageContent').addEventListener('drop', event => {
        const slot = event.target.closest('[data-slot]');

        if (!slot || activeGame !== 'html' || locked || counting) return;

        event.preventDefault();
        const tokenId = event.dataTransfer.getData('text/plain');

        if (tokenId !== '') putHtmlToken(slot.dataset.slot, tokenId);
    });

    document.addEventListener('keydown', event => {
        if (activeGame !== 'js' || locked || counting || gameFinished) return;

        const map = { '1': 0, '2': 1, '3': 2, a: 0, b: 1, c: 2 };
        const index = map[event.key.toLowerCase()];

        if (index !== undefined) answerJs(index);
    });

    $('menuButton').addEventListener('click', () => {
        $('gameSidebar').classList.toggle('sidebar-open');
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('#stageContent') && event.target.closest('button, a.side-link, a.hero-button')) {
            sfx.click();
        }

        if (
            window.innerWidth <= 850 &&
            !event.target.closest('#gameSidebar') &&
            !event.target.closest('#menuButton')
        ) {
            $('gameSidebar').classList.remove('sidebar-open');
        }
    });

    document.addEventListener('pointerdown', () => { if (!muted) ac(); }, { once: true });
    window.addEventListener('resize', sizeCanvas);

    /* =========================================================
       HERO: efek mengetik
    ========================================================= */
    const snippets = [
        'function play() {\n  learn();\n  practice();\n}',
        '<h1>Ready, Set,\n  Code!</h1>',
        '.game {\n  color: maroon;\n  border-radius: 14px;\n}'
    ];
    let snippetIndex = 0;
    let charIndex = 0;

    function typeLoop() {
        const el = $('typeCode');
        const text = snippets[snippetIndex];

        if (charIndex <= text.length) {
            el.textContent = text.slice(0, charIndex++);
            setTimeout(typeLoop, 55);
        } else {
            setTimeout(() => {
                snippetIndex = (snippetIndex + 1) % snippets.length;
                charIndex = 0;
                typeLoop();
            }, 1800);
        }
    }

    renderSoundButton();
    sizeCanvas();
    updateStats();
    typeLoop();
})();
</script>

<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>

</body>
</html>