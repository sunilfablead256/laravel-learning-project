<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
</head>
<body>
    <h2>Add Student</h2>
    <form action="{{route('students.store')}}" method="post">
        @csrf
        <label for="name">Enter name : </label>
        <input type="text" name="name" placeholder="Student Name" id="name">
        <br><br>
        <label for="email">Enter email : </label>
        <input type="email" name="email" placeholder="Student Email" id="email">
        <br><br>
        <label for="age">Enter age : </label>
        <input type="number" name="age" placeholder="Student Age" id="age">
        <br><br>
        <button type="submit">Save</button>
    </form>
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif
</body>
</html>