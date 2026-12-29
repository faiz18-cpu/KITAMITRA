<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pesanan | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #17233c;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            background: #1769e0;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }

        .btn:hover {
            background: #1054b8;
        }

        .filter-box {
            background: white;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        input, select {
            padding: 11px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-size: 14px;
            flex: 1;
            min-width: 180px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #1769e0;
        }

        .reset {
            color: #1769e0;
            text-decoration: none;
            padding: 11px;
            font-size: 14px;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .order-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .order-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .category {
            color: #718096;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .accepted {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .processing {
            background: #ede9fe;
            color: #6d28d9;
        }

        .completed {
            background: #d1fae5;
            color: #047857;
        }

        .cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 18px;
        }

        .detail-label {
            color: #718096;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description {
            margin-top: 18px;
            padding-top: 15px;
            border-top: 1px solid #edf0f5;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .order-action {
            margin-top: 18px;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 12px;
            color: #718096;
        }

        .empty h3 {
            color: #17233c;
            margin-bottom: 8px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
            }

            .header .btn {
                width: 100%;
                text-align: center;
            }

            .filter-box {
                flex-direction: column;
            }

            input, select, .filter-box .btn {
                width: 100%;
            }

            .reset {
                text-align: center;
            }

            .order-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Daftar Pesanan</h1>
            <p class="subtitle">
                Pantau semua pesanan layanan KITAMITRA Anda.
            </p>
        </div>

        <a href="{{ route('orders.create') }}" class="btn">
            + Buat Pesanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('orders.index') }}" method="GET" class="filter-box">

        <input
            type="text"
            name="search"
            placeholder="Cari judul pesanan..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">Semua Status</option>

            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>
                Diterima
            </option>

            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                Sedang Diproses
            </option>

            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                Selesai
            </option>

            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                Dibatalkan
            </option>
        </select>

        <button type="submit" class="btn">Cari</button>

        <a href="{{ route('orders.index') }}" class="reset">
            Reset
        </a>

    </form>

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-top">

                <div>
                    <div class="order-title">
                        {{ $order->title }}
                    </div>

                    <div class="category">
                        {{ $order->category->name ?? 'Kategori tidak tersedia' }}
                    </div>
                </div>

                @php
                    $statusLabels = [
                        'pending' => 'Menunggu',
                        'accepted' => 'Diterima',
                        'processing' => 'Sedang Diproses',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan'
                    ];

                    $status = $order->status;
                @endphp

                <span class="badge {{ $status }}">
                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                </span>

            </div>

            <div class="details">

                <div>
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">
                        {{ $order->location }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Jadwal</div>
                    <div class="detail-value">
                        {{ $order->schedule ? $order->schedule->format('d M Y, H:i') : '-' }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Harga</div>
                    <div class="detail-value">
                        Rp {{ number_format($order->price, 0, ',', '.') }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Mitra</div>
                    <div class="detail-value">
                        {{ $order->mitra->name ?? 'Belum ada Mitra' }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Tanggal Pemesanan</div>
                    <div class="detail-value">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

            </div>

            @if($order->description)
                <div class="description">
                    <strong>Deskripsi:</strong><br>
                    {{ $order->description }}
                </div>
            @endif

            <div class="order-action">
                <a href="{{ route('orders.show', $order->id) }}" class="btn">
                    Lihat Detail Pesanan →
                </a>
            </div>

        </div>

    @empty

        <div class="empty">
            <h3>Pesanan Tidak Ditemukan</h3>
            <p>
                Belum ada pesanan atau tidak ada pesanan yang sesuai pencarian.
            </p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

</body>
</html>