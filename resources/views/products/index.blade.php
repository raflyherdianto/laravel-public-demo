<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Demo - Products</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1>Laravel Demo - Products</h1>

        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <h2>Add New Product</h2>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Product Name" required>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-control" placeholder="Description" required></textarea>
                </div>
                <div class="form-group">
                    <input type="number" name="price" step="0.01" class="form-control" placeholder="Price" required>
                </div>
                <div class="form-group">
                    <input type="number" name="stock" class="form-control" placeholder="Stock" required>
                </div>
                <button type="submit" class="btn">Add Product</button>
            </form>
        </div>

        <div class="card">
            <h2>Products List ({{ $products->count() }} items)</h2>
            @forelse($products as $product)
                <div class="product-item">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-description">{{ $product->description }}</div>
                    <div class="product-price">${{ number_format($product->price, 2) }} (Stock: {{ $product->stock }})</div>
                </div>
            @empty
                <p style="color: #666; font-style: italic;">No products found. Add your first product above!</p>
            @endforelse
        </div>
    </div>
</body>
</html>
