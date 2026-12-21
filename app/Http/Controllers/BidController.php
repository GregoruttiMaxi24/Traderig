<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class BidController extends Controller
{
    /**
    * Se encarga de registrar una puja en una subasta.
    *
    * La persona ingresa cuánto quiere SUMAR al precio actual, NO el precio final.
    * Toda la validación de negocio se hace dentro de una transacción con la fila de la
    * subasta bloqueada (lockForUpdate): si dos personas pujan al mismo tiempo, la segunda
    * espera a que termine la primera y recién ahí suma sobre el precio ya actualizado.
    * Los montos son pesos enteros, así que se comparan directamente con los operadores comunes.
    */
    public function store(Request $request, Auction $auction)
    {
        $data = $request->validate([
            'increment' => ['required', 'integer', 'min:1', 'max:6000000'],
        ], [
            'increment.required' => 'Ingresá cuánto querés sumar a la puja.',
            'increment.integer' => 'Ingresá un monto en pesos enteros, sin centavos. Por ejemplo: 5000.',
            'increment.min' => 'El monto debe ser mayor a cero.',
            'increment.max' => 'El monto es demasiado alto.',
        ]);

        // validate() devuelve el valor como texto; se lo pasa a número entero.
        $increment = (int) $data['increment'];

        //Si la subasta venció, se cierra y la validación de abajo rechaza la puja.
        $auction->closeIfExpired();

        DB::transaction(function () use ($auction, $request, $increment) {
            //Se relee la subasta bloqueándola. A partir de acá los datos son los definitivos.
            $locked = Auction::lockForUpdate()->findOrFail($auction->id);
            $locked->load('listing');

            if ($locked->listing->status !== 'active' || ! $locked->isOpen()) {
                throw ValidationException::withMessages(['increment' => 'Esta subasta ya no está abierta.']);
            }

            if ($locked->listing->user_id === $request->user()->id) {
                throw ValidationException::withMessages(['increment' => 'No podés pujar en tu propia subasta.']);
            }

            if ($increment < $locked->min_increment) {
                throw ValidationException::withMessages([
                    'increment' => 'Tenés que sumar como mínimo '.Money::format($locked->min_increment).'.',
                ]);
            }

            //sumar la puja al precio actual . Ese total es el precio nuevo de la subasta.
            $newPrice = $locked->current_price + $increment;

            if ($newPrice > 6000000) {
                throw ValidationException::withMessages([
                    'increment' => 'El precio de la subasta no puede superar '.Money::format(6000000).'.',
                ]);
            }

            Bid::create([
                'auction_id' => $locked->id,
                'user_id' => $request->user()->id,
                'amount' => $newPrice,
            ]);

            $locked->update(['current_price' => $newPrice]);
        });

        //responde con JSON para el panel de Vue o redirige a la publicación según el tipo de solicitud que pase
        if ($request->expectsJson()) {
            return response()->json(['message' => '¡Tu puja fue registrada!'], 201);
        }

        return redirect()->route('listings.show', $auction->listing_id)
            ->with('success', '¡Tu puja fue registrada!');
    }
}