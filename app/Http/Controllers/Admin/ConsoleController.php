<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Console;
use Illuminate\Http\Request;

class ConsoleController extends Controller
{
    public function index()
    {
        $consoles = Console::with('brand')->withCount('games')->orderBy('name')->paginate(15);
        return view('admin.consoles.index', compact('consoles'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.consoles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:consoles,name',
            'brand_id' => 'required|exists:brands,id',
        ]);

        Console::create($data);

        return redirect()->route('admin.consoles.index')
            ->with('success', 'Console aggiunta!');
    }

    public function edit(Console $console)
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.consoles.edit', compact('console', 'brands'));
    }

    public function update(Request $request, Console $console)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:consoles,name,' . $console->id,
            'brand_id' => 'required|exists:brands,id',
        ]);

        $console->update($data);

        return redirect()->route('admin.consoles.index')
            ->with('success', 'Console aggiornata!');
    }

    public function destroy(Console $console)
    {
        $console->delete();
        return redirect()->route('admin.consoles.index')
            ->with('success', 'Console eliminata!');
    }
}
