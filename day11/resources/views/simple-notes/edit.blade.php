<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Simple Note</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="page-header">
            <h1>Edit Note</h1>

            <a href="{{ route('simple-notes.index') }}"
                class="btn btn-secondary">
                Back to Notes
            </a>
        </div>

        <div class="card">

            <form
                action="{{ route('simple-notes.update', $note->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="form-group">

                    <label for="title">Note Title:</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') input-error @enderror"
                        value="{{ old('title', $note->title) }}">

                    @error('title')
                    <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Category --}}
                <div class="form-group">

                    <label for="category_id">Category:</label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="form-control @error('category_id') input-error @enderror">

                        <option value="">Select a category</option>

                        @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $note->category_id) == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                        @endforeach

                    </select>

                    @error('category_id')
                    <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Description --}}
                <div class="form-group">

                    <label for="description">Description:</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="form-control @error('description') input-error @enderror">{{ old('description', $note->description) }}</textarea>

                    @error('description')
                    <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-success">
                        Update Note
                    </button>

                    <a href="{{ route('simple-notes.index') }}"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>