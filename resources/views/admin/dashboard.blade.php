
@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

{{-- HERO BANNER --}}
<div class="admin-hero">
    <div class="hero-content">
        <span class="hero-tag">
            <span class="pulse-dot"></span>
            ADMINISTRATOR PANEL
        </span>

        <h1>Selamat datang, {{ auth()->user()->name }}!</h1>

        <p>
            Pantau aktivitas pembelajaran dan perkembangan mahasiswa
            melalui WebDev LMS.
        </p>

        <div class="hero-actions">
            <a href="{{ route('admin.mahasiswa') }}" class="btn-hero btn-primary">
                Lihat Data Mahasiswa
                <span>→</span>
            </a>

            <a href="{{ route('admin.rekap') }}" class="btn-hero btn-outline">
                Lihat Rekap Penelitian
                <span>→</span>
            </a>
        </div>

        <div class="hero-level">
            <span class="level-badge">Admin</span>
            <div class="level-bar">
                <div class="level-fill" style="width: 100%"></div>
            </div>
            <span class="level-label">Administrator</span>
        </div>
    </div>

    <div class="hero-decoration">
        <div class="deco-window">
            <div class="deco-dots">
                <span class="dot-red"></span>
                <span class="dot-yellow"></span>
                <span class="dot-green"></span>
            </div>

            <div class="deco-code">
                <code><span class="code-tag">&lt;admin&gt;</span></code>
                <code class="code-indent"><span class="code-tag">&lt;panel&gt;</span></code>
                <code class="code-indent-2">
                    monitoring: <span class="code-val">active</span>
                </code>
                <code class="code-indent-2">
                    students: <span class="code-val">{{ $totalMahasiswa }}</span>
                </code>
                <code class="code-indent"><span class="code-tag">&lt;/panel&gt;</span></code>
                <code><span class="code-tag">&lt;/admin&gt;</span></code>
            </div>

            <div class="deco-footer">
                <span>● System Online</span>
                <span>ADMIN</span>
            </div>
        </div>

        <div class="deco-badge deco-badge-1">★</div>
        <div class="deco-badge deco-badge-2">▥</div>
    </div>
</div>


{{-- RINGKASAN SISTEM --}}
<div class="section-heading">
    <div>
        <h2>Ringkasan Sistem</h2>
        <p>Gambaran umum aktivitas pembelajaran mahasiswa.</p>
    </div>

    <div class="section-actions">
        <button type="button" class="btn-filter" id="refreshStats">
            ↻ Refresh
        </button>
    </div>
</div>


{{-- STATISTIK --}}
<div class="stats-grid">

    {{-- TOTAL MAHASISWA --}}
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total Mahasiswa</span>
            <div class="stat-icon-wrap icon-student">♙</div>
        </div>

        <h3 class="stat-value" data-count="{{ $totalMahasiswa }}">0</h3>
        <small class="stat-sub">Mahasiswa terdaftar</small>
    </div>


    {{-- MATERI SELESAI --}}
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Materi Diselesaikan</span>
            <div class="stat-icon-wrap icon-material">▤</div>
        </div>

        <h3 class="stat-value" data-count="{{ $materiSelesai }}">0</h3>
        <small class="stat-sub">Total penyelesaian materi</small>
    </div>


    {{-- RATA-RATA KUIS --}}
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Rata-rata Nilai Kuis</span>
            <div class="stat-icon-wrap icon-quiz">✓</div>
        </div>

        <h3 class="stat-value">
            <span data-count="{{ $rataRataKuis }}">0</span>
            <span class="stat-suffix">/100</span>
        </h3>

        <small class="stat-sub">Rata-rata seluruh hasil kuis</small>

        <div class="stat-score-ring">
            <svg width="40" height="40" viewBox="0 0 36 36">
                <path
                    class="ring-bg"
                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                    fill="none"
                    stroke-width="3"
                />

                <path
                    class="ring-fill"
                    stroke-dasharray="{{ min(100, max(0, $rataRataKuis)) }}, 100"
                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                    fill="none"
                    stroke-width="3"
                />
            </svg>
        </div>
    </div>


    {{-- AKTIVITAS GAME --}}
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Aktivitas Game</span>
            <div class="stat-icon-wrap icon-game">◇</div>
        </div>

        <h3 class="stat-value" data-count="{{ $totalAktivitasGame }}">0</h3>
        <small class="stat-sub">Total permainan tercatat</small>
    </div>

</div>


{{-- DAFTAR MAHASISWA DAN INFORMASI SISTEM --}}
<div class="content-grid">

    {{-- MAHASISWA TERBARU --}}
    <div class="admin-panel panel-large">
        <div class="panel-heading">
            <div>
                <h3>Mahasiswa Terbaru</h3>
                <p>Daftar akun mahasiswa yang baru terdaftar.</p>
            </div>

            <div class="panel-heading-actions">
                <span class="panel-badge">
                    {{ $mahasiswaTerbaru->count() }} Terbaru
                </span>

                <a href="{{ route('admin.mahasiswa') }}" class="btn-link">
                    Lihat Semua →
                </a>
            </div>
        </div>

        <div class="student-list">
            @forelse ($mahasiswaTerbaru as $index => $mahasiswa)
                <div class="student-row">
                    <div class="student-avatar">
                        {{ strtoupper(substr($mahasiswa->name, 0, 1)) }}
                    </div>

                    <div class="student-info">
                        <strong>{{ $mahasiswa->name }}</strong>
                        <span>{{ $mahasiswa->email }}</span>
                    </div>

                    <div class="student-meta">
                        <span class="student-role">Mahasiswa</span>
                        <span class="student-date">
                            {{ $mahasiswa->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Belum ada mahasiswa yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>


    {{-- INFORMASI SISTEM --}}
    <div class="admin-panel info-panel">
        <div class="panel-heading">
            <div>
                <h3>Informasi Sistem</h3>
                <p>Pengelolaan WebDev LMS.</p>
            </div>
        </div>

        <div class="info-list">

            <a href="{{ route('admin.mahasiswa') }}" class="info-item">
                <span class="info-dot dot-blue"></span>
                <div>
                    <strong>Data Mahasiswa</strong>
                    <p>Melihat perkembangan belajar setiap mahasiswa.</p>
                </div>
                <span class="info-arrow">›</span>
            </a>

            <a href="{{ route('admin.rekap') }}" class="info-item">
                <span class="info-dot dot-purple"></span>
                <div>
                    <strong>Rekap Penelitian</strong>
                    <p>Melihat rangkuman aktivitas untuk evaluasi penelitian.</p>
                </div>
                <span class="info-arrow">›</span>
            </a>

            <div class="info-item">
                <span class="info-dot dot-green"></span>
                <div>
                    <strong>Akses Administrator</strong>
                    <p>Halaman ini hanya dapat diakses oleh akun Admin.</p>
                </div>
            </div>

        </div>
    </div>

</div>


{{-- AKSI CEPAT --}}
<div class="section-heading">
    <div>
        <h2>Akses Cepat</h2>
        <p>Akses halaman administrasi WebDev LMS.</p>
    </div>
</div>

<div class="quick-actions-grid">

    <a href="{{ route('admin.mahasiswa') }}" class="action-card">
        <div class="action-icon action-icon-1">♙</div>

        <div class="action-info">
            <strong>Data Mahasiswa</strong>
            <span>Lihat profil dan perkembangan belajar mahasiswa.</span>
        </div>

        <span class="action-arrow">→</span>
    </a>


    <a href="{{ route('admin.rekap') }}" class="action-card">
        <div class="action-icon action-icon-4">▥</div>

        <div class="action-info">
            <strong>Rekap Penelitian</strong>
            <span>Lihat dan unduh rangkuman aktivitas mahasiswa.</span>
        </div>

        <span class="action-arrow">→</span>
    </a>

</div>


{{-- SCRIPT DASHBOARD --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Animasi angka statistik
    const counters = document.querySelectorAll('[data-count]');

    counters.forEach(counter => {
        const target = parseFloat(counter.dataset.count) || 0;
        const isDecimal = target % 1 !== 0;
        const duration = 1200;
        const startTime = performance.now();

        function animateCounter(currentTime) {
            const progress = Math.min(
                (currentTime - startTime) / duration,
                1
            );

            const current = target * progress;

            counter.textContent = isDecimal
                ? current.toFixed(1)
                : Math.floor(current).toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animateCounter);
            }
        }

        requestAnimationFrame(animateCounter);
    });


    // Refresh halaman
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
