<?php

namespace App\Http\Controllers;

use App\Models\SimpleNote;
use App\Models\Category;
use App\Http\Requests\StoreSimpleNoteRequest;
use App\Http\Requests\UpdateSimpleNoteRequest;

class SimpleNoteController extends Controller
{
    // READ: Display all notes
    public function index()
    {
        $simpleNotes = SimpleNote::with([
            'category',
            'user'
        ])->latest()->paginate(10);

        return view('simple-notes.index', compact('simpleNotes'));
    }
    // Show create form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.create', compact('categories'));
    }

    // CREATE: Save a new note
    // CREATE: Save a new note
    public function store(StoreSimpleNoteRequest $request)
    {
        $validated = $request->validated();

        // Temporary owner assignment
        $validated['user_id'] = 1;

        SimpleNote::create($validated);

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note created successfully!');
    }
    // READ: Display one note
    public function show(SimpleNote $simple_note)
    {
        $simple_note->load([
            'category',
            'user'
        ]);

        return view('simple-notes.show', [
            'simpleNote' => $simple_note
        ]);
    }

    // Show edit form
    public function edit(SimpleNote $simple_note)
    {
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.edit', [
            'simpleNote' => $simple_note,
            'categories' => $categories
        ]);
    }

    // UPDATE: Update existing note
    public function update(
        UpdateSimpleNoteRequest $request,
        SimpleNote $simple_note
    ) {
        $validated = $request->validated();

        $simple_note->update($validated);

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note updated successfully!');
    }

    // DELETE: Delete existing note
    public function destroy(SimpleNote $simple_note)
    {
        $simple_note->delete();

        return redirect()
            ->route('simple-notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}
