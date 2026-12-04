@extends('admin.layout')

@section('title', 'Data Mahasiswa')
@section('page-heading', 'Data Mahasiswa')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-students.css') }}">

<style>
    /* Tambahan kecil: rincian paket di bawah chip, tidak mengubah CSS lama */
    .sl-cell-note{display:block;margin-top:4px;font-size:11px;color:#8a8f98;}
</style>

@php
    // Nilai aman bila controller mengirim null
    $search        = $search ?? '';
    $totalStudents = (int) ($totalStudents ?? 0);

    // ---- Paket kuis & tantangan (logika sama dengan detail mahasiswa) ----
    $isTantangan = fn ($key) => str_contains(strtolower((string) $key), 'challenge')
        || str_contains(strtolower((string) $key), 'tantangan');
    $normKey = fn ($key) => preg_replace('/[^a-z0-9]/', '', strtolower((string) $key));

    $paketUntuk = function ($student) use ($isTantangan, $normKey) {
        $kuis = $student->quizResults->reject(fn ($r) => $isTantangan($r->quiz_key))->count();
        $tantangan = $student->quizResults->filter(fn ($r) => $isTantangan($r->quiz_key))->pluck('quiz_key')
            ->concat($student->progress->filter(fn ($p) => $isTantangan($p->module_key) && $p->is_completed)->pluck('module_key'))
            ->map($normKey)->unique()->count();

        return ['kuis' => $kuis, 'tantangan' => $tantangan, 'total' => $kuis + $tantangan];
    };
@endphp

{{-- Sprite ikon --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="s-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="s-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="s-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="s-book" viewBox="0 0 24 24"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></symbol>
    <symbol id="s-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="s-game" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="15.5" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/></symbol>
    <symbol id="s-cal" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></symbol>
    <symbol id="s-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="s-prev" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></symbol>
    <symbol id="s-next" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
</svg>

<div class="admin-students-page">

    {{-- ============ HEADER ============ --}}
    <header class="sl-intro">
        <div class="sl-intro-text">
            <h2>Data Mahasiswa</h2>
            <p>Kelola dan pantau perkembangan aktivitas belajar setiap mahasiswa.</p>
        </div>

        <div class="sl-summary">
            <div class="sl-summary-icon" aria-hidden="true">
                <svg class="ic" width="24" height="24"><use href="#s-users"/></svg>
            </div>
            <div>
                <span>Total mahasiswa terdaftar</span>
                <strong>{{ number_format($totalStudents, 0, ',', '.') }} Mahasiswa</strong>
            </div>
        </div>
    </header>

    {{-- ============ PANEL DAFTAR ============ --}}
    <section class="sl-panel">

        <div class="sl-toolbar">
            <div class="sl-toolbar-text">
                <h3>Daftar Mahasiswa</h3>
                <p>Informasi akun dan aktivitas pembelajaran mahasiswa.</p>
            </div>

            <form action="{{ route('admin.mahasiswa') }}" method="GET" class="sl-search" role="search">
                <label class="sl-search-field">
                    <svg class="ic" width="18" height="18" aria-hidden="true"><use href="#s-search"/></svg>
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau email..."
                        aria-label="Cari nama atau email mahasiswa"
                        autocomplete="off"
                    >
                </label>

                <button type="submit" class="sl-btn">Cari</button>

                @if ($search)
                    <a href="{{ route('admin.mahasiswa') }}" class="sl-reset">
                        <svg class="ic" width="14" height="14" aria-hidden="true"><use href="#s-x"/></svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($search)
            <p class="sl-result-note">
                Hasil pencarian untuk <strong>"{{ $search }}"</strong>
                @if ($students->count())
                    : {{ number_format($students->total(), 0, ',', '.') }} mahasiswa ditemukan.
                @endif
            </p>
        @endif

        <div class="sl-table-wrap">
            <table class="sl-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Materi selesai</th>
                        <th>Kuis & tantangan</th>
                        <th>Game dimainkan</th>
                        <th>Tanggal daftar</th>
                        <th class="sl-th-action"><span class="sl-sr">Aksi</span></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        @php $paket = $paketUntuk($student); @endphp
                        <tr data-href="{{ route('admin.mahasiswa.show', $student->id) }}">
                            <td data-label="Mahasiswa">
                                <a href="{{ route('admin.mahasiswa.show', $student->id) }}"
                                   class="student-name student-detail-link">
                                    <span class="student-avatar sl-av-{{ $student->id % 4 }}" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($student->name ?? '?', 0, 1)) }}
                                    </span>
                                    <span class="sl-person">
                                        <strong>{{ $student->name }}</strong>
                                        <small>{{ $student->email }}</small>
                                    </span>
                                </a>
                            </td>

                            <td data-label="Materi selesai">
                                <span class="sl-chip chip-blue">
                                    <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#s-book"/></svg>
                                    {{ $student->completed_materials_count }} modul
                                </span>
                            </td>

                            <td data-label="Kuis & tantangan">
                                <span class="sl-chip chip-green"
                                      title="{{ $paket['kuis'] }} kuis · {{ $paket['tantangan'] }} tantangan">
                                    <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#s-check"/></svg>
                                    {{ $paket['total'] }} selesai
                                </span>
                                <small class="sl-cell-note">{{ $paket['kuis'] }} kuis · {{ $paket['tantangan'] }} tantangan</small>
                            </td>

                            <td data-label="Game dimainkan">
                                <span class="sl-chip chip-amber">
                                    <svg class="ic" width="13" height="13" aria-hidden="true"><use href="#s-game"/></svg>
                                    {{ $student->game_results_count }} kali
                                </span>
                            </td>

                            <td data-label="Tanggal daftar" class="sl-date">
                                <svg class="ic" width="14" height="14" aria-hidden="true"><use href="#s-cal"/></svg>
                                {{ $student->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="sl-td-action">
                                <a href="{{ route('admin.mahasiswa.show', $student->id) }}" class="sl-detail-btn">
                                    Detail
                                    <svg class="ic" width="14" height="14" aria-hidden="true"><use href="#s-arrow"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="sl-empty-row">
                            <td colspan="6">
                                <div class="sl-empty">
                                    <div class="sl-empty-icon" aria-hidden="true">
                                        <svg class="ic" width="28" height="28"><use href="{{ $search ? '#s-search' : '#s-users' }}"/></svg>
                                    </div>

                                    @if ($search)
                                        <strong>Mahasiswa tidak ditemukan</strong>
                                        <p>Tidak ada hasil untuk kata kunci "{{ $search }}". Coba nama atau email lain.</p>
                                        <a href="{{ route('admin.mahasiswa') }}" class="sl-btn sl-btn-ghost">Tampilkan semua</a>
                                    @else
                                        <strong>Belum ada mahasiswa</strong>
                                        <p>Belum ada mahasiswa yang terdaftar.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ============ PAGINASI ============ --}}
        @if ($students->hasPages())
            @php
                $paged   = $students->withQueryString();
                $current = $paged->currentPage();
                $last    = $paged->lastPage();
                $from    = max(1, $current - 2);
                $to      = min($last, $current + 2);
            @endphp

            <nav class="sl-pagination" aria-label="Navigasi halaman">
                <p class="sl-page-info">
                    Menampilkan {{ $paged->firstItem() }}–{{ $paged->lastItem() }}
                    dari {{ number_format($paged->total(), 0, ',', '.') }} mahasiswa
                </p>

                <ul>
                    <li>
                        @if ($paged->onFirstPage())
                            <span class="sl-page is-disabled" aria-disabled="true">
                                <svg class="ic" width="16" height="16" aria-hidden="true"><use href="#s-prev"/></svg>
                                <span class="sl-sr">Sebelumnya</span>
                            </span>
                        @else
                            <a class="sl-page" href="{{ $paged->previousPageUrl() }}" rel="prev">
                                <svg class="ic" width="16" height="16" aria-hidden="true"><use href="#s-prev"/></svg>
                                <span class="sl-sr">Sebelumnya</span>
                            </a>
                        @endif
                    </li>

                    @if ($from > 1)
                        <li><a class="sl-page" href="{{ $paged->url(1) }}">1</a></li>
                        @if ($from > 2)
                            <li><span class="sl-page is-gap">…</span></li>
                        @endif
                    @endif

                    @for ($page = $from; $page <= $to; $page++)
                        <li>
                            @if ($page === $current)
                                <span class="sl-page is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="sl-page" href="{{ $paged->url($page) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endfor

                    @if ($to < $last)
                        @if ($to < $last - 1)
                            <li><span class="sl-page is-gap">…</span></li>
                        @endif
                        <li><a class="sl-page" href="{{ $paged->url($last) }}">{{ $last }}</a></li>
                    @endif

                    <li>
                        @if ($paged->hasMorePages())
                            <a class="sl-page" href="{{ $paged->nextPageUrl() }}" rel="next">
                                <svg class="ic" width="16" height="16" aria-hidden="true"><use href="#s-next"/></svg>
                                <span class="sl-sr">Berikutnya</span>
                            </a>
                        @else
                            <span class="sl-page is-disabled" aria-disabled="true">
                                <svg class="ic" width="16" height="16" aria-hidden="true"><use href="#s-next"/></svg>
                                <span class="sl-sr">Berikutnya</span>
                            </span>
                        @endif
                    </li>
                </ul>
            </nav>
        @endif

    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Klik di mana saja pada baris akan membuka halaman detail
    document.querySelectorAll('.sl-table tbody tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function (event) {
            if (event.target.closest('a, button')) return; // link sendiri tetap bekerja normal
            window.location.href = row.dataset.href;
        });
    });
});
</script>

@endsection