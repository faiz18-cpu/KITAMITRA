<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Mitra | KITAMITRA</title>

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
            margin-bottom: 20px;
        }

        .order-top h2 {
            font-size: 20px;
        }

        .badge {
            background: #fef3c7;
            color: #92400e;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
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
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .accept-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .accept-btn:hover {
            background: #1d4ed8;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            background: white;
            padding: 50px;
            text-align: center;
            border-radius: 12px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

   <div class="header">
    <div>
        <h1>Pesanan Tersedia 📦</h1>
        <p>Temukan pesanan customer dan mulai bekerja bersama KITAMITRA.</p>

        <div style="margin-top:12px;">
            <span style="background:#dbeafe; color:#1d4ed8; padding:8px 14px; border-radius:20px; font-size:13px; font-weight:bold;">
                Jenis Akun: {{ strtoupper(auth()->user()->role) }}
            </span>
        </div>
    </div>

        <a href="{{ route('dashboard') }}" class="back-btn">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-top">
                <h2>{{ $order->title }}</h2>
                <span class="badge">MENUNGGU MITRA</span>
            </div>

            <div class="info">

                <div>
                    <small>Nama Customer</small>
                    <strong>{{ $order->customer->name ?? 'Tidak diketahui' }}</strong>
                </div>

                <div>
                    <small>Kategori Jasa</small>
                    <strong>{{ $order->category->name ?? 'Tidak diketahui' }}</strong>
                </div>

                <div>
                    <small>Lokasi</small>
                    <strong>{{ $order->location }}</strong>
                </div>

                <div>
                    <small>Jadwal</small>
                    <strong>{{ $order->schedule->format('d M Y, H:i') }}</strong>
                </div>

            </div>

            <div style="background:#eff6ff; border:1px solid #bfdbfe;">
    <small>Harga yang Ditawarkan Customer</small>
    <strong style="font-size:22px; color:#16a34a;">
        Rp {{ number_format($order->price, 0, ',', '.') }}
    </strong>
</div>

            <div class="description">
                <strong>Deskripsi Pesanan:</strong>
                <p>{{ $order->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
            </div>

            <form action="{{ route('mitra.orders.accept', $order->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menerima pesanan ini?')">

                @csrf
                @method('PATCH')

                <button type="submit" class="accept-btn">
                    Terima Pesanan
                </button>

            </form>

        </div>

    @empty

        <div class="empty">
            <h2>Belum Ada Pesanan</h2>
            <p>Belum ada pesanan customer yang tersedia saat ini.</p>
        </div>

    @endforelse

    {{ $orders->links() }}

</div>

</body>
</html>