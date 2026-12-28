<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display all students
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    // Show create form
    public function create()
    {
        return view('students.create');
    }

    // Store new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1',
            'course' => 'required|max:255',
        ]);

        $student = Student::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Student created successfully!',
                'student' => $student,
            ], 201);
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Display one student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Show edit form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'age' => 'required|integer|min:1',
            'course' => 'required|max:255',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Request $request, Student $student)
    {
        $student->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Student deleted successfully!'
            ]);
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
