<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        auth()->user()->tasks()->create($request->only('title', 'description'));
        return redirect()->back()->with('success', 'Task created!');
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== auth()->id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $task->update($request->only('title', 'description'));
        return redirect()->back()->with('success', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== auth()->id()) abort(403);
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted!');
    }

    public function done(Task $task)
    {
        if ($task->user_id !== auth()->id()) abort(403);
        $task->update(['is_done' => true]);
        return redirect()->back()->with('success', 'Task marked as done!');
    }
}
