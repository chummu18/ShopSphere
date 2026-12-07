<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | ShopSphere</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 25px;
        }

        h1 {
            text-align: center;
        }

        .wishlist-container {
            max-width: 900px;
            margin: 30px auto;
        }

        .item {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .item img {
            width: 110px;
            height: 110px;
            object-fit: contain;
        }

        .details {
            flex: 1;
        }

        button {
            background: #e63946;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>

<body>

    <h1>❤️ My Wishlist</h1>

    <div class="wishlist-container">

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @forelse($wishlist as $item)

            <div class="item">

                @if($item->product->image)
                    <img
                        src="{{ str_starts_with($item->product->image, 'products/')
                            ? asset('storage/' . $item->product->image)
                            : asset('images/' . $item->product->image) }}"
                        alt="{{ $item->product->name }}"
                    >
                @endif

                <div class="details">
                    <h3>{{ $item->product->name }}</h3>
                    <p>₹{{ number_format($item->product->price, 2) }}</p>

                    <a href="{{ url('/products/' . $item->product->id) }}">
                        View Product
                    </a>
                </div>

                <form action="{{ route('wishlist.remove', $item->product->id) }}"
                      method="POST">
                    @csrf
                    <button type="submit">Remove</button>
                </form>

            </div>

        @empty

            <p style="text-align:center;">
                Your wishlist is empty.
            </p>

        @endforelse

        <p style="text-align:center;">
            <a href="{{ url('/') }}">← Continue Shopping</a>
        </p>

    </div>

</body>
</html>
