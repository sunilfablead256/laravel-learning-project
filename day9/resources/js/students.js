
import { Modal } from 'bootstrap';

// 1. Delete Student Confirmation
export function initializeStudents() {

    const deleteForms = document.querySelectorAll(
        '.delete-student-form'
    );

    deleteForms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const confirmed = confirm(
                'Are you sure you want to delete this student?'
            );

            if (!confirmed) {
                event.preventDefault();
            }

        });

    });

}


// 2. Load Students Using AJAX
export function loadStudents() {

    const button = document.querySelector('#loadStudentsBtn');
    const results = document.querySelector('#studentResults');

    if (!button || !results) {
        return;
    }

    button.addEventListener('click', function () {

        results.textContent = 'Loading students...';

        fetch('/students-json')
            .then(response => {

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                return response.json();

            })
            .then(students => {

                results.innerHTML = '';

                students.forEach(student => {

                    const paragraph = document.createElement('p');

                    paragraph.textContent =
                        `${student.name} - ${student.email} - ${student.course}`;

                    results.appendChild(paragraph);

                });

            })
            .catch(error => {

                results.textContent = error.message;

                console.error(error);

            });

    });

}


// 3. Add Student Using Fetch API
export function initializeStudentForm() {

    const form = document.querySelector('#studentForm');

    if (!form) {
        return;
    }

    const message = document.querySelector('#formMessage');
    const tableBody = document.querySelector('#studentsTableBody');

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        // Clear previous validation errors
        form.querySelectorAll('[data-error-for]').forEach(error => {
            error.textContent = '';
        });

        message.textContent = '';

        message.className = '';

        try {

            // Collect form data
            const formData = new FormData(form);

            // Send request to Laravel
            const response = await fetch(form.action, {

                method: 'POST',

                body: formData,

                headers: {
                    'Accept': 'application/json'
                }

            });

            const data = await response.json();

            // Handle validation errors
            if (response.status === 422) {

                Object.keys(data.errors).forEach(field => {

                    const errorElement = form.querySelector(
                        `[data-error-for="${field}"]`
                    );

                    if (errorElement) {
                        errorElement.textContent = data.errors[field][0];
                    }

                });

                return;
            }

            // Handle other errors
            if (!response.ok) {

                throw new Error(
                    data.message || 'Something went wrong.'
                );

            }

            // Display success message
            message.className = 'alert alert-success';

            message.textContent = data.message;

            // Get newly created student
            const student = data.student;

            if (tableBody) {

                // Remove empty table message
                document.querySelector('#emptyStudentsRow')?.remove();

                // Create new table row
                const row = document.createElement('tr');

                // Add student information
                [
                    student.id,
                    student.name,
                    student.email,
                    student.age,
                    student.course
                ].forEach(value => {

                    const cell = document.createElement('td');

                    cell.textContent = value;

                    row.appendChild(cell);

                });

                // Create Actions column
                const actions = document.createElement('td');

                actions.className = 'text-nowrap';

                // View button
                const view = document.createElement('a');

                view.href = `/students/${student.id}`;

                view.textContent = 'View';

                view.className = 'btn btn-info btn-sm me-1';

                // Edit button
                const edit = document.createElement('a');

                edit.href = `/students/${student.id}/edit`;

                edit.textContent = 'Edit';

                edit.className = 'btn btn-warning btn-sm';

                actions.append(view, edit);

                row.appendChild(actions);

                // Add new student at the top
                tableBody.prepend(row);

            }

            // Clear form
            form.reset();

            // Close modal
            const modalElement = document.querySelector('#studentModal');

            if (modalElement) {

                const modal = Modal.getInstance(modalElement);

                modal?.hide();

            }

        } catch (error) {

            message.className = 'alert alert-danger';

            message.textContent = error.message;

            console.error(error);

        }

    });

}
