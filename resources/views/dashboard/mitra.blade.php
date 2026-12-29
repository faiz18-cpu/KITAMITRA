<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Mitra - KITAMITRA</title>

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

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #102b57;
            color: white;
            padding: 30px 20px;
            overflow-y: auto;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .sidebar h4 {
            color: #94a3b8;
            margin: 25px 10px 12px;
            font-size: 12px;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin-bottom: 7px;
            text-decoration: none;
            color: #dbeafe;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
        }

        .logout {
            background: transparent;
            border: none;
            color: #fecaca;
            padding: 14px;
            cursor: pointer;
            font-size: 14px;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 24px;
        }

        .profile {
            background: white;
            padding: 13px 20px;
            border-radius: 10px;
        }

        .welcome {
            background: linear-gradient(120deg, #123b78, #2563eb);
            padding: 35px;
            border-radius: 15px;
            color: white;
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 12px;
        }

        .welcome p {
            color: #dbeafe;
            line-height: 1.7;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.03);
        }

        .card h3 {
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .section h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .action {
            padding: 25px;
            background: #f8fafc;
            border-radius: 12px;
            text-align: center;
        }

        .action span {
            font-size: 35px;
        }

        .action h3 {
            margin-top: 12px;
            font-size: 16px;
        }

        .action p {
            color: #64748b;
            font-size: 13px;
            margin-top: 10px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            margin-top: 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .btn:hover {
            background: #1d4ed8;
        }
        .service-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.service-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 25px;
    border-radius: 12px;
}

.service-card span {
    font-size: 35px;
}

.service-card h3 {
    margin-top: 12px;
    color: #172554;
}

.service-card p {
    margin-top: 10px;
    color: #64748b;
    line-height: 1.6;
    font-size: 14px;
}

@media(max-width: 600px) {
    .service-grid {
        grid-template-columns: 1fr;
    }
}

        .income-card {
            background: linear-gradient(120deg, #123b78, #2563eb);
            padding: 25px;
            border-radius: 12px;
            color: white;
        }

        .income-card h3 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .income-card p {
            color: #dbeafe;
            margin-bottom: 10px;
        }

        .income-card a {
            display: inline-block;
            color: white;
            margin-top: 10px;
            text-decoration: none;
            font-size: 14px;
        }

        .footer {
            color: #94a3b8;
            padding: 25px 0;
            font-size: 13px;
        }

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .actions {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                gap: 15px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="logo">KITAMITRA.</div>

    <h4>MENU UTAMA</h4>

    <a href="{{ route('dashboard') }}" class="active">
        🏠 Dashboard
    </a>


    <a href="{{ route('mitra.orders.index') }}">
        📦 Pesanan Masuk
    </a>

    <a href="{{ route('mitra.orders.my') }}">
    🛠️ Pesanan Saya
</a>

    <a href="{{ route('mitra.income') }}">
        💰 Pendapatan
    </a>

    <h4>AKUN</h4>

   <a href="{{ route('profile.edit') }}">
    👤 Profil Mitra
</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button class="logout" type="submit">
            🚪 Logout
        </button>
    </form>

</aside>


<!-- MAIN CONTENT -->

<main class="main">

    <div class="topbar">

        <h2>Dashboard Mitra</h2>

       <a href="{{ route('profile.edit') }}"
   style="text-decoration: none; color: inherit;">

    <div class="profile">
        <div>👤 {{ $user->name }}</div>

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

        <h1>Halo, {{ $user->name }}! 👋</h1>

        <p>
            Selamat datang di Dashboard Mitra KITAMITRA.
            Kelola layanan, terima pesanan, dan kembangkan
            peluang penghasilanmu bersama kami.
        </p>

    </section>


    <!-- STATISTICS -->
<!-- STATISTICS -->

<section class="stats">

    <div class="card">
        <h3>{{ $availableOrders }}</h3>
        <p>📦 Pesanan Tersedia</p>
        <small>Pesanan yang bisa diterima</small>
    </div>

    <div class="card">
        <h3>{{ $acceptedOrders }}</h3>
        <p>🤝 Pesanan Diterima</p>
        <small>Pesanan yang sudah kamu terima</small>
    </div>

    <div class="card">
        <h3>{{ $processingOrders }}</h3>
        <p>⚙️ Sedang Diproses</p>
        <small>Pesanan dalam pengerjaan</small>
    </div>

    <div class="card">
        <h3>{{ $completedOrders }}</h3>
        <p>✅ Pesanan Selesai</p>
        <small>Total pekerjaan selesai</small>
    </div>

    <div class="card">
        <h3>Rp{{ number_format($totalIncome, 0, ',', '.') }}</h3>
        <p>💰 Total Pendapatan</p>
        <small>Penghasilan dari pesanan selesai</small>
    </div>

    <div class="card">
        <h3>{{ $totalServices }}</h3>
        <p>🛠️ Layanan</p>
        <small>Layanan resmi KITAMITRA</small>
    </div>

</section>

    <!-- QUICK ACTION -->

   <!-- LAYANAN RESMI KITAMITRA -->

<section class="section" id="layanan">

    <h2>🛠️ Layanan Resmi KITAMITRA</h2>

    <p style="color:#64748b; margin-bottom:20px;">
        Mitra KITAMITRA menyediakan dua jenis layanan resmi.
    </p>

    <div class="service-grid">

        <div class="service-card">
            <span>🤝</span>

            <h3>Teman Temani</h3>

            <p>
                Layanan menemani customer untuk berbagai
                aktivitas sesuai kebutuhan dan kesepakatan.
            </p>
        </div>

        <div class="service-card">
            <span>🛵</span>

            <h3>Antar & Titip</h3>

            <p>
                Layanan mengantar barang, membeli kebutuhan,
                dan membantu titipan customer.
            </p>
        </div>

    </div>

</section>


<!-- AKSES PESANAN DAN PENDAPATAN -->

<section class="section">

    <h2>Kelola Aktivitas Mitra</h2>

    <div class="actions" style="grid-template-columns: repeat(3, 1fr);">

        <div class="action">
            <span>📦</span>
            <h3>Pesanan Masuk</h3>
            <p>Lihat dan terima permintaan jasa dari Customer.</p>
            <a href="{{ route('mitra.orders.index') }}" class="btn">
                Lihat Pesanan
            </a>
        </div>

        <div class="action">
            <span>🛠️</span>
            <h3>Pesanan Saya</h3>
            <p>Kelola pesanan yang sudah diterima dan sedang dikerjakan.</p>
            <a href="{{ route('mitra.orders.my') }}" class="btn">
                Kelola Pesanan
            </a>
        </div>

        <div class="action">
            <span>💰</span>
            <h3>Pendapatan</h3>
            <p>Pantau penghasilan dari pekerjaan yang telah diselesaikan.</p>
            <a href="{{ route('mitra.income') }}" class="btn">
                Lihat Pendapatan
            </a>
        </div>

    </div>

</section>


    <!-- RINGKASAN PENDAPATAN -->

    <section class="section" id="pendapatan">

        <h2>💰 Ringkasan Pendapatan</h2>

        <div class="income-card">

            <p>Total Pendapatan dari Pesanan Selesai</p>

            <h3>
                Rp{{ number_format($totalIncome, 0, ',', '.') }}
            </h3>

            <p>
                Total pesanan selesai:
                {{ $completedOrders }} pesanan
            </p>

            <a href="{{ route('mitra.income') }}">
                Lihat Riwayat Pendapatan →
            </a>

        </div>

    </section>


    <!-- PROFILE -->

    <section class="section" id="profil">

        <h2>Informasi Akun Mitra</h2>

        <p>
            <strong>Nama:</strong>
            {{ $user->name }}
        </p>

        <p style="margin-top: 12px">
            <strong>Email:</strong>
            {{ $user->email }}
        </p>

        <p style="margin-top: 12px">
            <strong>Nomor HP:</strong>
            {{ $user->phone ?? '-' }}
        </p>

        <p style="margin-top: 12px">
            <strong>Status:</strong>
            {{ ucfirst($user->status) }}
        </p>

    </section>


    <!-- FOOTER -->

    <div class="footer">
        © 2026 KITAMITRA. All Rights Reserved.
    </div>

</main>

</body>
</html>