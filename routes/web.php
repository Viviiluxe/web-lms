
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
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\LearningTargetController;
use App\Models\LearningTarget;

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

    // DASHBOARD MAHASISWA
    Route::get('/dashboard', function () {

        $userId = auth()->id();

        // Pastikan target bawaan tersedia untuk mahasiswa.
        $defaultGoals = [
            [
                'title' => 'Menyelesaikan materi HTML',
                'description' => 'Pelajari materi dasar HTML.',
                'category' => 'Materi',
                'priority' => 'Tinggi',
            ],
            [
                'title' => 'Mengerjakan kuis HTML',
                'description' => 'Uji pemahaman materi HTML.',
                'category' => 'Evaluasi',
                'priority' => 'Sedang',
            ],
            [
                'title' => 'Mencoba satu coding challenge',
                'description' => 'Latih kemampuan coding-mu.',
                'category' => 'Praktik',
                'priority' => 'Sedang',
            ],
        ];

        foreach ($defaultGoals as $goal) {
            LearningTarget::firstOrCreate(
                [
                    'user_id' => $userId,
                    'title' => $goal['title'],
                ],
                [
                    'description' => $goal['description'],
                    'category' => $goal['category'],
                    'priority' => $goal['priority'],
                    'is_completed' => false,
                ]
            );
        }

        // TOTAL POIN
        $totalPoints = DB::table('point_transactions')
            ->where('user_id', $userId)
            ->sum('points');

        // KUIS DAN TANTANGAN
        $quizRows = DB::table('quiz_results')
            ->where('user_id', $userId)
            ->pluck('quiz_key');

        $isTantangan = fn ($key) =>
            str_contains(strtolower((string) $key), 'challenge') ||
            str_contains(strtolower((string) $key), 'tantangan');

        $dbTantangan = $quizRows->filter($isTantangan)->count();
        $dbKuis = $quizRows->reject($isTantangan)->count();

        $totalQuizChallenge = $dbKuis + $dbTantangan;

        // TARGET BELAJAR
        $targetTotal = DB::table('learning_targets')
            ->where('user_id', $userId)
            ->count();

        $targetCompleted = DB::table('learning_targets')
            ->where('user_id', $userId)
            ->where('is_completed', true)
            ->count();

        // GAME DIMAINKAN
        $totalGames = DB::table('game_results')
            ->where('user_id', $userId)
            ->count();

        // STREAK REFLEKSI
        $reflectionDates = DB::table('reflections')
            ->where('user_id', $userId)
            ->whereNotNull('created_at')
            ->selectRaw('DATE(created_at) as reflection_date')
            ->distinct()
            ->orderByDesc('reflection_date')
            ->pluck('reflection_date');

        $streak = 0;

        if ($reflectionDates->isNotEmpty()) {

            $today = Carbon::today();
            $yesterday = $today->copy()->subDay();

            $latestDate = Carbon::parse($reflectionDates->first());

            if ($latestDate->equalTo($today) || $latestDate->equalTo($yesterday)) {

                $expectedDate = $latestDate->copy();

                foreach ($reflectionDates as $date) {

                    $currentDate = Carbon::parse($date);

                    if (!$currentDate->equalTo($expectedDate)) {
                        break;
                    }

                    $streak++;

                    $expectedDate->subDay();
                }
            }
        }

        return view('dashboard', compact(
            'totalPoints',
            'dbKuis',
            'dbTantangan',
            'totalQuizChallenge',
            'targetTotal',
            'targetCompleted',
            'totalGames',
            'streak'
        ));

    })->name('dashboard');


    // MATERI BELAJAR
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


    // KUIS
    Route::get('/kuis', function () {
        return view('kuis');
    })->name('kuis');

    Route::post('/quiz-results', [QuizResultController::class, 'store'])
        ->name('quiz-results.store');


    // GAME ZONE
    Route::get('/game-zone', function () {
        return view('game-zone');
    })->name('game-zone');

    Route::post('/game-results', [GameResultController::class, 'store'])
        ->name('game-results.store');


    // LEADERBOARD MAHASISWA
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])
        ->name('leaderboard');


    // TARGET DAN REFLEKSI
    Route::get('/target-refleksi', function () {
        return view('target-refleksi');
    })->name('target-refleksi');

    // REFLEKSI
    Route::get('/reflections', [ReflectionController::class, 'index'])
        ->name('reflections.index');

    Route::post('/reflections', [ReflectionController::class, 'store'])
        ->name('reflections.store');

    Route::put('/reflections/{id}', [ReflectionController::class, 'update'])
        ->name('reflections.update');

    Route::delete('/reflections/{id}', [ReflectionController::class, 'destroy'])
        ->name('reflections.destroy');


    // TARGET BELAJAR
    Route::get('/learning-targets', [LearningTargetController::class, 'index'])
        ->name('learning-targets.index');

    Route::post('/learning-targets', [LearningTargetController::class, 'store'])
        ->name('learning-targets.store');

    Route::patch('/learning-targets/{id}', [LearningTargetController::class, 'update'])
        ->name('learning-targets.update');

    Route::put('/learning-targets/{id}', [LearningTargetController::class, 'edit'])
        ->name('learning-targets.edit');

    Route::delete('/learning-targets/{id}', [LearningTargetController::class, 'destroy'])
        ->name('learning-targets.destroy');

});


// =====================================
// ROUTE KHUSUS ADMIN
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // DATA MAHASISWA
        Route::get('/mahasiswa', [AdminStudentController::class, 'index'])
            ->name('mahasiswa');

        Route::get('/mahasiswa/{student}', [AdminStudentController::class, 'show'])
            ->name('mahasiswa.show');

        // REKAP PENELITIAN
        Route::get('/rekap-penelitian', [AdminResearchController::class, 'index'])
            ->name('rekap');

        Route::get('/rekap-penelitian/export', [AdminResearchController::class, 'export'])
            ->name('rekap.export');

    });
