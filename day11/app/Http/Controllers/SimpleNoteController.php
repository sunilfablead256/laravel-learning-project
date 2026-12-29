<?php

namespace App\Http\Controllers;

use App\Models\SimpleNote;
use App\Models\Category;
use App\Http\Requests\StoreSimpleNoteRequest;
use Illuminate\Http\Request;

class SimpleNoteController extends Controller
{
    /**
     * Display all notes.
     */
    public function index()
    {
        // Retrieve notes along with their categories
        $notes = SimpleNote::with('category')
            ->latest()
            ->get();

        return view('simple-notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new note.
     */
    public function create()
    {
        // Retrieve all categories for dropdown
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.create', compact('categories'));
    }

    /**
     * Store a newly created note.
     */
    public function store(StoreSimpleNoteRequest $request)
    {
        $validated = $request->validated();

        SimpleNote::create($validated);

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note created successfully!');
    }

    /**
     * Display a specific note.
     */
    public function show(SimpleNote $simple_note)
    {
        // Load the note's category
        $simple_note->load('category');

        return view('simple-notes.show', [
            'note' => $simple_note
        ]);
    }

    /**
     * Show the form for editing a note.
     */
    public function edit(SimpleNote $simple_note)
    {
        // Retrieve all categories for dropdown
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.edit', [
            'note' => $simple_note,
            'categories' => $categories
        ]);
    }

    /**
     * Update an existing note.
     */
    public function update(Request $request, SimpleNote $simple_note)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|max:1000',
            'category_id' => 'required|exists:categories,id',
        ], [
            'title.required' => 'Please enter a note title.',
            'title.min' => 'Title must be at least 3 characters.',
            'title.max' => 'Title cannot exceed 255 characters.',

            'description.required' => 'Please enter a description.',
            'description.max' => 'Description cannot exceed 1000 characters.',

            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Please select a valid category.',
        ]);

        $simple_note->update($validated);

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note updated successfully!');
    }

    /**
     * Delete a note.
     */
    public function destroy(SimpleNote $simple_note)
    {
        $simple_note->delete();

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}
