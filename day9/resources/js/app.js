import './bootstrap';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import {
    initializeStudents,
    loadStudents,
    initializeStudentForm
} from './students';

// Initialize Delete confirmation
initializeStudents();

// Load student records using AJAX
loadStudents();

// Initialize student registration form
initializeStudentForm();
