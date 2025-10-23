<!DOCTYPE html>
<html>
<head>
    <title>Edit Column</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>Edit Column</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('columns.update', $column->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Board ID</label>
            <input type="number" name="board_id" value="{{ $column->board_id }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ $column->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <input type="number" name="position" value="{{ $column->position }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('columns.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
