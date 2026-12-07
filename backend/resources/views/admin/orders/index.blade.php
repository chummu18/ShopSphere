<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders | ShopSphere</title>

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

        .status {
            color: #d97706;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h2>ShopSphere - Admin Panel</h2>
</header>

<div class="container">

    <h1>Customer Orders</h1>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" style="
        background: #dc2626;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    ">
        Logout
    </button>
</form>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($orders as $order)
              <tr>
    <td>
        #{{ $order->id }}

        <br>

        <a href="{{ route('admin.orders.show', $order->id) }}">
            View Details
        </a>
    </td>

    <td>{{ $order->customer_name }}</td>
    <td>{{ $order->email }}</td>
    <td>{{ $order->phone }}</td>
    <td>₹{{ number_format($order->total_amount, 2) }}</td>

    <td class="status">
        {{ ucfirst($order->status) }}
    </td>

    <td>{{ $order->created_at->format('d-m-Y') }}</td>
</tr>
            @empty
                <tr>
                    <td colspan="7">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
