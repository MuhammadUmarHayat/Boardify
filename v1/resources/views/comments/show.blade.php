@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Comment Details</h2>

    <p><strong>Card:</strong> {{ $comment->card->title ?? 'N/A' }}</p>
    <p><strong>User:</strong> {{ $comment->user->name ?? 'Deleted User' }}</p>
    <p><strong>Comment:</strong></p>
    <div class="border p-3 mb-3">{{ $comment->body }}</div>

    <p><strong>Created At:</strong> {{ $comment->created_at->format('Y-m-d H:i') }}</p>

    <a href="{{ route('comments.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
