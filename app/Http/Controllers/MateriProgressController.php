<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UserProgress;
use App\Models\PointTransaction;

class MateriProgressController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'module_key' => ['required', 'regex:/^(html|css|javascript)-[1-5]$/'],
            'action' => ['required', 'in:complete,undo,quiz_correct'],
        ]);

        $userId = auth()->id();
        $moduleKey = $validated['module_key'];
        $action = $validated['action'];

        return DB::transaction(function () use ($userId, $moduleKey, $action) {

            $progress = UserProgress::firstOrCreate(
                [
                    'user_id' => $userId,
                    'module_key' => $moduleKey,
                ],
                [
                    'is_completed' => false,
                ]
            );

            if ($action === 'complete') {

                // Pastikan progres tersimpan sebagai selesai.
                if (!$progress->is_completed) {
                    $progress->update([
                        'is_completed' => true,
                        'completed_at' => now(),
                    ]);
                }

                // Pastikan transaksi poin tersedia,
                // termasuk jika progres sudah selesai sebelumnya.
                PointTransaction::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'reference_key' => 'materi-' . $moduleKey,
                    ],
                    [
                        'activity_type' => 'materi',
                        'points' => 20,
                        'description' => 'Menyelesaikan modul ' . $moduleKey,
                    ]
                );
            }

            if ($action === 'undo') {

                if ($progress->is_completed) {
                    $progress->update([
                        'is_completed' => false,
                        'completed_at' => null,
                    ]);
                }

                PointTransaction::where('user_id', $userId)
                    ->where('reference_key', 'materi-' . $moduleKey)
                    ->delete();
            }

            if ($action === 'quiz_correct') {

                PointTransaction::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'reference_key' => 'quiz-' . $moduleKey,
                    ],
                    [
                        'activity_type' => 'quiz',
                        'points' => 5,
                        'description' => 'Menjawab kuis modul ' . $moduleKey,
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'completed' => (bool) $progress->fresh()->is_completed,
                'points' => PointTransaction::where('user_id', $userId)
                    ->sum('points'),
            ]);
        });
    }
}
