<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Console;
use App\Models\Edition;

class FilterController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'brands' => Brand::orderBy('name')->get(),
                'consoles' => Console::with('brand')->orderBy('name')->get(),
                'editions' => Edition::orderBy('name')->get(),
            ],
        ]);
    }
}
