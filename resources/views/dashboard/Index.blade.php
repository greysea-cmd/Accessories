<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — ProductMgr</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome to the dashboard!</p>
    <div>
        <a href="{{ route('products.index') }}">Manage Products</a>
    </div>
    <div>
        <a href="{{ route('categories.index') }}">Manage Categories</a>
    </div>
    <div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</body>
</html>