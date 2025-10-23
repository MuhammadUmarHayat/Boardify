@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Cards</h2>
    <a href="{{ route('cards.create') }}" class="btn btn-primary mb-3">Add New Card</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Column</th>
                <th>Priority</th>
                <th>Due Date</th>
                <th>Assigned To</th>
                <th>Label</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cards as $card)
            <tr>
                <td>{{ $card->title }}</td>
                <td>{{ $card->column->title ?? 'N/A' }}</td>
                <td>{{ $card->priority }}</td>
                <td>{{ $card->due_date }}</td>
                <td>{{ $card->assignedUser->name ?? 'Unassigned' }}</td>
                <td>{{ $card->label }}</td>
                <td>
                    <a href="{{ route('cards.show', $card->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('cards.destroy', $card->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
