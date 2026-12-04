<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Leaderboard | WebDev LMS</title>
    <link rel="stylesheet" href="{{ asset('css/leaderboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">
</head>
<body data-user="{{ auth()->user()->name ?? 'Pengguna' }}">

<div class="leader-layout">
    <aside class="leader-sidebar" id="leaderSidebar">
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
                <span>⌂</span>Dashboard
            </a>
            <a href="{{ route('materi', ['topik' => 'html']) }}" class="side-link">
                <span>▤</span>Materi Belajar
            </a>
            <a href="{{ route('kuis') }}" class="side-link">
                <span>⌘</span>Kuis & Tantangan
            </a>
            <a href="{{ route('game-zone') }}" class="side-link">
                <span>✳</span>Game Zone
            </a>
            <a href="{{ route('target-refleksi') }}" class="side-link">
                <span>◎</span>Target & Refleksi
            </a>
            <a href="{{ route('leaderboard') }}" class="side-link active">
                <span>♛</span>Leaderboard
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-tip">
                <span>✦</span>
                <strong>Terus kembangkan kemampuanmu.</strong>
                <p>Setiap aktivitas belajar adalah langkah menuju pencapaian berikutnya.</p>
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

    <main class="leader-main">
        <header class="leader-topbar">
            <button type="button" id="menuButton" class="mobile-menu">☰</button>
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Leaderboard</strong>
            </div>
            <div class="topbar-user">
                <span class="online-dot"></span>
                <span>Papan peringkat</span>
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="leader-content">

            <!-- HERO -->
            <section class="leader-hero">
                <div class="hero-copy">
                    <span class="eyebrow">WEBDEV LMS · ACHIEVEMENTS</span>
                    <h1>Every effort<br><em>deserves recognition.</em></h1>
                    <p>
                        Lihat pencapaian, kumpulkan poin, dan jadikan
                        perkembangan belajar sebagai motivasi untuk terus maju.
                    </p>
                    <a href="#rankingSection" class="hero-button">
                        Lihat peringkat <span>↓</span>
                    </a>
                </div>

                <div class="hero-art">
                    <div class="hero-orbit"></div>
                    <div class="trophy-card">
                        <span class="trophy-icon">♛</span>
                        <strong id="heroRank">#-</strong>
                        <small id="heroText">Your effort matters.</small>
                        <div class="trophy-stars">★ ★ ★</div>
                    </div>
                    <span class="hero-float float-one">✦</span>
                    <span class="hero-float float-two">#1</span>
                </div>
            </section>

            <!-- RINGKASAN -->
            <section class="leader-stats">
                <article class="leader-stat">
                    <span class="stat-icon stat-points">✦</span>
                    <div>
                        <small>Total poinmu</small>
                        <strong id="myPoints">0 <i>pts</i></strong>
                    </div>
                </article>

                <article class="leader-stat">
                    <span class="stat-icon stat-rank">♛</span>
                    <div>
                        <small>Peringkatmu</small>
                        <strong id="myRank">-</strong>
                    </div>
                </article>

                <article class="leader-stat">
                    <span class="stat-icon stat-people">♧</span>
                    <div>
                        <small>Peserta</small>
                        <strong id="participantCount">0</strong>
                    </div>
                </article>

                <article class="leader-stat">
                    <span class="stat-icon stat-level">★</span>
                    <div>
                        <small>Levelmu</small>
                        <strong id="myLevel">1</strong>
                    </div>
                </article>
            </section>

            <!-- PERINGKAT -->
            <section class="ranking-section" id="rankingSection">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">TOP ACHIEVERS</span>
                        <h2>Peringkat pembelajar</h2>
                        <p>Pilih kategori untuk melihat peringkat berdasarkan skor game.</p>
                    </div>

                    <div class="cat-tabs" id="catTabs">
                        <button type="button" class="cat-tab active" data-cat="total">Semua waktu</button>
                        <button type="button" class="cat-tab" data-cat="html">HTML</button>
                        <button type="button" class="cat-tab" data-cat="css">CSS</button>
                        <button type="button" class="cat-tab" data-cat="js">JavaScript</button>
                    </div>
                </div>

                <div class="podium" id="podium"></div>

                <div class="rank-layout">
                    <div class="ranking-list-panel">
                        <div class="list-heading">
                            <div>
                                <h3>Daftar peringkat</h3>
                                <p>Klik peserta untuk melihat detailnya.</p>
                            </div>
                            <label class="search-box">
                                <input type="search" id="searchInput" placeholder="Cari peserta..." autocomplete="off">
                            </label>
                        </div>

                        <div class="ranking-table">
                            <div class="ranking-table-head">
                                <span>Peringkat</span>
                                <span>Peserta</span>
                                <span>Poin</span>
                            </div>
                            <div id="rankingRows"></div>
                        </div>

                        <div class="ranking-note" id="rankingNote">
                            Poin akan diperbarui berdasarkan aktivitas belajar.
                        </div>

                        <button type="button" class="jump-btn" id="jumpMe">♛ Lompat ke posisiku</button>
                    </div>

                    <aside class="chase-card">
                        <h3>Kejar peringkat</h3>
                        <p>Target kecil menuju posisi berikutnya.</p>

                        <div class="chase-main" id="chaseMain"></div>

                        <div class="chase-actions">
                            <a href="{{ route('game-zone') }}" class="chase-btn p">Main Game Zone <span>→</span></a>
                            <a href="{{ route('kuis') }}" class="chase-btn s">Kerjakan kuis <span>→</span></a>
                        </div>
                    </aside>
                </div>
            </section>

            <section class="my-achievement">
                <div class="achievement-icon">✦</div>
                <div class="achievement-copy">
                    <span class="eyebrow">YOUR JOURNEY</span>
                    <h3>Perjalanan belajarmu terus berjalan.</h3>
                    <p>
                        Selesaikan materi, kerjakan kuis, dan mainkan mini game
                        untuk mengembangkan pencapaianmu.
                    </p>
                </div>
                <a href="{{ route('materi', ['topik' => 'html']) }}" class="achievement-button">
                    Lanjut belajar →
                </a>
            </section>

            <footer class="leader-footer">
                <span>WebDev Learning Space</span>
                <span>Learn · Build · Grow <b>✦</b></span>
            </footer>
        </div>
    </main>
</div>

<div class="modal" id="playerModal" hidden>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalName">
        <button type="button" class="modal-close" id="modalClose" aria-label="Tutup">×</button>
        <div class="modal-avatar" id="modalAvatar"></div>
        <h3 id="modalName"></h3>
        <p class="modal-sub" id="modalSub"></p>
        <div class="modal-grid" id="modalGrid"></div>
        <div class="cat-bars" id="modalBars"></div>
        <div class="modal-gap" id="modalGap"></div>
    </div>
</div>

<canvas id="confetti"></canvas>
<div class="leader-toast" id="leaderToast" role="status" aria-live="polite"></div>

<script>
    window.leaderboardData = @json($leaderboard);
</script>

<script src="{{ asset('js/leaderboard.js') }}"></script>
<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>
</body>
</html>