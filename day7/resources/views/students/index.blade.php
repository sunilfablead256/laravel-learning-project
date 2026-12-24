<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
</head>
<body>
    <h2>Student List</h2>
   <form action="{{route('students.create')}}" method="get">
    <button type="submit">Add Student</button>
   </form>
    <br><br>
    <table border='1' cellpading='10'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
        @foreach($students as $student)
        <tr>
            <td>{{$student->id}}</td>
            <td>{{$student->name}}</td>
            <td>{{$student->email}}</td>
            <td>{{$student->age}}</td>
            <td>
                <form action="{{route('students.edit',$student->id)}}">
                    @csrf
                    <button type="submit">
                        Edit
                    </button>
                </form>
                <form action="{{route('students.destroy',$student->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>