<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | ShopSphere</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f5f5;
        }

        header {
            background: #222;
            color: white;
            padding: 20px 40px;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            display: flex;
            gap: 40px;
        }

        .container img {
            width: 45%;
            object-fit: contain;
        }

        .details {
            flex: 1;
        }

        .price {
            color: #16a34a;
            font-size: 26px;
            font-weight: bold;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
        }

        .cart-btn {
            background: #2563eb;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .cart-btn:hover {
            background: #1d4ed8;
        }

        .out-of-stock {
            background: #999;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: not-allowed;
            font-size: 16px;
        }

        .review-section {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .review-input {
            width: 100%;
            padding: 10px;
            margin: 10px 0 15px;
            box-sizing: border-box;
        }

        .wishlist-btn {
            background: #e63946;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        .wishlist-btn:hover {
            background: #c92a37;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere</h2>
</header>

<div class="container">

    @if ($product->image)
        <img
            src="{{ str_starts_with($product->image, 'products/')
                ? asset('storage/' . $product->image)
                : asset('images/' . $product->image) }}"
            alt="{{ $product->name }}"
        >
    @else
        <p>No Image Available</p>
    @endif

    <div class="details">

        <h1>{{ $product->name }}</h1>

        <p class="price">
            ₹{{ number_format($product->price, 2) }}
        </p>

        <p>{{ $product->description }}</p>

        <p>Category: {{ $product->category }}</p>

        <p>
            Available Stock:
            <strong>{{ $product->stock }}</strong>
        </p>

        @if ($product->stock > 0)

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf

                <button type="submit" class="cart-btn">
                    Add to Cart
                </button>
            </form>

        @else

            <button type="button" class="out-of-stock" disabled>
                Out of Stock
            </button>

        @endif

        <br><br>

        <a href="/" class="back">← Back to Home</a>

    </div>

</div>

<div class="review-section">

    <h2>Customer Reviews</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <h3>Write a Review</h3>

    <form action="{{ route('reviews.store', $product->id) }}" method="POST">
        @csrf

        <label>Your Name</label>

        <input
            type="text"
            name="customer_name"
            value="{{ old('customer_name') }}"
            required
            class="review-input"
        >

        <label>Rating</label>

        <select name="rating" required class="review-input">
            <option value="">Select Rating</option>
            <option value="5">5 - Excellent ⭐⭐⭐⭐⭐</option>
            <option value="4">4 - Very Good ⭐⭐⭐⭐</option>
            <option value="3">3 - Good ⭐⭐⭐</option>
            <option value="2">2 - Fair ⭐⭐</option>
            <option value="1">1 - Poor ⭐</option>
        </select>

        <label>Your Review</label>

        <textarea
            name="comment"
            rows="4"
            required
            class="review-input"
        >{{ old('comment') }}</textarea>

        <button type="submit" class="cart-btn">
            Submit Review
        </button>
    </form>

    <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
        @csrf

        <button type="submit" class="wishlist-btn">
            ❤️ Add to Wishlist
        </button>
    </form>

    <hr>

    <h3>All Reviews</h3>

    @forelse ($product->reviews as $review)

        <div style="border-bottom: 1px solid #ddd; padding: 15px 0;">

            <h4>{{ $review->customer_name }}</h4>

            <p style="color: #f59e0b;">
                {{ str_repeat('⭐', $review->rating) }}
            </p>

            <p>{{ $review->comment }}</p>

            <small>
                {{ $review->created_at->format('d M Y') }}
            </small>

        </div>

    @empty

        <p>No reviews yet. Be the first to review this product!</p>

    @endforelse

</div>

</body>
</html>
