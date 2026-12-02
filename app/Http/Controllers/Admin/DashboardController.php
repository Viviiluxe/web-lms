<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        $materiSelesai = DB::table('user_progress')
            ->where('is_completed', true)
            ->count();

        $rataRataKuis = DB::table('quiz_results')->avg('score') ?? 0;

        $totalAktivitasGame = DB::table('game_results')->count();

        $mahasiswaTerbaru = User::where('role', 'mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'materiSelesai',
            'rataRataKuis',
            'totalAktivitasGame',
            'mahasiswaTerbaru'
        ));
    }
}
