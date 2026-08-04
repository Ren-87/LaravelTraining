<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>

<h1>Todo List</h1>

<a href="{{ route('tasks.create') }}">Add New Task</a>

<hr>

@if($tasks->count())

<ul>
@foreach($tasks as $task)

<li>

<strong>{{ $task->title }}</strong>

<br>

@if($task->image)
    <img src="{{ asset('storage/' . $task->image) }}"
         width="150"
         alt="Task Image">
    <br>
@endif

<a href="{{ route('tasks.show', $task->id) }}">Show</a>

<a href="{{ route('tasks.edit', $task->id) }}">Edit</a>

<form action="{{ route('tasks.destroy', $task->id) }}"
      method="POST"
      style="display:inline;">

    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>

</form>

</li>

<hr>

@endforeach
</ul>

@else

<p>No tasks yet.</p>

@endif

</body>
</html>