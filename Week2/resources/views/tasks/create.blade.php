<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>
</head>
<body>

<h1>Add New Task</h1>

<form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <input type="text" name="title" placeholder="Task name" required>

    @error('title')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <input type="file" name="image" accept="image/*">

    @error('image')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Save</button>

</form>

<br>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>