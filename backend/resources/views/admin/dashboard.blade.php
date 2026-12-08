
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ShopSphere</title>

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

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #202938;
            color: white;
            position: fixed;
            padding: 25px 15px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #374151;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .topbar p {
            margin-top: 8px;
            color: #777;
        }

        .filter-form {
            margin: 20px 0 30px;
        }

        .filter-form label {
            font-weight: bold;
        }

        .filter-form select {
            padding: 10px;
            margin-left: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
            margin-bottom: 30px;
        }

        .table-card h2 {
            margin-bottom: 15px;
        }

        .chart-container {
            height: 350px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 600px;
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
            border-radius: 20px;
            background: #fff3cd;
            text-transform: capitalize;
        }

        .logout button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form select {
                margin: 10px 0 0;
            }

            .chart-container {
                height: 280px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h2>ShopSphere</h2>

    <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
    
    <a href="{{ route('admin.products.index') }}">📦 Products</a>

    <a href="{{ route('admin.customers.index') }}">👥 Customers</a>

    <a href="{{ route('admin.orders.index') }}">🛒 Orders</a>

    <a href="/">🌐 Visit Store</a>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</div>

<div class="main">

    <!-- Dashboard Heading -->
    <div class="topbar">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome to ShopSphere Administration</p>
        </div>

        <h3>👤 {{ auth()->user()->name }}</h3>
    </div>

    <!-- Date Range Filter -->
    <form method="GET"
          action="{{ route('admin.dashboard') }}"
          class="filter-form">

        <label for="period">Filter Sales:</label>

        <select name="period"
                id="period"
                onchange="this.form.submit()">

            <option value="today"
                {{ $period === 'today' ? 'selected' : '' }}>
                Today
            </option>

            <option value="this_week"
                {{ $period === 'this_week' ? 'selected' : '' }}>
                This Week
            </option>

            <option value="this_month"
                {{ $period === 'this_month' ? 'selected' : '' }}>
                This Month
            </option>

            <option value="this_year"
                {{ $period === 'this_year' ? 'selected' : '' }}>
                This Year
            </option>

        </select>
    </form>

    <!-- Statistics Cards -->
    <div class="cards">

        <div class="card">
            <h3>Total Products</h3>
            <p>{{ $totalProducts }}</p>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <p>{{ $totalCustomers }}</p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p>{{ $totalOrders }}</p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="stat-card">
    <h3>Low Stock Products</h3>

    <h2 style="color: #dc2626;">
        {{ $lowStockCount }}
    </h2>

    <p>Products with 5 or fewer items</p>
</div>

    <!-- Monthly Revenue Chart -->
    <div class="table-card">

        <h2>Monthly Revenue - {{ $year }}</h2>

        <div class="chart-container">
            <canvas id="revenueChart"></canvas>
        </div>

    </div>

    <!-- Monthly Orders Chart -->
    <div class="table-card">

        <h2>Monthly Orders - {{ $year }}</h2>

        <div class="chart-container">
            <canvas id="ordersChart"></canvas>
        </div>

    </div>

    <!-- Best-Selling Products -->
    <div class="table-card">

        <h2>Top 5 Best-Selling Products</h2>
        <div class="table-card">
    <h2>⚠️ Low Stock Products</h2>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Available Stock</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($lowStockProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->stock == 0)
                            <span style="color: red; font-weight: bold;">
                                Out of Stock
                            </span>
                        @else
                            <span style="color: #d97706; font-weight: bold;">
                                Low Stock
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        All products have sufficient stock!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity Sold</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($bestSellingProducts as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->total_sold }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">
                            No sales data available yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- Recent Orders -->
    <div class="table-card">

        <h2>Recent Orders</h2>

        <table>

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($recentOrders as $order)

                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->email }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>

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
                        <td colspan="6">No orders found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Revenue and Orders Charts -->
<script>

    const months = [
        'January', 'February', 'March',
        'April', 'May', 'June',
        'July', 'August', 'September',
        'October', 'November', 'December'
    ];

    // Monthly Revenue Chart
    const revenueCanvas = document.getElementById('revenueChart');

    new Chart(revenueCanvas, {
        type: 'bar',

        data: {
            labels: months,

            datasets: [{
                label: 'Monthly Revenue (₹)',
                data: @json($monthlyRevenue),
                backgroundColor: '#2563eb',
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });

    // Monthly Orders Chart
    const ordersCanvas = document.getElementById('ordersChart');

    new Chart(ordersCanvas, {
        type: 'line',

        data: {
            labels: months,

            datasets: [{
                label: 'Total Orders',
                data: @json($monthlyOrders),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.15)',
                fill: true,
                tension: 0.4
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

</script>

</body>
</html>
