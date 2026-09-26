<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_transactions' => Order::where('payment_status', 'paid')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'total_reservations' => Reservation::count(),
            'total_menus' => Menu::count(),
            'total_tables' => Table::count(),
        ];

        // Sales for the last 7 days (Daily Sales)
        $dailySales = Order::select(DB::raw('DATE(ordered_at) as date'), DB::raw('SUM(total) as total'))
            ->where('payment_status', 'paid')
            ->whereDate('ordered_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Best selling menus
        $bestSellers = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->with('menu')
            ->groupBy('menu_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        return view('owner.dashboard', compact('stats', 'dailySales', 'bestSellers'));
    }

    public function reports(Request $request)
    {
        $period = $request->input('period', 'today');
        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'today':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                break;
            case 'yesterday':
                $startDate = now()->subDay()->startOfDay();
                $endDate = now()->subDay()->endOfDay();
                break;
            case 'this_week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'this_month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'custom':
                $startDate = $request->filled('start_date') ? now()->parse($request->start_date)->startOfDay() : now()->startOfDay();
                $endDate = $request->filled('end_date') ? now()->parse($request->end_date)->endOfDay() : now()->endOfDay();
                break;
        }

        // Sales Metrics
        $salesQuery = Order::whereBetween('ordered_at', [$startDate, $endDate]);
        $ordersCount = $salesQuery->count();
        $totalRevenue = $salesQuery->where('payment_status', 'paid')->sum('total');
        $itemsSold = OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('ordered_at', [$startDate, $endDate]);
        })->sum('quantity');

        // Best seller menus in period
        $bestSellers = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('ordered_at', [$startDate, $endDate]);
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // Reservation Metrics
        $resvQuery = Reservation::whereBetween('created_at', [$startDate, $endDate]);
        $totalReservations = $resvQuery->count();
        $completedReservations = $resvQuery->clone()->where('status', 'completed')->count();
        $cancelledReservations = $resvQuery->clone()->where('status', 'cancelled')->count();
        $pendingReservations = $resvQuery->clone()->where('status', 'pending')->count();
        $confirmedReservations = $resvQuery->clone()->where('status', 'confirmed')->count();
        $rejectedReservations = $resvQuery->clone()->where('status', 'rejected')->count();

        // Details
        $orders = Order::with(['user', 'table'])
            ->whereBetween('ordered_at', [$startDate, $endDate])
            ->orderBy('ordered_at', 'desc')
            ->get();

        $reservations = Reservation::with(['user', 'table'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('owner.reports', compact(
            'period', 'startDate', 'endDate',
            'ordersCount', 'totalRevenue', 'itemsSold', 'bestSellers',
            'totalReservations', 'completedReservations', 'cancelledReservations', 'pendingReservations', 'confirmedReservations', 'rejectedReservations',
            'orders', 'reservations'
        ));
    }
}
