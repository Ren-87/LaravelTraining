<!DOCTYPE html>
<html>
<head>
    <title>Task Details</title>
</head>
<body>

<h1>Task Details</h1>

<p>{{ $task->title }}</p>

<p>Status:
    {{ $task->completed ? 'Completed' : 'Pending' }}
</p>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>