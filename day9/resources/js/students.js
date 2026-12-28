
import { Modal } from 'bootstrap';


// =====================================================
// 1. DELETE STUDENT USING AJAX + EVENT DELEGATION
// =====================================================

export function initializeStudents() {

    const tableBody = document.querySelector('#studentsTableBody');

    if (!tableBody) return;

    // One event listener handles all existing and new rows
    tableBody.addEventListener('submit', async function (event) {

        const form = event.target.closest('.delete-student-form');

        if (!form) return;

        event.preventDefault();

        // Confirmation
        const confirmed = confirm(
            'Are you sure you want to delete this student?'
        );

        if (!confirmed) return;

        const deleteButton = form.querySelector('button');

        deleteButton.disabled = true;
        deleteButton.textContent = 'Deleting...';

        try {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            // Collect form data
            const formData = new FormData(form);

            // Laravel method spoofing
            formData.set('_method', 'DELETE');

            if (!formData.has('_token')) {
                formData.append('_token', csrfToken);
            }

            // Send POST request with DELETE method override
            const response = await fetch(form.action, {

                method: 'POST',

                body: formData,

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }

            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Unable to delete student.'
                );
            }

            // Remove deleted student row
            const row = form.closest('tr');

            row.remove();

            // Display success message
            const message = document.querySelector('#formMessage');

            if (message) {

                message.className = 'alert alert-success';

                message.textContent = data.message;

            }

            // Show empty table message
            if (tableBody.querySelectorAll('tr').length === 0) {

                const emptyRow = document.createElement('tr');

                emptyRow.id = 'emptyStudentsRow';

                const cell = document.createElement('td');

                cell.colSpan = 6;
                cell.className = 'text-center';
                cell.textContent = 'No students found.';

                emptyRow.appendChild(cell);

                tableBody.appendChild(emptyRow);

            }

        } catch (error) {

            deleteButton.disabled = false;
            deleteButton.textContent = 'Delete';

            alert(error.message);

            console.error(error);

        }

    });

}


// =====================================================
// 2. LOAD STUDENTS USING AJAX
// =====================================================

export function loadStudents() {

    const button = document.querySelector('#loadStudentsBtn');

    const results = document.querySelector('#studentResults');

    if (!button || !results) return;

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


// =====================================================
// 3. ADD STUDENT USING FETCH API
// =====================================================

export function initializeStudentForm() {

    const form = document.querySelector('#studentForm');

    if (!form) return;

    const message = document.querySelector('#formMessage');

    const tableBody = document.querySelector('#studentsTableBody');

    if (!message) return;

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

                // Actions column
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

                // Delete form
                const deleteForm = document.createElement('form');

                deleteForm.action = `/students/${student.id}`;

                deleteForm.method = 'POST';

                deleteForm.className =
                    'delete-student-form d-inline ms-1';

                // CSRF token input
                const csrfInput = document.createElement('input');

                csrfInput.type = 'hidden';

                csrfInput.name = '_token';

                csrfInput.value = document.querySelector(
                    'meta[name="csrf-token"]'
                ).content;

                // Laravel DELETE method input
                const methodInput = document.createElement('input');

                methodInput.type = 'hidden';

                methodInput.name = '_method';

                methodInput.value = 'DELETE';

                // Delete button
                const deleteButton = document.createElement('button');

                deleteButton.type = 'submit';

                deleteButton.textContent = 'Delete';

                deleteButton.className = 'btn btn-danger btn-sm';

                // Add inputs and button to delete form
                deleteForm.append(
                    csrfInput,
                    methodInput,
                    deleteButton
                );

                // Add all three buttons
                actions.append(view, edit, deleteForm);

                row.appendChild(actions);

                // Insert new student at the top
                tableBody.prepend(row);

            }

            // Reset form
            form.reset();

            // Close Bootstrap modal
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
