@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Board</h2>

    <form method="POST" action="{{ route('boards.update', $board) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $board->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $board->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('boards.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
