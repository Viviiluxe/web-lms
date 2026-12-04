<?php

namespace App\Http\Controllers;

use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Hanya mengambil akun mahasiswa
        $users = User::where('role', 'mahasiswa')
            ->with('pointTransactions')
            ->get();

        $leaderboard = $users->map(function ($user) {
            $transactions = $user->pointTransactions;

            $total = $transactions->sum('points');

            $html = 0;
            $css = 0;
            $js = 0;

            foreach ($transactions as $transaction) {
                $activity = strtolower(
                    ($transaction->activity_type ?? '') . ' ' .
                    ($transaction->reference_key ?? '')
                );

                if (str_contains($activity, 'html')) {
                    $html += $transaction->points;
                } elseif (str_contains($activity, 'css')) {
                    $css += $transaction->points;
                } elseif (
                    str_contains($activity, 'javascript') ||
                    preg_match('/(^|[^a-z])js([^a-z]|$)/', $activity)
                ) {
                    $js += $transaction->points;
                }
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'total' => (int) $total,
                'html' => (int) $html,
                'css' => (int) $css,
                'js' => (int) $js,
                'me' => $user->id === auth()->id(),
            ];
        });

        return view('leaderboard', [
            'leaderboard' => $leaderboard->values(),
        ]);
    }
}
