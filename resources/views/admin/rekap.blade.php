@extends('admin.layout')

@section('title', 'Rekap Penelitian')
@section('page-heading', 'Rekap Penelitian')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-research.css') }}">

@php
    // ---- Nilai aman: null dari controller tidak membuat halaman error ----
    $totalStudents     = (int) ($totalStudents ?? 0);
    $completedMaterials = (int) ($completedMaterials ?? 0);
    $totalGamePlays    = (int) ($totalGamePlays ?? 0);
    $totalPoints       = (int) ($totalPoints ?? 0);
    $completedTargets  = (int) ($completedTargets ?? 0);
    $totalTargets      = (int) ($totalTargets ?? 0);
    $totalReflections  = (int) ($totalReflections ?? 0);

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

    $totalQuizAttempts = $totalPaket;
    $averageQuizScore  = round((float) ($quizSemua->avg('score') ?? 0), 1);

    $paketUntuk = function ($student) use ($isTantangan, $normKey) {
        $kuis = $student->quizResults->reject(fn ($r) => $isTantangan($r->quiz_key))->count();
        $tantangan = $student->quizResults->filter(fn ($r) => $isTantangan($r->quiz_key))->pluck('quiz_key')
            ->concat($student->progress->filter(fn ($p) => $isTantangan($p->module_key) && $p->is_completed)->pluck('module_key'))
            ->map($normKey)->unique()->count();

        return $kuis + $tantangan;
    };

    $n   = fn ($value, $dec = 0) => number_format((float) $value, $dec, ',', '.');
    $pct = fn ($part, $whole) => $whole > 0 ? min(100, round(($part / $whole) * 100)) : 0;

    $targetPct = $pct($completedTargets, $totalTargets);
    $quizPct   = min(100, max(0, $averageQuizScore));

    $cards = [
        ['label' => 'Total mahasiswa',       'value' => $n($totalStudents),      'sub' => 'Akun mahasiswa terdaftar',                         'icon' => 'users',  'tone' => 'pink'],
        ['label' => 'Materi diselesaikan',   'value' => $n($completedMaterials), 'sub' => 'Total modul selesai',                              'icon' => 'book',   'tone' => 'blue'],
        ['label' => 'Kuis & tantangan selesai', 'value' => $n($totalPaket),      'sub' => $n($totalKuis) . ' kuis · ' . $n($totalTantangan) . ' tantangan', 'icon' => 'check', 'tone' => 'green'],
        ['label' => 'Rata-rata nilai kuis & tantangan', 'value' => $n($averageQuizScore, 1), 'sub' => 'Dari ' . $n($totalQuizAttempts) . ' pengerjaan', 'icon' => 'chart', 'tone' => 'pink', 'bar' => $quizPct],
        ['label' => 'Aktivitas game',        'value' => $n($totalGamePlays),     'sub' => 'Total permainan tercatat',                         'icon' => 'game',   'tone' => 'amber'],
        ['label' => 'Total poin',            'value' => $n($totalPoints),        'sub' => 'Poin gamifikasi mahasiswa',                        'icon' => 'star',   'tone' => 'gold'],
        ['label' => 'Target belajar',        'value' => $n($completedTargets) . ' / ' . $n($totalTargets), 'sub' => 'Target yang telah diselesaikan', 'icon' => 'target', 'tone' => 'purple', 'bar' => $targetPct],
        ['label' => 'Refleksi pembelajaran', 'value' => $n($totalReflections),   'sub' => 'Catatan refleksi mahasiswa',                      'icon' => 'msg',    'tone' => 'teal'],
    ];
@endphp

{{-- Sprite ikon --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="r-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="r-book" viewBox="0 0 24 24"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></symbol>
    <symbol id="r-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="r-chart" viewBox="0 0 24 24"><path d="M12 20V10M18 20V4M6 20v-4"/></symbol>
    <symbol id="r-game" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="15.5" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/></symbol>
    <symbol id="r-star" viewBox="0 0 24 24"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></symbol>
    <symbol id="r-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol>
    <symbol id="r-msg" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
    <symbol id="r-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
    <symbol id="r-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="r-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="r-sort" viewBox="0 0 24 24"><path d="m8 9 4-4 4 4M8 15l4 4 4-4"/></symbol>
    <symbol id="r-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></symbol>
</svg>

<div class="admin-research-page">

    {{-- ============ HEADER ============ --}}
    <header class="rk-intro">
        <h2>Rekapitulasi Data Penelitian</h2>
        <p>Ringkasan aktivitas pembelajaran, gamifikasi, dan self-regulated learning seluruh mahasiswa.</p>
    </header>

    {{-- ============ EKSPOR ============ --}}
    <section class="rk-export">
        <div class="rk-export-icon" aria-hidden="true">
            <svg class="ic" width="26" height="26"><use href="#r-file"/></svg>
        </div>

        <div class="rk-export-text">
            <strong>Data rekap mahasiswa</strong>
            <p>Unduh ringkasan aktivitas seluruh mahasiswa dalam format CSV.</p>
        </div>

        <a href="{{ route('admin.rekap.export') }}" class="export-button">
            <svg class="ic" width="18" height="18" aria-hidden="true"><use href="#r-download"/></svg>
            Unduh rekap CSV
        </a>
    </section>

    {{-- ============ GAMBARAN UMUM ============ --}}
    <div class="rk-heading">
        <h3>Gambaran umum</h3>
        <p>Akumulasi data dari seluruh akun mahasiswa.</p>
    </div>

    <div class="rk-stats">
        @foreach ($cards as $card)
            <article class="rk-stat">
                <div class="rk-stat-top">
                    <span>{{ $card['label'] }}</span>
                    <div class="rk-ico tone-{{ $card['tone'] }}" aria-hidden="true">
                        <svg class="ic {{ $card['icon'] === 'star' ? 'ic-fill' : '' }}" width="19" height="19"><use href="#r-{{ $card['icon'] }}"/></svg>
                    </div>
                </div>

                <strong>{{ $card['value'] }}</strong>
                <small>{{ $card['sub'] }}</small>

                @isset ($card['bar'])
                    <div class="rk-bar" role="progressbar" aria-valuenow="{{ $card['bar'] }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="tone-fill-{{ $card['tone'] }}" style="width: {{ $card['bar'] }}%"></div>
                    </div>
                @endisset
            </article>
        @endforeach
    </div>

    {{-- ============ TABEL REKAP ============ --}}
    <section class="rk-panel">
        <header class="rk-panel-head">
            <div>
                <h3>Rekap aktivitas per mahasiswa</h3>
                <p>Perbandingan data aktivitas pembelajaran setiap mahasiswa.</p>
            </div>

            <span class="rk-count" id="rkCount" data-total="{{ $totalStudents }}">
                {{ $n($totalStudents) }} mahasiswa
            </span>
        </header>

        <div class="rk-toolbar">
            <label class="rk-search">
                <svg class="ic" width="18" height="18" aria-hidden="true"><use href="#r-search"/></svg>
                <input type="search" id="rkSearch" placeholder="Cari nama atau email..." aria-label="Cari mahasiswa" autocomplete="off">
            </label>
            <span class="rk-hint">Klik judul kolom untuk mengurutkan.</span>
        </div>

        <div class="rk-table-wrap">
            <table class="rk-table" id="rkTable">
                <thead>
                    <tr>
                        <th data-type="text"><button type="button">Mahasiswa <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Materi selesai <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Kuis & tantangan <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Rata-rata nilai <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Game <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Poin <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Target selesai <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                        <th data-type="num"><button type="button">Refleksi <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#r-sort"/></svg></button></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        @php
                            $avg        = $student->average_quiz_score;
                            $avgClass   = $avg === null ? '' : ($avg >= 80 ? 'score-high' : ($avg >= 60 ? 'score-mid' : 'score-low'));
                            $tDone      = (int) $student->completed_targets;
                            $tTotal     = (int) $student->learning_targets_count;
                            $points     = (int) ($student->total_points ?? 0);
                            $paket      = $paketUntuk($student);
                        @endphp

                        <tr data-search="{{ mb_strtolower($student->name . ' ' . $student->email) }}">
                            <td data-sort="{{ mb_strtolower($student->name) }}">
                                <div class="student-name">
                                    <span class="student-avatar rk-av-{{ $loop->index % 4 }}" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($student->name ?? '?', 0, 1)) }}
                                    </span>
                                    <div class="rk-person">
                                        <strong>{{ $student->name }}</strong>
                                        <small>{{ $student->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td data-sort="{{ (int) $student->completed_materials }}">
                                <span class="rk-chip chip-blue">{{ $n($student->completed_materials) }}</span>
                            </td>

                            <td data-sort="{{ $paket }}">
                                {{ $n($paket) }}
                            </td>

                            <td data-sort="{{ $avg !== null ? $avg : -1 }}">
                                @if ($avg !== null)
                                    <span class="rk-score {{ $avgClass }}">{{ $n($avg, 1) }}</span>
                                @else
                                    <span class="rk-dash">-</span>
                                @endif
                            </td>

                            <td data-sort="{{ (int) $student->game_results_count }}">
                                {{ $n($student->game_results_count) }}
                            </td>

                            <td data-sort="{{ $points }}">
                                <span class="rk-points">{{ $n($points) }}</span>
                            </td>

                            <td data-sort="{{ $tDone }}">
                                <div class="rk-target">
                                    <span>{{ $tDone }} / {{ $tTotal }}</span>
                                    <div class="rk-mini-bar"><div style="width: {{ $pct($tDone, $tTotal) }}%"></div></div>
                                </div>
                            </td>

                            <td data-sort="{{ (int) $student->reflections_count }}">
                                {{ $n($student->reflections_count) }}
                            </td>
                        </tr>
                    @empty
                        <tr class="rk-static-row">
                            <td colspan="8">
                                <div class="rk-empty">
                                    <div class="rk-empty-icon" aria-hidden="true"><svg class="ic" width="26" height="26"><use href="#r-users"/></svg></div>
                                    <strong>Belum ada data</strong>
                                    <p>Belum ada data mahasiswa untuk direkap.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr class="rk-static-row" id="rkNoResult" hidden>
                        <td colspan="8">
                            <div class="rk-empty">
                                <div class="rk-empty-icon" aria-hidden="true"><svg class="ic" width="26" height="26"><use href="#r-search"/></svg></div>
                                <strong>Mahasiswa tidak ditemukan</strong>
                                <p>Coba kata kunci nama atau email yang lain.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- ============ CATATAN ============ --}}
    <aside class="research-disclaimer">
        <div class="rk-note-icon" aria-hidden="true">
            <svg class="ic" width="22" height="22"><use href="#r-info"/></svg>
        </div>
        <div>
            <strong>Catatan penggunaan data</strong>
            <p>
                Rekap ini merupakan ringkasan aktivitas yang tercatat di dalam WebDev LMS.
                Data dapat digunakan sebagai bahan evaluasi dan pendukung pengolahan hasil penelitian.
                Pastikan interpretasi hasil tetap disesuaikan dengan instrumen dan metode penelitian.
            </p>
        </div>
    </aside>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table    = document.getElementById('rkTable');
    const tbody    = table.querySelector('tbody');
    const search   = document.getElementById('rkSearch');
    const counter  = document.getElementById('rkCount');
    const noResult = document.getElementById('rkNoResult');
    const total    = parseInt(counter.dataset.total, 10) || 0;

    const dataRows = () => Array.from(tbody.querySelectorAll('tr[data-search]'));

    // ---- Pencarian ----
    function applyFilter() {
        const keyword = search.value.trim().toLowerCase();
        let visible = 0;

        dataRows().forEach(function (row) {
            const match = row.dataset.search.includes(keyword);
            row.hidden = !match;
            if (match) visible++;
        });

        noResult.hidden = !(dataRows().length > 0 && visible === 0);

        counter.textContent = keyword
            ? visible + ' dari ' + total.toLocaleString('id-ID') + ' mahasiswa'
            : total.toLocaleString('id-ID') + ' mahasiswa';
    }

    search.addEventListener('input', applyFilter);

    // ---- Pengurutan ----
    table.querySelectorAll('thead th').forEach(function (th, index) {
        const btn = th.querySelector('button');
        if (!btn) return;

        btn.addEventListener('click', function () {
            const asc  = th.getAttribute('aria-sort') !== 'ascending';
            const type = th.dataset.type;

            table.querySelectorAll('thead th').forEach(function (other) {
                other.removeAttribute('aria-sort');
            });
            th.setAttribute('aria-sort', asc ? 'ascending' : 'descending');

            const rows = dataRows().sort(function (a, b) {
                const x = a.children[index].dataset.sort;
                const y = b.children[index].dataset.sort;
                const result = type === 'num'
                    ? parseFloat(x) - parseFloat(y)
                    : x.localeCompare(y, 'id');
                return asc ? result : -result;
            });

            rows.forEach(function (row) { tbody.insertBefore(row, noResult); });
        });
    });
});
</script>

@endsection