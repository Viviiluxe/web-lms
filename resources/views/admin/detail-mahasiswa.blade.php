@extends('admin.layout')

@section('title', 'Detail Mahasiswa')
@section('page-heading', 'Detail Mahasiswa')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-detail.css') }}">

@php
    $isTantangan = fn ($key) => str_contains(strtolower((string) $key), 'challenge')
        || str_contains(strtolower((string) $key), 'tantangan');

    // Kuis murni = baris quiz_results tanpa key tantangan.
    $kuisRows = $student->quizResults->reject(fn ($r) => $isTantangan($r->quiz_key));

    // Tantangan bisa tercatat di quiz_results ATAU di user_progress (module_key challenge:*).
    $tantanganQuiz = $student->quizResults->filter(fn ($r) => $isTantangan($r->quiz_key));
    $tantanganProgress = $student->progress
        ->filter(fn ($p) => $isTantangan($p->module_key) && $p->is_completed);

    $totalKuisMurni = $kuisRows->count();
    $totalTantangan = $tantanganQuiz->count() + $tantanganProgress->count();
    $totalPaket     = $totalKuisMurni + $totalTantangan;

    $nilaiTercatat = $kuisRows->pluck('score')
        ->concat($tantanganQuiz->pluck('score'))
        ->filter(fn ($v) => $v !== null);
    $rataPaket = $nilaiTercatat->count() > 0 ? round($nilaiTercatat->avg(), 1) : 0;

    // Riwayat gabungan kuis + tantangan, urut terbaru.
    $riwayatPaket = $kuisRows->map(fn ($r) => [
            'nama' => $r->quiz_key, 'jenis' => 'kuis',
            'benar' => $r->correct_answers, 'soal' => $r->total_questions,
            'nilai' => $r->score, 'tanggal' => $r->completed_at,
            'ts' => $r->completed_at ? $r->completed_at->getTimestamp() : 0,
        ])
        ->concat($tantanganQuiz->map(fn ($r) => [
            'nama' => $r->quiz_key, 'jenis' => 'tantangan',
            'benar' => $r->correct_answers, 'soal' => $r->total_questions,
            'nilai' => $r->score, 'tanggal' => $r->completed_at,
            'ts' => $r->completed_at ? $r->completed_at->getTimestamp() : 0,
        ]))
        ->concat($tantanganProgress->map(fn ($p) => [
            'nama' => $p->module_key, 'jenis' => 'tantangan',
            'benar' => null, 'soal' => null, 'nilai' => null,
            'tanggal' => $p->completed_at,
            'ts' => $p->completed_at ? \Carbon\Carbon::parse($p->completed_at)->getTimestamp() : 0,
        ]))
        ->sortByDesc('ts')->values();
@endphp

@php
    // ---- Nilai aman (null dari controller tidak membuat halaman error) ----
    $totalMaterials     = (int) ($totalMaterials ?? 0);
    $completedMaterials = (int) ($completedMaterials ?? 0);
    $totalPoints        = (int) ($totalPoints ?? 0);
    $averageQuizScore   = $rataPaket;
    $avgRing            = min(100, max(0, $rataPaket));

    $quizCount = $totalPaket;
    $gameCount = $student->gameResults->count();

    $materialPct = $totalMaterials > 0
        ? min(100, round(($completedMaterials / $totalMaterials) * 100))
        : 0;

    $level         = intdiv($totalPoints, 100) + 1;
    $levelProgress = $totalPoints % 100;

    // Rapikan kunci seperti "html-dasar" menjadi "Html dasar"
    $pretty = fn ($text) => ucfirst(trim(str_replace(['-', '_'], ' ', (string) $text)));

    $fmtDate = fn ($date, $format = 'd M Y') => $date
        ? \Carbon\Carbon::parse($date)->format($format)
        : '-';

    $topics = [
        'html'       => ['label' => 'HTML',       'badge' => 'H',  'color' => '#DC2626', 'bg' => '#FEE2E2'],
        'css'        => ['label' => 'CSS',        'badge' => 'C',  'color' => '#2563EB', 'bg' => '#DBEAFE'],
        'javascript' => ['label' => 'JavaScript', 'badge' => 'JS', 'color' => '#D97706', 'bg' => '#FEF3C7'],
    ];
@endphp

{{-- Sprite ikon: satu kali definisi, dipakai berulang --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="i-back" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></symbol>
    <symbol id="i-chev" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></symbol>
    <symbol id="i-cal" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></symbol>
    <symbol id="i-book" viewBox="0 0 24 24"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M12 20V10M18 20V4M6 20v-4"/></symbol>
    <symbol id="i-game" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="15.5" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/></symbol>
    <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol>
    <symbol id="i-msg" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
    <symbol id="i-warn" viewBox="0 0 24 24"><path d="M12 9v4M12 17h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></symbol>
    <symbol id="i-print" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
</svg>

<div class="admin-detail-page">

    {{-- ============ NAVIGASI ============ --}}
    <div class="dt-nav">
        <a href="{{ route('admin.mahasiswa') }}" class="dt-back">
            <svg class="ic" width="18" height="18"><use href="#i-back"/></svg>
            Kembali ke data mahasiswa
        </a>

        <nav class="dt-breadcrumb" aria-label="Breadcrumb">
            <span>Admin</span>
            <svg class="ic" width="14" height="14"><use href="#i-chev"/></svg>
            <a href="{{ route('admin.mahasiswa') }}">Mahasiswa</a>
            <svg class="ic" width="14" height="14"><use href="#i-chev"/></svg>
            <span class="is-current">{{ $student->name }}</span>
        </nav>
    </div>

    {{-- ============ PROFIL ============ --}}
    <section class="dt-profile">
        <div class="dt-profile-main">
            <div class="dt-avatar" aria-hidden="true">
                {{ mb_strtoupper(mb_substr($student->name ?? '?', 0, 1)) }}
            </div>

            <div class="dt-profile-info">
                <span class="dt-status"><span class="dt-status-dot"></span> Akun terdaftar</span>
                <h1>{{ $student->name }}</h1>

                <div class="dt-profile-meta">
                    <span>
                        <svg class="ic" width="16" height="16"><use href="#i-mail"/></svg>
                        {{ $student->email }}
                    </span>
                    <span>
                        <svg class="ic" width="16" height="16"><use href="#i-cal"/></svg>
                        Terdaftar sejak {{ $fmtDate($student->created_at, 'd F Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="dt-profile-side">
            <div class="dt-level">
                <div class="dt-level-top">
                    <span>Level</span>
                    <strong>{{ $level }}</strong>
                </div>
                <div class="dt-level-bar" role="progressbar" aria-valuenow="{{ $levelProgress }}" aria-valuemin="0" aria-valuemax="100">
                    <div style="width: {{ $levelProgress }}%"></div>
                </div>
                <small>{{ 100 - $levelProgress }} poin lagi ke level {{ $level + 1 }}</small>
            </div>

            <button type="button" class="dt-btn" id="printPage">
                <svg class="ic" width="16" height="16"><use href="#i-print"/></svg>
                Cetak
            </button>
        </div>
    </section>

    {{-- ============ STATISTIK ============ --}}
    <div class="dt-heading">
        <h2>Ringkasan aktivitas</h2>
        <p>Statistik pembelajaran {{ $student->name }}.</p>
    </div>

    <div class="dt-stats">
        <article class="dt-stat">
            <div class="dt-stat-top">
                <span>Materi selesai</span>
                <div class="dt-ico ico-blue"><svg class="ic" width="20" height="20"><use href="#i-book"/></svg></div>
            </div>
            <p class="dt-stat-val" data-count="{{ $completedMaterials }}">0</p>
            <small>dari {{ $totalMaterials }} modul tercatat</small>
            <div class="dt-bar"><div style="width: {{ $materialPct }}%"></div></div>
        </article>

        <article class="dt-stat">
            <div class="dt-stat-top">
                <span>Kuis & tantangan</span>
                <div class="dt-ico ico-green"><svg class="ic" width="20" height="20"><use href="#i-check"/></svg></div>
            </div>
            <p class="dt-stat-val" data-count="{{ $totalPaket }}">0</p>
            <small>{{ $totalKuisMurni }} kuis · {{ $totalTantangan }} tantangan selesai</small>
        </article>

        <article class="dt-stat">
            <div class="dt-stat-top">
                <span>Rata-rata nilai kuis & tantangan</span>
                <div class="dt-ico ico-pink"><svg class="ic" width="20" height="20"><use href="#i-chart"/></svg></div>
            </div>
            <p class="dt-stat-val">
                <span data-count="{{ $averageQuizScore }}" data-decimals="1">0</span><em>/100</em>
            </p>
            <small>skala nilai 0–100</small>
            <div class="dt-ring" aria-hidden="true">
                <svg width="44" height="44" viewBox="0 0 36 36">
                    <circle class="ring-bg" cx="18" cy="18" r="15.9155" fill="none" stroke-width="3"/>
                    <circle class="ring-fill" cx="18" cy="18" r="15.9155" fill="none" stroke-width="3"
                            pathLength="100" stroke-dasharray="{{ $avgRing }} 100"/>
                </svg>
            </div>
        </article>

        <article class="dt-stat">
            <div class="dt-stat-top">
                <span>Total permainan</span>
                <div class="dt-ico ico-amber"><svg class="ic" width="20" height="20"><use href="#i-game"/></svg></div>
            </div>
            <p class="dt-stat-val" data-count="{{ $gameCount }}">0</p>
            <small>permainan tercatat</small>
        </article>

        <article class="dt-stat dt-stat-featured">
            <div class="dt-stat-top">
                <span>Total poin</span>
                <div class="dt-ico ico-gold"><svg class="ic ic-fill" width="20" height="20"><use href="#i-star"/></svg></div>
            </div>
            <p class="dt-stat-val" data-count="{{ $totalPoints }}">0</p>
            <small>poin gamifikasi terkumpul</small>
            <span class="dt-chip">Level {{ $level }}</span>
        </article>
    </div>

    {{-- ============ MENU LONCAT ============ --}}
    <nav class="dt-jump" aria-label="Lompat ke bagian">
        <a href="#sec-materi">Materi</a>
        <a href="#sec-kuis">Kuis & Tantangan</a>
        <a href="#sec-game">Game</a>
        <a href="#sec-poin">Poin</a>
        <a href="#sec-target">Target</a>
        <a href="#sec-refleksi">Refleksi</a>
    </nav>

    {{-- ============ MATERI ============ --}}
    <section class="dt-panel" id="sec-materi">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic" width="20" height="20"><use href="#i-book"/></svg> Progres materi pembelajaran</h3>
                <p>Status penyelesaian modul HTML, CSS, dan JavaScript.</p>
            </div>
            <span class="dt-badge">{{ $materialPct }}% selesai</span>
        </header>

        <div class="dt-topics">
            @foreach ($topics as $key => $topic)
                @php
                    $modules   = $student->progress->filter(fn ($item) => str_starts_with(strtolower((string) $item->module_key), $key));
                    $completed = $modules->where('is_completed', true)->count();
                    $total     = $modules->count();
                    $percent   = $total > 0 ? round(($completed / $total) * 100) : 0;
                @endphp

                <div class="dt-topic">
                    <div class="dt-topic-head">
                        <div class="dt-topic-title">
                            <span class="dt-topic-badge" style="background: {{ $topic['bg'] }}; color: {{ $topic['color'] }}">{{ $topic['badge'] }}</span>
                            <strong>{{ $topic['label'] }}</strong>
                        </div>
                        <span class="dt-muted">{{ $completed }} / {{ $total }} modul</span>
                    </div>

                    <div class="dt-track" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="dt-fill" style="width: {{ $percent }}%; background: {{ $topic['color'] }}"></div>
                    </div>

                    <div class="dt-topic-foot">
                        <small>{{ $percent }}% selesai</small>
                        @if ($percent === 100 && $total > 0)
                            <span class="dt-pill pill-ok">Selesai</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <h4 class="dt-subtitle">
            <svg class="ic" width="18" height="18"><use href="#i-clock"/></svg>
            Riwayat modul
        </h4>

        <div class="dt-history">
            @forelse ($student->progress->sortByDesc('completed_at') as $progress)
                <div class="dt-history-row">
                    <div class="dt-ico dt-ico-sm {{ $progress->is_completed ? 'ico-green' : 'ico-red' }}">
                        <svg class="ic" width="16" height="16"><use href="{{ $progress->is_completed ? '#i-check' : '#i-alert' }}"/></svg>
                    </div>

                    <div class="dt-history-info">
                        <strong>{{ $pretty($progress->module_key) }}</strong>
                        <small>
                            {{ $progress->is_completed
                                ? 'Diselesaikan ' . $fmtDate($progress->completed_at)
                                : 'Belum diselesaikan' }}
                        </small>
                    </div>

                    <span class="dt-pill {{ $progress->is_completed ? 'pill-ok' : 'pill-wait' }}">
                        {{ $progress->is_completed ? 'Selesai' : 'Belum selesai' }}
                    </span>
                </div>
            @empty
                <div class="dt-empty">
                    <svg class="ic" width="40" height="40"><use href="#i-book"/></svg>
                    <p>Belum ada progres materi yang tercatat.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ============ KUIS & TANTANGAN ============ --}}
    <section class="dt-panel" id="sec-kuis">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic" width="20" height="20"><use href="#i-check"/></svg> Riwayat kuis & tantangan</h3>
                <p>Hasil pengerjaan kuis dan coding challenge mahasiswa.</p>
            </div>
            <span class="dt-badge">{{ $totalPaket }} selesai</span>
        </header>

        <div class="dt-table-wrap">
            <table class="dt-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Benar</th>
                        <th>Total soal</th>
                        <th>Nilai</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPaket as $row)
                        @php
                            $scoreClass = $row['nilai'] === null ? '' : ($row['nilai'] >= 80 ? 'score-high' : ($row['nilai'] >= 60 ? 'score-mid' : 'score-low'));
                        @endphp
                        <tr>
                            <td><strong>{{ $pretty($row['nama']) }}</strong></td>
                            <td>
                                @if ($row['jenis'] === 'tantangan')
                                    <span class="dt-pill" style="background:#EDE9FE;color:#7C3AED">Tantangan</span>
                                @else
                                    <span class="dt-pill pill-ok">Kuis</span>
                                @endif
                            </td>
                            <td>{{ $row['benar'] ?? '-' }}</td>
                            <td>{{ $row['soal'] ?? '-' }}</td>
                            <td>
                                @if ($row['nilai'] !== null)
                                    <span class="dt-score {{ $scoreClass }}">{{ $row['nilai'] }}</span>
                                @else
                                    <span class="dt-muted">selesai</span>
                                @endif
                            </td>
                            <td>{{ $fmtDate($row['tanggal']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><div class="dt-empty"><svg class="ic" width="40" height="40"><use href="#i-check"/></svg><p>Belum ada hasil kuis atau tantangan yang tercatat.</p></div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ============ GAME ============ --}}
    <section class="dt-panel" id="sec-game">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic" width="20" height="20"><use href="#i-game"/></svg> Riwayat game</h3>
                <p>Aktivitas permainan dan hasil yang diperoleh mahasiswa.</p>
            </div>
            <span class="dt-badge">{{ $gameCount }} game</span>
        </header>

        <div class="dt-table-wrap">
            <table class="dt-table">
                <thead>
                    <tr>
                        <th>Nama game</th>
                        <th>Skor</th>
                        <th>Jawaban benar</th>
                        <th>Durasi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($student->gameResults->sortByDesc('played_at') as $game)
                        <tr>
                            <td><strong>{{ $pretty($game->game_key) }}</strong></td>
                            <td><strong class="dt-num">{{ $game->score }}</strong></td>
                            <td>
                                {{ $game->correct_answers !== null
                                    ? $game->correct_answers . ' / ' . ($game->total_questions ?? '-')
                                    : '-' }}
                            </td>
                            <td>
                                @if ($game->duration_seconds !== null)
                                    <span class="dt-pill pill-neutral">
                                        <svg class="ic" width="12" height="12"><use href="#i-clock"/></svg>
                                        {{ intdiv((int) $game->duration_seconds, 60) }}:{{ str_pad((string) ((int) $game->duration_seconds % 60), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $fmtDate($game->played_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="dt-empty"><svg class="ic" width="40" height="40"><use href="#i-game"/></svg><p>Belum ada hasil game yang tercatat.</p></div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ============ POIN ============ --}}
    <section class="dt-panel" id="sec-poin">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic ic-fill" width="20" height="20"><use href="#i-star"/></svg> Riwayat gamifikasi</h3>
                <p>Perolehan poin dari aktivitas pembelajaran mahasiswa.</p>
            </div>
            <span class="dt-badge badge-gold">{{ number_format($totalPoints, 0, ',', '.') }} poin</span>
        </header>

        <div class="dt-table-wrap">
            <table class="dt-table">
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
                            <td><strong>{{ $pretty($transaction->activity_type) }}</strong></td>
                            <td class="dt-muted">{{ $transaction->description ?? $transaction->reference_key ?? '-' }}</td>
                            <td><span class="dt-point">+{{ number_format((int) $transaction->points, 0, ',', '.') }}</span></td>
                            <td>{{ $fmtDate($transaction->created_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><div class="dt-empty"><svg class="ic ic-fill" width="40" height="40"><use href="#i-star"/></svg><p>Belum ada perolehan poin yang tercatat.</p></div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ============ TARGET ============ --}}
    <section class="dt-panel" id="sec-target">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic" width="20" height="20"><use href="#i-target"/></svg> Target belajar mahasiswa</h3>
                <p>Target pribadi dan perkembangan penyelesaiannya.</p>
            </div>
            <span class="dt-badge">{{ $student->learningTargets->count() }} target</span>
        </header>

        <div class="dt-targets">
            @forelse ($student->learningTargets->sortByDesc('created_at') as $target)
                <article class="dt-target {{ $target->is_completed ? 'is-done' : '' }}">
                    <div class="dt-target-top">
                        <div class="dt-ico dt-ico-sm {{ $target->is_completed ? 'ico-green' : 'ico-amber' }}">
                            <svg class="ic" width="16" height="16"><use href="{{ $target->is_completed ? '#i-check' : '#i-target' }}"/></svg>
                        </div>
                        <span class="dt-pill {{ $target->is_completed ? 'pill-ok' : 'pill-wait' }}">
                            {{ $target->is_completed ? 'Selesai' : 'Aktif' }}
                        </span>
                    </div>

                    <h4>{{ $target->title }}</h4>
                    @if ($target->description)
                        <p>{{ $target->description }}</p>
                    @endif

                    <footer>
                        <span>
                            <svg class="ic" width="12" height="12"><use href="#i-cal"/></svg>
                            {{ $target->target_date ? $fmtDate($target->target_date) : 'Tanpa tenggat' }}
                        </span>
                        @if ($target->completed_at)
                            <span class="is-ok">
                                <svg class="ic" width="12" height="12"><use href="#i-check"/></svg>
                                Selesai {{ $fmtDate($target->completed_at) }}
                            </span>
                        @endif
                    </footer>
                </article>
            @empty
                <div class="dt-empty dt-empty-wide">
                    <svg class="ic" width="40" height="40"><use href="#i-target"/></svg>
                    <p>Belum ada target belajar yang dibuat mahasiswa.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ============ REFLEKSI ============ --}}
    <section class="dt-panel" id="sec-refleksi">
        <header class="dt-panel-head">
            <div>
                <h3><svg class="ic" width="20" height="20"><use href="#i-msg"/></svg> Refleksi pembelajaran</h3>
                <p>Catatan evaluasi diri mahasiswa selama proses belajar.</p>
            </div>
            <span class="dt-badge">{{ $student->reflections->count() }} refleksi</span>
        </header>

        <div class="dt-reflections">
            @forelse ($student->reflections->sortByDesc('created_at') as $reflection)
                <article class="dt-reflection">
                    <header>
                        <span class="dt-muted">
                            <svg class="ic" width="14" height="14"><use href="#i-cal"/></svg>
                            {{ $fmtDate($reflection->created_at, 'd F Y') }}
                        </span>
                        @if ($reflection->mood)
                            <span class="dt-pill pill-neutral">{{ $reflection->mood }}</span>
                        @endif
                    </header>

                    @if ($reflection->reflection)
                        <div class="dt-ref-item">
                            <span class="dt-ref-label"><svg class="ic" width="14" height="14"><use href="#i-msg"/></svg> Refleksi</span>
                            <p>{{ $reflection->reflection }}</p>
                        </div>
                    @endif

                    @if ($reflection->obstacles)
                        <div class="dt-ref-item">
                            <span class="dt-ref-label"><svg class="ic" width="14" height="14"><use href="#i-warn"/></svg> Hambatan yang dihadapi</span>
                            <p>{{ $reflection->obstacles }}</p>
                        </div>
                    @endif

                    @if ($reflection->improvement_plan)
                        <div class="dt-ref-item">
                            <span class="dt-ref-label"><svg class="ic" width="14" height="14"><use href="#i-chart"/></svg> Rencana perbaikan</span>
                            <p>{{ $reflection->improvement_plan }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <div class="dt-empty">
                    <svg class="ic" width="40" height="40"><use href="#i-msg"/></svg>
                    <p>Belum ada refleksi pembelajaran yang dikirim mahasiswa.</p>
                </div>
            @endforelse
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fmt = (value, decimals) =>
        value.toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });

    // Animasi angka
    document.querySelectorAll('[data-count]').forEach(function (el) {
        const target   = parseFloat(el.dataset.count) || 0;
        const decimals = parseInt(el.dataset.decimals || '0', 10);

        if (reduceMotion || target <= 0) {
            el.textContent = fmt(target, decimals);
            return;
        }

        const start = performance.now();
        const duration = 1100;

        (function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = target * eased;

            el.textContent = fmt(decimals ? value : Math.floor(value), decimals);

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = fmt(target, decimals);
            }
        })(start);
    });

    // Tombol cetak
    const printBtn = document.getElementById('printPage');
    if (printBtn) {
        printBtn.addEventListener('click', function () { window.print(); });
    }
});
</script>

@endsection