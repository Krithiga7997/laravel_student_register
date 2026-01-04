<!DOCTYPE html>
<html>
<head>
    <title>HOD Dashboard</title>
</head>
<body>
    <h2>Pending Student Verifications</h2>
    @if($pendingStudents->isEmpty())
        <p>No pending students.</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>student Name</th>
                    <th>Register No</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingStudents as $student)
                <tr>
                    <td>{{ $student->student_name }}</td>
                    <td>{{ $student->register_number }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->department }}</td>
                    <td>{{ $student->semester }}</td>
                    <td><button type="submit">Approve</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>