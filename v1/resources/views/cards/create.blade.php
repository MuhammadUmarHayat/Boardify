@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Card</h2>
    <form action="{{ route('cards.store') }}" method="POST">
        @csrf
        @include('cards.form')
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
