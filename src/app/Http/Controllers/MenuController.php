<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('sort_order')->get();
        return view('menu.index', compact('menus'));
    }
}
