<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | ShopSphere</title>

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
            max-width: 700px;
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
            box-sizing: border-box;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        textarea {
            height: 100px;
        }

        .order-total {
            margin-top: 25px;
            font-size: 22px;
            color: #16a34a;
            font-weight: bold;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 25px;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: red;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Checkout</h2>
</header>

<div class="container">

    <h1>Customer Details</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h2>Order Summary</h2>

    @foreach ($cart as $item)
        <p>
            {{ $item['name'] }} × {{ $item['quantity'] }}
            — ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
        </p>
    @endforeach

    <p class="order-total">
        Total: ₹{{ number_format($total, 2) }}
    </p>

    <hr>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <label>Full Name</label>
        <input type="text" name="customer_name"
               value="{{ old('customer_name') }}" required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               value="{{ old('phone') }}" required>

        <label>Delivery Address</label>
        <textarea name="address" required>{{ old('address') }}</textarea>

        <button type="submit">Place Order</button>
    </form>

</div>

</body>
</html>
