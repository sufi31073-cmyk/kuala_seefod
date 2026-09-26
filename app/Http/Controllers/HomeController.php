<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 'active')->take(8)->get();
        $featuredMenus = Menu::with('category')
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        return view('welcome', compact('categories', 'featuredMenus'));
    }
}
