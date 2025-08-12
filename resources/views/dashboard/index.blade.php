<!DOCTYPE html>
<html>
<head>
    <title>Instructor Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 20px; }
        h1 { color: #2c3e50; }
        table { border-collapse: collapse; width: 100%; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #3498db; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .logout-btn { background: red; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; }
        .add-btn { background: green; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Welcome, {{ $user->name }}!</h1>
    <p>Your role: {{ ucfirst($user->role) }}</p>

    <a href="{{ route('courses.create') }}" class="add-btn">+ Add New Course</a>
    <a href="{{ route('logout') }}" class="logout-btn"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <h2>Your Courses</h2>

    @if($courses->count() > 0)
        <table>
            <tr>
                <th>Title</th>
                <th>Level</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->level }}</td>
                <td>${{ number_format($course->price, 2) }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a> |
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                </td>
            </tr>
            @endforeach
        </table>
    @else
        <p>You have not created any courses yet.</p>
    @endif

</body>
</html>
