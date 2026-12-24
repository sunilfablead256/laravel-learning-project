<!DOCTYPE html>
<html>
<head>
    <title>Create Note</title>
</head>
<body>
    <h1>Create New Note</h1>
    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <label>Title:</label>
        <input type="text" name="title">
        <br><br>
        <label>Description:</label>
        <textarea name="description"></textarea>
        <br><br>
        <button type="submit">Save Note</button>
    </form>
    <a href="{{ route('notes.index') }}">Back</a>
</body>
</html>