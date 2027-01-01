<?php

namespace App\Http\Controllers;

use App\Models\SimpleNote;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSimpleNoteRequest;
use App\Http\Requests\UpdateSimpleNoteRequest;

class SimpleNoteController extends Controller
{
    // READ: Display all notes with search, filter, sorting and pagination
    public function index(Request $request)
    {
        // Validate query parameters
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|integer|exists:categories,id',
            'sort' => 'nullable|in:title,created_at',
            'direction' => 'nullable|in:asc,desc',
        ]);

        // Start query
        $query = SimpleNote::with([
            'category',
            'user'
        ]);

        // Search by title
        if (
            isset($filters['search']) &&
            trim($filters['search']) !== ''
        ) {
            $query->where(
                'title',
                'like',
                '%' . trim($filters['search']) . '%'
            );
        }

        // Filter by category
        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        // Sorting
        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';

        $query->orderBy($sort, $direction);

        // Pagination and query-string preservation
        $simpleNotes = $query
            ->paginate(10)
            ->withQueryString();

        // Get categories for filter dropdown
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.index', compact(
            'simpleNotes',
            'categories'
        ));
    }

    // Show create form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('simple-notes.create', compact('categories'));
    }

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
