@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

@php
    // Nilai aman: jika controller mengirim null, tampilkan 0 (bukan error)
    $totalMahasiswa     = (int) ($totalMahasiswa ?? 0);
    $materiSelesai      = (int) ($materiSelesai ?? 0);
    $totalAktivitasGame = (int) ($totalAktivitasGame ?? 0);

    // ---- Paket kuis & tantangan (logika sama dengan detail mahasiswa) ----
    $isTantangan = fn ($key) => str_contains(strtolower((string) $key), 'challenge')
        || str_contains(strtolower((string) $key), 'tantangan');
    $normKey = fn ($key) => preg_replace('/[^a-z0-9]/', '', strtolower((string) $key));

    $quizSemua       = \App\Models\QuizResult::query()->get();
    $progressSelesai = \App\Models\UserProgress::query()->where('is_completed', true)->get();

    $totalKuis      = $quizSemua->reject(fn ($r) => $isTantangan($r->quiz_key))->count();
    $totalTantangan = $quizSemua->filter(fn ($r) => $isTantangan($r->quiz_key))->pluck('quiz_key')
        ->concat($progressSelesai->filter(fn ($p) => $isTantangan($p->module_key))->pluck('module_key'))
        ->map($normKey)->unique()->count();
    $totalPaket = $totalKuis + $totalTantangan;

    $rataRataKuis = round((float) ($quizSemua->avg('score') ?? 0), 1);
    $skorRing     = min(100, max(0, $rataRataKuis));
    $hariIni      = now()->locale('id')->translatedFormat('l, d F Y');
@endphp

{{-- ============ HERO ============ --}}
<section class="admin-hero" aria-labelledby="hero-title">
    <div class="hero-content">
        <span class="hero-tag">
            <span class="pulse-dot" aria-hidden="true"></span>
            Panel Administrator
        </span>

        <h1 id="hero-title">Selamat datang, {{ auth()->user()->name }}</h1>

        <p>
            Pantau aktivitas belajar dan perkembangan mahasiswa
            di WebDev LMS dari satu tempat.
        </p>

        <div class="hero-actions">
            <a href="{{ route('admin.mahasiswa') }}" class="btn-hero btn-hero-primary">
                Lihat data mahasiswa
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <a href="{{ route('admin.rekap') }}" class="btn-hero btn-hero-outline">
                Lihat rekap penelitian
            </a>
        </div>

        <div class="hero-meta">
            <span class="meta-chip">Admin</span>
            <span class="meta-date">{{ $hariIni }}</span>
        </div>
    </div>

    <div class="hero-decoration" aria-hidden="true">
        <div class="deco-window">
            <div class="deco-dots">
                <span class="deco-dot deco-dot-red"></span>
                <span class="deco-dot deco-dot-yellow"></span>
                <span class="deco-dot deco-dot-green"></span>
            </div>

            <div class="deco-code">
                <code><span class="code-tag">&lt;admin&gt;</span></code>
                <code class="code-indent"><span class="code-tag">&lt;panel&gt;</span></code>
                <code class="code-indent-2">monitoring: <span class="code-val">active</span></code>
                <code class="code-indent-2">students: <span class="code-val">{{ $totalMahasiswa }}</span></code>
                <code class="code-indent-2">packages: <span class="code-val">{{ $totalPaket }}</span></code>
                <code class="code-indent"><span class="code-tag">&lt;/panel&gt;</span></code>
                <code><span class="code-tag">&lt;/admin&gt;</span></code>
            </div>

            <div class="deco-footer">
                <span>● System online</span>
                <span>ADMIN</span>
            </div>
        </div>
    </div>
</section>


{{-- ============ RINGKASAN ============ --}}
<div class="section-heading">
    <div>
        <h2>Ringkasan sistem</h2>
        <p>Gambaran umum aktivitas pembelajaran mahasiswa.</p>
    </div>

    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <span class="panel-badge">{{ $totalPaket }} kuis & tantangan</span>

        <button type="button" class="btn-filter" id="refreshStats">
            <svg class="refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
            Muat ulang
        </button>
    </div>
</div>

<div class="stats-grid">

    <article class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total mahasiswa</span>
            <div class="stat-icon-wrap icon-student" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <p class="stat-value" data-count="{{ $totalMahasiswa }}">0</p>
        <small class="stat-sub">Mahasiswa terdaftar</small>
    </article>

    <article class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Materi diselesaikan</span>
            <div class="stat-icon-wrap icon-material" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg>
            </div>
        </div>
        <p class="stat-value" data-count="{{ $materiSelesai }}">0</p>
        <small class="stat-sub">Total penyelesaian materi</small>
    </article>

    <article class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Rata-rata nilai kuis & tantangan</span>
            <div class="stat-icon-wrap icon-quiz" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
            </div>
        </div>
        <p class="stat-value">
            <span data-count="{{ $rataRataKuis }}" data-decimals="1">0</span><span class="stat-suffix">/100</span>
        </p>
        <small class="stat-sub">{{ $totalKuis }} kuis · {{ $totalTantangan }} tantangan tercatat</small>

        <div class="stat-score-ring" aria-hidden="true">
            <svg width="44" height="44" viewBox="0 0 36 36">
                <circle class="ring-bg" cx="18" cy="18" r="15.9155" fill="none" stroke-width="3"/>
                <circle class="ring-fill" cx="18" cy="18" r="15.9155" fill="none" stroke-width="3"
                        pathLength="100" stroke-dasharray="{{ $skorRing }} 100"/>
            </svg>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Aktivitas game</span>
            <div class="stat-icon-wrap icon-game" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="15.5" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/></svg>
            </div>
        </div>
        <p class="stat-value" data-count="{{ $totalAktivitasGame }}">0</p>
        <small class="stat-sub">Total permainan tercatat</small>
    </article>

</div>


{{-- ============ MAHASISWA TERBARU + INFO ============ --}}
<div class="content-grid">

    <section class="admin-panel">
        <div class="panel-heading">
            <div>
                <h3>Mahasiswa terbaru</h3>
                <p>Akun mahasiswa yang baru mendaftar.</p>
            </div>

            <div class="panel-heading-actions">
                <span class="panel-badge">{{ $mahasiswaTerbaru->count() }} terbaru</span>
                <a href="{{ route('admin.mahasiswa') }}" class="btn-link">
                    Lihat semua
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                </a>
            </div>
        </div>

        <div class="student-list">
            @forelse ($mahasiswaTerbaru as $index => $mahasiswa)
                <div class="student-row" style="animation-delay: {{ $index * 60 }}ms">
                    <div class="student-avatar avatar-{{ $index % 4 }}" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($mahasiswa->name ?? '?', 0, 1)) }}
                    </div>

                    <div class="student-info">
                        <strong>{{ $mahasiswa->name }}</strong>
                        <span>{{ $mahasiswa->email }}</span>
                    </div>

                    <div class="student-meta">
                        <span class="student-role">Mahasiswa</span>
                        <span class="student-date">
                            {{ $mahasiswa->created_at?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Belum ada mahasiswa yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </section>


    <section class="admin-panel info-panel">
        <div class="panel-heading">
            <div>
                <h3>Informasi sistem</h3>
                <p>Pengelolaan WebDev LMS.</p>
            </div>
        </div>

        <div class="info-list">
            <a href="{{ route('admin.mahasiswa') }}" class="info-item">
                <span class="info-dot dot-blue" aria-hidden="true"></span>
                <div>
                    <strong>Data mahasiswa</strong>
                    <p>Lihat perkembangan belajar setiap mahasiswa.</p>
                </div>
                <span class="info-arrow" aria-hidden="true">›</span>
            </a>

            <a href="{{ route('admin.rekap') }}" class="info-item">
                <span class="info-dot dot-purple" aria-hidden="true"></span>
                <div>
                    <strong>Rekap penelitian</strong>
                    <p>Lihat rangkuman aktivitas untuk evaluasi penelitian.</p>
                </div>
                <span class="info-arrow" aria-hidden="true">›</span>
            </a>

            <div class="info-item is-static">
                <span class="info-dot dot-green" aria-hidden="true"></span>
                <div>
                    <strong>Akses administrator</strong>
                    <p>Halaman ini hanya dapat diakses oleh akun Admin.</p>
                </div>
            </div>
        </div>
    </section>

</div>


{{-- ============ AKSES CEPAT ============ --}}
<div class="section-heading">
    <div>
        <h2>Akses cepat</h2>
        <p>Buka halaman administrasi WebDev LMS.</p>
    </div>
</div>

<div class="quick-actions-grid">
    <a href="{{ route('admin.mahasiswa') }}" class="action-card">
        <div class="action-icon action-icon-1" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="action-info">
            <strong>Data mahasiswa</strong>
            <span>Lihat profil dan perkembangan belajar mahasiswa.</span>
        </div>
        <svg class="action-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>

    <a href="{{ route('admin.rekap') }}" class="action-card">
        <div class="action-icon action-icon-4" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15v3M12 9v9M17 5v13"/></svg>
        </div>
        <div class="action-info">
            <strong>Rekap penelitian</strong>
            <span>Lihat dan unduh rangkuman aktivitas mahasiswa.</span>
        </div>
        <svg class="action-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
</div>


{{-- ============ SCRIPT ============ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fmt = (value, decimals) =>
        value.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });

    // Animasi angka statistik
    document.querySelectorAll('[data-count]').forEach(function (el) {
        const target   = parseFloat(el.dataset.count) || 0;
        const decimals = parseInt(el.dataset.decimals || '0', 10);
        const duration = 1000;

        if (reduceMotion || target === 0) {
            el.textContent = fmt(target, decimals);
            return;
        }

        const start = performance.now();

        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3); // ease-out
            const value = target * eased;

            el.textContent = fmt(decimals ? value : Math.floor(value), decimals);

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = fmt(target, decimals); // pastikan angka akhir tepat
            }
        }

        requestAnimationFrame(tick);
    });

    // Tombol muat ulang
    const refreshBtn = document.getElementById('refreshStats');

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            refreshBtn.classList.add('spinning');
            window.location.reload();
        });
    }
});
</script>

@endsection