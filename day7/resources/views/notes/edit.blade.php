<!DOCTYPE html>
<html>
<head>
    <title>Edit Note</title>
</head>
<body>

    <h1>Edit Note</h1>

    <form action="{{ route('notes.update', $note->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Title:</label>
        <input type="text" name="title" value="{{ $note->title }}">
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ $note->description }}</textarea>
        <br><br>

        <button type="submit">Update Note</button>

    </form>

    <a href="{{ route('notes.index') }}">Back</a>

</body>
</html>