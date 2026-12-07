<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details | ShopSphere</title>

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

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .btn {
            display: inline-block;
            background: #202938;
            color: white;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .profile-card, .orders-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .profile-card p {
            margin: 14px 0;
            font-size: 16px;
        }

        .profile-card strong {
            display: inline-block;
            width: 150px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .status {
            padding: 6px 10px;
            background: #fff3cd;
            border-radius: 20px;
            text-transform: capitalize;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media(max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .profile-card strong {
                width: 120px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Customer Details</h1>
            <p style="margin-top: 8px; color: #777;">
                View customer information and orders
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="btn">
            Back to Customers
        </a>

    </div>

    <!-- Customer Information -->
    <div class="profile-card">

        <h2>Personal Information</h2>

        <p>
            <strong>Customer ID:</strong>
            #{{ $customer->id }}
        </p>

        <p>
            <strong>Name:</strong>
            {{ $customer->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $customer->email }}
        </p>

        <p>
            <strong>Joined Date:</strong>
            {{ $customer->created_at->format('d M Y') }}
        </p>

        <p>
            <strong>Total Orders:</strong>
            {{ $customer->orders->count() }}
        </p>

    </div>

    <!-- Customer Order History -->
    <div class="orders-card">

        <h2>Customer Order History</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Order Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customer->orders as $order)

                        <tr>
                            <td>#{{ $order->id }}</td>

                            <td>
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="status">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                This customer has not placed any orders yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
