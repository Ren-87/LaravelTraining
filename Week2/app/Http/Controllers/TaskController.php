<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
    $tasks = Task::all();

    return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }
    
    public function store(Request $request)
    {
    Task::create([
        'user_id' => 1,
        'category_id' => 1,
        'title' => $request->task,
        'completed' => false,
    ]);

    return redirect()->route('tasks.index');
    }

    public function show(string $id)
    {
    $task = Task::findOrFail($id);

    return view('tasks.show', compact('task'));
    }

    public function edit(string $id)
    {
    $task = Task::findOrFail($id);

    return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, string $id)
    {
    $task = Task::findOrFail($id);

    $task->update([
        'title' => $request->task,
    ]);

    return redirect()->route('tasks.index');
    }

    public function destroy(string $id)
    {
    $task = Task::findOrFail($id);

    $task->delete();

    return redirect()->route('tasks.index');
    }
}