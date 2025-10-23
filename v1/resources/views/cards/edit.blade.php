@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Card</h2>
    <form action="{{ route('cards.update', $card->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('cards.form', ['card' => $card])
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
