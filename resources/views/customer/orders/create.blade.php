<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Pesanan | KITAMITRA</title>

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
            padding: 35px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 27px;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #64748b;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .hint {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 7px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.6;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 23px;
            }

            .form-header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <div class="form-card">

        <div class="form-header">
            <h1>Buat Pesanan Baru</h1>
            <p>
                Isi informasi berikut untuk mendapatkan bantuan
                dari mitra KITAMITRA.
            </p>
        </div>

        <div class="info">
            <strong>Informasi:</strong>
            Pastikan kategori layanan, lokasi, dan jadwal yang
            kamu masukkan sudah benar.
        </div>

        @if ($errors->any())
            <div class="alert">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Kategori Layanan</label>

                <select name="category_id" required>
                    <option value="">-- Pilih Layanan --</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Pesanan</label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Temani saya ke rumah sakit"
                    required
                >

                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Kebutuhan</label>

                <textarea
                    name="description"
                    placeholder="Jelaskan bantuan yang kamu butuhkan..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Lokasi Layanan</label>

                <textarea
                    name="location"
                    placeholder="Masukkan alamat lengkap lokasi layanan..."
                    required
                >{{ old('location') }}</textarea>

                @error('location')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal dan Waktu Layanan</label>

                <input
                    type="datetime-local"
                    name="schedule"
                    value="{{ old('schedule') }}"
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    required
                >

                @error('schedule')
                    <div class="error">{{ $message }}</div>
                @enderror

                <p class="hint">
                    Pilih jadwal kapan kamu membutuhkan layanan.
                </p>
            </div>
            
<div class="form-group">
    <label>Anggaran / Harga yang Ditawarkan (Rp)</label>

    <input
        type="number"
        name="price"
        value="{{ old('price') }}"
        placeholder="Contoh: 50000"
        min="1000"
        max="100000000"
        step="1000"
        required
    >

    @error('price')
        <div class="error">{{ $message }}</div>
    @enderror

    <p class="hint">
        Masukkan nominal pembayaran yang kamu tawarkan kepada Mitra.
        Contoh: 50000 berarti Rp50.000.
    </p>
</div>
            <button type="submit" class="btn-submit">
                Kirim Pesanan Sekarang
            </button>

        </form>

    </div>

</div>

</body>
</html>