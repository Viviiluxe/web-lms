<?php

namespace App\Http\Controllers;

use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizResultController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_key' => ['required', 'string', 'max:100'],
            'total_questions' => ['required', 'integer', 'min:1'],
            'correct_answers' => ['required', 'integer', 'min:0'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        if ($validated['correct_answers'] > $validated['total_questions']) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah jawaban benar tidak valid.',
            ], 422);
        }

        $result = QuizResult::create([
            'user_id' => auth()->id(),
            'quiz_key' => $validated['quiz_key'],
            'total_questions' => $validated['total_questions'],
            'correct_answers' => $validated['correct_answers'],
            'score' => $validated['score'],
            'completed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hasil kuis berhasil disimpan.',
            'result' => $result,
        ]);
    }
}
