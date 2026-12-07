<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | ShopSphere</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
        }

        header {
            background: #222;
            color: white;
            padding: 20px 40px;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 25px;
            padding: 12px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
        }

        .current-image {
            width: 150px;
            height: 150px;
            object-fit: contain;
            display: block;
            margin-top: 12px;
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Admin Panel</h2>
</header>

<div class="container">

    <h1>Edit Product</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Product Name</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

        <label>Category</label>
        <input type="text" name="category"
               value="{{ old('category', $product->category) }}">

        <label>Price (₹)</label>
        <input type="number" name="price" step="0.01" min="0.01"
               value="{{ old('price', $product->price) }}" required>

        <label>Stock Quantity</label>
        <div class="form-group">
    <label for="stock">Available Stock</label>

    <input
        type="number"
        id="stock"
        name="stock"
        value="{{ old('stock', $product->stock) }}"
        min="0"
        required
    >
</div>

        <label>Current Product Image</label>

        @if ($product->image)
            <img
                src="{{ str_starts_with($product->image, 'products/')
                    ? asset('storage/' . $product->image)
                    : asset('images/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="current-image"
            >
        @else
            <p>No image available.</p>
        @endif

        <label>Upload New Product Image</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Update Product</button>

    </form>

    <a href="{{ route('admin.products.index') }}" class="back-btn">
        Back to Products
    </a>

</div>

</body>
</html>
