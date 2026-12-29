<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #14213d;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #14213d;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #60a5fa;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .menu-title {
            font-size: 11px;
            color: #94a3b8;
            margin: 15px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 27px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .detail-item label {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-item p {
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .description {
            line-height: 1.7;
            font-weight: normal !important;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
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
            background: #dcfce7;
            color: #166534;
        }

        .cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .logout {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">KITAMITRA.</div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('admin.users') }}">
            👥 Kelola Pengguna
        </a>

        <a href="{{ route('admin.services') }}">
            🛠️ Kelola Layanan
        </a>

        <a href="{{ route('admin.orders') }}" class="active">
            📦 Kelola Pesanan
        </a>

        <div class="menu-title">Akun</div>

        <a href="{{ route('dashboard') }}">
            👤 Profil Admin
        </a>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">↪ Logout</button>
            </form>
        </div>

    </aside>

    <main class="main">

        <a href="{{ route('admin.orders') }}" class="back">
            ← Kembali ke Kelola Pesanan
        </a>

        <div class="topbar">
            <h1>Detail Pesanan</h1>
            <p>Informasi lengkap pesanan KITAMITRA.</p>
        </div>

        <section class="card">

            <h3>Informasi Pesanan</h3>

            <div class="detail-grid">

                <div class="detail-item">
                    <label>ID Pesanan</label>
                    <p>#{{ $order->id }}</p>
                </div>

                <div class="detail-item">
                    <label>Judul Pesanan</label>
                    <p>{{ $order->title }}</p>
                </div>

                <div class="detail-item">
                    <label>Customer</label>
                    <p>{{ $order->customer->name ?? 'Tidak tersedia' }}</p>
                </div>

                <div class="detail-item">
                    <label>Mitra</label>
                    <p>{{ $order->mitra->name ?? 'Belum ada Mitra' }}</p>
                </div>

                <div class="detail-item">
                    <label>Jenis Layanan</label>
                    <p>{{ $order->category->name ?? 'Tidak tersedia' }}</p>
                </div>

                <div class="detail-item">
                    <label>Status Pesanan</label>
                    <p>
                        <span class="status {{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>

                <div class="detail-item">
                    <label>Jadwal</label>
                    <p>
                        {{ $order->schedule ? $order->schedule->format('d/m/Y H:i') : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Harga</label>
                    <p>
                        Rp {{ number_format((float) $order->price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Lokasi</label>
                    <p>{{ $order->location ?: '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Tanggal Dibuat</label>
                    <p>
                        {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}
                    </p>
                </div>

            </div>

        </section>

        <section class="card">

            <h3>Deskripsi Pesanan</h3>

            <p class="description">
                {{ $order->description ?: 'Tidak ada deskripsi pesanan.' }}
            </p>

        </section>

    </main>

</body>
</html>