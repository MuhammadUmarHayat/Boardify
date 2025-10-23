@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>{{ $board->title }}</h2>
    <p>{{ $board->description }}</p>
    <p><strong>Owner ID:</strong> {{ $board->owner_id }}</p>
    <a href="{{ route('boards.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
