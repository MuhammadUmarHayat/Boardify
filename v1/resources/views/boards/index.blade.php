@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Boards</h2>
    <a href="{{ route('boards.create') }}" class="btn btn-primary mb-3">+ New Board</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($boards as $board)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>{{ $board->title }}</h5>
                        <p>{{ Str::limit($board->description, 100) }}</p>
                        <a href="{{ route('boards.show', $board) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('boards.edit', $board) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('boards.destroy', $board) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this board?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
