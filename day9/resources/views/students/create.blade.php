<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container mt-5">

        <h2 class="student-page-title">Add New Student</h2>

        <div class="card shadow-sm p-4">

            <div id="formMessage"></div>

            <form id="studentForm"
                action="{{ route('students.store') }}"
                method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control">
                    <div class="text-danger" data-error-for="name"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                    <div class="text-danger" data-error-for="email"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control">
                    <div class="text-danger" data-error-for="age"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control">
                    <div class="text-danger" data-error-for="course"></div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Student
                </button>

                <a href="{{ route('students.index') }}"
                    class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</body>

</html>