@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Welcome, {{ $name }} 👋</h2>
<p>You are successfully logged in.</p>
    <a href="{{ route('boards.create') }}" class="btn btn-primary mb-3">+ New Board</a>
     <a href="{{ route('columns.create') }}" class="btn btn-primary mb-3">+ Add New Column</a>
    <a href="{{ route('cards.create') }}" class="btn btn-primary mb-3">Add New Card</a>
    <a href="{{ route('comments.create') }}" class="btn btn-primary mb-3">Add New Comment</a>
    <a href="/logout" class="btn btn-success mb-3">Logout</a>
</div>
@endsection
