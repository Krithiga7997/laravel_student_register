<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
    @if(session('message'))
        <p style="color: green;">{{ session('message') }}</p>
    @endif

    <form method="POST" action="{{ route('student.register') }}">
        @csrf
        <input type="text" name="student_name" placeholder="Name" required><br><br>
        <input type="text" name="register_number" placeholder="Register Number" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <select name="department">
            <option value="Computer Science">Computer Science</option>
            <option value="Mechanical">Mechanical</option>
        </select><br><br>
        <input type="text" name="semester" placeholder="Semester" required><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>