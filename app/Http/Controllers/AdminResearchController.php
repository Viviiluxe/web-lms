<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminResearchController extends Controller
{
    private function studentQuery()
    {
        return User::where('role', 'mahasiswa')
            ->withCount([
                'progress as completed_materials' => function ($query) {
                    $query->where('is_completed', true);
                },
                'quizResults',
                'gameResults',
                'learningTargets',
                'learningTargets as completed_targets' => function ($query) {
                    $query->where('is_completed', true);
                },
                'reflections',
            ])
            ->withSum('pointTransactions as total_points', 'points')
            ->withAvg('quizResults as average_quiz_score', 'score');
    }

    public function index()
    {
        $studentIds = User::where('role', 'mahasiswa')->select('id');

        $totalStudents = User::where('role', 'mahasiswa')->count();

        $completedMaterials = DB::table('user_progress')
            ->whereIn('user_id', $studentIds)
            ->where('is_completed', true)
            ->count();

        $totalQuizAttempts = DB::table('quiz_results')
            ->whereIn('user_id', $studentIds)
            ->count();

        $averageQuizScore = DB::table('quiz_results')
            ->whereIn('user_id', $studentIds)
            ->avg('score') ?? 0;

        $totalGamePlays = DB::table('game_results')
            ->whereIn('user_id', $studentIds)
            ->count();

        $totalPoints = DB::table('point_transactions')
            ->whereIn('user_id', $studentIds)
            ->sum('points');

        $totalTargets = DB::table('learning_targets')
            ->whereIn('user_id', $studentIds)
            ->count();

        $completedTargets = DB::table('learning_targets')
            ->whereIn('user_id', $studentIds)
            ->where('is_completed', true)
            ->count();

        $totalReflections = DB::table('reflections')
            ->whereIn('user_id', $studentIds)
            ->count();

        $students = $this->studentQuery()
            ->orderBy('name')
            ->get();

        return view('admin.rekap', compact(
            'totalStudents',
            'completedMaterials',
            'totalQuizAttempts',
            'averageQuizScore',
            'totalGamePlays',
            'totalPoints',
            'totalTargets',
            'completedTargets',
            'totalReflections',
            'students'
        ));
    }

    public function export()
    {
        $students = $this->studentQuery()
            ->orderBy('name')
            ->get();

        return response()->streamDownload(function () use ($students) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, [
                'Nama Mahasiswa',
                'Email',
                'Materi Selesai',
                'Jumlah Kuis',
                'Rata-rata Nilai Kuis',
                'Jumlah Game',
                'Total Poin',
                'Jumlah Target',
                'Target Selesai',
                'Jumlah Refleksi',
            ]);

            foreach ($students as $student) {
                fputcsv($output, [
                    $student->name,
                    $student->email,
                    $student->completed_materials,
                    $student->quiz_results_count,
                    round($student->average_quiz_score ?? 0, 2),
                    $student->game_results_count,
                    $student->total_points ?? 0,
                    $student->learning_targets_count,
                    $student->completed_targets,
                    $student->reflections_count,
                ]);
            }

            fclose($output);
        }, 'rekap-penelitian-mahasiswa.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
