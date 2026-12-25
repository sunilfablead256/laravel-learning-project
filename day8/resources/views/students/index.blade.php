<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @extends('layouts.app')

    @section('title', 'Student List')

    @section('content')
    <h2>Student List</h2>

    <!-- <p>Welcome to the student page.</p> -->
    <x-studentcard name="Sunil">
        <p>Email: sunil@example.com</p>
        <p>Age: 25</p>
    </x-studentcard>
    <x-studentcard name="Rahul">
        <p>Email: rahul@example.com</p>
        <p>Age: 22</p>
    </x-studentcard>
    @endsection
</body>

</html>