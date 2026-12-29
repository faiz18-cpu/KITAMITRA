<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pengguna | KITAMITRA</title>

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

        .header {
            background: #14213d;
            color: white;
            padding: 22px 5%;
        }

        .header h2 {
            color: #60a5fa;
            margin-bottom: 5px;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .top p {
            color: #64748b;
            margin-top: 7px;
        }

        .back {
            background: #14213d;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 7px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .alert {
            padding: 14px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        .search {
            flex: 1;
            min-width: 200px;
        }

        .btn {
            border: none;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 15px;
            font-size: 13px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .customer {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .mitra {
            background: #ede9fe;
            color: #6d28d9;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .inactive {
            background: #fef3c7;
            color: #b45309;
        }

        .suspended {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-form select {
            min-width: 125px;
        }

        .status-form button {
            background: #14213d;
            color: white;
            border: none;
            padding: 10px 13px;
            border-radius: 6px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav div {
            margin-bottom: 10px;
        }

        .pagination a,
        .pagination span {
            padding: 7px 12px;
        }

        .error {
            color: #dc2626;
            margin-top: 10px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .top {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters {
                flex-direction: column;
            }

            .filters input,
            .filters select,
            .filters button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>KITAMITRA.</h2>
        <p>Administrator Panel - Kelola Pengguna</p>
    </div>

    <div class="container">

        <div class="top">

            <div>
                <h2>Kelola Pengguna</h2>

                <p>
                    Pantau dan kelola akun Customer dan Mitra KITAMITRA.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="back">
                ← Dashboard
            </a>

        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert" style="background:#fee2e2;color:#b91c1c;">
                Periksa kembali data yang dimasukkan.
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- PENCARIAN DAN FILTER -->

        <div class="card">

            <h3 style="margin-bottom:20px;">
                🔎 Pencarian Pengguna
            </h3>

            <form action="{{ route('admin.users') }}" method="GET">

                <div class="filters">

                    <input
                        type="text"
                        name="search"
                        class="search"
                        placeholder="Cari nama atau email..."
                        value="{{ request('search') }}"
                    >

                    <select name="role">

                        <option value="">Semua Jenis Akun</option>

                        <option value="customer"
                            {{ request('role') == 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                        <option value="mitra"
                            {{ request('role') == 'mitra' ? 'selected' : '' }}>
                            Mitra
                        </option>

                    </select>

                    <button type="submit" class="btn">
                        Cari Pengguna
                    </button>

                    <a href="{{ route('admin.users') }}"
                       class="back">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        <!-- TABEL PENGGUNA -->

        <div class="card">

            <h3 style="margin-bottom:20px;">
                👥 Daftar Pengguna
            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Jenis Akun</th>
                            <th>Status</th>
                            <th>Kelola Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $index => $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->phone ?? '-' }}
                                </td>

                                <td>

                                    @if($user->role == 'customer')
                                        <span class="badge customer">
                                            CUSTOMER
                                        </span>
                                    @else
                                        <span class="badge mitra">
                                            MITRA
                                        </span>
                                    @endif

                                </td>

                                <td>

                                    <span class="badge {{ $user->status }}">
                                        {{ strtoupper($user->status) }}
                                    </span>

                                </td>

                                <td>

                                    <form
                                        action="{{ route('admin.users.status', $user->id) }}"
                                        method="POST"
                                        class="status-form"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <select name="status" required>

                                            <option value="active"
                                                {{ $user->status == 'active' ? 'selected' : '' }}>
                                                Aktif
                                            </option>

                                            <option value="inactive"
                                                {{ $user->status == 'inactive' ? 'selected' : '' }}>
                                                Nonaktif
                                            </option>

                                            <option value="suspended"
                                                {{ $user->status == 'suspended' ? 'selected' : '' }}>
                                                Ditangguhkan
                                            </option>

                                        </select>

                                        <button type="submit">
                                            Simpan
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada pengguna ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</body>
</html>