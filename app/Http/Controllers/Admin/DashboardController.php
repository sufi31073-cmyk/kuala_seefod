<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $yesterday = today()->subDay();

        // ── Core KPI stats ──────────────────────────────────────
        $revenueToday     = Order::whereDate('ordered_at', $today)->where('payment_status', 'paid')->sum('total');
        $revenueYesterday = Order::whereDate('ordered_at', $yesterday)->where('payment_status', 'paid')->sum('total');

        $ordersToday     = Order::whereDate('ordered_at', $today)->count();
        $ordersYesterday = Order::whereDate('ordered_at', $yesterday)->count();

        $stats = [
            'total_users'          => User::where('role', 'customer')->count(),
            'total_menus'          => Menu::where('status', 'active')->count(),
            'total_tables'         => Table::count(),
            'total_reservations'   => Reservation::count(),
            'orders_today'         => $ordersToday,
            'orders_yesterday'     => $ordersYesterday,
            'revenue_today'        => $revenueToday,
            'revenue_yesterday'    => $revenueYesterday,
            'orders_processing'    => Order::whereIn('order_status', ['pending', 'confirmed', 'processing', 'ready'])->count(),
            'reservations_pending' => Reservation::where('status', 'pending')->count(),
            'revenue_month'        => Order::whereMonth('ordered_at', now()->month)
                                          ->whereYear('ordered_at', now()->year)
                                          ->where('payment_status', 'paid')->sum('total'),
            'unpaid_orders'        => Order::where('payment_status', 'unpaid')
                                          ->whereNotIn('order_status', ['cancelled'])->count(),
            'tables_occupied'      => Table::where('status', 'occupied')->count(),
        ];

        // ── Chart 1: Daily Sales — last 14 days ─────────────────
        $dailySales = Order::select(
                DB::raw('DATE(ordered_at) as date'),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as order_count')
            )
            ->where('payment_status', 'paid')
            ->whereDate('ordered_at', '>=', now()->subDays(13))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Fill missing dates with 0
        $salesFilled = [];
        for ($i = 13; $i >= 0; $i--) {
            $date  = now()->subDays($i)->format('Y-m-d');
            $found = $dailySales->firstWhere('date', $date);
            $salesFilled[] = [
                'date'        => $date,
                'total'       => $found ? (float) $found->total : 0,
                'order_count' => $found ? (int) $found->order_count : 0,
            ];
        }

        // ── Chart 2: Hourly orders today (PHP-side grouping for DB compat) ─
        $todayOrders = Order::whereDate('ordered_at', $today)
            ->get(['ordered_at']);

        $hourBuckets = [];
        foreach ($todayOrders as $o) {
            $h = (int) \Carbon\Carbon::parse($o->ordered_at)->format('H');
            $hourBuckets[$h] = ($hourBuckets[$h] ?? 0) + 1;
        }

        $hourlyData = [];
        for ($h = 8; $h <= 22; $h++) {
            $hourlyData[] = [
                'hour'  => sprintf('%02d:00', $h),
                'count' => $hourBuckets[$h] ?? 0,
            ];
        }

        // ── Chart 3: Revenue by category (all time) ──────────────
        $revenueByCategory = OrderItem::select(
                'menus.category_id',
                DB::raw('SUM(order_items.subtotal) as total')
            )
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->join('categories', 'categories.id', '=', 'menus.category_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->groupBy('menus.category_id')
            ->with('menu.category')
            ->get();

        // Simpler join
        $categoryRevenue = DB::table('order_items')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->join('categories', 'categories.id', '=', 'menus.category_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->select('categories.name', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        // ── Chart 4: Order status breakdown (donut) ───────────────
        $ordersByStatus = Order::select('order_status', DB::raw('count(*) as count'))
            ->groupBy('order_status')
            ->get();

        // ── Chart 5: Payment method distribution ─────────────────
        $paymentMethods = Payment::select('payment_method', DB::raw('count(*) as count'), DB::raw('SUM(amount) as total'))
            ->where('status', 'paid')
            ->groupBy('payment_method')
            ->get();

        // ── Chart 6: Reservations by status ──────────────────────
        $reservationsByStatus = Reservation::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // ── Best sellers (all time, top 8) ───────────────────────
        $bestSellers = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with(['menu.category'])
            ->groupBy('menu_id')
            ->orderBy('total_qty', 'desc')
            ->take(8)
            ->get();

        // ── Recent orders (last 10) ───────────────────────────────
        $recentOrders = Order::with(['user', 'table'])
            ->orderByDesc('ordered_at')
            ->take(8)
            ->get();

        // ── Weekly comparison (this week vs last week) ────────────
        $weeklyThis = Order::whereBetween('ordered_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('payment_status', 'paid')->sum('total');
        $weeklyLast = Order::whereBetween('ordered_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->where('payment_status', 'paid')->sum('total');

        $stats['weekly_this'] = $weeklyThis;
        $stats['weekly_last'] = $weeklyLast;
        $stats['weekly_growth'] = $weeklyLast > 0
            ? round((($weeklyThis - $weeklyLast) / $weeklyLast) * 100, 1)
            : 0;

        return view('admin.dashboard', compact(
            'stats',
            'salesFilled',
            'hourlyData',
            'categoryRevenue',
            'ordersByStatus',
            'paymentMethods',
            'reservationsByStatus',
            'bestSellers',
            'recentOrders',
            // keep old variable name for backward compat
            'dailySales'
        ));
    }
}
