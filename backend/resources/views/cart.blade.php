<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | ShopSphere</title>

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
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 20px 0;
            border-bottom: 1px solid #ddd;
        }

        .cart-item img {
            width: 120px;
            height: 100px;
            object-fit: contain;
        }

        .price {
            color: #16a34a;
            font-weight: bold;
        }

        .success {
            color: green;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .remove-btn {
            background: #dc2626;
            color: white;
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .remove-btn:hover {
            background: #b91c1c;
        }

        .update-btn {
            background: #2563eb;
            color: white;
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .update-btn:hover {
            background: #1d4ed8;
        }

        input[type="number"] {
            width: 65px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .checkout-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 13px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
        }

        .checkout-btn:hover {
            background: #15803d;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Shopping Cart</h2>
</header>

<div class="container">

    <h1>Your Shopping Cart</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $total = 0;
    @endphp

    @forelse ($cart as $id => $item)

        @php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $availableStock = $products[$id]->stock ?? 0;
        @endphp

        <div class="cart-item">

            <img
                src="{{ str_starts_with($item['image'] ?? '', 'products/')
                    ? asset('storage/' . $item['image'])
                    : asset('images/' . ($item['image'] ?? '')) }}"
                alt="{{ $item['name'] }}"
            >

            <div>
                <h3>{{ $item['name'] }}</h3>

                <p>
                    Price: ₹{{ number_format($item['price'], 2) }}
                </p>

                <p>
                    Available Stock:
                    <strong>{{ $availableStock }}</strong>
                </p>

                @if ($availableStock > 0)

                    <form action="{{ route('cart.update', $id) }}" method="POST">
                        @csrf

                        <label>Quantity:</label>

                        <input
                            type="number"
                            name="quantity"
                            value="{{ $item['quantity'] }}"
                            min="1"
                            max="{{ $availableStock }}"
                            required
                        >

                        <button type="submit" class="update-btn">
                            Update
                        </button>
                    </form>

                @else
                    <p class="error">This product is currently out of stock.</p>
                @endif

                <p class="price">
                    Subtotal: ₹{{ number_format($subtotal, 2) }}
                </p>

                <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf

                    <button type="submit" class="remove-btn">
                        Remove
                    </button>
                </form>

            </div>

        </div>

    @empty
        <p>Your shopping cart is empty.</p>
    @endforelse

    @if (count($cart) > 0)

        <h2>Total: ₹{{ number_format($total, 2) }}</h2>

        <a href="{{ route('checkout.index') }}" class="checkout-btn">
            Proceed to Checkout
        </a>

    @endif

    <a href="/" class="back">← Continue Shopping</a>

</div>

</body>
</html>
