<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Notes</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <!-- Page Header -->
        <div class="page-header">

            <h1>All Notes</h1>

            <a href="{{ route('simple-notes.create') }}"
                class="btn btn-primary">
                Create New Note
            </a>

        </div>

        <!-- Success Message -->
        @if(session('success'))

        <div class="alert-success" id="success-message">
            {{ session('success') }}
        </div>

        @endif

        <!-- Validation Errors -->
        @if($errors->any())

        <div class="alert-error">

            @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach

        </div>

        @endif

        <!-- Search and Filter Card -->
        <div class="card filter-card">

            <h2>Search & Filter Notes</h2>

            <form action="{{ route('simple-notes.index') }}" method="GET">

                <!-- Search -->
                <div class="form-group">

                    <label for="search">Search by Title</label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Enter note title"
                        maxlength="100">

                </div>

                <!-- Category Filter -->
                <div class="form-group">

                    <label for="category">Category</label>

                    <select
                        name="category"
                        id="category"
                        class="form-control">

                        <option value="">All Categories</option>

                        @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected((string) request('category')===(string) $category->id)
                            >
                            {{ $category->name }}
                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- Sorting -->
                <div class="form-group">

                    <label for="sort">Sort By</label>

                    <select
                        name="sort"
                        id="sort"
                        class="form-control">

                        <option
                            value="created_at"
                            @selected(request('sort', 'created_at' )==='created_at' )>
                            Created Date
                        </option>

                        <option
                            value="title"
                            @selected(request('sort')==='title' )>
                            Title
                        </option>

                    </select>

                </div>

                <!-- Sort Direction -->
                <div class="form-group">

                    <label for="direction">Sort Direction</label>

                    <select
                        name="direction"
                        id="direction"
                        class="form-control">

                        <option
                            value="desc"
                            @selected(request('direction', 'desc' )==='desc' )>
                            Descending
                        </option>

                        <option
                            value="asc"
                            @selected(request('direction')==='asc' )>
                            Ascending
                        </option>

                    </select>

                </div>

                <!-- Filter Buttons -->
                <div class="filter-actions">

                    <button type="submit" class="btn btn-primary">
                        Apply Filters
                    </button>

                    <a href="{{ route('simple-notes.index') }}"
                        class="btn btn-secondary">
                        Clear Filters
                    </a>

                </div>

            </form>

        </div>

        <!-- Notes Table Card -->
        <div class="card">

            @if($simpleNotes->isEmpty())

            <p class="empty-message">
                No notes found. Try changing your search or filters.
            </p>

            @else

            <!-- Responsive Table Wrapper -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Owner</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($simpleNotes as $note)

                        <tr>

                            <!-- Note ID -->
                            <td>
                                {{ $note->id }}
                            </td>

                            <!-- Title -->
                            <td>
                                {{ $note->title }}
                            </td>

                            <!-- Category -->
                            <td>
                                {{ $note->category?->name ?? 'No category' }}
                            </td>

                            <!-- Owner -->
                            <td>
                                {{ $note->user?->name ?? 'Unassigned' }}
                            </td>

                            <!-- Created At -->
                            <td>
                                {{ $note->created_at->format('d M Y') }}
                            </td>

                            <!-- Actions -->
                            <td>

                                <div class="table-actions">

                                    <!-- View Button -->
                                    <a href="{{ route('simple-notes.show', $note->id) }}"
                                        class="btn btn-secondary">
                                        View
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="{{ route('simple-notes.edit', $note->id) }}"
                                        class="btn btn-primary">
                                        Edit
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('simple-notes.destroy', $note->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this note?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            {{ $simpleNotes->links() }}

            @endif

        </div>

    </div>

</body>

</html>