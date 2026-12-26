<!DOCTYPE html>
<html>

<head>
    <title>View Student</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container mt-5">

        <h2 class="student-page-title">Student Details</h2>

        <div class="card p-4">

            <p><strong>ID:</strong> {{ $student->id }}</p>

            <p><strong>Name:</strong> {{ $student->name }}</p>

            <p><strong>Email:</strong> {{ $student->email }}</p>

            <p><strong>Age:</strong> {{ $student->age }}</p>

            <p><strong>Course:</strong> {{ $student->course }}</p>

            <hr>

            <a href="{{ route('students.edit', $student->id) }}"
                class="btn btn-warning">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
                class="btn btn-secondary">
                Back to Students
            </a>

        </div>

    </div>

</body>

</html>