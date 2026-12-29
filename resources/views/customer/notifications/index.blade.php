<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi | KITAMITRA</title>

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
            max-width: 950px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
        }

        .btn {
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            background: #1769e0;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #1054b8;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1769e0;
            text-decoration: none;
            font-size: 14px;
        }

        .alert {
            background: #d1fae5;
            color: #065f46;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .notification-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border: 1px solid #edf0f5;
        }

        .notification-card.unread {
            border-left: 5px solid #1769e0;
            background: #fafdff;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .notification-content p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .notification-content small {
            color: #94a3b8;
            font-size: 12px;
        }

        .unread-label {
            color: #1769e0;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
            display: inline-block;
        }

        .notification-action {
            flex-shrink: 0;
        }

        .notification-action button {
            background: #1769e0;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 7px;
            cursor: pointer;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: #718096;
        }

        .empty h3 {
            margin-bottom: 10px;
            color: #17233c;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .notification-card {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <div>
            <h1>Pusat Notifikasi</h1>
            <p class="subtitle">
                Semua informasi terbaru mengenai pesanan Anda.
            </p>
        </div>

        @if($notifications->whereNull('read_at')->count() > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf

                <button type="submit" class="btn">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @forelse($notifications as $notification)

        <div class="notification-card {{ $notification->read_at ? '' : 'unread' }}">

            <div class="notification-content">

                @if(!$notification->read_at)
                    <span class="unread-label">● BELUM DIBACA</span>
                @endif

                <h3>
                    {{ $notification->data['order_title'] ?? 'Informasi Pesanan' }}
                </h3>

                <p>
                    {{ $notification->data['message'] ?? 'Ada informasi terbaru mengenai pesanan Anda.' }}
                </p>

                <small>
                    {{ $notification->created_at->format('d M Y, H:i') }}
                </small>

            </div>

            <div class="notification-action">

                @if(!$notification->read_at)

                    <form action="{{ route('notifications.read', $notification->id) }}"
                          method="POST">

                        @csrf

                        <button type="submit">
                            Lihat Pesanan
                        </button>

                    </form>

                @else

                    <a href="{{ $notification->data['url'] ?? route('orders.index') }}"
                       class="btn">
                        Lihat Pesanan
                    </a>

                @endif

            </div>

        </div>

    @empty

        <div class="empty">
            <h3>Belum Ada Notifikasi</h3>
            <p>Informasi terbaru pesanan Anda akan muncul di sini.</p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $notifications->links() }}
    </div>

</div>

</body>
</html>