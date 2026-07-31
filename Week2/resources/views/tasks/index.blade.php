<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>

<h1>Todo List</h1>

<a href="{{ route('tasks.create') }}">Add New Task</a>

<hr>

@if(count($tasks))

<ul>
@foreach($tasks as $task)

<li>

{{ $task }}

<a href="{{ route('tasks.show',$loop->index) }}">Show</a>

<a href="{{ route('tasks.edit',$loop->index) }}">Edit</a>

<form action="{{ route('tasks.destroy',$loop->index) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">Delete</button>
</form>

</li>

@endforeach
</ul>

@else

<p>No tasks yet.</p>

@endif

</body>
</html>