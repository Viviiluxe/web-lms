<?php

namespace App\Http\Controllers;

use App\Models\LearningTarget;
use Illuminate\Http\Request;

class LearningTargetController extends Controller
{
    private array $defaultGoals = [
        'html' => [
            'title' => 'Menyelesaikan materi HTML',
            'description' => 'Pelajari materi dasar HTML.',
            'category' => 'Materi',
            'priority' => 'Tinggi',
        ],
        'quiz' => [
            'title' => 'Mengerjakan kuis HTML',
            'description' => 'Uji pemahaman materi HTML.',
            'category' => 'Evaluasi',
            'priority' => 'Sedang',
        ],
        'challenge' => [
            'title' => 'Mencoba satu coding challenge',
            'description' => 'Latih kemampuan coding-mu.',
            'category' => 'Praktik',
            'priority' => 'Sedang',
        ],
    ];

    private function createDefaultGoals(): void
    {
        foreach ($this->defaultGoals as $goal) {
            LearningTarget::firstOrCreate(
                [
                    'user_id' => auth()->id(),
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
    }

    public function index()
    {
        $this->createDefaultGoals();

        $targets = LearningTarget::where('user_id', auth()->id())
            ->orderBy('created_at')
            ->get()
            ->map(function ($target) {
                $defaultKey = collect($this->defaultGoals)
                    ->search(fn ($goal) => $goal['title'] === $target->title);

                return [
                    'id' => $target->id,
                    'title' => $target->title,
                    'description' => $target->description,
                    'category' => $target->category,
                    'priority' => $target->priority,
                    'deadline' => $target->target_date?->format('Y-m-d') ?? '',
                    'completed' => (bool) $target->is_completed,
                    'isDefault' => $defaultKey !== false,
                    'defaultKey' => $defaultKey !== false ? $defaultKey : null,
                ];
            });

        return response()->json([
            'success' => true,
            'targets' => $targets,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'in:Materi,Latihan,Praktik,Evaluasi,Lainnya'],
            'priority' => ['required', 'in:Tinggi,Sedang,Rendah'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $target = LearningTarget::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'target_date' => $validated['deadline'],
            'is_completed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Target berhasil ditambahkan.',
            'target' => [
                'id' => $target->id,
                'title' => $target->title,
                'description' => $target->description,
                'category' => $target->category,
                'priority' => $target->priority,
                'deadline' => $target->target_date?->format('Y-m-d') ?? '',
                'completed' => false,
                'isDefault' => false,
                'defaultKey' => null,
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'completed' => ['required', 'boolean'],
        ]);

        $target = LearningTarget::where('user_id', auth()->id())
            ->findOrFail($id);

        $target->update([
            'is_completed' => $validated['completed'],
            'completed_at' => $validated['completed'] ? now() : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status target berhasil diperbarui.',
            'target' => $target,
        ]);
    }

    public function edit(Request $request, $id)
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'category' => ['required', 'in:Materi,Latihan,Praktik,Evaluasi,Lainnya'],
        'priority' => ['required', 'in:Tinggi,Sedang,Rendah'],
        'deadline' => ['required', 'date', 'after_or_equal:today'],
    ]);

    $target = LearningTarget::where('user_id', auth()->id())
        ->findOrFail($id);

    $target->update([
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'category' => $validated['category'],
        'priority' => $validated['priority'],
        'target_date' => $validated['deadline'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Target berhasil diperbarui.',
    ]);
}

    public function destroy($id)
    {
        $target = LearningTarget::where('user_id', auth()->id())
            ->findOrFail($id);

        $isDefault = collect($this->defaultGoals)
            ->contains(fn ($goal) => $goal['title'] === $target->title);

        if ($isDefault) {
            return response()->json([
                'success' => false,
                'message' => 'Target bawaan tidak dapat dihapus.',
            ], 422);
        }

        $target->delete();

        return response()->json([
            'success' => true,
            'message' => 'Target berhasil dihapus.',
        ]);
    }
}
