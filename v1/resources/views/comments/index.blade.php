@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Comments</h2>
    <a href="{{ route('comments.create') }}" class="btn btn-primary mb-3">Add New Comment</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Card</th>
                <th>User</th>
                <th>Comment</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comments as $comment)
            <tr>
                <td>{{ $comment->card->title ?? 'N/A' }}</td>
                <td>{{ $comment->user->name ?? 'Deleted User' }}</td>
                <td>{{ Str::limit($comment->body, 50) }}</td>
                <td>{{ $comment->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('comments.show', $comment->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this comment?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
