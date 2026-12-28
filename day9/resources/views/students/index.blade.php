<!DOCTYPE html>
<html>

<head>
    <title>Student Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <div class="container mt-5">

        <!-- Page Heading -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="student-page-title mb-0">
                Student Management
            </h2>

            <div>
                <button id="loadStudentsBtn" class="btn btn-primary">
                    Load Students Using AJAX
                </button>

                <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#studentModal">
                    Add Student
                </button>
            </div>

        </div>

        <!-- AJAX Results -->
        <div id="studentResults" class="mb-3"></div>

        <!-- Success Message -->
        <div id="formMessage"></div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <!-- Student Table -->
        <table class="table table-bordered table-striped student-table">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="studentsTableBody">

                @forelse($students as $student)

                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->course }}</td>

                    <td class="text-nowrap">

                        <a href="{{ route('students.show', $student->id) }}"
                            class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}"
                            method="POST"
                            class="delete-student-form d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

                @empty

                <tr id="emptyStudentsRow">
                    <td colspan="6" class="text-center">
                        No students found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Add Student Modal -->
    <div class="modal fade" id="studentModal" tabindex="-1">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">Add New Student</h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <form id="studentForm"
                        action="{{ route('students.store') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Name</label>

                            <input type="text"
                                name="name"
                                class="form-control">

                            <div class="text-danger" data-error-for="name"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                name="email"
                                class="form-control">

                            <div class="text-danger" data-error-for="email"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Age</label>

                            <input type="number"
                                name="age"
                                class="form-control">

                            <div class="text-danger" data-error-for="age"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Course</label>

                            <input type="text"
                                name="course"
                                class="form-control">

                            <div class="text-danger" data-error-for="course"></div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Save Student
                        </button>

                    </form>

                </div>

            </div>
        </div>

    </div>

</body>

</html>