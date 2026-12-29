<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Simple Note</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="page-header">
            <h1>Note Details</h1>

            <a href="{{ route('simple-notes.index') }}"
                class="btn btn-secondary">
                Back to Notes
            </a>
        </div>

        <div class="card">

            {{-- Title --}}
            <div>
                <p class="detail-label">Title:</p>

                <p class="detail-value">
                    {{ $note->title }}
                </p>
            </div>

            {{-- Category --}}
            <div>
                <p class="detail-label">Category:</p>

                <p class="detail-value">
                    {{ $note->category?->name ?? 'Uncategorized' }}
                </p>
            </div>

            {{-- Description --}}
            <div>
                <p class="detail-label">Description:</p>

                <p class="detail-value note-description">{{ $note->description }}</p>
            </div>

            {{-- Created At --}}
            <div>
                <p class="detail-label">Created At:</p>

                <p class="detail-value">
                    {{ $note->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            {{-- Last Updated --}}
            <div>
                <p class="detail-label">Last Updated:</p>

                <p class="detail-value">
                    {{ $note->updated_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div class="actions">

                <a href="{{ route('simple-notes.edit', $note->id) }}"
                    class="btn btn-success">
                    Edit Note
                </a>

                <a href="{{ route('simple-notes.index') }}"
                    class="btn btn-secondary">
                    Back
                </a>

            </div>

        </div>

    </div>

</body>

</html>