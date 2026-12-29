<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $orderId)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Hanya Customer yang dapat memberikan ulasan.');
        }

        $order = Order::where('id', $orderId)
            ->where('customer_id', $user->id)
            ->firstOrFail();

        if ($order->status !== 'completed') {
            return back()->with('error', 'Pesanan belum selesai dan belum dapat dinilai.');
        }

        if (!$order->mitra_id) {
            return back()->with('error', 'Pesanan belum memiliki Mitra.');
        }

        if (Review::where('order_id', $order->id)->exists()) {
            return back()->with('error', 'Pesanan ini sudah pernah diberi ulasan.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih rating.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Review::create([
            'order_id' => $order->id,
            'customer_id' => $user->id,
            'mitra_id' => $order->mitra_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Terima kasih! Rating dan ulasan berhasil dikirim.');
    }
}