<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | KITAMITRA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #17233c;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #1769e0;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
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
            background: #d1fae5;
            color: #047857;
        }

        .cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .section {
            border-top: 1px solid #edf0f5;
            padding: 20px 0;
        }

        .section h3 {
            margin-bottom: 16px;
            font-size: 16px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 11px 0;
            font-size: 14px;
        }

        .label {
            color: #718096;
        }

        .value {
            text-align: right;
            font-weight: 600;
            max-width: 60%;
            overflow-wrap: anywhere;
        }

        .description {
            color: #475569;
            line-height: 1.7;
            font-size: 14px;
            white-space: pre-line;
        }

        .tracking {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin: 10px 0 25px;
        }

        .tracking h3 {
            margin-bottom: 20px;
        }

        .tracking-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .tracking-step:last-child {
            margin-bottom: 0;
        }

        .tracking-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .tracking-step.active .tracking-icon {
            background: #1769e0;
            color: white;
        }

        .tracking-text strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .tracking-text span {
            font-size: 12px;
            color: #718096;
            line-height: 1.5;
        }

        .tracking-cancelled {
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #1769e0;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn:hover {
            background: #1054b8;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .review-display {
    background: #f8fafc;
    padding: 18px;
    border-radius: 10px;
    margin-top: 15px;
}

.review-stars {
    color: #f59e0b;
    font-size: 25px;
    margin-bottom: 10px;
}

.review-display small {
    display: block;
    color: #64748b;
    margin-top: 12px;
}

.review-section label,
.section label {
    display: block;
    font-weight: 600;
    margin: 15px 0 8px;
}

.section select,
.section textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
}

.btn-review {
    margin-top: 15px;
    background: #2563eb;
}

.btn-review:hover {
    background: #1d4ed8;
}

.review-error {
    color: #dc2626;
    font-size: 13px;
    margin-top: 7px;
}

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .row {
                flex-direction: column;
                gap: 6px;
            }

            .value {
                text-align: left;
                max-width: 100%;
            }

            .actions {
                flex-direction: column;
            }

            .actions .btn,
            .actions form,
            .actions button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('orders.index') }}" class="back">
        ← Kembali ke Daftar Pesanan
    </a>

    <div class="card">

        <h1>{{ $order->title }}</h1>

        <p class="subtitle">
            Detail informasi pesanan KITAMITRA
        </p>

        @php
            $statusLabels = [
                'pending' => 'Menunggu',
                'accepted' => 'Diterima',
                'processing' => 'Sedang Diproses',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan'
            ];

            $status = $order->status;
        @endphp

        <span class="badge {{ $status }}">
            {{ $statusLabels[$status] ?? ucfirst($status) }}
        </span>

        <!-- PELACAKAN PESANAN -->

        <div class="tracking">

            <h3>Pelacakan Pesanan</h3>

            @if($status === 'cancelled')

                <div class="tracking-step active">
                    <div class="tracking-icon">!</div>

                    <div class="tracking-text">
                        <strong class="tracking-cancelled">
                            Pesanan Dibatalkan
                        </strong>

                        <span>
                            Pesanan ini telah dibatalkan.
                        </span>
                    </div>
                </div>

            @else

                <div class="tracking-step active">
                    <div class="tracking-icon">1</div>

                    <div class="tracking-text">
                        <strong>Pesanan Dibuat</strong>

                        <span>
                            Pesanan berhasil dibuat oleh Customer.
                        </span>
                    </div>
                </div>

                <div class="tracking-step {{ in_array($status, ['accepted', 'processing', 'completed']) ? 'active' : '' }}">
                    <div class="tracking-icon">2</div>

                    <div class="tracking-text">
                        <strong>Pesanan Diterima</strong>

                        <span>
                            Mitra telah menerima pesanan.
                        </span>
                    </div>
                </div>

                <div class="tracking-step {{ in_array($status, ['processing', 'completed']) ? 'active' : '' }}">
                    <div class="tracking-icon">3</div>

                    <div class="tracking-text">
                        <strong>Sedang Dikerjakan</strong>

                        <span>
                            Mitra sedang menjalankan pesanan.
                        </span>
                    </div>
                </div>

                <div class="tracking-step {{ $status === 'completed' ? 'active' : '' }}">
                    <div class="tracking-icon">4</div>

                    <div class="tracking-text">
                        <strong>Pesanan Selesai</strong>

                        <span>
                            Mitra telah menyelesaikan pesanan.
                        </span>
                    </div>
                </div>

            @endif

        </div>

        <!-- INFORMASI PESANAN -->

        <div class="section">

            <h3>Informasi Pesanan</h3>

            <div class="row">
                <span class="label">Kategori Layanan</span>

                <span class="value">
                    {{ $order->category->name ?? '-' }}
                </span>
            </div>

            <div class="row">
                <span class="label">Judul Pesanan</span>

                <span class="value">
                    {{ $order->title }}
                </span>
            </div>

            <div class="row">
                <span class="label">Lokasi</span>

                <span class="value">
                    {{ $order->location }}
                </span>
            </div>

            <div class="row">
                <span class="label">Jadwal</span>

                <span class="value">
                    {{ $order->schedule ? $order->schedule->format('d M Y, H:i') : '-' }}
                </span>
            </div>

            <div class="row">
                <span class="label">Tanggal Pemesanan</span>

                <span class="value">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </span>
            </div>

        </div>

        <!-- INFORMASI MITRA -->

        <div class="section">

            <h3>Informasi Mitra</h3>

            <div class="row">
                <span class="label">Nama Mitra</span>

                <span class="value">
                    {{ $order->mitra->name ?? 'Belum ada Mitra' }}
                </span>
            </div>

        </div>

        <!-- PEMBAYARAN -->

        <div class="section">

            <h3>Informasi Pembayaran</h3>

            <div class="row">
                <span class="label">Total Harga</span>

                <span class="value">
                    Rp {{ number_format($order->price, 0, ',', '.') }}
                </span>
            </div>

        </div>

        <!-- DESKRIPSI -->

        <div class="section">

            <h3>Deskripsi Pesanan</h3>

            <p class="description">
                {{ $order->description ?: 'Tidak ada deskripsi tambahan.' }}
            </p>

        </div>
        <!-- RATING DAN ULASAN CUSTOMER -->

@if($status === 'completed')

    <div class="section">

        @if($order->review)

            <h3>⭐ Ulasan Anda</h3>

            <div class="review-display">
                <p class="review-stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= $order->review->rating ? '★' : '☆' }}
                    @endfor
                </p>

                <p>
                    {{ $order->review->comment ?: 'Tidak ada komentar.' }}
                </p>

                <small>
                    Terima kasih telah memberikan ulasan!
                </small>
            </div>

        @else

            <h3>⭐ Berikan Rating dan Ulasan</h3>

            <p>Bagaimana pengalaman Anda menggunakan layanan Mitra KITAMITRA?</p>

            <form action="{{ route('reviews.store', $order->id) }}" method="POST">

                @csrf

                <label for="rating">Pilih Rating</label>

                <select name="rating" id="rating" required>
                    <option value="">Pilih Rating</option>
                    <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ - Sangat Puas</option>
                    <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ - Puas</option>
                    <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>⭐⭐⭐ - Cukup</option>
                    <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>⭐⭐ - Kurang Puas</option>
                    <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>⭐ - Tidak Puas</option>
                </select>

                @error('rating')
                    <p class="review-error">{{ $message }}</p>
                @enderror

                <label for="comment">Komentar atau Ulasan</label>

                <textarea
                    name="comment"
                    id="comment"
                    rows="4"
                    maxlength="1000"
                    placeholder="Ceritakan pengalaman Anda..."
                >{{ old('comment') }}</textarea>

                @error('comment')
                    <p class="review-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn btn-review">
                    Kirim Rating dan Ulasan
                </button>

            </form>

        @endif

    </div>

@endif

        <!-- TOMBOL AKSI -->

        <div class="actions">

            <a href="{{ route('orders.index') }}" class="btn">
                Kembali ke Daftar Pesanan
            </a>

            @if($status === 'pending')

                <form
                    action="{{ route('orders.cancel', $order->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')"
                >

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-danger">
                        Batalkan Pesanan
                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

</body>
</html>