<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Mengambil tugas milik user yang sedang login
        $tasks = Task::where('user_id', $user->id)->latest()->get();

        // Hitung data untuk statistik chart & diagram
        $total = $tasks->count();
        $pending = $tasks->where('status', 'pending')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $completed = $tasks->where('status', 'completed')->count();
        
        $progressPercentage = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Kirim SEMUA variabel yang dibutuhkan oleh view dashboard
        return view('dashboard', compact('tasks', 'pending', 'inProgress', 'completed', 'total', 'progressPercentage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update($request->only(['title', 'description', 'status']));

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $task->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}