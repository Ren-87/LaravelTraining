<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h1>Edit Task</h1>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text" name="task" value="{{ $task->title }}" required>

    <button type="submit">Update</button>

</form>

<br>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>