<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Target & Refleksi | WebDev LMS</title>
    <link rel="stylesheet" href="{{ asset('css/target-refleksi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">
</head>
<body data-user="{{ auth()->id() ?? 'guest' }}">

<div class="srl-layout">

    <aside class="srl-sidebar" id="srlSidebar">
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

            <a href="{{ route('kuis') }}" class="side-link">
                <span>⌘</span> Kuis & Tantangan
            </a>

            <a href="{{ route('game-zone') }}" class="side-link">
                <span>✳</span> Game Zone
            </a>

            <a href="{{ route('target-refleksi') }}" class="side-link active">
                <span>◎</span> Target & Refleksi
            </a>

            <a href="{{ route('dashboard') }}#leaderboard" class="side-link">
                <span>♛</span> Leaderboard
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-tip">
                <span>✦</span>
                <strong>Progres kecil tetap berarti.</strong>
                <p>Tetapkan target, lakukan secara konsisten, dan evaluasi proses belajarmu.</p>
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

    <main class="srl-main">

        <header class="srl-topbar">
            <button type="button" class="mobile-menu" id="menuButton">☰</button>

            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Target & Refleksi</strong>
            </div>

            <div class="topbar-user">
                <span class="online-dot"></span>
                <span>Self-Regulated Learning</span>
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="srl-content">

            <!-- HERO -->
            <section class="srl-hero">
                <div class="hero-copy">
                    <span class="eyebrow">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name ?? 'Student', ' ') }} ✦ SELF-REGULATED LEARNING</span>
                    <h1>Atur langkahmu,<br><em>kendalikan belajarmu.</em></h1>
                    <p>
                        Tentukan tujuan, atur prioritas, pantau progres,
                        dan luangkan waktu untuk mengevaluasi proses belajarmu.
                    </p>

                    <a href="#targetSection" class="hero-button">
                        Atur target belajar <span>↓</span>
                    </a>
                </div>

                <div class="hero-art">
                    <div class="hero-orbit"></div>
                    <div class="hero-note">
                        <span class="note-icon">✓</span>
                        <strong>One step at a time</strong>
                        <small id="heroNoteText">Small progress matters.</small>
                        <div class="note-progress"><span id="heroProgress"></span></div>
                        <small>Keep going ✦</small>
                    </div>
                    <span class="hero-floating">◎</span>
                    <span class="hero-star">✦</span>
                </div>
            </section>

            <!-- RINGKASAN -->
            <section class="srl-stats">
                <article class="srl-stat">
                    <span class="stat-icon target-icon">◎</span>
                    <div>
                        <small>Total target</small>
                        <strong id="totalGoals">3</strong>
                    </div>
                </article>

                <article class="srl-stat">
                    <span class="stat-icon complete-icon">✓</span>
                    <div>
                        <small>Target selesai</small>
                        <strong id="completedGoals">0</strong>
                    </div>
                </article>

                <article class="srl-stat">
                    <span class="stat-icon progress-icon">↗</span>
                    <div>
                        <small>Progres keseluruhan</small>
                        <strong id="overallProgress">0%</strong>
                    </div>
                </article>

                <article class="srl-stat">
                    <span class="stat-icon reflection-icon">♡</span>
                    <div>
                        <small>Refleksi tersimpan</small>
                        <strong id="reflectionCount">0</strong>
                    </div>
                </article>
            </section>

            <!-- TARGET BELAJAR -->
            <section class="srl-section" id="targetSection">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PLAN YOUR LEARNING</span>
                        <h2>Target belajar</h2>
                        <p>Susun aktivitas yang ingin kamu selesaikan.</p>
                    </div>

                    <span class="section-badge">GOAL SETTING</span>
                </div>

                <div class="target-progress-card">
                    <div class="ring">
                        <svg viewBox="0 0 96 96" aria-hidden="true">
                            <defs>
                                <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#7d2543"/>
                                    <stop offset="1" stop-color="#e8a3b9"/>
                                </linearGradient>
                            </defs>
                            <circle class="bg" cx="48" cy="48" r="36"></circle>
                            <circle class="fg" id="ringFill" cx="48" cy="48" r="36"></circle>
                        </svg>
                        <b id="ringText">0%</b>
                    </div>

                    <div>
                        <div class="progress-heading">
                            <div>
                                <strong>Progres targetmu</strong>
                                <small id="progressDescription">Mulai selesaikan target pertamamu.</small>
                            </div>
                            <strong class="progress-percentage" id="progressPercentage">0%</strong>
                        </div>

                        <div class="progress-track">
                            <span id="progressBar"></span>
                        </div>

                        <div class="progress-footer">
                            <span id="progressCompletedLabel">0 target selesai</span>
                            <span id="progressRemainingLabel">3 target tersisa</span>
                        </div>
                    </div>
                </div>

                <div class="target-columns">

                    <div class="target-list-panel">
                        <div class="panel-heading">
                            <div>
                                <h3>Daftar target</h3>
                                <p>Centang target setelah berhasil diselesaikan.</p>
                            </div>
                            <span class="list-counter" id="goalCounter">0/3</span>
                        </div>

                        <div class="filter-tabs" id="filterTabs">
                            <button type="button" class="filter-tab active" data-filter="all">Semua</button>
                            <button type="button" class="filter-tab" data-filter="active">Berjalan</button>
                            <button type="button" class="filter-tab" data-filter="done">Selesai</button>
                        </div>

                        <div class="goal-list" id="goalList"></div>
                    </div>

                    <div class="goal-form-panel">
                        <div class="panel-heading">
                            <div>
                                <h3>Tambah target baru</h3>
                                <p>Buat tujuan belajar sesuai kebutuhanmu.</p>
                            </div>
                            <span class="form-plus">+</span>
                        </div>

                        <div class="chip-row" id="goalTemplates">
                            <button type="button" class="mini-chip" data-title="Menyelesaikan materi CSS" data-cat="Materi">+ Materi CSS</button>
                            <button type="button" class="mini-chip" data-title="Latihan dasar JavaScript" data-cat="Latihan">+ Latihan JS</button>
                            <button type="button" class="mini-chip" data-title="Membuat halaman portofolio" data-cat="Praktik">+ Portofolio</button>
                            <button type="button" class="mini-chip" data-title="Mengulang kuis HTML" data-cat="Evaluasi">+ Ulang kuis</button>
                        </div>

                        <form id="goalForm">
                            <label class="form-label" for="goalTitle">
                                Nama target
                            </label>
                            <input
                                type="text"
                                id="goalTitle"
                                maxlength="90"
                                placeholder="Contoh: Menyelesaikan materi CSS"
                                required
                            >

                            <label class="form-label" for="goalCategory">
                                Kategori
                            </label>
                            <select id="goalCategory" required>
                                <option value="Materi">Materi</option>
                                <option value="Latihan">Latihan</option>
                                <option value="Praktik">Praktik</option>
                                <option value="Evaluasi">Evaluasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>

                            <label class="form-label" for="goalDeadline">
                                Deadline
                            </label>
                            <div class="chip-row" id="deadlineChips" style="margin-bottom:8px">
                                <button type="button" class="mini-chip" data-days="0">Hari ini</button>
                                <button type="button" class="mini-chip" data-days="1">Besok</button>
                                <button type="button" class="mini-chip" data-days="7">1 minggu</button>
                            </div>
                            <input type="date" id="goalDeadline" required>

                            <label class="form-label" for="goalPriority">
                                Prioritas
                            </label>
                            <select id="goalPriority" required>
                                <option value="Tinggi">Tinggi</option>
                                <option value="Sedang" selected>Sedang</option>
                                <option value="Rendah">Rendah</option>
                            </select>

                            <button type="submit" class="primary-button">
                                Tambahkan target <span>+</span>
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- PENCAPAIAN -->
            <section class="srl-section">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">YOUR ACHIEVEMENTS</span>
                        <h2>Pencapaian</h2>
                        <p>Buka lencana dengan menyelesaikan target dan menulis refleksi.</p>
                    </div>
                    <span class="section-badge">BADGES</span>
                </div>

                <div class="badge-list" id="badgeList"></div>
            </section>

            <!-- REFLEKSI -->
            <section class="srl-section reflection-section" id="reflectionSection">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">REFLECT & EVALUATE</span>
                        <h2>Refleksi pembelajaran</h2>
                        <p>Luangkan waktu untuk mengenali perkembangan dirimu.</p>
                    </div>

                    <span class="section-badge">SELF-REFLECTION</span>
                </div>

                <div class="reflection-grid">

                    <div class="reflection-form-panel">
                        <div class="reflection-form-top">
                            <div>
                                <h3>Bagaimana proses belajarmu hari ini?</h3>
                                <p id="reflectionDate">Refleksi hari ini</p>
                            </div>
                            <span class="reflection-heart">♡</span>
                        </div>

                        <div class="mood-section">
                            <strong>Bagaimana perasaanmu saat belajar?</strong>
                            <div class="mood-options">
                                <button type="button" class="mood-option" data-mood="Senang">
                                    <span>😊</span>
                                    <small>Senang</small>
                                </button>
                                <button type="button" class="mood-option" data-mood="Semangat">
                                    <span>🔥</span>
                                    <small>Semangat</small>
                                </button>
                                <button type="button" class="mood-option" data-mood="Biasa saja">
                                    <span>😐</span>
                                    <small>Biasa saja</small>
                                </button>
                                <button type="button" class="mood-option" data-mood="Kesulitan">
                                    <span>😵</span>
                                    <small>Kesulitan</small>
                                </button>
                            </div>
                        </div>

                        <div class="reflection-question">
                            <strong>Pilih pertanyaan refleksi</strong>
                            <select id="reflectionPrompt">
                                <option value="Apa hal baru yang kamu pahami hari ini?">
                                    Apa hal baru yang kamu pahami hari ini?
                                </option>
                                <option value="Bagian mana yang masih sulit kamu pahami?">
                                    Bagian mana yang masih sulit kamu pahami?
                                </option>
                                <option value="Apa yang berhasil kamu selesaikan hari ini?">
                                    Apa yang berhasil kamu selesaikan hari ini?
                                </option>
                                <option value="Apa yang ingin kamu perbaiki pada sesi belajar berikutnya?">
                                    Apa yang ingin kamu perbaiki pada sesi belajar berikutnya?
                                </option>
                            </select>
                        </div>

                        <div class="starter-row">
                            <span>Bingung mulai dari mana? Pakai awalan ini:</span>
                            <div class="chip-row" id="starterChips">
                                <button type="button" class="mini-chip" data-starter="Hari ini aku belajar ">Hari ini aku belajar…</button>
                                <button type="button" class="mini-chip" data-starter="Bagian yang masih sulit bagiku adalah ">Yang masih sulit…</button>
                                <button type="button" class="mini-chip" data-starter="Besok aku akan ">Besok aku akan…</button>
                            </div>
                        </div>

                        <label class="form-label" for="reflectionInput" style="margin-top:6px">
                            Catatan refleksimu
                        </label>

                        <textarea
                            id="reflectionInput"
                            rows="5"
                            maxlength="1000"
                            placeholder="Ceritakan pengalaman, hal baru yang dipelajari, atau kesulitan yang kamu temukan..."
                        ></textarea>

                        <div class="reflection-bottom">
                            <span id="reflectionCounter"><span id="reflectionLength">0</span>/1000 karakter</span>
                            <button type="button" id="saveReflection" class="primary-button">
                                Simpan refleksi <span>→</span>
                            </button>
                        </div>

                        <p class="reflection-feedback" id="reflectionFeedback" aria-live="polite"></p>
                    </div>

                    <aside class="reflection-side-panel">
                        <div class="reflection-side-heading">
                            <span class="reflection-side-icon">✦</span>
                            <div>
                                <strong>Ingat perjalananmu</strong>
                                <small>Belajar adalah proses.</small>
                            </div>
                        </div>

                        <div class="reflection-quote">
                            <span>“</span>
                            <p>
                                Kamu tidak harus memahami semuanya dalam satu hari.
                                Yang penting, terus mencoba dan mengenali perkembanganmu.
                            </p>
                        </div>

                        <div class="reflection-reminder">
                            <strong>Evaluasi dirimu</strong>
                            <ul>
                                <li>Apa yang sudah berhasil dilakukan?</li>
                                <li>Apa yang masih menjadi kesulitan?</li>
                                <li>Apa langkah berikutnya?</li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- RIWAYAT REFLEKSI -->
            <section class="srl-section history-section">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">YOUR JOURNEY</span>
                        <h2>Riwayat refleksi</h2>
                        <p>Klik catatan untuk membaca selengkapnya.</p>
                    </div>
                    <span class="section-badge">LEARNING JOURNAL</span>
                </div>

                <div class="history-layout">
                    <div class="history-list" id="reflectionHistory"></div>

                    <aside class="mood-panel">
                        <h3>Suasana belajarmu</h3>
                        <p>Dari refleksi yang tersimpan.</p>
                        <div id="moodStats"></div>
                    </aside>
                </div>
            </section>

            <footer class="srl-footer">
                <span>WebDev Learning Space</span>
                <span>Plan · Learn · Reflect <b>✦</b></span>
            </footer>
        </div>
    </main>
</div>

<canvas id="confetti"></canvas>
<div class="srl-toast" id="srlToast" role="status" aria-live="polite"></div>

<script src="{{ asset('js/target-refleksi.js') }}"></script>
<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>

</body>
</html>