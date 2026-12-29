```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pendapatan | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #172554;
            padding: 35px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 25px;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .summary {
            background: linear-gradient(120deg, #123b78, #2563eb);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 30px;
        }

        .summary p {
            margin-bottom: 12px;
            color: #dbeafe;
        }

        .summary h2 {
            font-size: 32px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.03);
        }

        .section h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .section {
                overflow-x: auto;
            }

            .header {
                gap: 15px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>💰 Riwayat Pendapatan</h1>

        <a href="{{ route('dashboard') }}" class="btn">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="summary">
        <p>Total Pendapatan dari Pesanan Selesai</p>

        <h2>
            Rp{{ number_format($totalIncome, 0, ',', '.') }}
        </h2>
    </div>

    <div class="section">

        <h2>Daftar Pesanan Selesai</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pesanan</th>
                    <th>Customer</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Pendapatan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $orders->firstItem() + $loop->index }}</td>

                        <td>{{ $order->title }}</td>

                        <td>{{ $order->customer->name ?? '-' }}</td>

                        <td>{{ $order->category->name ?? '-' }}</td>

                        <td>{{ $order->updated_at->format('d-m-Y') }}</td>

                        <td>
                            Rp{{ number_format($order->price, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="status">Selesai</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada pendapatan dari pesanan selesai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $orders->links() }}
        </div>

    </div>

</div>

</body>
</html>
```