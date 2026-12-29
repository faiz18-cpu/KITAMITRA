<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Menampilkan semua notifikasi Customer
    public function index()
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk Customer.');
        }

        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->paginate(10);

        return view('customer.notifications.index', compact('notifications'));
    }

    // Menandai notifikasi sebagai sudah dibaca
    public function read($id)
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk Customer.');
        }

        $notification = Auth::user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? route('orders.index');

        return redirect($url);
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function readAll()
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk Customer.');
        }

        Auth::user()
            ->unreadNotifications
            ->markAsRead();

        return redirect()->route('notifications.index')
            ->with('success', 'Semua notifikasi berhasil dibaca.');
    }
}