
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trading Platform</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #222;
        }
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        h1 { color: #172554; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th { background: #eef2f7; }
        .buy { color: green; }
        .sell { color: red; }
    </style>
</head>
<body>

    <h1>Trading Platform Dashboard</h1>

    <div class="card">
        <h2>Active Assets</h2>

        @forelse($assets as $asset)
            <p>
                <strong>{{ $asset->name }}</strong>
                ({{ $asset->symbol }})
                - {{ $asset->exchange }}
            </p>
        @empty
            <p>No active assets available.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Recent Orders</h2>

        <table>
            <thead>
                <tr>
                    <th>Asset ID</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->asset_id }}</td>
                        <td class="{{ $order->type }}">
                            {{ strtoupper($order->type) }}
                        </td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->price }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No orders available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>

