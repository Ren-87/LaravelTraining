<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = session()->get('tasks', []);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $tasks = session()->get('tasks', []);

        $tasks[] = $request->task;

        session()->put('tasks', $tasks);

        return redirect()->route('tasks.index');
    }

    public function show(string $id)
    {
        $tasks = session()->get('tasks', []);

        return view('tasks.show', [
            'task' => $tasks[$id],
            'id' => $id
        ]);
    }

    public function edit(string $id)
    {
        $tasks = session()->get('tasks', []);

        return view('tasks.edit', [
            'task' => $tasks[$id],
            'id' => $id
        ]);
    }

    public function update(Request $request, string $id)
    {
        $tasks = session()->get('tasks', []);

        $tasks[$id] = $request->task;

        session()->put('tasks', $tasks);

        return redirect()->route('tasks.index');
    }

    public function destroy(string $id)
    {
        $tasks = session()->get('tasks', []);

        unset($tasks[$id]);

        session()->put('tasks', array_values($tasks));

        return redirect()->route('tasks.index');
    }
}