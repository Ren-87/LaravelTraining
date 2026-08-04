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

    <input type="text" name="title" value="{{ old('title', $task->title) }}" required>

    @error('title')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <button type="submit">Update</button>

</form>

<br>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>