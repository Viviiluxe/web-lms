
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MateriProgressController;
use App\Http\Controllers\ReflectionController;
use App\Http\Controllers\QuizResultController;
use App\Http\Controllers\GameResultController;
use App\Http\Controllers\LeaderboardController;
use App\Models\UserProgress;
use App\Models\PointTransaction;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\AdminResearchController;

// LOGIN DAN REGISTRASI
Route::get('/', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// LOGOUT
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// =====================================
// ROUTE KHUSUS MAHASISWA
// =====================================

Route::middleware(['auth', 'mahasiswa'])->group(function () {

    // Dashboard Mahasiswa
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Materi Belajar
    Route::get('/materi/{topik?}', function (?string $topik = 'html') {
        $topik = in_array(
            $topik,
            ['html', 'css', 'javascript'],
            true
        ) ? $topik : 'html';

        $completedModules = UserProgress::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->pluck('module_key')
            ->toArray();

        $totalPoints = PointTransaction::where('user_id', auth()->id())
            ->sum('points');

        return view('materi', compact(
            'topik',
            'completedModules',
            'totalPoints'
        ));
    })->name('materi');

    Route::post('/materi/progress', [MateriProgressController::class, 'update'])
        ->name('materi.progress');

    // Kuis
    Route::get('/kuis', function () {
        return view('kuis');
    })->name('kuis');

    Route::post('/quiz-results', [QuizResultController::class, 'store'])
        ->name('quiz-results.store');

    // Game Zone
    Route::get('/game-zone', function () {
        return view('game-zone');
    })->name('game-zone');

    Route::post('/game-results', [GameResultController::class, 'store'])
        ->name('game-results.store');

    // Target dan Refleksi
    Route::get('/target-refleksi', function () {
        return view('target-refleksi');
    })->name('target-refleksi');

    Route::get('/reflections', [ReflectionController::class, 'index'])
        ->name('reflections.index');

    Route::post('/reflections', [ReflectionController::class, 'store'])
        ->name('reflections.store');

    Route::delete('/reflections/{id}', [ReflectionController::class, 'destroy'])
        ->name('reflections.destroy');

    // Leaderboard
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])
        ->name('leaderboard');
});

// =====================================
// ROUTE KHUSUS ADMIN
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/mahasiswa', [AdminStudentController::class, 'index'])
        ->name('mahasiswa');

    Route::get('/mahasiswa/{student}', [AdminStudentController::class, 'show'])
        ->name('mahasiswa.show');

    Route::get('/rekap-penelitian', [AdminResearchController::class, 'index'])
        ->name('rekap');

    Route::get('/rekap-penelitian/export', [AdminResearchController::class, 'export'])
        ->name('rekap.export');
    });
