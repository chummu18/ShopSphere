<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers | ShopSphere</title>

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
            max-width: 1200px;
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

        .header a {
            background: #202938;
            color: white;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .search-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .search-box input {
            width: 75%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .search-box button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .view-btn {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination {
            margin-top: 20px;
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

            .search-box input {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Customer Management</h1>
            <p style="margin-top: 8px; color: #777;">
                Manage ShopSphere customers
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}">
            Back to Dashboard
        </a>
    </div>

    <!-- Search Customers -->
    <div class="search-box">

        <form action="{{ route('admin.customers.index') }}" method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search by customer name or email..."
                value="{{ $search }}"
            >

            <button type="submit">Search</button>

            @if($search)
                <a href="{{ route('admin.customers.index') }}"
                   style="margin-left: 10px;">
                    Clear
                </a>
            @endif

        </form>

    </div>

    <!-- Customer Table -->
    <div class="table-card">

        <h2 style="margin-bottom: 20px;">Registered Customers</h2>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Total Orders</th>
                    <th>Joined Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($customers as $customer)

                    <tr>
                        <td>#{{ $customer->id }}</td>

                        <td>{{ $customer->name }}</td>

                        <td>{{ $customer->email }}</td>

                        <td>{{ $customer->orders_count }}</td>

                        <td>
                            {{ $customer->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <a class="view-btn"
                               href="{{ route('admin.customers.show', $customer->id) }}">
                                View Details
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            No customers found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="pagination">
            {{ $customers->links() }}
        </div>

    </div>

</div>

</body>
</html>
