<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd1d9;
            border-radius: 6px;
            font-size: 14px;
            background-color: #f8f9fc;
        }
        textarea {
            height: 100px;
            resize: none;
        }
        .btn-submit {
            background: #1cc88a;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            width: 100%;
        }
        .btn-submit:hover {
            background: #17a673;
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #4e73df;
            font-size: 14px;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
        .alert-error {
            color: red;
            background: #f8d7da;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏ Edit Course</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" value="{{ $course->title }}" required>
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description">{{ $course->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Level:</label>
                <select name="level" required>
                    <option value="Beginner" {{ $course->level == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Intermediate" {{ $course->level == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="Advanced" {{ $course->level == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" value="{{ $course->price }}" required>
            </div>

            <button type="submit" class="btn-submit">✅ Update Course</button>
        </form>

        <a href="{{ route('courses.index') }}" class="btn-back">⬅ Back to Courses</a>
    </div>
</body>
</html>
