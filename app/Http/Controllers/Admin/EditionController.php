<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Edition;
use Illuminate\Http\Request;

class EditionController extends Controller
{
    public function index()
    {
        $editions = Edition::withCount('games')->orderBy('name')->paginate(15);
        return view('admin.editions.index', compact('editions'));
    }

    public function create()
    {
        return view('admin.editions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:editions,name',
        ]);

        Edition::create($data);

        return redirect()->route('admin.editions.index')
            ->with('success', 'Edizione aggiunta!');
    }

    public function edit(Edition $edition)
    {
        return view('admin.editions.edit', compact('edition'));
    }

    public function update(Request $request, Edition $edition)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:editions,name,' . $edition->id,
        ]);

        $edition->update($data);

        return redirect()->route('admin.editions.index')
            ->with('success', 'Edizione aggiornata!');
    }

    public function destroy(Edition $edition)
    {
        $edition->delete();
        return redirect()->route('admin.editions.index')
            ->with('success', 'Edizione eliminata!');
    }
}
