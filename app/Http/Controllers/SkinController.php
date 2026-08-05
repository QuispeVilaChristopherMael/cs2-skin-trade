<?php

namespace App\Http\Controllers;

use App\Models\Skin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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
        if ($request->filled('precio_min')) {
            $query->where('price', '>=', $request->float('precio_min'));
        }
        if ($request->filled('precio_max')) {
            $query->where('price', '<=', $request->float('precio_max'));
        }

        $skins = $query->paginate(12)->appends($request->query());

<<<<<<< HEAD
        foreach ($skins as $skin) {
            if (empty($skin->image) || ! is_string($skin->image)) {
                $skin->image = 'https://cdn.statically.io/gh/ByMyKel/counter-strike-image-api/main/assets/econ/default_generated/weapon_ak47_cu_ak47_cobra_light_large.png';
            }
        }

=======
>>>>>>> origin/main
        return view('skins.index', compact('skins'));
    }

    public function show(Skin $skin)
    {
        return view('skins.show', compact('skin'));
    }

<<<<<<< HEAD
    public function proxyImage(Request $request)
    {
        $url = $request->query('url');

        if (! $url) {
            return abort(404);
        }

        try {
            $response = Http::get($url);
            if ($response->successful()) {
                return response($response->body(), 200)
                    ->header('Content-Type', $response->header('Content-Type') ?? 'image/png');
            }
        } catch (\Exception $e) {
        }

        return redirect('https://placehold.co/400x300/18181b/f97316?text=CS2+Skin');
=======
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
>>>>>>> origin/main
    }
}