<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Service;
use App\Models\Order;
use App\Models\MitraProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // DASHBOARD ADMIN
        if ($user->role === 'admin') {

            $totalUsers = User::count();

            $totalCustomers = User::where('role', 'customer')->count();

            $totalMitras = User::where('role', 'mitra')->count();

            $activeUsers = User::where('status', 'active')->count();

            $totalCategories = Category::whereIn('slug', [
                'teman-temani',
                'antar-titip'
            ])->count();

            $totalServices = Service::count();

            $totalOrders = Order::count();

            $pendingOrders = Order::where('status', 'pending')->count();

            $completedOrders = Order::where('status', 'completed')->count();

            $acceptedOrders = Order::where('status', 'accepted')->count();

$processingOrders = Order::where('status', 'processing')->count();

$cancelledOrders = Order::where('status', 'cancelled')->count();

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

       // DASHBOARD MITRA
if ($user->role === 'mitra') {

    $mitraProfile = MitraProfile::where('user_id', $user->id)->first();

    // TOTAL LAYANAN
    $totalServices = $mitraProfile
        ? Service::where('mitra_profile_id', $mitraProfile->id)->count()
        : 0;

    // PESANAN TERSEDIA UNTUK SEMUA MITRA
    $availableOrders = Order::where('status', 'pending')
        ->whereNull('mitra_id')
        ->whereHas('category', function ($query) {
            $query->where('is_active', true)
                ->whereIn('slug', [
                    'teman-temani',
                    'antar-titip'
                ]);
        })
        ->count();

    // PESANAN YANG SUDAH DITERIMA MITRA INI
    $acceptedOrders = Order::where('mitra_id', $user->id)
        ->where('status', 'accepted')
        ->count();

    // PESANAN YANG SEDANG DIPROSES
    $processingOrders = Order::where('mitra_id', $user->id)
        ->where('status', 'processing')
        ->count();

    // PESANAN SELESAI
    $completedOrders = Order::where('mitra_id', $user->id)
        ->where('status', 'completed')
        ->count();

    // TOTAL PENDAPATAN
    $totalIncome = Order::where('mitra_id', $user->id)
        ->where('status', 'completed')
        ->sum('price');

    return view('dashboard.mitra', compact(
        'user',
        'totalServices',
        'availableOrders',
        'acceptedOrders',
        'processingOrders',
        'completedOrders',
        'totalIncome'
    ));
}
        

       // =====================================
// DASHBOARD CUSTOMER
// =====================================

$totalOrders = Order::where('customer_id', $user->id)->count();

$activeOrders = Order::where('customer_id', $user->id)
    ->whereIn('status', ['pending', 'accepted', 'processing'])
    ->count();

$completedOrders = Order::where('customer_id', $user->id)
    ->where('status', 'completed')
    ->count();

// 5 PESANAN TERBARU CUSTOMER
$latestOrders = Order::with(['category', 'mitra'])
    ->where('customer_id', $user->id)
    ->latest()
    ->take(5)
    ->get();

    // JUMLAH NOTIFIKASI BELUM DIBACA
$unreadNotifications = $user->unreadNotifications()->count();

return view('dashboard.customer', compact(
    'user',
    'totalOrders',
    'activeOrders',
    'completedOrders',
    'latestOrders',
    'unreadNotifications'
));
    }
}