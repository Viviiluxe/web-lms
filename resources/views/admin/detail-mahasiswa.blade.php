
@extends('admin.layout')

@section('title', 'Detail Mahasiswa')
@section('page-heading', 'Detail Mahasiswa')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-detail.css') }}">

{{-- ===== BACK NAVIGATION ===== --}}
<div class="detail-nav">
    <a href="{{ route('admin.mahasiswa') }}" class="back-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        Kembali ke Data Mahasiswa
    </a>

    <div class="nav-breadcrumb">
        <span>Admin</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        <span>Mahasiswa</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        <span class="active">{{ $student->name }}</span>
    </div>
</div>

{{-- ===== PROFILE HERO ===== --}}
<div class="profile-hero">
    <div class="profile-hero-bg"></div>

    <div class="profile-hero-content">
        <div class="profile-avatar-section">
            <div class="profile-avatar" style="background: linear-gradient(135deg, #7B2D4E, #D4699A)">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>

            <div class="profile-status">
                <span class="status-dot"></span>
                <span>Terdaftar</span>
            </div>
        </div>

        <div class="profile-info-section">
            <span class="profile-tag">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                MAHASISWA WEBDEV LMS
            </span>

            <h1>{{ $student->name }}</h1>

            <div class="profile-meta">
                <span class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    {{ $student->email }}
                </span>

                <span class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Terdaftar sejak
                    {{ $student->created_at ? $student->created_at->format('d F Y') : '-' }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- ===== STATS OVERVIEW ===== --}}
@php
    $safeAverageQuizScore = min(100, max(0, (float) $averageQuizScore));
    $materialPercentage = $totalMaterials > 0
        ? min(100, round(($completedMaterials / $totalMaterials) * 100))
        : 0;
@endphp

<div class="section-heading">
    <div>
        <h2>Ringkasan Aktivitas</h2>
        <p>Statistik pembelajaran {{ $student->name }}.</p>
    </div>
</div>

<div class="detail-stats-grid">

    <div class="detail-stat-card" data-tooltip="Materi yang telah diselesaikan">
        <div class="stat-header">
            <span class="stat-label">Materi Selesai</span>

            <div class="stat-icon-wrap icon-material">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </div>
        </div>

        <h3 class="stat-value" data-count="{{ $completedMaterials }}">0</h3>
        <small class="stat-sub">dari {{ $totalMaterials }} modul tercatat</small>

        <div class="stat-progress">
            <div class="progress-fill" style="width: {{ $materialPercentage }}%"></div>
        </div>
    </div>

    <div class="detail-stat-card" data-tooltip="Total percobaan kuis">
        <div class="stat-header">
            <span class="stat-label">Total Kuis</span>

            <div class="stat-icon-wrap icon-quiz">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
        </div>

        <h3 class="stat-value" data-count="{{ $student->quizResults->count() }}">0</h3>
        <small class="stat-sub">percobaan kuis</small>

        <div class="stat-trend trend-up">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
            <span>Aktivitas tercatat</span>
        </div>
    </div>

    <div class="detail-stat-card" data-tooltip="Rata-rata nilai kuis">
        <div class="stat-header">
            <span class="stat-label">Rata-rata Nilai Kuis</span>

            <div class="stat-icon-wrap icon-score">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
            </div>
        </div>

        <h3 class="stat-value">
            <span data-count="{{ $averageQuizScore }}">0</span>
            <span class="stat-suffix">/100</span>
        </h3>

        <small class="stat-sub">skala nilai 0–100</small>

        <div class="stat-score-ring">
            <svg width="40" height="40" viewBox="0 0 36 36">
                <path class="ring-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="3"/>
                <path class="ring-fill" stroke-dasharray="{{ $safeAverageQuizScore }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="3"/>
            </svg>
        </div>
    </div>

    <div class="detail-stat-card" data-tooltip="Total permainan yang dimainkan">
        <div class="stat-header">
            <span class="stat-label">Total Permainan</span>

            <div class="stat-icon-wrap icon-game">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg>
            </div>
        </div>

        <h3 class="stat-value" data-count="{{ $student->gameResults->count() }}">0</h3>
        <small class="stat-sub">permainan tercatat</small>

        <div class="stat-trend trend-neutral">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/></svg>
            <span>Tercatat</span>
        </div>
    </div>

    <div class="detail-stat-card stat-card-featured" data-tooltip="Total poin gamifikasi">
        <div class="stat-header">
            <span class="stat-label">Total Poin</span>

            <div class="stat-icon-wrap icon-points">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            </div>
        </div>

        <h3 class="stat-value" data-count="{{ $totalPoints }}">0</h3>
        <small class="stat-sub">poin gamifikasi terkumpul</small>

        <div class="stat-badge-featured">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            <span>Level {{ floor($totalPoints / 100) + 1 }}</span>
        </div>
    </div>

</div>

{{-- ===== PROGRESS MATERI ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                Progres Materi Pembelajaran
            </h3>
            <p>Status penyelesaian modul HTML, CSS, dan JavaScript.</p>
        </div>
    </div>

    @php
        $topics = [
            'html' => ['label' => 'HTML', 'color' => '#EF4444', 'bg' => '#FEE2E2'],
            'css' => ['label' => 'CSS', 'color' => '#3B82F6', 'bg' => '#DBEAFE'],
            'javascript' => ['label' => 'JavaScript', 'color' => '#F59E0B', 'bg' => '#FEF3C7'],
        ];
    @endphp

    <div class="module-progress-list">
        @foreach ($topics as $key => $topic)
            @php
                $modules = $student->progress->filter(function ($item) use ($key) {
                    return str_starts_with(strtolower($item->module_key), $key);
                });

                $completed = $modules->where('is_completed', true)->count();
                $total = $modules->count();

                $percentage = $total > 0
                    ? round(($completed / $total) * 100)
                    : 0;
            @endphp

            <div class="module-progress-item">
                <div class="module-progress-heading">
                    <div class="module-title-wrap">
                        <span class="module-icon" style="background: {{ $topic['bg'] }}; color: {{ $topic['color'] }}">
                            {{ strtoupper(substr($topic['label'], 0, 2)) }}
                        </span>

                        <strong>{{ $topic['label'] }}</strong>
                    </div>

                    <span class="module-count">
                        {{ $completed }} / {{ $total }} modul
                    </span>
                </div>

                <div class="progress-track">
                    <div class="progress-fill" style="width: {{ $percentage }}%; background: {{ $topic['color'] }}"></div>
                </div>

                <div class="progress-footer">
                    <small>{{ $percentage }}% selesai</small>

                    @if ($percentage == 100 && $total > 0)
                        <span class="progress-complete-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m9 12 2 2 4-4"/></svg>
                            Selesai
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="module-history">
        <h4>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Riwayat Modul
        </h4>

        @forelse ($student->progress->sortByDesc('completed_at') as $progress)
            <div class="history-row">
                <div class="history-row-icon" style="background: {{ $progress->is_completed ? '#D1FAE5' : '#FEE2E2' }}; color: {{ $progress->is_completed ? '#059669' : '#DC2626' }}">
                    @if ($progress->is_completed)
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 12 2 2 4-4"/></svg>
                    @else
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                    @endif
                </div>

                <div class="history-row-info">
                    <strong>{{ $progress->module_key }}</strong>

                    <small>
                        @if ($progress->is_completed)
                            Diselesaikan
                            {{ $progress->completed_at ? \Carbon\Carbon::parse($progress->completed_at)->format('d M Y') : '' }}
                        @else
                            Belum diselesaikan
                        @endif
                    </small>
                </div>

                <span class="{{ $progress->is_completed ? 'status-complete' : 'status-pending' }}">
                    {{ $progress->is_completed ? 'Selesai' : 'Belum selesai' }}
                </span>
            </div>
        @empty
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                <p>Belum ada progres materi yang tercatat.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ===== RIWAYAT KUIS ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                Riwayat Kuis
            </h3>

            <p>Hasil pengerjaan kuis mahasiswa.</p>
        </div>

        <span class="panel-badge">
            {{ $student->quizResults->count() }} Kuis
        </span>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Kuis</th>
                    <th>Benar</th>
                    <th>Total Soal</th>
                    <th>Nilai</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($student->quizResults->sortByDesc('completed_at') as $quiz)
                    @php
                        $scorePercent = $quiz->total_questions > 0
                            ? round(($quiz->correct_answers / $quiz->total_questions) * 100)
                            : 0;

                        $scoreClass = $scorePercent >= 80
                            ? 'score-high'
                            : ($scorePercent >= 60 ? 'score-mid' : 'score-low');
                    @endphp

                    <tr>
                        <td>
                            <div class="table-cell-main">
                                <span class="table-icon icon-quiz">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                </span>

                                {{ $quiz->quiz_key }}
                            </div>
                        </td>

                        <td>{{ $quiz->correct_answers }}</td>
                        <td>{{ $quiz->total_questions }}</td>

                        <td>
                            <span class="score-badge {{ $scoreClass }}">
                                {{ $quiz->score }}
                            </span>
                        </td>

                        <td>
                            {{ $quiz->completed_at ? \Carbon\Carbon::parse($quiz->completed_at)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="table-empty">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                <p>Belum ada hasil kuis yang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== RIWAYAT GAME ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg>
                Riwayat Game
            </h3>

            <p>Aktivitas permainan dan hasil yang diperoleh mahasiswa.</p>
        </div>

        <span class="panel-badge">
            {{ $student->gameResults->count() }} Game
        </span>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Game</th>
                    <th>Skor</th>
                    <th>Jawaban Benar</th>
                    <th>Durasi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($student->gameResults->sortByDesc('played_at') as $game)
                    <tr>
                        <td>
                            <div class="table-cell-main">
                                <span class="table-icon icon-game">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg>
                                </span>

                                {{ $game->game_key }}
                            </div>
                        </td>

                        <td>
                            <strong class="game-score">{{ $game->score }}</strong>
                        </td>

                        <td>
                            {{ $game->correct_answers !== null
                                ? $game->correct_answers . ' / ' . ($game->total_questions ?? '-')
                                : '-' }}
                        </td>

                        <td>
                            @if ($game->duration_seconds !== null)
                                <span class="duration-badge">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>

                                    {{ intdiv((int) $game->duration_seconds, 60) }}:{{ str_pad((string) ((int) $game->duration_seconds % 60), 2, '0', STR_PAD_LEFT) }}
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $game->played_at ? \Carbon\Carbon::parse($game->played_at)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="table-empty">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="6" y1="12" x2="10" y2="12"/></svg>
                                <p>Belum ada hasil game yang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== RIWAYAT POIN ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                Riwayat Gamifikasi
            </h3>

            <p>Perolehan poin dari aktivitas pembelajaran mahasiswa.</p>
        </div>

        <span class="panel-badge panel-badge-featured">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            {{ number_format($totalPoints) }} Poin
        </span>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Poin</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($student->pointTransactions->sortByDesc('created_at') as $transaction)
                    <tr>
                        <td>
                            <div class="table-cell-main">
                                <span class="table-icon icon-points">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                </span>

                                {{ $transaction->activity_type }}
                            </div>
                        </td>

                        <td class="text-muted">
                            {{ $transaction->description ?? $transaction->reference_key }}
                        </td>

                        <td>
                            <span class="point-badge">
                                +{{ number_format($transaction->points) }}
                            </span>
                        </td>

                        <td>
                            {{ $transaction->created_at ? $transaction->created_at->format('d M Y') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="table-empty">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                <p>Belum ada perolehan poin yang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== TARGET BELAJAR ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                Target Belajar Mahasiswa
            </h3>

            <p>Target pribadi dan perkembangan penyelesaiannya.</p>
        </div>

        <span class="panel-badge">
            {{ $student->learningTargets->count() }} Target
        </span>
    </div>

    <div class="target-grid">
        @forelse ($student->learningTargets->sortByDesc('created_at') as $target)
            <div class="target-card {{ $target->is_completed ? 'target-completed' : '' }}">
                <div class="target-card-header">
                    <div class="target-status-icon" style="background: {{ $target->is_completed ? '#D1FAE5' : '#FEF3C7' }}; color: {{ $target->is_completed ? '#059669' : '#D97706' }}">
                        @if ($target->is_completed)
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 12 2 2 4-4"/></svg>
                        @else
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        @endif
                    </div>

                    <span class="{{ $target->is_completed ? 'status-complete' : 'status-pending' }}">
                        {{ $target->is_completed ? 'Selesai' : 'Aktif' }}
                    </span>
                </div>

                <div class="target-card-body">
                    <h4>{{ $target->title }}</h4>

                    @if ($target->description)
                        <p>{{ $target->description }}</p>
                    @endif
                </div>

                <div class="target-card-footer">
                    <div class="target-meta">
                        <span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>

                            {{ $target->target_date ? \Carbon\Carbon::parse($target->target_date)->format('d M Y') : 'Tanpa tenggat' }}
                        </span>

                        @if ($target->completed_at)
                            <span class="completed-date">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>

                                {{ \Carbon\Carbon::parse($target->completed_at)->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <p>Belum ada target belajar yang dibuat mahasiswa.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ===== REFLEKSI ===== --}}
<div class="admin-panel detail-section">
    <div class="detail-section-heading">
        <div>
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Refleksi Pembelajaran
            </h3>

            <p>Catatan evaluasi diri mahasiswa selama proses belajar.</p>
        </div>

        <span class="panel-badge">
            {{ $student->reflections->count() }} Refleksi
        </span>
    </div>

    <div class="reflection-list">
        @forelse ($student->reflections->sortByDesc('created_at') as $reflection)
            <div class="reflection-card">
                <div class="reflection-card-header">
                    <div class="reflection-header-left">
                        <span class="reflection-date">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>

                            {{ $reflection->created_at ? $reflection->created_at->format('d F Y') : '-' }}
                        </span>

                        @if ($reflection->mood)
                            <span class="mood-badge">
                                {{ $reflection->mood }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="reflection-body">
                    @if ($reflection->reflection)
                        <div class="reflection-item">
                            <span class="reflection-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                Refleksi
                            </span>

                            <p>{{ $reflection->reflection }}</p>
                        </div>
                    @endif

                    @if ($reflection->obstacles)
                        <div class="reflection-item">
                            <span class="reflection-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                                Hambatan yang Dihadapi
                            </span>

                            <p>{{ $reflection->obstacles }}</p>
                        </div>
                    @endif

                    @if ($reflection->improvement_plan)
                        <div class="reflection-item">
                            <span class="reflection-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                                Rencana Perbaikan
                            </span>

                            <p>{{ $reflection->improvement_plan }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <p>Belum ada refleksi pembelajaran yang dikirim mahasiswa.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ===== ANIMATION COUNTER ===== --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('[data-count]');

    counters.forEach(counter => {
        const target = parseFloat(counter.dataset.count) || 0;
        const isDecimal = target % 1 !== 0;

        if (target <= 0) {
            counter.textContent = isDecimal
                ? target.toFixed(1)
                : target.toLocaleString('id-ID');
            return;
        }

        const duration = 1500;
        const startTime = performance.now();

        function animateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            const current = target * easedProgress;

            counter.textContent = isDecimal
                ? current.toFixed(1)
                : Math.floor(current).toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animateCounter);
            } else {
                counter.textContent = isDecimal
                    ? target.toFixed(1)
                    : target.toLocaleString('id-ID');
            }
        }

        requestAnimationFrame(animateCounter);
    });
});
</script>

@endsection
