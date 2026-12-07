<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | ShopSphere</title>

    /* Order Tracking Timeline */
.tracking {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 30px 0;
    position: relative;
    gap: 8px;
}

.tracking-step {
    flex: 1;
    text-align: center;
    position: relative;
}

.tracking-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #ddd;
    color: #555;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-weight: bold;
}

.tracking-step.completed .tracking-circle {
    background: #16a34a;
    color: white;
}

.tracking-step p {
    font-size: 12px;
}

.tracking-step.completed p {
    color: #16a34a;
    font-weight: bold;
}

@media (max-width: 600px) {
    .tracking-step p {
        font-size: 10px;
    }
}


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #222;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            margin-bottom: 25px;
        }

        .order-card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .status {
            background: #fff3cd;
            color: #856404;
            padding: 7px 12px;
            border-radius: 20px;
            text-transform: capitalize;
        }

        .item {
            border-top: 1px solid #eee;
            padding: 15px 0;
        }

        .total {
            border-top: 1px solid #ddd;
            padding-top: 15px;
            margin-top: 10px;
            font-weight: bold;
            font-size: 18px;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
        }

        .shop-btn {
            display: inline-block;
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere</h2>
    <a href="/">Continue Shopping</a>
</header>

<div class="container">

    <h1>My Orders</h1>

    @forelse ($orders as $order)

        <div class="order-card">

            <div class="order-header">
                <div>
                    <h3>Order #{{ $order->id }}</h3>
                    <p>Placed on {{ $order->created_at->format('d M Y') }}</p>
                </div>

                <span class="status">
                    {{ $order->status }}
                </span>
            </div>

@php
    $statuses = ['pending', 'processing', 'shipped', 'delivered'];

    $currentStatus = strtolower($order->status);

    $currentIndex = array_search($currentStatus, $statuses);

    if ($currentIndex === false) {
        $currentIndex = -1;
    }
@endphp

@if ($currentStatus !== 'cancelled')

    <h4>Order Tracking</h4>

    <div class="tracking">

        @foreach ($statuses as $index => $status)

            <div class="tracking-step {{ $index <= $currentIndex ? 'completed' : '' }}">

                <div class="tracking-circle">
                    @if ($index <= $currentIndex)
                        ✓
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>

                <p>{{ ucfirst($status) }}</p>

            </div>

        @endforeach

    </div>

@else

    <p style="color: red; font-weight: bold; margin: 20px 0;">
        This order has been cancelled.
    </p>

@endif

            <h4>Ordered Products</h4>

            @foreach ($order->items as $item)
                <div class="item">
                    <p><strong>{{ $item->product_name }}</strong></p>
                    <p>Price: ₹{{ number_format($item->price, 2) }}</p>
                    <p>Quantity: {{ $item->quantity }}</p>
                    <p>Subtotal: ₹{{ number_format($item->subtotal, 2) }}</p>
                </div>
            @endforeach

            <div class="total">
                Total: ₹{{ number_format($order->total_amount, 2) }}
            </div>

        </div>

    @empty

        <div class="empty">
            <h2>No orders yet!</h2>
            <p>Your orders will appear here after checkout.</p>
            <a href="/" class="shop-btn">Start Shopping</a>
        </div>

    @endforelse

</div>

</body>
</html>
