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

    public function create()
    {
        return view('tasks.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|in:pending,completed',
        'due_date' => 'nullable|date',
    ]);

    auth()->user()->tasks()->create($request->only([
        'title',
        'description',
        'status',
        'due_date',
    ]));

    return redirect()->route('tasks.index')->with('success', 'Task added!');
}


    public function edit(Task $task)
    {
        // $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }
    

   public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|in:pending,completed',
        'due_date' => 'nullable|date',
    ]);

    $task->update($request->only([
        'title',
        'description',
        'status',
        'due_date',
    ]));

    return redirect()->route('tasks.index');
}

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}
