<?php

namespace App\Http\Controllers;

use App\Models\SimpleNote;
use App\Http\Requests\StoreSimpleNoteRequest;
use Illuminate\Http\Request;

class SimpleNoteController extends Controller
{
    /**
     * Display all notes.
     */
    public function index()
    {
        $notes = SimpleNote::latest()->get();

        return view('simple-notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new note.
     */
    public function create()
    {
        return view('simple-notes.create');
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
        return view('simple-notes.show', [
            'note' => $simple_note
        ]);
    }

    /**
     * Show the form for editing a note.
     */
    public function edit(SimpleNote $simple_note)
    {
        return view('simple-notes.edit', [
            'note' => $simple_note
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
        ], [
            'title.required' => 'Please enter a note title.',
            'title.min' => 'Title must be at least 3 characters.',
            'title.max' => 'Title cannot exceed 255 characters.',

            'description.required' => 'Please enter a description.',
            'description.max' => 'Description cannot exceed 1000 characters.',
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
