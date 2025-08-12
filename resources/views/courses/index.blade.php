<!DOCTYPE html>
<html>
<head>
    <title>All Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: auto;
            margin-top: 30px;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #4e73df;
        }
        .btn-add {
            background: #4e73df;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            display: inline-block;
        }
        .btn-add:hover {
            background: #2e59d9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        table th {
            background-color: #4e73df;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f8f9fc;
        }
        .btn-action {
            padding: 6px 10px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }
        .btn-view { background: #36b9cc; }
        .btn-edit { background: #f6c23e; }
        .btn-delete { background: #e74a3b; border: none; cursor: pointer; }
        .btn-view:hover { background: #2c9faf; }
        .btn-edit:hover { background: #dda20a; }
        .btn-delete:hover { background: #c0392b; }
        .alert-success {
            color: green;
            background: #d4edda;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📚 All Courses</h2>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('courses.create') }}" class="btn-add">+ Add New Course</a>

        <table>
            <tr>
                <th>Title</th>
                <th>Level</th>
                <th>Price</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>

            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->level }}</td>
                    <td>${{ number_format($course->price, 2) }}</td>
                    <td>{{ $course->created_by }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course->id) }}" class="btn-action btn-view">View</a>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn-action btn-edit">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No courses found.</td>
                </tr>
            @endforelse
        </table>
    </div>
</body>
</html>
