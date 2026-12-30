<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Note</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="page-header">
            <h1>Edit Note</h1>

            <a href="{{ route('simple-notes.index') }}"
                class="btn btn-secondary">
                Back
            </a>
        </div>

        <div class="card">

            <form action="{{ route('simple-notes.update', $simpleNote->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="title">Title:</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $simpleNote->title) }}">

                    @error('title')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="description">Description:</label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="5">{{ old('description', $simpleNote->description) }}</textarea>

                    @error('description')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="category_id">Category:</label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="form-control">

                        <option value="">Select Category</option>

                        @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $simpleNote->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>

                        @endforeach

                    </select>

                    @error('category_id')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-primary">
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