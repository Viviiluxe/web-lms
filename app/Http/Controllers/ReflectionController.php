<?php

namespace App\Http\Controllers;

use App\Models\Reflection;
use Illuminate\Http\Request;

class ReflectionController extends Controller
{
    // Mengambil riwayat refleksi milik pengguna yang sedang login
    public function index()
    {
        $reflections = Reflection::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'date' => $item->created_at->format('Y-m-d'),
                    'text' => $item->reflection,
                    'mood' => $item->mood,
                    'prompt' => $item->prompt,
                    'updatedAt' => $item->updated_at->toISOString(),
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $reflections,
        ]);
    }

    // Menyimpan refleksi baru atau memperbarui refleksi hari ini
    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
            'mood' => ['required', 'in:Senang,Semangat,Biasa saja,Kesulitan'],
            'prompt' => ['required', 'string', 'max:255'],
        ]);

        $today = now()->toDateString();

        $reflection = Reflection::where('user_id', auth()->id())
            ->whereDate('created_at', $today)
            ->latest()
            ->first();

        if ($reflection) {
            $reflection->update([
                'reflection' => $validated['text'],
                'mood' => $validated['mood'],
                'prompt' => $validated['prompt'],
            ]);
        } else {
            $reflection = Reflection::create([
                'user_id' => auth()->id(),
                'reflection' => $validated['text'],
                'mood' => $validated['mood'],
                'prompt' => $validated['prompt'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Refleksi berhasil disimpan.',
            'reflection' => [
                'id' => $reflection->id,
                'date' => $reflection->created_at->format('Y-m-d'),
                'text' => $reflection->reflection,
                'mood' => $reflection->mood,
                'prompt' => $reflection->prompt,
                'updatedAt' => $reflection->updated_at->toISOString(),
            ],
        ]);
    }

    // Mengedit refleksi berdasarkan ID
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
            'mood' => ['required', 'in:Senang,Semangat,Biasa saja,Kesulitan'],
            'prompt' => ['required', 'string', 'max:255'],
        ]);

        $reflection = Reflection::where('user_id', auth()->id())
            ->findOrFail($id);

        $reflection->update([
            'reflection' => $validated['text'],
            'mood' => $validated['mood'],
            'prompt' => $validated['prompt'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Refleksi berhasil diperbarui.',
            'reflection' => [
                'id' => $reflection->id,
                'date' => $reflection->created_at->format('Y-m-d'),
                'text' => $reflection->reflection,
                'mood' => $reflection->mood,
                'prompt' => $reflection->prompt,
                'updatedAt' => $reflection->updated_at->toISOString(),
            ],
        ]);
    }

    // Menghapus refleksi milik pengguna yang sedang login
    public function destroy($id)
    {
        $reflection = Reflection::where('user_id', auth()->id())
            ->findOrFail($id);

        $reflection->delete();

        return response()->json([
            'success' => true,
            'message' => 'Refleksi berhasil dihapus.',
        ]);
    }
}
