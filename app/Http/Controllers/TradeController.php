<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecargarSaldoRequest;
use App\Models\Skin;
use App\Models\UserSkin;
use Illuminate\Support\Facades\DB;

class TradeController extends Controller
{
    /**
     * Compra una skin del catálogo global.
     */
    public function comprar(Skin $skin)
    {
        $user = auth()->user();

        if ($user->balance < $skin->price) {
            return back()->with('error', 'Saldo insuficiente para comprar esta skin.');
        }

        DB::transaction(function () use ($user, $skin) {
            $user->decrement('balance', $skin->price);

            UserSkin::create([
                'user_id' => $user->id,
                'skin_id' => $skin->id,
                'wear' => round(mt_rand(1, 100) / 100, 2),
                'is_stat_trak' => false,
                'status' => 'in_inventory',
            ]);
        });

        return back()->with('success', 'Compraste '.$skin->name.' por $'.number_format($skin->price, 2).'.');
    }

    /**
     * Recarga el saldo (billetera virtual) del usuario autenticado.
     */
    public function recargarSaldo(RecargarSaldoRequest $request)
    {
        auth()->user()->increment('balance', $request->validated('monto'));

        return back()->with('success', 'Saldo recargado con éxito.');
    }
}