<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <form action="{{route('students.update',$student->id)}}" method="post">
        @csrf
        @method('PUT')
        <label for="name">Enter name : </label>
        <input type="text" name="name" placeholder="Student Name" id="name" value="{{$student->name}}">
        <br><br>
        <label for="email">Enter email : </label>
        <input type="email" name="email" placeholder="Student Email" id="email" value="{{$student->email}}">
        <br><br>
        <label for="age">Enter age : </label>
        <input type="number" name="age" placeholder="Student Age" id="age" value="{{$student->age}}">
        <br><br>
        <button type="submit">Update Student</button>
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