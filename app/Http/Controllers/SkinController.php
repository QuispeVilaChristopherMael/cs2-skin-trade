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
}
