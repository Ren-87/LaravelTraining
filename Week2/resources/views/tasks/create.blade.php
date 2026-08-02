<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>
</head>
<body>

<h1>Add New Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <input type="text" name="task" placeholder="Task name" required>

    <button type="submit">Save</button>

</form>

<br>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>