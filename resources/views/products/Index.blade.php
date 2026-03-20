<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — ProductMgr</title>
</head>
<body>
    <h1>Products</h1>
    <a href="{{ route('products.create') }}">Create Product</a>
    <ul>
        @foreach($products as $product)
            <li>
                <strong>{{ $product->name }}</strong> - ${{ number_format($product->price, 2) }}
                <p>{{ $product->description }}</p>
                <p>Stock: {{ $product->stock }}</p>
                <p>Status: {{ $product->status }}</p>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="100">
                @endif
                <a href="{{ route('products.show', $product->id) }}">View</a>
                <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </li>
        @endforeach

    </ul>
    <button onclick="window.history.back()">Back</button>
</body>
</html>