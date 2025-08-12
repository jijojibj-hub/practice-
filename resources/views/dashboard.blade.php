<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, {{ Auth::user()->name }}</h2>
    <p>Your role: {{ Auth::user()->role }}</p>

    @if(Auth::user()->role === 'admin')
        <p>This is the Admin Dashboard.</p>
    @elseif(Auth::user()->role === 'instructor')
        <p>This is the Instructor Dashboard.</p>
    @elseif(Auth::user()->role === 'student')
        <p>This is the Student Dashboard.</p>
    @elseif(Auth::user()->role === 'parent')
        <p>This is the Parent Dashboard.</p>
    @endif

   <a href="{{ route('logout') }}">Logout</a>


</body>
</html>
