<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pesanan | KITAMITRA</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .admin-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 11px 17px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
        }

        .info-box {
            background: linear-gradient(120deg, #14213d, #2563eb);
            color: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 25px;
        }

        .info-box h2 {
            margin-bottom: 8px;
        }

        .info-box p {
            color: #dbeafe;
            font-size: 14px;
        }

        .table-container {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h3 {
            font-size: 19px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 14px;
            font-size: 12px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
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

        .pagination {
            margin-top: 20px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .footer {
            margin-top: 30px;
            padding: 20px 0;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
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

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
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

        <div class="menu-title">
            Akun
        </div>

        <a href="{{ route('dashboard') }}">
            👤 Profil Admin
        </a>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    ↪ Logout
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main">

        <div class="topbar">

            <div>
                <h1>Kelola Pesanan</h1>

                <p>
                    Pantau seluruh transaksi dan aktivitas pesanan KITAMITRA.
                </p>
            </div>

            <div class="admin-badge">
                🛡️ ADMINISTRATOR
            </div>

        </div>


        <section class="info-box">

            <h2>Manajemen Pesanan KITAMITRA</h2>

            <p>
                Halaman ini menampilkan seluruh pesanan yang dibuat oleh
                Customer beserta Mitra yang menangani pesanan tersebut.
            </p>

        </section>


        <!-- TABEL PESANAN -->

        <section class="table-container">

          <div class="table-header">
    <h3>Daftar Seluruh Pesanan</h3>

    <a href="{{ route('admin.orders.export', request()->query()) }}"
       style="background:#16a34a;
              color:white;
              padding:11px 17px;
              border-radius:8px;
              text-decoration:none;
              font-size:13px;
              font-weight:bold;">
        📥 Ekspor Excel
    </a>
</div>

<form action="{{ route('admin.orders') }}" method="GET"
      style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

    <input
        type="text"
        name="search"
        placeholder="Cari judul atau nama Customer..."
        value="{{ request('search') }}"
        style="padding:12px; border:1px solid #cbd5e1;
               border-radius:8px; flex:1; min-width:200px;"
    >

    <select
        name="status"
        style="padding:12px; border:1px solid #cbd5e1;
               border-radius:8px; min-width:150px;"
    >
        <option value="">Semua Status</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>

    <button type="submit"
        style="background:#2563eb; color:white; border:none;
               padding:12px 20px; border-radius:8px;
               cursor:pointer; font-weight:bold;">
        Cari
    </button>

    <a href="{{ route('admin.orders') }}"
       style="background:#64748b; color:white; padding:12px 20px;
              border-radius:8px; text-decoration:none;">
        Reset
    </a>

</form>

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Judul Pesanan</th>
                        <th>Mitra</th>
                        <th>Jadwal</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $index => $order)

                        <tr>

                            <td>
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $order->customer->name ?? 'Tidak tersedia' }}
                                </strong>
                            </td>

                            <td>
                                {{ $order->category->name ?? 'Tidak tersedia' }}
                            </td>

                            <td>
                                {{ $order->title }}
                            </td>

                            <td>
                                {{ $order->mitra->name ?? 'Belum ada Mitra' }}
                            </td>

                            <td>
                                {{ $order->schedule ? $order->schedule->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $order->price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
    <a href="{{ route('admin.orders.detail', $order->id) }}"
       style="display:inline-block;
              background:#2563eb;
              color:white;
              padding:8px 13px;
              border-radius:6px;
              text-decoration:none;
              font-size:12px;
              font-weight:bold;">
        Detail
    </a>
</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada pesanan yang masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="pagination">
                {{ $orders->links() }}
            </div>

        </section>


        <div class="footer">
            © 2026 KITAMITRA. All Rights Reserved.
        </div>

    </main>

</body>
</html>
