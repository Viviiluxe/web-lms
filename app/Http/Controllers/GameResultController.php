<?php

namespace App\Http\Controllers;

use App\Models\GameResult;
use Illuminate\Http\Request;

class GameResultController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_key' => ['required', 'string', 'max:100'],
            'score' => ['required', 'integer', 'min:0'],
            'total_questions' => ['nullable', 'integer', 'min:0'],
            'correct_answers' => ['nullable', 'integer', 'min:0'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
        ]);

        if (
            isset($validated['total_questions'], $validated['correct_answers']) &&
            $validated['correct_answers'] > $validated['total_questions']
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah jawaban benar tidak valid.',
            ], 422);
        }

        $result = GameResult::create([
            'user_id' => auth()->id(),
            'game_key' => $validated['game_key'],
            'score' => $validated['score'],
            'total_questions' => $validated['total_questions'] ?? null,
            'correct_answers' => $validated['correct_answers'] ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? null,
            'played_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hasil permainan berhasil disimpan.',
            'result' => $result,
        ]);
    }
}
