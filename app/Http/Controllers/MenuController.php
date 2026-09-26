<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\QrCode;
use App\Models\Table;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $categories = Category::where('status', 'active')->get();

        $menusQuery = Menu::with('category')->where('status', 'active');

        if ($search) {
            $menusQuery->where('name', 'like', '%' . $search . '%');
        }

        if ($categoryId) {
            $menusQuery->where('category_id', $categoryId);
        }

        $menus = $menusQuery->paginate(12)->withQueryString();

        $activeTable = null;
        if (session()->has('table_id')) {
            $activeTable = Table::find(session('table_id'));
        }

        return view('frontend.menu', compact('categories', 'menus', 'activeTable'));
    }

    public function show($id)
    {
        $menu = Menu::with('category')->where('status', 'active')->findOrFail($id);

        // Fetch related/recommended menus (same category first, fallback to other active menus)
        $relatedMenus = Menu::with('category')
            ->where('status', 'active')
            ->where('id', '!=', $id)
            ->where('category_id', $menu->category_id)
            ->take(4)
            ->get();

        if ($relatedMenus->count() < 4) {
            $excludeIds = $relatedMenus->pluck('id')->push($id)->toArray();
            $additionalMenus = Menu::with('category')
                ->where('status', 'active')
                ->whereNotIn('id', $excludeIds)
                ->take(4 - $relatedMenus->count())
                ->get();

            $relatedMenus = $relatedMenus->merge($additionalMenus);
        }

        $activeTable = null;
        if (session()->has('table_id')) {
            $activeTable = Table::find(session('table_id'));
        }

        return view('frontend.menu_detail', compact('menu', 'relatedMenus', 'activeTable'));
    }

    public function scanQr($token)
    {
        $qrCode = QrCode::with('table')->where('token', $token)->where('status', 'active')->first();

        if (!$qrCode || !$qrCode->table) {
            return redirect('/menu')->with('error', 'QR Code tidak valid atau meja sudah dinonaktifkan.');
        }

        $table = $qrCode->table;
        if ($table->status === 'occupied') {
            session(['table_id' => $table->id]);
            return redirect('/menu')->with('success', 'Anda masuk ke Meja ' . $table->table_number . '. Catatan: Meja ini tercatat sedang terisi.');
        }

        session(['table_id' => $table->id]);
        return redirect('/menu')->with('success', 'Selamat Datang! Anda berada di Meja ' . $table->table_number . '. Silakan pilih menu.');
    }
}
