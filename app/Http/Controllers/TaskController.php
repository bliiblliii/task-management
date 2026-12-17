<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ], [
            'name.required' => 'Nama tugas wajib diisi.',
            'name.max' => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi tugas wajib diisi.',
        ]);

        Task::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return redirect('/')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ], [
            'name.required' => 'Nama tugas wajib diisi.',
            'name.max' => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi tugas wajib diisi.',
            'status.required' => 'Status tugas wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $task = Task::findOrFail($id);
        $task->update($validated);

        return redirect('/')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect('/')->with('success', 'Tugas berhasil dihapus.');
    }
}