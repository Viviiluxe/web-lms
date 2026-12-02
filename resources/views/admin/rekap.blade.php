
@extends('admin.layout')

@section('title', 'Rekap Penelitian')
@section('page-heading', 'Rekap Penelitian')

@section('content')

<div class="page-intro">
    <h2>Rekapitulasi Data Penelitian</h2>
    <p>Ringkasan aktivitas pembelajaran, gamifikasi, dan self-regulated learning seluruh mahasiswa.</p>
</div>

<div class="research-export-bar">
    <div>
        <strong>Data Rekap Mahasiswa</strong>
        <p>Unduh ringkasan aktivitas seluruh mahasiswa dalam format CSV.</p>
    </div>

    <a href="{{ route('admin.rekap.export') }}" class="export-button">
        <span>↓</span> Unduh Rekap CSV
    </a>
</div>

<div class="research-section-title">
    <h3>Gambaran Umum</h3>
    <p>Akumulasi data dari seluruh akun mahasiswa.</p>
</div>

<div class="research-stats-grid">
    <div class="research-stat-card">
        <span>Total Mahasiswa</span>
        <strong>{{ number_format($totalStudents) }}</strong>
        <small>Akun mahasiswa terdaftar</small>
    </div>

    <div class="research-stat-card">
        <span>Materi Diselesaikan</span>
        <strong>{{ number_format($completedMaterials) }}</strong>
        <small>Total modul selesai</small>
    </div>

    <div class="research-stat-card">
        <span>Rata-rata Nilai Kuis</span>
        <strong>{{ number_format($averageQuizScore, 1) }}</strong>
        <small>Dari {{ number_format($totalQuizAttempts) }} pengerjaan kuis</small>
    </div>

    <div class="research-stat-card">
        <span>Aktivitas Game</span>
        <strong>{{ number_format($totalGamePlays) }}</strong>
        <small>Total permainan tercatat</small>
    </div>

    <div class="research-stat-card">
        <span>Total Poin</span>
        <strong>{{ number_format($totalPoints) }}</strong>
        <small>Poin gamifikasi mahasiswa</small>
    </div>

    <div class="research-stat-card">
        <span>Target Belajar</span>
        <strong>{{ number_format($completedTargets) }} / {{ number_format($totalTargets) }}</strong>
        <small>Target yang telah diselesaikan</small>
    </div>

    <div class="research-stat-card">
        <span>Refleksi Pembelajaran</span>
        <strong>{{ number_format($totalReflections) }}</strong>
        <small>Catatan refleksi mahasiswa</small>
    </div>
</div>

<div class="admin-panel research-table-panel">
    <div class="panel-heading">
        <div>
            <h3>Rekap Aktivitas per Mahasiswa</h3>
            <p>Perbandingan data aktivitas pembelajaran setiap mahasiswa.</p>
        </div>
        <span class="panel-count">{{ number_format($totalStudents) }} Mahasiswa</span>
    </div>

    <div class="table-wrapper">
        <table class="admin-table research-table">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Materi Selesai</th>
                    <th>Kuis</th>
                    <th>Rata-rata Nilai</th>
                    <th>Game</th>
                    <th>Poin</th>
                    <th>Target Selesai</th>
                    <th>Refleksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>
                            <div class="student-name">
                                <span class="student-avatar">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </span>
                                <div>
                                    <strong>{{ $student->name }}</strong>
                                    <small>{{ $student->email }}</small>
                                </div>
                            </div>
                        </td>

                        <td>{{ $student->completed_materials }}</td>
                        <td>{{ $student->quiz_results_count }}</td>
                        <td>
                            {{ $student->average_quiz_score !== null
                                ? number_format($student->average_quiz_score, 1)
                                : '-' }}
                        </td>
                        <td>{{ $student->game_results_count }}</td>
                        <td>{{ number_format($student->total_points ?? 0) }}</td>
                        <td>
                            {{ $student->completed_targets }}
                            / {{ $student->learning_targets_count }}
                        </td>
                        <td>{{ $student->reflections_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="student-empty">
                            Belum ada data mahasiswa untuk direkap.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="research-disclaimer">
    <strong>Catatan Penggunaan Data</strong>
    <p>
        Rekap ini merupakan ringkasan aktivitas yang tercatat di dalam WebDev LMS.
        Data dapat digunakan sebagai bahan evaluasi dan pendukung pengolahan hasil penelitian.
        Pastikan interpretasi hasil tetap disesuaikan dengan instrumen dan metode penelitian.
    </p>
</div>

@endsection
