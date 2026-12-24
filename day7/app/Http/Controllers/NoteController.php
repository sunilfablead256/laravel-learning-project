<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // Display all notes
    public function index()
    {
        $notes = Note::all();

        return view('notes.index', compact('notes'));
    }

    // Display create form
    public function create()
    {
        return view('notes.create');
    }

    // Store note in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required'
        ]);

        Note::create($validated);

        return redirect()
            ->route('notes.index');
    }

    // Display edit form
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    // Update note
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required'
        ]);

        $note->update($validated);

        return redirect()
            ->route('notes.index');
    }

    // Delete note
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()
            ->route('notes.index');
    }
}