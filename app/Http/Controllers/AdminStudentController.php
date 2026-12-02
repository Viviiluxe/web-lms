<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminStudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = User::where('role', 'mahasiswa')
            ->withCount([
                'progress as completed_materials_count' => function ($query) {
                    $query->where('is_completed', true);
                },
                'quizResults',
                'gameResults',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalStudents = User::where('role', 'mahasiswa')->count();

        return view('admin.mahasiswa', compact(
            'students',
            'totalStudents',
            'search'
        ));
    }


public function show(User $student)
{
    abort_unless($student->role === 'mahasiswa', 404);

   $student->load([
    'progress',
    'quizResults',
    'gameResults',
    'pointTransactions',
    'learningTargets',
    'reflections',
]);

    $completedMaterials = $student->progress
        ->where('is_completed', true)
        ->count();

    $totalMaterials = $student->progress->count();

    $averageQuizScore = $student->quizResults->avg('score') ?? 0;
    $totalPoints = $student->pointTransactions->sum('points');

    return view('admin.detail-mahasiswa', compact(
    'student',
    'completedMaterials',
    'totalMaterials',
    'averageQuizScore',
    'totalPoints'
));
}

}
