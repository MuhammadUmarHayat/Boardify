<!DOCTYPE html>
<html>
<head>
    <title>Add Column</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>Add New Column</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('columns.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Board ID</label>
            <input type="number" name="board_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <input type="number" name="position" class="form-control" value="0">
        </div>

        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('columns.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
