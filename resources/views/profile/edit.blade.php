<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profil - KITAMITRA</title>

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

        .navbar {
            background: #0f172a;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .card h2 {
            margin-bottom: 8px;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #1769e0;
            box-shadow: 0 0 0 3px rgba(23,105,224,0.1);
        }

        .role-info {
            background: #eff6ff;
            padding: 13px;
            border-radius: 8px;
            color: #1d4ed8;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            background: #1769e0;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-back {
            display: inline-block;
            padding: 13px 20px;
            background: #e2e8f0;
            color: #0f172a;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 600px) {
            .card {
                padding: 20px;
            }

            .navbar {
                padding: 18px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>KITAMITRA</h2>
        <span>Pengaturan Profil</span>
    </div>

    <div class="container">

        <div class="card">

            <h2>Edit Profil Saya</h2>

            <p class="subtitle">
                Perbarui informasi akun KITAMITRA Anda.
            </p>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error" style="margin-bottom: 20px;">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Lengkap</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="Masukkan nomor HP">
                </div>

                <div class="form-group">
                    <label>Role Akun</label>

                    <div class="role-info">
                        {{ ucfirst($user->role) }}
                    </div>
                </div>

                <div class="actions">

                    <button type="submit" class="btn">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('profile.password.edit') }}"
   style="
       display: block;
       text-align: center;
       margin-top: 15px;
       padding: 13px;
       background: #14213d;
       color: white;
       text-decoration: none;
       border-radius: 8px;
       font-size: 14px;
       font-weight: bold;
   ">
    🔐 Ganti Password
</a>

                    <a href="{{ route('dashboard') }}" class="btn-back">
                        Kembali ke Dashboard
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>