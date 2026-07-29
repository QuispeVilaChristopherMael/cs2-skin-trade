<?php

namespace App\Http\Controllers;

use App\Models\Skin;
use Illuminate\Http\Request;

class SkinController extends Controller
{
    public function index(Request $request)
    {
        $query = Skin::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%'.$request->string('name').'%');
        }
        if ($request->filled('rarity')) {
            $query->where('rarity', $request->string('rarity'));
        }
        if ($request->filled('weapon_type')) {
            $query->where('weapon_type', $request->string('weapon_type'));
        }

        $skins = $query->paginate(12)->appends($request->query());

        return view('skins.index', compact('skins'));
    }

    public function show(Skin $skin)
    {
        return view('skins.show', compact('skin'));
    }

    public function create()
    {
        return view('skins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'weapon_type' => ['required', 'string', 'max:255'],
            'rarity' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:2048'],
        ]);

        $skin = Skin::create($validated);

        return redirect()->route('catalog.show', $skin)->with('success', 'Skin creada correctamente.');
    }

    public function edit(Skin $skin)
    {
        return view('skins.edit', compact('skin'));
    }

    public function update(Request $request, Skin $skin)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'weapon_type' => ['required', 'string', 'max:255'],
            'rarity' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:2048'],
        ]);

        $skin->update($validated);

        return redirect()->route('catalog.show', $skin)->with('success', 'Skin actualizada correctamente.');
    }
}