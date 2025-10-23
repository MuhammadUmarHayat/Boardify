@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Comment</h2>
    <form action="{{ route('comments.update', $comment->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('comments.form', ['comment' => $comment])
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
