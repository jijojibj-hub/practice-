<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: auto;
            margin-top: 40px;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #4e73df;
        }
        .course-info {
            margin-top: 20px;
        }
        .course-info p {
            font-size: 15px;
            margin: 8px 0;
        }
        .course-info strong {
            color: #333;
        }
        .description {
            margin-top: 15px;
            background: #f8f9fc;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.5;
            border: 1px solid #ddd;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #4e73df;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn-back:hover {
            background: #2e59d9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>{{ $course->title }}</h2>

        <div class="course-info">
            <p><strong>📊 Level:</strong> {{ $course->level }}</p>
            <p><strong>💰 Price:</strong> ${{ number_format($course->price, 2) }}</p>
        </div>

        <div class="description">
            <strong>📝 Description:</strong>
            <p>{{ $course->description }}</p>
        </div>

        <a href="{{ route('courses.index') }}" class="btn-back">⬅ Back to Courses</a>
    </div>

    @if(Auth::check() && Auth::user()->role == 'student')
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
        @csrf
        <button type="submit">Enroll in this Course</button>
    </form>
@endif

</body>
</html>
