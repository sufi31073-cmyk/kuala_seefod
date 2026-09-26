<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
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

        // 1. Sales Report Metrics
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

        // 2. Reservation Report Metrics
        $resvQuery = Reservation::whereBetween('created_at', [$startDate, $endDate]);
        $totalReservations = $resvQuery->count();
        $completedReservations = $resvQuery->clone()->where('status', 'completed')->count();
        $cancelledReservations = $resvQuery->clone()->where('status', 'cancelled')->count();
        $pendingReservations = $resvQuery->clone()->where('status', 'pending')->count();
        $confirmedReservations = $resvQuery->clone()->where('status', 'confirmed')->count();
        $rejectedReservations = $resvQuery->clone()->where('status', 'rejected')->count();

        // Detailed orders for table report
        $orders = Order::with(['user', 'table'])
            ->whereBetween('ordered_at', [$startDate, $endDate])
            ->orderBy('ordered_at', 'desc')
            ->get();

        // Detailed reservations for list
        $reservations = Reservation::with(['user', 'table'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports.index', compact(
            'period', 'startDate', 'endDate',
            'ordersCount', 'totalRevenue', 'itemsSold', 'bestSellers',
            'totalReservations', 'completedReservations', 'cancelledReservations', 'pendingReservations', 'confirmedReservations', 'rejectedReservations',
            'orders', 'reservations'
        ));
    }

    public function print(Request $request)
    {
        $period = $request->input('period', 'today');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $startDateParsed = now()->parse($startDate)->startOfDay();
        $endDateParsed = now()->parse($endDate)->endOfDay();

        // Sales Metrics
        $salesQuery = Order::whereBetween('ordered_at', [$startDateParsed, $endDateParsed]);
        $ordersCount = $salesQuery->count();
        $totalRevenue = $salesQuery->where('payment_status', 'paid')->sum('total');
        $itemsSold = OrderItem::whereHas('order', function ($q) use ($startDateParsed, $endDateParsed) {
            $q->whereBetween('ordered_at', [$startDateParsed, $endDateParsed]);
        })->sum('quantity');

        // Best seller menus in period
        $bestSellers = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($q) use ($startDateParsed, $endDateParsed) {
                $q->whereBetween('ordered_at', [$startDateParsed, $endDateParsed]);
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // Reservation Metrics
        $resvQuery = Reservation::whereBetween('created_at', [$startDateParsed, $endDateParsed]);
        $totalReservations = $resvQuery->count();
        $completedReservations = $resvQuery->clone()->where('status', 'completed')->count();
        $cancelledReservations = $resvQuery->clone()->where('status', 'cancelled')->count();
        $pendingReservations = $resvQuery->clone()->where('status', 'pending')->count();
        $confirmedReservations = $resvQuery->clone()->where('status', 'confirmed')->count();
        $rejectedReservations = $resvQuery->clone()->where('status', 'rejected')->count();

        // Details
        $orders = Order::with(['user', 'table'])
            ->whereBetween('ordered_at', [$startDateParsed, $endDateParsed])
            ->orderBy('ordered_at', 'desc')
            ->get();

        $reservations = Reservation::with(['user', 'table'])
            ->whereBetween('created_at', [$startDateParsed, $endDateParsed])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports.print', compact(
            'period', 'startDate', 'endDate',
            'ordersCount', 'totalRevenue', 'itemsSold', 'bestSellers',
            'totalReservations', 'completedReservations', 'cancelledReservations', 'pendingReservations', 'confirmedReservations', 'rejectedReservations',
            'orders', 'reservations'
        ));
    }
}
