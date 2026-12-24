<!DOCTYPE html>
<html>
<head>
    <title>All Notes</title>
</head>
<body>
    <h1>My Notes</h1>
    <a href="{{ route('notes.create') }}">Create New Note</a>
    <hr>
    @foreach($notes as $note)
        <h3>{{ $note->title }}</h3>
        <p>{{ $note->description }}</p>
        <a href="{{ route('notes.edit', $note->id) }}">
            Edit
        </a>
        <form action="{{ route('notes.destroy', $note->id) }}"
              method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
        <hr>
    @endforeach
</body>
</html>