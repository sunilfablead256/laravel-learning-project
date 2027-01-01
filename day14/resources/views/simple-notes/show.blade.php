<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Note</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="page-header">

            <h1>Note Details</h1>

            <a href="{{ route('simple-notes.index') }}"
                class="btn btn-secondary">
                Back
            </a>

        </div>

        <div class="card">

            <!-- Note ID -->
            <div class="form-group">
                <label>Note ID:</label>
                <p>{{ $simpleNote->id }}</p>
            </div>

            <!-- Title -->
            <div class="form-group">
                <label>Title:</label>
                <p>{{ $simpleNote->title }}</p>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label>Description:</label>
                <p>{{ $simpleNote->description }}</p>
            </div>

            <!-- Category -->
            <div class="form-group">
                <label>Category:</label>
                <p>{{ $simpleNote->category?->name ?? 'No category' }}</p>
            </div>

            <!-- Owner -->
            <div class="form-group">
                <label>Owner:</label>
                <p>{{ $simpleNote->user?->name ?? 'Unassigned' }}</p>
            </div>

            <!-- Created At -->
            <div class="form-group">
                <label>Created At:</label>
                <p>{{ $simpleNote->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <!-- Last Updated -->
            <div class="form-group">
                <label>Last Updated:</label>
                <p>{{ $simpleNote->updated_at->format('d M Y, h:i A') }}</p>
            </div>

            <!-- Actions -->
            <div class="actions">

                <a href="{{ route('simple-notes.edit', $simpleNote->id) }}"
                    class="btn btn-primary">
                    Edit Note
                </a>

            </div>

        </div>

    </div>

</body>

</html>