<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        /* SIDEBAR */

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
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .logout {
            margin-top: auto;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #14213d;
        }

        .topbar p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 11px 17px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(120deg, #14213d, #2563eb);
            padding: 30px;
            border-radius: 15px;
            color: white;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #dbeafe;
            line-height: 1.6;
            font-size: 14px;
        }

        /* STATISTICS */

        .section-title {
            font-size: 19px;
            color: #14213d;
            margin-bottom: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            border: 1px solid #e2e8f0;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #dbeafe;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 13px;
            font-weight: normal;
            margin-bottom: 9px;
        }

        .stat-card .number {
            font-size: 27px;
            font-weight: bold;
            color: #14213d;
        }

        /* QUICK ACTION */

        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .action-card h3 {
            color: #14213d;
            margin-bottom: 10px;
        }

        .action-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #14213d;
        }

        .btn-secondary:hover {
            background: #263b63;
        }

        /* FOOTER */

        .footer {
            margin-top: 35px;
            padding: 20px 0;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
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
                padding: 20px;
            }

            .stats-grid,
            .action-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }

    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo">
        KITAMITRA.
    </div>

    <div class="menu-title">
        Menu Utama
    </div>

    <a href="{{ route('admin.dashboard') }}" class="active">
        🏠 Dashboard
    </a>

    <a href="{{ route('admin.users') }}">
        👥 Kelola Pengguna
    </a>

    <a href="{{ route('admin.services') }}">
        🛠️ Kelola Layanan
    </a>
    <a href="{{ route('admin.orders') }}">
        📦 Kelola Pesanan</a>
    <a href="#statistik">
        📊 Statistik Platform
    </a>

    <div class="menu-title">
        Akun
    </div>

    <a href="{{ route('dashboard') }}">
        👤 Profil Admin
    </a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                style="
                    width:100%;
                    padding:13px;
                    border:none;
                    border-radius:8px;
                    background:#dc2626;
                    color:white;
                    cursor:pointer;
                    font-weight:bold;
                ">
                ↪ Logout
            </button>
        </form>
    </div>

</aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- HEADER -->

        <div class="topbar">

            <div>
                <h1>Dashboard Admin</h1>

                <p>
                    Selamat datang di pusat pengelolaan KITAMITRA.
                </p>
            </div>

            <div class="admin-badge">
                🛡️ ADMINISTRATOR
            </div>

        </div>


        <!-- WELCOME -->

        <section class="welcome">

            <h2>
                Halo, {{ $user->name }}! 👋
            </h2>

            <p>
                Selamat datang di Dashboard Administrator KITAMITRA.
                Pantau aktivitas pengguna, mitra, layanan, dan pesanan
                melalui halaman ini.
            </p>

        </section>


        <!-- STATISTIK PENGGUNA -->

        <section id="statistik">

            <h2 class="section-title">
                👥 Statistik Pengguna
            </h2>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">👥</div>

                    <h3>Total Pengguna</h3>

                    <div class="number">
                        {{ number_format($totalUsers, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🧑</div>

                    <h3>Total Customer</h3>

                    <div class="number">
                        {{ number_format($totalCustomers, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🤝</div>

                    <h3>Total Mitra</h3>

                    <div class="number">
                        {{ number_format($totalMitras, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🟢</div>

                    <h3>Pengguna Aktif</h3>

                    <div class="number">
                        {{ number_format($activeUsers, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        </section>


        <!-- STATISTIK LAYANAN -->

        <section>

            <h2 class="section-title">
                🛠️ Statistik Layanan
            </h2>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">📂</div>

                    <h3>Total Kategori Resmi</h3>

                    <div class="number">
                        {{ number_format($totalCategories, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⚙️</div>

                    <h3>Total Data Layanan</h3>

                    <div class="number">
                        {{ number_format($totalServices, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        </section>


        <!-- STATISTIK PESANAN -->

        <section>

            <h2 class="section-title">
                📦 Statistik Pesanan
            </h2>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">📦</div>

                    <h3>Total Pesanan</h3>

                    <div class="number">
                        {{ number_format($totalOrders, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⏳</div>

                    <h3>Pesanan Pending</h3>

                    <div class="number">
                        {{ number_format($pendingOrders, 0, ',', '.') }}
                    </div>
                </div>
                <!-- PESANAN ACCEPTED -->
<div class="stat-card">
    <div class="stat-icon">🤝</div>

    <h3>Pesanan Accepted</h3>

    <div class="number">
        {{ number_format($acceptedOrders ?? 0, 0, ',', '.') }}
    </div>
</div>

<!-- PESANAN PROCESSING -->
<div class="stat-card">
    <div class="stat-icon">⚙️</div>

    <h3>Pesanan Processing</h3>

    <div class="number">
       {{ number_format($processingOrders ?? 0, 0, ',', '.') }}
    </div>
</div>

<!-- PESANAN CANCELLED -->
<div class="stat-card">
    <div class="stat-icon">❌</div>

    <h3>Pesanan Cancelled</h3>

    <div class="number">
      {{ number_format($cancelledOrders ?? 0, 0, ',', '.') }}
    </div>
</div>

                

                <div class="stat-card">
                    <div class="stat-icon">✅</div>

                    <h3>Pesanan Selesai</h3>

                    <div class="number">
                        {{ number_format($completedOrders, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>

                    <h3>Total Nilai Transaksi Selesai</h3>

                    <div class="number" style="font-size:21px;">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </div>
                </div>

            </div>

        </section>


        <!-- AKSES CEPAT -->

        <section>

            <h2 class="section-title">
                ⚡ Akses Cepat
            </h2>

            <div class="action-grid">

                <div class="action-card">

                    <h3>🛠️ Kelola Layanan</h3>

                    <p>
                        Atur nama, deskripsi, ikon, dan status
                        dua layanan resmi KITAMITRA.
                    </p>

                    <a href="{{ route('admin.services') }}" class="btn">
                        Kelola Layanan
                    </a>

                </div>

                <div class="action-card">

                    <h3>📊 Ringkasan Platform</h3>

                    <p>
                        Pantau perkembangan pengguna, mitra,
                        pesanan, dan aktivitas platform.
                    </p>

                    <a href="#statistik" class="btn btn-secondary">
                        Lihat Statistik
                    </a>

                </div>

            </div>

        </section>


        <!-- FOOTER -->

        <div class="footer">
            © {{ date('Y') }} KITAMITRA. All Rights Reserved.
        </div>

    </main>

</body>
</html>