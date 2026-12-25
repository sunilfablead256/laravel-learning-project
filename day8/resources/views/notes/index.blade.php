@extends('layouts.admin')

@section('title', 'Manage Notes')

@section('content')

<h1>Manage Notes</h1>

<p>View and manage all your notes here.</p>

<div class="card">

    <!-- <a href="{{ route('notes.create') }}">
        + Create New Note
    </a>

    <hr style="margin: 20px 0;">

    @if(session('success'))
    <p style="color: green; margin-bottom: 15px;">
        {{ session('success') }}
    </p>
    @endif -->

    <h2>Notes List</h2>

    <table width="100%" cellpadding="12"
        style="border-collapse: collapse; margin-top: 15px;">

        <thead>
            <tr style="background: #e2e8f0;">
                <th align="left">ID</th>
                <th align="left">Title</th>
                <th align="left">Description</th>
                <th align="left">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($notes as $note)

            <tr style="border-bottom: 1px solid #ddd;">

                <td>{{ $note->id }}</td>

                <td>{{ $note->title }}</td>

                <td>{{ $note->description }}</td>

                <td>
                    <form action="{{ route('notes.edit', $note->id) }}" method="GET"
                        style="display: inline;">

                        <button type="submit">Edit</button>

                    </form>

                    <form action="{{ route('notes.destroy', $note->id) }}"
                        method="POST"
                        style="display: inline;">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this note?')">
                            Delete
                        </button>

                    </form>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="4">
                    No notes available.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection