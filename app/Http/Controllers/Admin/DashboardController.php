<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Console;
use App\Models\Edition;
use App\Models\Game;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGames = Game::count();
        $totalConsoles = Console::count();
        $totalBrands = Brand::count();
        $totalEditions = Edition::count();
        $latestGames = Game::with(['console.brand', 'edition'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalGames',
            'totalConsoles',
            'totalBrands',
            'totalEditions',
            'latestGames'
        ));
    }
}
