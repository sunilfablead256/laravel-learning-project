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

        <div class="alert-success"  id="success-message">
            {{ session('success') }}
        </div>

        @endif

        <!-- Notes Table Card -->
        <div class="card">

            @if($simpleNotes->isEmpty())

            <p class="empty-message">
                No notes found. Create your first note!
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
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($simpleNotes as $note)

                        <tr>

                            <td>
                                {{ $note->id }}
                            </td>

                            <td>
                                {{ $note->title }}
                            </td>

                            <td>
                                {{ $note->category->name ?? 'No category' }}
                            </td>

                            <td>
                                {{ $note->created_at->format('d M Y') }}
                            </td>

                            <td class="actions">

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
                                    class="inline-form"
                                    onsubmit="return confirm('Are you sure you want to delete this note?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger">
                                        Delete
                                    </button>

                                </form>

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