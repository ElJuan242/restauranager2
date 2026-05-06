<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_inventory'    => Inventory::where('active', true)->count(),
            'low_stock_count'    => Inventory::where('active', true)
                ->whereColumn('quantity', '<=', 'min_stock')->count(),
            'total_reservations' => Reservation::count(),
            'today_reservations' => Reservation::today()->count(),
            'pending_reservations'   => Reservation::where('status', 'pending')->count(),
            'confirmed_reservations' => Reservation::where('status', 'confirmed')->count(),
        ];

        $upcomingReservations = Reservation::upcoming()->take(5)->get();
        $lowStockItems        = Inventory::where('active', true)
            ->whereColumn('quantity', '<=', 'min_stock')
            ->orderBy('quantity')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'upcomingReservations', 'lowStockItems'));
    }
}
