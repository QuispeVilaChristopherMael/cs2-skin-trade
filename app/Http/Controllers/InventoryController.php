<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $userSkins = $user
            ? $user->userSkins()->with('skin')->latest()->get()
            : collect();

        return view('inventory.index', compact('userSkins'));
    }
}
