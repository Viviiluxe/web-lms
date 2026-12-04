@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Pengguna';
    $initial = mb_strtoupper(mb_substr($userName, 0, 1));
    $firstName = preg_split('/\s+/', trim($userName))[0] ?? $userName;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | WebDev LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ @filemtime(public_path('css/dashboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">
</head>

<body data-user="{{ auth()->id() }}"
    data-name="{{ auth()->user()->name }}"
    data-db-points="{{ $totalPoints ?? 0 }}"
    data-db-kuis="{{ $dbKuis ?? 0 }}"
    data-db-tantangan="{{ $dbTantangan ?? 0 }}"
    data-db-target-total="{{ $targetTotal ?? 0 }}"
    data-db-target-completed="{{ $targetCompleted ?? 0 }}"
    data-db-games="{{ $totalGames ?? 0 }}"
    data-db-streak="{{ $streak ?? 0 }}">

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-icon">&lt;/&gt;</span>
            <span>WebDev <b>LMS</b></span>
        </a>

        <div class="sidebar-section-label">MENU UTAMA</div>

        <nav class="sidebar-nav" aria-label="Navigasi dashboard">
            <a class="nav-link active" href="{{ route('dashboard') }}">
                <span class="nav-icon">⌂</span><span>Dashboard</span>
            </a>

            <a class="nav-link" href="{{ route('materi', ['topik' => 'html']) }}">
                <span class="nav-icon">▤</span><span>Materi Belajar</span>
            </a>

            <a class="nav-link" href="{{ route('kuis') }}">
                <span class="nav-icon">⌘</span><span>Kuis & Tantangan</span>
            </a>

            <a class="nav-link" href="{{ route('game-zone') }}">
                <span class="nav-icon">✳</span><span>Game Zone</span>
            </a>

            <a class="nav-link" href="{{ route('target-refleksi') }}">
                <span class="nav-icon">◎</span><span>Target & Refleksi</span>
            </a>

            <a class="nav-link" href="{{ route('leaderboard') }}">
                <span class="nav-icon">♛</span><span>Leaderboard</span>
            </a>
        </nav>

        <div class="sidebar-tip">
            <div class="tip-icon">✦</div>
            <h3>Belajar sedikit, konsisten.</h3>
            <p>Kemajuan kecil setiap hari akan membantumu menjadi developer yang lebih baik.</p>
        </div>

        <div class="sidebar-profile">
            <div class="avatar">{{ $initial }}</div>

            <div class="profile-copy">
                <strong>{{ $userName }}</strong>
                <span>Mahasiswa</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="profile-settings"
                        aria-label="Keluar dari akun" title="Logout">↗</button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu" id="menuButton" aria-label="Buka menu">☰</button>
                <div>
                    <span class="breadcrumb">Ruang belajar <span>/</span> Dashboard</span>
                    <p class="topbar-subtitle" id="greeting">Selamat belajar!</p>
                </div>
            </div>

            <div class="topbar-user">
                <div class="topbar-user-info">
                    <strong>{{ $userName }}</strong>
                    <span id="todayLabel">Selamat belajar!</span>
                </div>
                <div class="topbar-avatar">{{ $initial }}</div>
            </div>
        </header>

        <!-- HERO -->
        <section class="welcome-panel" aria-labelledby="welcomeTitle">

            <div class="welcome-content">
                <span class="eyebrow">RUANG BELAJAR PRIBADIMU</span>

                <h1 id="welcomeTitle">
                    Halo, {{ $firstName }}!<br>Siap belajar hari ini?
                </h1>

                <p>
                    Pelajari hal baru, kumpulkan poin, dan bangun langkah
                    pertamamu menjadi seorang developer.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('materi', ['topik' => 'html']) }}" class="primary-button">
                        Mulai belajar <span>→</span>
                    </a>
                    <a href="{{ route('game-zone') }}" class="ghost-button">
                        Main Game Zone <span>→</span>
                    </a>
                </div>

                <div class="hero-level">
                    <strong id="heroLevel">Level 1</strong>
                    <div class="xp"><span id="heroXp"></span></div>
                </div>
            </div>

            <div class="welcome-art" aria-hidden="true">
                <div class="welcome-orbit"></div>

                <div class="welcome-code-card">
                    <div class="mini-code-top"><span></span><span></span><span></span></div>

                    <code>
                        <i>&lt;html&gt;</i><br>
                        &nbsp;&nbsp;&lt;body&gt;<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;<b id="typeCode"></b><span class="caret"></span><br>
                        &nbsp;&nbsp;&lt;/body&gt;<br>
                        <i>&lt;/html&gt;</i>
                    </code>

                    <div class="mini-code-footer">
                        <span>● Keep learning</span>
                        <span>HTML</span>
                    </div>
                </div>

                <span class="floating-star star-one">✦</span>
                <span class="floating-star star-two">&lt;/&gt;</span>
            </div>
        </section>

        <!-- STATISTIK (setiap kartu membuka halaman terkait) -->
        <section class="stats-grid" aria-label="Ringkasan belajar">

            <a class="stat-card" href="{{ route('leaderboard') }}">
                <div class="stat-heading">
                    <span>Total poin</span>
                    <span class="stat-icon">✦</span>
                </div>
                <div class="stat-value"><span id="statPoints">0</span> <small>pts</small></div>
                <p class="stat-note" id="statPointsNote">Lihat peringkatmu →</p>
            </a>

                        <a class="stat-card" href="{{ route('kuis') }}">
                <div class="stat-heading">
                    <span>Kuis & tantangan selesai</span>
                    <span class="stat-icon">⌘</span>
                </div>
                <div class="stat-value"><span id="statChallenges">0</span> <small>selesai</small></div>
                <p class="stat-note">
                    <span id="statQuizDone">0</span> kuis · <span id="statChallengeDone">0</span> tantangan →
                </p>
            </a>

            <a class="stat-card" href="{{ route('target-refleksi') }}">
                <div class="stat-heading">
                    <span>Target selesai</span>
                    <span class="stat-icon">◎</span>
                </div>
                <div class="stat-value"><span id="targetCompleted">0</span><small>/<span id="targetTotal">3</span></small></div>
                <div class="progress-track"><span id="statTargetBar"></span></div>
            </a>

            <a class="stat-card" href="{{ route('game-zone') }}">
                <div class="stat-heading">
                    <span>Game dimainkan</span>
                    <span class="stat-icon">✳</span>
                </div>
                <div class="stat-value"><span id="statGames">0</span><small>/3</small></div>
                <p class="stat-note" id="statStars">0 bintang terkumpul</p>
            </a>

            <a class="stat-card" href="{{ route('target-refleksi') }}#reflectionSection">
                <div class="stat-heading">
                    <span>Streak refleksi</span>
                    <span class="stat-icon">♨</span>
                </div>
                <div class="stat-value"><span id="statStreak">0</span><small> hari</small></div>
                <p class="stat-note">Tulis refleksi tiap hari →</p>
            </a>

        </section>

        <!-- MENU CEPAT -->
        <section class="quick-grid" aria-label="Pintasan halaman">

            <a href="{{ route('kuis') }}" class="quick-tile">
                <span class="q-icon">⌘</span>
                <strong>Kuis & Tantangan</strong>
                <small>Uji pemahamanmu.</small>
                <span class="q-go">→</span>
            </a>

            <a href="{{ route('game-zone') }}" class="quick-tile">
                <span class="q-icon">✳</span>
                <strong>Game Zone</strong>
                <small>Belajar sambil bermain.</small>
                <span class="q-go">→</span>
            </a>

            <a href="{{ route('target-refleksi') }}" class="quick-tile">
                <span class="q-icon">◎</span>
                <strong>Target & Refleksi</strong>
                <small>Atur dan evaluasi belajarmu.</small>
                <span class="q-go">→</span>
            </a>

            <a href="{{ route('leaderboard') }}" class="quick-tile">
                <span class="q-icon">♛</span>
                <strong>Leaderboard</strong>
                <small>Lihat peringkatmu.</small>
                <span class="q-go">→</span>
            </a>

        </section>

        <!-- CONTENT GRID -->
        <div class="content-grid">

            <div class="primary-column">

                <!-- MATERI -->
                <section class="section-card" id="materi">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">MULAI DARI SINI</span>
                            <h2>Lanjutkan belajar</h2>
                            <p class="section-description">Pilih materi dan lanjutkan perjalananmu membangun website.</p>
                        </div>
                        <a href="{{ route('materi', ['topik' => 'html']) }}" class="text-link">Semua materi →</a>
                    </div>

                    <div class="topic-list">
                        <a href="{{ route('materi', ['topik' => 'html']) }}" class="topic-card">
                            <span class="topic-symbol t-html">&lt;/&gt;</span>
                            <span class="topic-info">
                                <strong>HTML — Struktur halaman web</strong>
                                <small>Elemen, heading, paragraf, dan struktur dasar</small>
                                <small class="topic-status" data-topic-status="html">Materi belum selesai · Kuis belum</small>
                            </span>
                            <span class="topic-go">Buka →</span>
                        </a>

                        <a href="{{ route('materi', ['topik' => 'css']) }}" class="topic-card">
                            <span class="topic-symbol t-css">#</span>
                            <span class="topic-info">
                                <strong>CSS — Styling halaman web</strong>
                                <small>Warna, layout, dan responsive design</small>
                                <small class="topic-status" data-topic-status="css">Materi belum selesai · Kuis belum</small>
                            </span>
                            <span class="topic-go">Buka →</span>
                        </a>

                        <a href="{{ route('materi', ['topik' => 'javascript']) }}" class="topic-card">
                            <span class="topic-symbol t-js">JS</span>
                            <span class="topic-info">
                                <strong>JavaScript — Interaksi web</strong>
                                <small>Variabel, kondisi, dan fungsi</small>
                                <small class="topic-status" data-topic-status="javascript">Materi belum selesai · Kuis belum</small>
                            </span>
                            <span class="topic-go">Buka →</span>
                        </a>
                    </div>
                </section>

                <!-- TARGET -->
                <section class="section-card" id="target">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">SELF-REGULATED LEARNING</span>
                            <h2>Target belajar</h2>
                            <p class="section-description">Target selesai otomatis saat kamu menamatkan materi, kuis, atau challenge.</p>
                        </div>
                        <span class="small-counter" id="targetCounter">0 dari 3 selesai</span>
                    </div>

                    <div class="target-progress-wrap">
                        <div class="target-progress-top">
                            <span>Progres target</span>
                            <strong id="targetProgressText">0%</strong>
                        </div>
                        <div class="target-progress-track"><span id="targetProgressBar"></span></div>
                    </div>

                    <div class="target-list">
                        <label class="target-item">
                            <input type="checkbox" class="target-checkbox" data-target="html">
                            <span class="custom-check">✓</span>
                            <span class="target-copy">
                                <strong>Menyelesaikan materi HTML</strong>
                                <small>Materi dasar · Belajar mandiri</small>
                            </span>
                            <span class="target-tag active-tag">Prioritas</span>
                        </label>

                        <label class="target-item">
                            <input type="checkbox" class="target-checkbox" data-target="quiz">
                            <span class="custom-check">✓</span>
                            <span class="target-copy">
                                <strong>Mengerjakan kuis HTML</strong>
                                <small>Latihan · Uji pemahaman</small>
                            </span>
                            <span class="target-tag active-tag">Prioritas</span>
                        </label>

                        <label class="target-item">
                            <input type="checkbox" class="target-checkbox" data-target="challenge">
                            <span class="custom-check">✓</span>
                            <span class="target-copy">
                                <strong>Mencoba satu coding challenge</strong>
                                <small>Praktik · Asah kemampuan</small>
                            </span>
                            <span class="target-tag active-tag">Prioritas</span>
                        </label>
                    </div>

                    <a class="secondary-button" href="{{ route('target-refleksi') }}">
                        Kelola semua target <span>→</span>
                    </a>
                </section>

            </div>

            <!-- KOLOM SAMPING -->
            <aside class="secondary-column">

                <!-- LEADERBOARD -->
                <section class="section-card leaderboard-card" id="leaderboard">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">KOMUNITAS</span>
                            <h2>Leaderboard</h2>
                            <p class="section-description">Peringkat pembelajar teratas.</p>
                        </div>
                    </div>

                    <div class="leader-list" id="leaderList" data-url="{{ route('leaderboard') }}"></div>

                    <a class="secondary-button full-button" href="{{ route('leaderboard') }}">
                        Lihat semua peringkat <span>→</span>
                    </a>
                </section>

                <!-- FOKUS TIMER -->
                <section class="section-card timer-card">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">BELAJAR FOKUS</span>
                            <h2>Timer fokus</h2>
                            <p class="section-description">Belajar tanpa gangguan, lalu istirahat.</p>
                        </div>
                    </div>

                    <div class="timer-display" id="timerBox">
                        <strong id="timerTime">25:00</strong>
                        <small id="timerLabel">Pilih durasi lalu mulai</small>
                    </div>

                    <div class="timer-bar"><span id="timerBar"></span></div>

                    <div class="timer-presets" id="timerPresets">
                        <button type="button" class="timer-preset" data-min="15">15 mnt</button>
                        <button type="button" class="timer-preset active" data-min="25">25 mnt</button>
                        <button type="button" class="timer-preset" data-min="45">45 mnt</button>
                    </div>

                    <div class="timer-custom">
                        <label for="timerCustom">Atur sendiri (menit)</label>
                        <div class="timer-custom-row">
                            <input type="number" id="timerCustom" min="1" max="180" step="1" placeholder="Contoh: 40" inputmode="numeric">
                            <button type="button" class="timer-set" id="timerSet">Atur</button>
                        </div>
                    </div>

                    <div class="timer-actions">
                        <button type="button" class="secondary-button" id="timerToggle">Mulai fokus <span>▶</span></button>
                        <button type="button" class="secondary-button" id="timerReset" aria-label="Atur ulang">↻</button>
                    </div>
                </section>

                <!-- REFLEKSI -->
                <section class="section-card reflection-card" id="refleksi">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">JEDA SEJENAK</span>
                            <h2>Refleksi harian</h2>
                        </div>
                    </div>

                    <p class="reflection-prompt">Bagaimana perasaanmu belajar hari ini?</p>

                    <div class="mood-row" id="moodRow">
                        <button type="button" class="mood-btn" data-mood="Senang"><span>😊</span>Senang</button>
                        <button type="button" class="mood-btn" data-mood="Semangat"><span>🔥</span>Semangat</button>
                        <button type="button" class="mood-btn" data-mood="Biasa saja"><span>😐</span>Biasa</button>
                        <button type="button" class="mood-btn" data-mood="Kesulitan"><span>😵</span>Sulit</button>
                    </div>

                    <textarea id="reflectionInput" rows="4" maxlength="1000"
                              placeholder="Apa hal baru yang kamu pahami hari ini?"
                              aria-label="Catatan refleksi harian"></textarea>

                    <div class="reflection-count"><span id="reflectionLength">0</span>/1000 karakter</div>

                    <button type="button" class="secondary-button full-button" id="reflectionButton">
                        Simpan refleksi <span>→</span>
                    </button>

                    <p class="reflection-feedback" id="reflectionFeedback" aria-live="polite"></p>

                    <a class="reflection-link" href="{{ route('target-refleksi') }}#reflectionSection">Tulis refleksi lengkap →</a>
                </section>

                <!-- AKTIVITAS MINGGUAN -->
                <section class="section-card weekly-card">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">KONSISTENSI</span>
                            <h2>Minggu ini</h2>
                            <p class="section-description">Hari dengan refleksi tersimpan.</p>
                        </div>
                    </div>

                    <div class="week-days" id="weekDays"></div>

                    <p class="week-note" id="weekNote">Konsistensi adalah bagian penting dari belajar.</p>
                </section>

            </aside>
        </div>

        <footer class="dashboard-footer">
            <span>WebDev LMS</span>
            <span>Learn · Build · Grow</span>
        </footer>

    </main>
</div>

<canvas id="confetti"></canvas>
<div class="dashboard-toast" id="dashboardToast" role="status" aria-live="polite"></div>

<script src="{{ asset('js/dashboard.js') }}?v={{ @filemtime(public_path('js/dashboard.js')) }}"></script>
<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>

</body>
</html>