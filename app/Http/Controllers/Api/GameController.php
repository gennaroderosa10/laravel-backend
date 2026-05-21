<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::with(['console.brand', 'edition'])->latest();

        if ($request->filled('console_id')) {
            $query->where('console_id', $request->console_id);
        }

        if ($request->filled('brand_id')) {
            $query->whereHas('console', function ($q) use ($request) {
                $q->where('brand_id', $request->brand_id);
            });
        }

        if ($request->filled('edition_id')) {
            $query->where('edition_id', $request->edition_id);
        }

        $games = $query->get();

        return response()->json([
            'success' => true,
            'data' => $games,
        ]);
    }

    public function show(Game $game)
    {
        $game->load(['console.brand', 'edition']);

        return response()->json([
            'success' => true,
            'data' => $game,
        ]);
    }
}
