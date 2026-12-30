<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_available', true)
            ->ordered()
            ->get()
            ->groupBy('category');

        return view('home', compact('menus'));
    }
}
