<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Kidicode LMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: white;
            border: none;
            margin-top: 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
        }

        .footer-text a {
            color: #007BFF;
            text-decoration: none;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Create an Account</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="/register" method="POST">
        @csrf

        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Your full name" required>

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Your email" required>

        <label for="password">Password</label>
        <input type="password" name="password" placeholder="Choose a password" required>

        <!-- <label for="role">Select Role</label>
        <select name="role" required>
            <option value="student">Student</option>
            <option value="instructor">Instructor</option>
            <option value="parent">Parent</option>
            <option value="admin">Admin</option>
        </select> -->

        <button type="submit">Register</button>
    </form>

    <div class="footer-text">
        Already registered? <a href="/login">Login here</a>
    </div>
</div>

</body>
</html>
