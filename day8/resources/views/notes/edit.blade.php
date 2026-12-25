@extends('layouts.admin')

@section('title', 'Edit Note')

@section('content')

<h1>Edit Note</h1>

<div class="card">

    <form action="{{ route('notes.update', $note->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <label>Title:</label>
        <br>

        <input
            type="text"
            name="title"
            value="{{ old('title', $note->title) }}">

        @error('title')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label>
        <br>

        <textarea name="description">{{ old('description', $note->description) }}</textarea>

        @error('description')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Update Note</button>

    </form>

    <br>

    <a href="{{ route('notes.index') }}">Back to Notes</a>

</div>

@endsection