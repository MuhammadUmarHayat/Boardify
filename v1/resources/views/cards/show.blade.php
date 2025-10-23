@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $card->title }}</h2>
    <p><strong>Description:</strong> {{ $card->description }}</p>
    <p><strong>Priority:</strong> {{ $card->priority }}</p>
    <p><strong>Due Date:</strong> {{ $card->due_date }}</p>
    <p><strong>Assigned To:</strong> {{ $card->assignedUser->name ?? 'Unassigned' }}</p>
    <p><strong>Label:</strong> {{ $card->label }}</p>
    <p><strong>Attachment:</strong> <a href="{{ $card->attachment_url }}" target="_blank">{{ $card->attachment_url }}</a></p>
    <p><strong>Position:</strong> {{ $card->position }}</p>
    <a href="{{ route('cards.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
