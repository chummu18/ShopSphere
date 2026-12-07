<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | ShopSphere</title>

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
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .add-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #222;
            color: white;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Admin Panel</h2>
</header>

<div class="container">

    <h1>Manage Products</h1>

@if (session('success'))
    <div style="background: #d4edda; color: #155724; padding: 12px; margin: 15px 0; border-radius: 5px;">
        {{ session('success') }}
    </div>
@endif

    <a href="{{ route('admin.products.create') }}" class="add-btn">
        + Add New Product
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>

                    <td>
                        @if ($product->image)
                            <img
                                 src="{{ str_starts_with($product->image, 'products/')
                                 ? asset('storage/' . $product->image)
                                 : asset('images/' . $product->image) }}"
                                 class="product-image"
                                 alt="{{ $product->name }}"
                            >
                        @else
                            No Image
                        @endif
                    </td>

                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>₹{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>

                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}"
                           class="edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
