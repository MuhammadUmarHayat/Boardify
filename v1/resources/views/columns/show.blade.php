<!DOCTYPE html>
<html>
<head>
    <title>View Column</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>Column Details</h2>

    <table class="table table-bordered w-50">
        <tr><th>ID</th><td>{{ $column->id }}</td></tr>
        <tr><th>Board ID</th><td>{{ $column->board_id }}</td></tr>
        <tr><th>Title</th><td>{{ $column->title }}</td></tr>
        <tr><th>Position</th><td>{{ $column->position }}</td></tr>
    </table>

    <a href="{{ route('columns.index') }}" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
