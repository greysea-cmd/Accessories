<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories — ProductMgr</title>
</head>
<body>
    <h1>Categories</h1>
    <a href="{{ route('categories.create') }}">Create New Category</a>
    <table>
        <thead><tr><th>Name</th><th>Products</th><th>Status</th><th>View</th></tr></thead>
        <tbody>
        @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>{{ ucfirst($category->status) }}</td>
                <td><a href="{{ route('categories.show', $category->id) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="4">No categories yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <button onclick="window.history.back()">Back</button>
</body>
</html>