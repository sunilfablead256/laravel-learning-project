@extends('layouts.admin')

@section('title', 'Create Note')

@section('content')

<h1>Create New Note</h1>

<div class="card">

    <form action="{{ route('notes.store') }}" method="POST">

        @csrf

        <label>Title:</label>
        <br>

        <input type="text" name="title"
            value="{{ old('title') }}">

        @error('title')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label>
        <br>

        <textarea name="description">{{ old('description') }}</textarea>

        @error('description')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Save Note</button>

    </form>

</div>

@endsection