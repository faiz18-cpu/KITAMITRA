<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Layanan | KITAMITRA</title>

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
            background: #172554;
            color: white;
            padding: 22px 5%;
        }

        .header h2 {
            margin-bottom: 6px;
        }

        .container {
            max-width: 1100px;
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

        .back {
            background: #172554;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
        }

        .alert {
            padding: 14px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card h3 {
            color: #172554;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .btn {
            border: none;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .status {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        @media(max-width: 600px) {
            .top {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>KITAMITRA</h2>
        <p>Administrator Panel - Kelola Layanan</p>
    </div>

    <div class="container">

        <div class="top">
            <div>
                <h2>Kelola Layanan</h2>
                <p>Atur layanan resmi KITAMITRA.</p>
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

        @if($categories->isEmpty())
            <div class="card">
                <p>Data layanan belum tersedia.</p>
            </div>
        @endif

        @foreach($categories as $category)

            <div class="card">

                <h3>
                    {{ $category->icon }}
                    {{ $category->name }}
                </h3>

                <p class="status">
                    Status saat ini:
                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>

                <form action="{{ route('admin.services.update', $category->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label>Nama Layanan</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            required
                        >

                        @error('name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>

                        <textarea name="description">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Ikon / Emoji</label>

                        <input
                            type="text"
                            name="icon"
                            value="{{ old('icon', $category->icon) }}"
                        >
                    </div>

                    <div class="form-group">
                        <label>Status Layanan</label>

                        <select name="is_active" required>
                            <option value="1"
                                {{ old('is_active', $category->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('is_active', $category->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn">
                        Simpan Perubahan
                    </button>

                </form>

            </div>

        @endforeach

    </div>

</body>
</html>