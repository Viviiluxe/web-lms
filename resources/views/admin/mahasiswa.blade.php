
@extends('admin.layout')

@section('title', 'Data Mahasiswa')
@section('page-heading', 'Data Mahasiswa')

@section('content')

<div class="page-intro">
    <h2>Data Mahasiswa</h2>
    <p>Kelola dan pantau perkembangan aktivitas belajar setiap mahasiswa.</p>
</div>

<div class="student-summary">
    <div class="student-summary-icon">♙</div>
    <div>
        <span>Total mahasiswa terdaftar</span>
        <strong>{{ number_format($totalStudents) }} Mahasiswa</strong>
    </div>
</div>

<div class="admin-panel student-data-panel">

    <div class="student-toolbar">
        <div>
            <h3>Daftar Mahasiswa</h3>
            <p>Informasi akun dan aktivitas pembelajaran mahasiswa.</p>
        </div>

        <form action="{{ route('admin.mahasiswa') }}" method="GET" class="student-search">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau email..."
            >
            <button type="submit">Cari</button>

            @if ($search)
                <a href="{{ route('admin.mahasiswa') }}" class="reset-search">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table class="admin-table student-table">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Materi Selesai</th>
                    <th>Kuis Dikerjakan</th>
                    <th>Game Dimainkan</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>
                            
<a href="{{ route('admin.mahasiswa.show', $student->id) }}"
   class="student-name student-detail-link">
    <span class="student-avatar">
        {{ strtoupper(substr($student->name, 0, 1)) }}
    </span>
    <div>
        <strong>{{ $student->name }}</strong>
        <small>{{ $student->email }}</small>
    </div>
</a>

                        </td>

                        <td>
                            <span class="activity-badge">
                                {{ $student->completed_materials_count }} modul
                            </span>
                        </td>

                        <td>{{ $student->quiz_results_count }} kali</td>

                        <td>{{ $student->game_results_count }} kali</td>

                        <td>{{ $student->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="student-empty">
                            @if ($search)
                                Mahasiswa dengan kata kunci "{{ $search }}" tidak ditemukan.
                            @else
                                Belum ada mahasiswa yang terdaftar.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($students->hasPages())
        <div class="student-pagination">
            {{ $students->links() }}
        </div>
    @endif

</div>

@endsection
