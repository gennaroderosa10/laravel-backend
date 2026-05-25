<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Console;
use App\Models\Edition;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        $games = $query->paginate(12)->withQueryString();
        $consoles = Console::orderBy('name')->get();
        $brands = \App\Models\Brand::orderBy('name')->get();
        $editions = Edition::orderBy('name')->get();

        return view('admin.games.index', compact('games', 'consoles', 'brands', 'editions'));
    }

    public function create()
    {
        $consoles = Console::with('brand')->orderBy('name')->get();
        $editions = Edition::orderBy('name')->get();

        return view('admin.games.create', compact('consoles', 'editions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'console_id' => 'required|exists:consoles,id',
            'edition_id' => 'required|exists:editions,id',
            'language' => 'required|string|max:50',
            'is_complete' => 'required|boolean',
            'missing_parts' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = uniqid() . '.' . $file->extension();
            $file->move(public_path('games'), $filename);
            $data['photo'] = 'games/' . $filename;
        }

        Game::create($data);

        return redirect()->route('admin.games.index')
            ->with('success', 'Gioco aggiunto con successo!');
    }

    public function show(Game $game)
    {
        $game->load(['console.brand', 'edition']);

        return view('admin.games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        $consoles = Console::with('brand')->orderBy('name')->get();
        $editions = Edition::orderBy('name')->get();

        return view('admin.games.edit', compact('game', 'consoles', 'editions'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'console_id' => 'required|exists:consoles,id',
            'edition_id' => 'required|exists:editions,id',
            'language' => 'required|string|max:50',
            'is_complete' => 'required|boolean',
            'missing_parts' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        if ($request->hasFile('photo')) {
            if ($game->photo && file_exists(public_path($game->photo))) {
                unlink(public_path($game->photo));
            }
            $file = $request->file('photo');
            $filename = uniqid() . '.' . $file->extension();
            $file->move(public_path('games'), $filename);
            $data['photo'] = 'games/' . $filename;
        }

        $game->update($data);

        return redirect()->route('admin.games.show', $game)
            ->with('success', 'Gioco aggiornato con successo!');
    }

    public function destroy(Game $game)
    {
        if ($game->photo && file_exists(public_path($game->photo))) {
            unlink(public_path($game->photo));
        }
        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Gioco eliminato con successo!');
    }
}
