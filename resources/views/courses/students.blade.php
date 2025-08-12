<!DOCTYPE html>
<html>
<head>
    <title>Enrolled Students</title>
</head>
<body>
    <h2>Enrolled Students for {{ $course->title }}</h2>

    @if($students->count() > 0)
        <ul>
            @foreach($students as $enrollment)
                <li>{{ $enrollment->student->name }} ({{ $enrollment->student->email }})</li>
            @endforeach
        </ul>
    @else
        <p>No students enrolled yet.</p>
    @endif

    <a href="{{ route('courses.index') }}">Back to Courses</a>
</body>
</html>
