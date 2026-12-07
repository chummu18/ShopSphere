<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | ShopSphere</title>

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
            background: #16a34a;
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
            font-size: 14px;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Admin Panel</h2>
</header>

<div class="container">

    <h1>Add New Product</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Product Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}" required>

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description') }}</textarea>

        <label>Category</label>
        <input type="text" name="category"
               value="{{ old('category') }}">

        <label>Price (₹)</label>
        <input type="number" name="price"
               step="0.01" min="0.01"
               value="{{ old('price') }}" required>

        <label>Stock Quantity</label>
        <input type="number" name="stock"
               min="0" value="{{ old('stock', 0) }}" required>

        <label>Upload Product Image</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save Product</button>

    </form>

    <a href="{{ route('admin.products.index') }}" class="back-btn">
        Back to Products
    </a>

</div>

</body>
</html>
