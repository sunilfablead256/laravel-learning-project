<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simple Notes</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="page-header">
            <h1>My Notes</h1>

            <a href="{{ route('simple-notes.create') }}" class="btn btn-primary">
                + Create New Note
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="alert-success" id="success-message">
            {{ session('success') }}
        </div>
        @endif

        {{-- Display Notes --}}
        @forelse($notes as $note)

        <div class="note-card">

            <h3>{{ $note->title }}</h3>

            {{-- Category --}}
            <p class="note-category">
                Category:
                <strong>
                    {{ $note->category?->name ?? 'Uncategorized' }}
                </strong>
            </p>

            <p class="note-description">{{ $note->description }}</p>

            <div class="actions">

                <a href="{{ route('simple-notes.show', $note->id) }}"
                    class="btn btn-secondary">
                    View
                </a>

                <a href="{{ route('simple-notes.edit', $note->id) }}"
                    class="btn btn-success">
                    Edit
                </a>

                <form
                    action="{{ route('simple-notes.destroy', $note->id) }}"
                    method="POST"
                    class="inline-form"
                    onsubmit="return confirm('Are you sure you want to delete this note?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </div>

        </div>

        @empty

        <div class="card empty-message">
            <h3>No Notes Available</h3>
            <p>Create your first note to get started.</p>
        </div>

        @endforelse

    </div>

</body>

</html>