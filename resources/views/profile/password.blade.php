<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Password | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #172554;
        }

        .container {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 25px;
        }

        h2 {
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #2563eb;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            background: #2563eb;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #2563eb;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">KITAMITRA.</div>

    <h2>🔐 Ganti Password</h2>

    <p class="description">
        Perbarui password akun Anda untuk menjaga keamanan
        akun KITAMITRA.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="success" style="background:#fee2e2; color:#991b1b;">
            Periksa kembali data yang Anda masukkan.
        </div>
    @endif

    <form action="{{ route('profile.password.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Password Lama</label>

            <input
                type="password"
                name="current_password"
                required
                autocomplete="current-password"
            >

            @error('current_password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password Baru</label>

            <input
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
            >

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>

            <input
                type="password"
                name="password_confirmation"
                required
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn">
            Simpan Password Baru
        </button>

    </form>

    <a href="{{ route('profile.edit') }}" class="back">
        ← Kembali ke Profil
    </a>

</div>

</body>
</html>