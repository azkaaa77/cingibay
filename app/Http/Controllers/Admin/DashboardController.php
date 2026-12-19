<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();

        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $todayRevenue = (int) Order::whereDate('created_at', $today)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_harga');
        $pendingCount = Order::where('status', 'pending')->count();

        $topMenus = OrderItem::query()
            ->select('nama_menu_snapshot', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('nama_menu_snapshot')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $outOfStockMenus = Menu::where('is_available', false)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'todayOrdersCount' => $todayOrdersCount,
            'todayRevenue' => $todayRevenue,
            'pendingCount' => $pendingCount,
            'topMenus' => $topMenus,
            'outOfStockMenus' => $outOfStockMenus,
            'recentOrders' => $recentOrders,
        ]);
    }
}
