<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

    public function store(StoreTaskRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tasks', 'public');
        }

        Task::create([
            'user_id' => Auth::id(),
            'category_id' => 1,
            'title' => $request->validated()['title'],
            'image' => $imagePath,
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

        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(StoreTaskRequest $request, string $id)
    {
        $task = Task::findOrFail($id);

        $this->authorize('update', $task);

        if ($request->hasFile('image')) {

            if ($task->image) {
                Storage::disk('public')->delete($task->image);
            }

            $task->image = $request->file('image')->store('tasks', 'public');
        }

        $task->title = $request->validated()['title'];

        $task->save();

        return redirect()->route('tasks.index');
    }

    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);

        $this->authorize('delete', $task);

        if ($task->image) {
            Storage::disk('public')->delete($task->image);
        }

        $task->delete();

        return redirect()->route('tasks.index');
    }
}