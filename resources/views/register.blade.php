<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - KITAMITRA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        h2 {
            color: #123b78;
            margin-bottom: 10px;
        }

        p {
            color: #64748b;
        }

        input, select {
            width: 100%;
            padding: 13px;
            margin: 10px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            background: #2563eb;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
        }

        button:hover {
            background: #1d4ed8;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>KITAMITRA.</h2>

    <p>Buat akun dan mulai gunakan layanan kami.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">

        @csrf

        <input
            type="text"
            name="name"
            placeholder="Nama lengkap"
            value="{{ old('name') }}"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Alamat email"
            value="{{ old('email') }}"
            required
        >

        <input
            type="text"
            name="phone"
            placeholder="Nomor telepon"
            value="{{ old('phone') }}"
            required
        >

        <select name="role" required>
            <option value="">Pilih jenis akun</option>
            <option value="customer">Customer</option>
            <option value="mitra">Mitra</option>
        </select>

        <input
            type="password"
            name="password"
            placeholder="Password minimal 8 karakter"
            required
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Konfirmasi password"
            required
        >

        <button type="submit">Daftar Sekarang</button>

    </form>

    <p>Sudah memiliki akun? <a href="{{ route('login') }}">Login</a></p>

    <p><a href="/">Kembali ke Beranda</a></p>

</div>

</body>
</html>