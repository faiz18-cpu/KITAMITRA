<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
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
            gap: 15px;
        }

        .header h1 {
            color: #102b57;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .back-btn {
            background: #102b57;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #1e40af;
        }

        .order-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .order-top h2 {
            font-size: 20px;
        }

        .badge {
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge.processing {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.completed {
            background: #dcfce7;
            color: #166534;
        }

        .badge.cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info div {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .info small {
            display: block;
            color: #64748b;
            margin-bottom: 7px;
        }

        .description {
            margin-top: 20px;
            line-height: 1.7;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .action-buttons button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-start {
            background: #2563eb;
        }

        .btn-start:hover {
            background: #1d4ed8;
        }

        .btn-complete {
            background: #16a34a;
        }

        .btn-complete:hover {
            background: #15803d;
        }

        .completed-message {
            margin-top: 20px;
            padding: 13px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
        }

        .empty p {
            color: #64748b;
            margin-top: 10px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .info {
                grid-template-columns: 1fr;
            }

            .order-top {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    @if(session('success'))
        <div style="background:#d1fae5; color:#065f46; padding:15px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="header">
        <div>
            <h1>Pesanan Saya 📦</h1>
            <p>Kelola dan pantau pesanan yang sudah kamu terima.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-btn">
            Kembali ke Dashboard
        </a>
    </div>

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-top">

                <h2>{{ $order->title }}</h2>

                @if($order->status === 'completed')
                    <span class="badge completed">SELESAI</span>

                @elseif($order->status === 'cancelled')
                    <span class="badge cancelled">DIBATALKAN</span>

                @elseif($order->status === 'processing')
                    <span class="badge processing">SEDANG DIPROSES</span>

                @else
                    <span class="badge">DITERIMA</span>
                @endif

            </div>

            <div class="info">

                <div>
                    <small>Customer</small>
                    <strong>{{ $order->customer->name ?? 'Tidak diketahui' }}</strong>
                </div>

                <div>
                    <small>Kategori</small>
                    <strong>{{ $order->category->name ?? 'Tidak diketahui' }}</strong>
                </div>

                <div>
                    <small>Lokasi</small>
                    <strong>{{ $order->location }}</strong>
                </div>

                <div>
                    <small>Jadwal</small>
                    <strong>
                        {{ $order->schedule ? \Carbon\Carbon::parse($order->schedule)->format('d M Y, H:i') : '-' }}
                    </strong>
                </div>
                <div style="background:#eff6ff; border:1px solid #bfdbfe;">
    <small>Harga Penawaran Customer</small>
    <strong style="font-size:22px; color:#16a34a;">
        Rp {{ number_format($order->price ?? 0, 0, ',', '.') }}
    </strong>
</div>

            </div>

            <div class="description">
                <strong>Deskripsi:</strong>
                <p>{{ $order->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
            </div>

            <div class="action-buttons">

                @if($order->status === 'accepted')

                    <form action="{{ route('mitra.orders.start', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn-start">
                            ▶ Mulai Pengerjaan
                        </button>
                    </form>

                @elseif($order->status === 'processing')

                    <form action="{{ route('mitra.orders.complete', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn-complete"
                            onclick="return confirm('Apakah kamu yakin pesanan ini sudah selesai?')">
                            ✓ Selesaikan Pesanan
                        </button>
                    </form>

                @elseif($order->status === 'completed')

                    <div class="completed-message">
                        ✓ Pesanan ini telah berhasil diselesaikan.
                    </div>

                @endif

            </div>

        </div>

    @empty

        <div class="empty">
            <h2>Belum Ada Pesanan</h2>
            <p>Pesanan yang kamu terima akan muncul di halaman ini.</p>
        </div>

    @endforelse

    {{ $orders->links() }}

</div>

</body>
</html>