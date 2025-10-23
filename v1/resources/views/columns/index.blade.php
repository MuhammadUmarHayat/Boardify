<!DOCTYPE html>
<html>
<head>
    <title>Columns List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4">All Columns</h2>

        <a href="{{ route('columns.create') }}" class="btn btn-primary mb-3">+ Add New Column</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Board ID</th>
                    <th>Title</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($columns as $column)
                    <tr>
                        <td>{{ $column->id }}</td>
                        <td>{{ $column->board_id }}</td>
                        <td>{{ $column->title }}</td>
                        <td>{{ $column->position }}</td>
                        <td>
                            <a href="{{ route('columns.show', $column->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('columns.edit', $column->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('columns.destroy', $column->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this column?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No columns found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
