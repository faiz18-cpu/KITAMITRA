<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\Auth;

class MitraOrderController extends Controller
{
    // Memastikan pengguna adalah Mitra
    private function checkMitra()
    {
        if (Auth::user()->role !== 'mitra') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk Mitra.');
        }

        return null;
    }

    // Menampilkan pesanan yang tersedia untuk Mitra
    public function index()
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $orders = Order::with(['customer', 'category'])
            ->where('status', 'pending')
            ->whereNull('mitra_id')
            ->whereHas('category', function ($query) {
                $query->where('is_active', true)
                    ->whereIn('slug', [
                        'teman-temani',
                        'antar-titip'
                    ]);
            })
            ->latest()
            ->paginate(10);

        return view('mitra.orders.index', compact('orders'));
    }

    // Mitra menerima pesanan
    public function accept($id)
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $order = Order::where('id', $id)
            ->where('status', 'pending')
            ->whereNull('mitra_id')
            ->whereHas('category', function ($query) {
                $query->where('is_active', true)
                    ->whereIn('slug', [
                        'teman-temani',
                        'antar-titip'
                    ]);
            })
            ->firstOrFail();

        $order->update([
            'mitra_id' => Auth::id(),
            'status' => 'accepted',
        ]);
        $order->customer->notify(
    new OrderStatusNotification(
        $order,
        'Pesanan Anda telah diterima oleh Mitra.'
    )
);

        return redirect()->route('mitra.orders.index')
            ->with('success', 'Pesanan berhasil diterima!');
    }

    // Menampilkan pesanan milik Mitra
    public function myOrders()
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $orders = Order::with(['customer', 'category'])
            ->where('mitra_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('mitra.orders.my-orders', compact('orders'));
    }

    // Memulai pengerjaan pesanan
    public function start($id)
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $order = Order::where('id', $id)
            ->where('mitra_id', Auth::id())
            ->where('status', 'accepted')
            ->firstOrFail();

        $order->update([
            'status' => 'processing',
        ]);
        
        $order->customer->notify(
    new OrderStatusNotification(
        $order,
        'Mitra telah mulai mengerjakan pesanan Anda.'
    )
);

        return redirect()->route('mitra.orders.my')
            ->with('success', 'Pekerjaan berhasil dimulai!');
    }

    // Menyelesaikan pesanan
    public function complete($id)
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $order = Order::where('id', $id)
            ->where('mitra_id', Auth::id())
            ->where('status', 'processing')
            ->firstOrFail();

        $order->update([
            'status' => 'completed',
        ]);

        $order->customer->notify(
    new OrderStatusNotification(
        $order,
        'Pesanan Anda telah selesai dikerjakan oleh Mitra.'
    )
);

        return redirect()->route('mitra.orders.my')
            ->with('success', 'Pesanan berhasil diselesaikan!');
    }

    // Menampilkan pendapatan Mitra
    public function income()
    {
        if ($response = $this->checkMitra()) {
            return $response;
        }

        $orders = Order::with(['customer', 'category'])
            ->where('mitra_id', Auth::id())
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);

        $totalIncome = Order::where('mitra_id', Auth::id())
            ->where('status', 'completed')
            ->sum('price');

        return view('mitra.income', compact(
            'orders',
            'totalIncome'
        ));
    }
}