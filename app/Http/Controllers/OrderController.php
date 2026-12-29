<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // =====================================
    // DAFTAR PESANAN CUSTOMER
    // =====================================

    public function index(Request $request)
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk customer.');
        }

        $request->validate([
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'accepted',
                    'processing',
                    'completed',
                    'cancelled'
                ])
            ],
            'search' => 'nullable|string|max:255',
        ]);

        $query = Order::with(['category', 'mitra'])
            ->where('customer_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }


    // =====================================
    // DETAIL PESANAN CUSTOMER
    // =====================================

    public function show($id)
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk customer.');
        }
            $order = Order::with(['category', 'mitra', 'review'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);
                return view('customer.orders.detail', compact('order'));
    }


    // =====================================
    // MEMBATALKAN PESANAN
    // =====================================

    public function cancel($id)
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Akses hanya untuk customer.');
        }

        $order = Order::with('customer')
            ->where('customer_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update([
            'status' => 'cancelled'
        ]);

        $order->customer->notify(
            new OrderStatusNotification(
                $order,
                'Pesanan Anda berhasil dibatalkan.'
            )
        );

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }


    // =====================================
    // FORM PEMESANAN
    // =====================================

    public function create()
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')
                ->with('error', 'Hanya customer yang dapat membuat pesanan.');
        }

        $categories = Category::where('is_active', true)
            ->whereIn('slug', [
                'teman-temani',
                'antar-titip'
            ])
            ->orderBy('id', 'asc')
            ->get();

        return view('customer.orders.create', compact('categories'));
    }


    // =====================================
    // MENYIMPAN PESANAN
    // =====================================

  public function store(Request $request)
{
    if (Auth::user()->role !== 'customer') {
        return redirect()->route('dashboard')
            ->with('error', 'Hanya customer yang dapat membuat pesanan.');
    }

    $validated = $request->validate([
        'category_id' => [
            'required',
            Rule::exists('categories', 'id')
                ->where(function ($query) {
                    $query->where('is_active', true)
                        ->whereIn('slug', [
                            'teman-temani',
                            'antar-titip'
                        ]);
                }),
        ],

        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'required|string|max:1000',
        'schedule' => 'required|date|after:now',

        // VALIDASI ANGGARAN CUSTOMER
        'price' => 'required|integer|min:1000|max:100000000',
    ]);

    Order::create([
        'customer_id' => Auth::id(),
        'category_id' => $validated['category_id'],
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'location' => $validated['location'],
        'schedule' => $validated['schedule'],

        // HARGA DARI CUSTOMER
        'price' => $validated['price'],

        'status' => 'pending',
    ]);

    return redirect()->route('dashboard')
        ->with('success', 'Pesanan berhasil dibuat!');
}
}