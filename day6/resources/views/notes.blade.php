<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Module</title>
</head>
<body>
    <h1>Notes Module</h1>
    <p>Here is your all notes</p>
    <a href="{{ route('notes.create')}}">create a note</a>
    <br><br>
    <a href="{{ route('notes.show',['id'=>1])}}">see a single note</a>
    <br><br>
    <a href="{{ route('notes.edit',['id'=>7])}}">edit a note</a>
</body>
</html>