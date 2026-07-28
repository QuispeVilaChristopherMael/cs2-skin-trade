<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\UserSkin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_skin_id' => ['required', 'integer', 'exists:user_skins,id'],
            'price' => ['required', 'numeric', 'min:0.01'],
        ]);

        $userSkin = UserSkin::findOrFail($request->input('user_skin_id'));

        if ($userSkin->user_id !== Auth::id()) {
            abort(403);
        }

        if ($userSkin->status === 'for_sale') {
            abort(409);
        }

        $listing = DB::transaction(function () use ($userSkin, $request) {
            $userSkin->update(['status' => 'for_sale']);

            return Listing::create([
                'user_skin_id' => $userSkin->id,
                'seller_id' => Auth::id(),
                'price' => $request->input('price'),
                'status' => 'active',
            ]);
        });

        return redirect()->route('inventory.index')->with('success', 'Skin listed for sale.');
    }

    public function purchase(Listing $listing)
    {
        $buyer = Auth::user();

        if (! $buyer) {
            abort(401);
        }

        if ($listing->seller_id === $buyer->id) {
            abort(403);
        }

        return DB::transaction(function () use ($listing, $buyer) {
            $listing->load('userSkin');
            $userSkin = $listing->userSkin;

            if (! $userSkin || $listing->status !== 'active') {
                abort(409);
            }

            if ($buyer->balance < $listing->price) {
                abort(422);
            }

            $seller = $listing->seller()->firstOrFail();

            $buyer->forceFill(['balance' => $buyer->balance - $listing->price])->save();
            $seller->forceFill(['balance' => $seller->balance + $listing->price])->save();

            $userSkin->forceFill([
                'user_id' => $buyer->id,
                'status' => 'in_inventory',
            ])->save();

            $listing->forceFill(['status' => 'sold'])->save();

            return redirect()->route('inventory.index')->with('success', 'Purchase completed successfully.');
        });
    }
}
