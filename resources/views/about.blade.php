<!DOCTYPE html>
<html>
<head>
    <title>About</title>
</head>
<body>

    <h1>Welcome {{ $name }}</h1>

    <p>City: {{ $city }}</p>

    <p>University: {{ $university }}</p>

    @if($isStudent)
        <p>You are a student.</p>
    @else
        <p>You are not a student.</p>
    @endif

    <h2>Subjects</h2>
    @foreach($subjects as $subject)
    
    <li>{{ $subject }}</li>    
    @endforeach
</body>
</html>