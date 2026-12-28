@extends('layouts.admin')

@section('title', 'Create Note')

@section('content')

<div class="note-container">

    <h2>Create New Note</h2>

    <form action="{{ route('notes.store') }}"
        method="POST"
        id="noteForm">

        @csrf

        <div class="form-group">

            <label for="title">
                Note Title
            </label>

            <input
                type="text"
                name="title"
                id="title"
                class="note-input"
                value="{{ old('title') }}"
                placeholder="Enter note title">

            @error('title')
            <small class="error-message">{{ $message }}</small>
            @enderror

            <small id="titleCounter" class="counter">
                0 / 100 characters
            </small>

        </div>

        <div class="form-group">

            <label for="description">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                class="note-input"
                rows="5"
                placeholder="Write your note here...">{{ old('description') }}</textarea>

            @error('description')
            <small class="error-message">{{ $message }}</small>
            @enderror

        </div>

        <div class="form-actions">

            <button type="submit" class="save-btn">
                Save Note
            </button>

            <a href="{{ route('notes.index') }}" class="cancel-btn">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection