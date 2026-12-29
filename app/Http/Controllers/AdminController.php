<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Service;
use App\Models\Order;

class AdminController extends Controller
{
    // =====================================
    // DASHBOARD ADMIN
    // =====================================

    public function index()
    {
        $user = auth()->user();

        // Statistik pengguna
        $totalUsers = User::count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalMitras = User::where('role', 'mitra')->count();

        $activeUsers = User::where('status', 'active')->count();

        // Statistik layanan
        $totalCategories = Category::whereIn('slug', [
            'teman-temani',
            'antar-titip'
        ])->count();

        $totalServices = Service::count();

        // Statistik pesanan
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $completedOrders = Order::where('status', 'completed')->count();
        $acceptedOrders = Order::where('status', 'accepted')->count();

        $processingOrders = Order::where('status', 'processing')->count();

        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // Total transaksi pesanan selesai
        $totalIncome = Order::where('status', 'completed')
            ->sum('price');

        return view('dashboard.admin', compact(
            'user',
            'totalUsers',
            'totalCustomers',
            'totalMitras',
            'activeUsers',
            'totalCategories',
            'totalServices',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'acceptedOrders',
            'processingOrders',
            'cancelledOrders',
            'totalIncome'
        ));
    }


    // =====================================
    // KELOLA SELURUH PESANAN ADMIN
    // =====================================

   // KELOLA SELURUH PESANAN ADMIN
public function orders(Request $request)
{
    $query = Order::with([
        'customer',
        'mitra',
        'category'
    ]);

    // Pencarian berdasarkan judul atau nama Customer
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhereHas('customer', function ($customer) use ($search) {
                    $customer->where('name', 'like', "%{$search}%");
                });
        });
    }

    // Filter berdasarkan status pesanan
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $orders = $query->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.orders', compact('orders'));
}

// EKSPOR LAPORAN PESANAN ADMIN
public function exportOrders(Request $request)
{
    $query = Order::with([
        'customer',
        'mitra',
        'category'
    ]);

    // Mengikuti pencarian
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhereHas('customer', function ($customer) use ($search) {
                    $customer->where('name', 'like', "%{$search}%");
                });
        });
    }

    // Mengikuti filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $orders = $query->latest()->get();

    $filename = 'laporan-pesanan-kit a mitra.csv';
    $filename = str_replace(' ', '', $filename);

    return response()->streamDownload(function () use ($orders) {

        $file = fopen('php://output', 'w');

        // BOM agar karakter Indonesia terbaca di Excel
        fwrite($file, "\xEF\xBB\xBF");

        fputcsv($file, [
            'ID Pesanan',
            'Customer',
            'Mitra',
            'Layanan',
            'Judul Pesanan',
            'Deskripsi',
            'Lokasi',
            'Jadwal',
            'Harga',
            'Status',
            'Tanggal Dibuat'
        ], ';');

        foreach ($orders as $order) {
            fputcsv($file, [
                $order->id,
                $order->customer->name ?? 'Tidak tersedia',
                $order->mitra->name ?? 'Belum ada Mitra',
                $order->category->name ?? 'Tidak tersedia',
                $order->title,
                $order->description,
                $order->location,
                $order->schedule
                    ? $order->schedule->format('d/m/Y H:i')
                    : '-',
                $order->price,
                ucfirst($order->status),
                $order->created_at
                    ? $order->created_at->format('d/m/Y H:i')
                    : '-'
            ], ';');
        }

        fclose($file);

    }, 'laporan-pesanan-kit amitra.csv', [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}
    // DETAIL PESANAN ADMIN
public function orderDetail($id)
{
    $order = Order::with([
        'customer',
        'mitra',
        'category'
    ])->findOrFail($id);

    return view('admin.order-detail', compact('order'));
}


    // =====================================
    // KELOLA LAYANAN
    // =====================================

    public function services()
    {
        $categories = Category::whereIn('slug', [
            'teman-temani',
            'antar-titip'
        ])
        ->orderBy('id', 'asc')
        ->get();

        return view('admin.services', compact('categories'));
    }


    // MEMPERBARUI LAYANAN
    public function updateService(Request $request, $id)
    {
        $category = Category::whereIn('slug', [
            'teman-temani',
            'antar-titip'
        ])->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('admin.services')
            ->with('success', 'Layanan berhasil diperbarui!');
    }


    // =====================================
    // KELOLA PENGGUNA
    // =====================================

    public function users(Request $request)
    {
        $query = User::query();

        // Pencarian nama dan email
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter jenis akun
        if ($request->filled('role')) {
            $query->whereIn('role', ['customer', 'mitra'])
                ->where('role', $request->role);
        } else {
            $query->whereIn('role', ['customer', 'mitra']);
        }

        // Daftar pengguna
        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users', compact('users'));
    }


    // MENGUBAH STATUS PENGGUNA
    public function updateUserStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,suspended',
        ]);

        // Admin tidak boleh diubah melalui fitur ini
        $user = User::whereIn('role', ['customer', 'mitra'])
            ->findOrFail($id);

        $user->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Status pengguna berhasil diperbarui!');
    }
}