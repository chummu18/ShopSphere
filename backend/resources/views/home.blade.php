<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSphere | Online Shopping</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
        }

        .search {
            padding: 12px;
            width: 320px;
            max-width: 100%;
            border: none;
            border-radius: 6px;
        }

        nav {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav button {
            padding: 7px 12px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }

        .hero {
            padding: 75px 7%;
            background: #dbeafe;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero button {
            background: #172554;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 6px;
            cursor: pointer;
        }

        .categories, .products {
            padding: 40px 7%;
        }

        .categories h2, .products h2 {
            margin-bottom: 25px;
        }

        .category-grid, .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .category {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #222;
        }

        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .product-link:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }

        .product {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            overflow: hidden;
            height: 100%;
        }

        .product img {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: contain;
            object-position: center;
            margin: 0 auto;
        }

        .product h3 {
            margin: 12px 0;
        }

        .price {
            color: #15803d;
            font-weight: bold;
        }

        .stock-available {
            color: #15803d;
            font-weight: bold;
            margin-top: 10px;
        }

        .stock-unavailable {
            color: #dc2626;
            font-weight: bold;
            margin-top: 10px;
        }

        .cart-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
        }

        .cart-btn:hover {
            background: #1d4ed8;
        }

        .out-of-stock-btn {
            display: inline-block;
            background: #999;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: not-allowed;
            margin-top: 12px;
        }

        .message {
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        footer {
            background: #172554;
            color: white;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
            }

            .hero h1 {
                font-size: 30px;
            }

            nav {
                justify-content: center;
            }

            .search {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@if(session('success'))
    <div class="message success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="message error">
        {{ session('error') }}
    </div>
@endif

<header>

    <div class="logo">ShopSphere.</div>

    <form action="{{ route('products.search') }}" method="GET">
        <input
            class="search"
            type="text"
            name="search"
            placeholder="Search products..."
            value="{{ request('search') }}"
        >
        <button type="submit">Search</button>
    </form>

    <nav>
        <a href="/">Home</a>
        <a href="#categories">Categories</a>
        <a href="#products">Products</a>
        <a href="/cart">Cart</a>
        <a href="{{ route('wishlist.index') }}">❤️ Wishlist</a>

        @if(Auth::check() && Auth::user()->role === 'customer')
            <a href="{{ route('customer.orders') }}">📦 My Orders</a>
            <a href="{{ route('customer.profile') }}">👤 My Account</a>
        @endif

        @if(!Auth::check())
            <a href="{{ route('customer.login') }}">Login</a>
            <a href="{{ route('customer.register') }}">Register</a>

        @elseif(Auth::user()->role === 'customer')

            <span>Hi, {{ Auth::user()->name }}</span>

            <form action="{{ route('customer.logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>

        @endif
    </nav>

</header>

<section class="hero">

    <h1>Discover Your Next Favourite</h1>

    <p>Explore amazing products at great prices.</p>

    <button onclick="document.getElementById('products').scrollIntoView()">
        Shop Now
    </button>

</section>

<section class="categories" id="categories">

    <h2>Shop by Category</h2>

    <div class="category-grid">

        <a href="{{ url('/?category=Electronics') }}" class="category">
            📱 Electronics
        </a>

        <a href="{{ url('/?category=Fashion') }}" class="category">
            👕 Fashion
        </a>

        <a href="{{ url('/?category=Home & Living') }}" class="category">
            🏠 Home & Living
        </a>

        <a href="{{ url('/?category=Accessories') }}" class="category">
            ⌚ Accessories
        </a>

        <a href="{{ url('/') }}" class="category">
            🛍️ All Products
        </a>

    </div>

</section>

<section class="products" id="products">

    <h2>Featured Products</h2>

    <form action="{{ url('/') }}" method="GET" style="margin-bottom: 25px;">

        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif

        @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif

        <label for="sort">Sort Products:</label>

        <select
            name="sort"
            id="sort"
            onchange="this.form.submit()"
            style="padding: 10px; margin-left: 10px; border-radius: 6px;"
        >

            <option value="">Default</option>

            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                Price: Low to High
            </option>

            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                Price: High to Low
            </option>

            <option value="highest_rated" {{ request('sort') == 'highest_rated' ? 'selected' : '' }}>
                Highest Rated
            </option>

        </select>

    </form>

    <div class="product-grid">

        @forelse ($products as $product)

            <div class="product">

                <a href="{{ url('/products/' . $product->id) }}" class="product-link">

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

                    <h3>{{ $product->name }}</h3>

                    @if ($product->reviews->count() > 0)

                        <p style="color: #f59e0b;">
                            ⭐ {{ number_format($product->reviews->avg('rating'), 1) }}/5
                            ({{ $product->reviews->count() }} reviews)
                        </p>

                    @else

                        <p style="color: #777;">No ratings yet</p>

                    @endif

                    <p class="price">
                        ₹{{ number_format($product->price, 2) }}
                    </p>

                    <p>{{ $product->description }}</p>

                </a>

                @if ($product->stock > 0)

                    <p class="stock-available">
                        Stock: {{ $product->stock }}
                    </p>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="cart-btn">
                            Add to Cart
                        </button>
                    </form>

                @else

                    <p class="stock-unavailable">
                        Out of Stock
                    </p>

                    <button type="button" class="out-of-stock-btn" disabled>
                        Out of Stock
                    </button>

                @endif

            </div>

        @empty

            @if (request()->has('search'))

                <p>No products found for "{{ request('search') }}".</p>

            @else

                <p>No products available.</p>

            @endif

        @endforelse

    </div>

</section>

<footer>
    <p>© 2026 ShopSphere. All rights reserved.</p>
</footer>

</body>
</html>
