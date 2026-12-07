<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful | ShopSphere</title>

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
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
        }

        .success-icon {
            font-size: 60px;
            color: #16a34a;
        }

        .details {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            text-align: left;
            margin-top: 25px;
        }

        .details p {
            margin: 12px 0;
        }

        .back-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 13px 25px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 25px;
        }

        .back-btn:hover {
            background: #15803d;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere</h2>
</header>

<div class="container">

    <div class="success-icon">✓</div>

    <h1>Order Placed Successfully!</h1>

    <p>Thank you for shopping with ShopSphere.</p>

    <div class="details">
        <h3>Order Details</h3>

        <p>
            <strong>Order ID:</strong>
            {{ $order->id }}
        </p>

        <p>
            <strong>Customer:</strong>
            {{ $order->customer_name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $order->email }}
        </p>

        <p>
            <strong>Total Amount:</strong>
            ₹{{ number_format($order->total_amount, 2) }}
        </p>

        <p>
            <strong>Order Status:</strong>
            {{ ucfirst($order->status) }}
        </p>
    </div>

    <a href="/" class="back-btn">Continue Shopping</a>

</div>

</body>
</html>
