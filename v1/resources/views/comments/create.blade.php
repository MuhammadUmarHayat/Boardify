@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Comment</h2>
    <form action="{{ route('comments.store') }}" method="POST">
        @csrf
        @include('comments.form')
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
