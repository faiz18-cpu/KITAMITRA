<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Customer | KITAMITRA</title>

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
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            background: #102b57;
            color: white;
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
            letter-spacing: 1px;
        }

        .sidebar h4 {
            color: #94a3b8;
            font-size: 12px;
            margin: 25px 12px 12px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin: 7px 0;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* NOTIFICATION */

        .notification-link {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .notification-badge {
            background: #ef4444;
            color: white;
            font-size: 11px;
            font-weight: bold;
            min-width: 21px;
            height: 21px;
            padding: 3px 6px;
            border-radius: 20px;
            text-align: center;
        }

        /* LOGOUT */

        .logout-button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: none;
            border: none;
            color: #fecaca;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            border-radius: 8px;
        }

        .logout-button:hover {
            background: rgba(239, 68, 68, .15);
        }

        /* MAIN */

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 30px 40px;
        }

        /* TOPBAR */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .profile-link {
            text-decoration: none;
            color: inherit;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 14px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .03);
            transition: .3s;
        }

        .profile:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(120deg, #123b78, #2563eb);
            padding: 35px;
            color: white;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #dbeafe;
            line-height: 1.6;
        }

        .btn-order {
            display: inline-block;
            padding: 13px 22px;
            background: white;
            color: #2563eb;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
            white-space: nowrap;
            transition: .3s;
        }

        .btn-order:hover {
            background: #eff6ff;
            transform: translateY(-2px);
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .03);
        }

        .stat-card h3 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2563eb;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
        }

        /* SEARCH */

        .search-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 35px;
        }

        .search-box h2 {
            margin-bottom: 18px;
            font-size: 20px;
        }

        .search-input {
            display: flex;
            gap: 10px;
        }

        .search-input input {
            flex: 1;
            min-width: 0;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        .search-input input:focus {
            border-color: #2563eb;
        }

        .search-input button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            transition: .3s;
        }

        .search-input button:hover {
            background: #1d4ed8;
        }

        /* PESANAN TERBARU */

        .orders-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 35px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .03);
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .orders-header h2 {
            font-size: 20px;
        }

        .view-all {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-info h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .order-info p {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }

        .order-right {
            text-align: right;
        }

        .order-price {
            font-weight: bold;
            color: #172554;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-accepted {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-processing {
            background: #ede9fe;
            color: #6d28d9;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .detail-btn {
            display: inline-block;
            margin-top: 9px;
            padding: 8px 13px;
            background: #2563eb;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        .detail-btn:hover {
            background: #1d4ed8;
        }

        .empty-orders {
            text-align: center;
            padding: 35px 15px;
            color: #64748b;
        }

        .empty-orders p {
            margin-top: 10px;
            line-height: 1.6;
        }

        .empty-orders a {
            display: inline-block;
            margin-top: 15px;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        /* CATEGORY */

        .section-title {
            margin-bottom: 20px;
            font-size: 21px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .category {
            background: white;
            padding: 25px 20px;
            text-align: center;
            border-radius: 12px;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .02);
        }

        .category:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .06);
        }

        .category .icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .category h3 {
            font-size: 16px;
        }

        .category p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .category-btn {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .category-btn:hover {
            background: #1d4ed8;
        }

        /* FOOTER */

        .footer {
            margin-top: 50px;
            padding: 20px 0;
            color: #94a3b8;
            font-size: 13px;
            border-top: 1px solid #e2e8f0;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 25px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h2 {
                font-size: 20px;
            }

            .profile {
                padding: 10px;
                font-size: 12px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .welcome-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .search-input {
                flex-direction: column;
            }

            .search-input button {
                width: 100%;
            }

            .orders-section {
                padding: 18px;
            }

            .order-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .order-right {
                text-align: left;
            }
        }
    </style>

</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            KITAMITRA.
        </div>

        <h4>Menu Utama</h4>

        <a href="{{ route('dashboard') }}" class="active">
            🏠 Dashboard
        </a>

        <a href="#kategori">
            📂 Kategori Jasa
        </a>

        <a href="#cari">
            🔍 Cari Layanan
        </a>

        <h4>Aktivitas</h4>

        <a href="{{ route('notifications.index') }}" class="notification-link">
            <span>🔔 Notifikasi</span>

            @if(($unreadNotifications ?? 0) > 0)
                <span class="notification-badge">
                    {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                </span>
            @endif
        </a>

        <a href="{{ route('orders.index') }}">
            📦 Daftar Pesanan
        </a>

        <a href="{{ route('orders.create') }}">
            ➕ Buat Pesanan Baru
        </a>

        <h4>Akun</h4>

        <a href="{{ route('profile.edit') }}">
            👤 Profil Saya
        </a>

        <a href="{{ route('profile.password.edit') }}">
            🔐 Keamanan Akun
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-button">
                🚪 Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h2>Dashboard</h2>

            <a href="{{ route('profile.edit') }}" class="profile-link">

                <div class="profile">

                    <div>
                        👤 {{ $user->name }}
                    </div>

                    <div style="font-size: 12px; color: #2563eb; margin-top: 5px; font-weight: bold;">
                        {{ strtoupper($user->role) }}
                    </div>

                    <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
                        Edit Profil →
                    </div>

                </div>

            </a>

        </div>

        <!-- WELCOME -->

        <section class="welcome">

            <div class="welcome-content">

                <div>

                    <h1>
                        Halo, {{ $user->name }}! 👋
                    </h1>

                    <p>
                        Selamat datang di KITAMITRA.
                        Temukan mitra terpercaya untuk membantu berbagai kebutuhan sehari-harimu.
                    </p>

                </div>

                <a href="{{ route('orders.create') }}" class="btn-order">
                    + Buat Pesanan
                </a>

            </div>

        </section>

        <!-- STATISTICS -->

        <section class="stats">

            <div class="stat-card">
                <h3>{{ $totalOrders ?? 0 }}</h3>
                <p>Total Pesanan</p>
            </div>

            <div class="stat-card">
                <h3>{{ $activeOrders ?? 0 }}</h3>
                <p>Pesanan Berlangsung</p>
            </div>

            <div class="stat-card">
                <h3>{{ $completedOrders ?? 0 }}</h3>
                <p>Pesanan Selesai</p>
            </div>

        </section>

        <!-- SEARCH -->

        <section class="search-box" id="cari">

            <h2>
                Cari Jasa yang Kamu Butuhkan
            </h2>

            <form action="{{ route('orders.index') }}" method="GET">

                <div class="search-input">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari pesanan atau layanan..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit">
                        Cari Jasa
                    </button>

                </div>

            </form>

        </section>

        <!-- PESANAN TERBARU -->

        <section class="orders-section">

            <div class="orders-header">

                <h2>📦 Pesanan Terbaru</h2>

                <a href="{{ route('orders.index') }}" class="view-all">
                    Lihat Semua →
                </a>

            </div>

            @forelse($latestOrders ?? [] as $order)

                <div class="order-item">

                    <div class="order-info">

                        <h3>
                            {{ $order->title }}
                        </h3>

                        <p>
                            Kategori:
                            {{ $order->category->name ?? 'Kategori tidak tersedia' }}
                        </p>

                        <p>
                            Jadwal:
                            {{ $order->schedule
                                ? \Carbon\Carbon::parse($order->schedule)->format('d M Y, H:i')
                                : '-' }}
                        </p>

                        <p>
                            Mitra:
                            {{ $order->mitra->name ?? 'Belum ada mitra' }}
                        </p>

                    </div>

                    <div class="order-right">

                        <div class="order-price">
                            Rp {{ number_format((float) $order->price, 0, ',', '.') }}
                        </div>

                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'accepted' => 'Diterima',
                                'processing' => 'Sedang Diproses',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $statusLabel = $statusLabels[$order->status]
                                ?? ucfirst($order->status);
                        @endphp

                        <span class="status status-{{ $order->status }}">
                            {{ $statusLabel }}
                        </span>

                        <br>

                        <a href="{{ route('orders.show', $order->id) }}"
                           class="detail-btn">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            @empty

                <div class="empty-orders">

                    <h3>Belum Ada Pesanan</h3>

                    <p>
                        Kamu belum memiliki pesanan.
                        Yuk, temukan layanan yang kamu butuhkan!
                    </p>

                    <a href="{{ route('orders.create') }}">
                        + Buat Pesanan Sekarang
                    </a>

                </div>

            @endforelse

        </section>

        <!-- CATEGORY -->

        <section id="kategori">

            <h2 class="section-title">
                Kategori Layanan
            </h2>

            <div class="categories">

                <div class="category">

                    <div class="icon">
                        🤝
                    </div>

                    <h3>
                        Teman Temani
                    </h3>

                    <p>
                        Ke mana pun tujuanmu, ada teman yang siap menemani.
                    </p>

                    <a href="{{ route('orders.create') }}" class="category-btn">
                        Pilih Layanan →
                    </a>

                </div>

                <div class="category">

                    <div class="icon">
                        📦
                    </div>

                    <h3>
                        Antar & Titip
                    </h3>

                    <p>
                        Butuh bantuan mengantar barang atau membeli sesuatu?
                        Kami siap membantu.
                    </p>

                    <a href="{{ route('orders.create') }}" class="category-btn">
                        Pilih Layanan →
                    </a>

                </div>

            </div>

        </section>

        <!-- FOOTER -->

        <div class="footer">
            © 2026 KITAMITRA. All Rights Reserved.
        </div>

    </main>

</div>

</body>
</html>