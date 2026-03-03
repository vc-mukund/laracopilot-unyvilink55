<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index($restaurant_id)
    {
        $restaurant = Restaurant::findOrFail($restaurant_id);
        $menus = Menu::where('restaurant_id', $restaurant_id)->get();
        return view('menu.index', compact('restaurant', 'menus'));
    }
}