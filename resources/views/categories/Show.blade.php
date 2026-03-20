<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Detail</title>
</head>
<body>
    <h1>Category Detail</h1>
    <p><strong>Name:</strong> {{ $category->name }}</p>
    <p><strong>Description:</strong> {{ $category->description ?? 'N/A' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($category->status) }}</p>
    <p><strong>Products:</strong> {{ $category->products_count }}</p>
    <a href="{{ route('categories.edit', $category->id) }}">Edit</a>
    <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
    <button onclick="window.history.back()">Back</button>
</body>
</html>