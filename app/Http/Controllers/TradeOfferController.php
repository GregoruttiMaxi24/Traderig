<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\TradeOffer;
use Illuminate\Support\Facades\DB;
use Throwable;

class TradeOfferController extends Controller
{
    /**
     * Muestra el formulario para proponer un intercambio por una publicación.
     * 
     */
    public function create(Request $request, Listing $listing)
    {
        if ($listing->status !== 'active') {
            abort(404);
        }

        $user = $request->user();

        if ($listing->user_id === $user->id) {
            return back()->with('error', 'Esta es tu publicación: no podés proponerte un intercambio a vos mismo.');
        }

        if (! $listing->accepts_trade) {
            return redirect()->route('listings.show', $listing)
                ->with('error', 'Esta publicación no acepta intercambios.');
        }

        // Publicaciones propias que se pueden ofrecer a cambio: activas y de venta directa.
        $myListings = $user->listings()
            ->active()
            ->where('type', 'sale')
            ->orderBy('title')
            ->get();

        return view('trade-offers.create', compact('listing', 'myListings'));
    }



        /**
     * Guarda la propuesta de intercambio y abre el chat con el dueño de la publicación.
     */
    public function store(Request $request, Listing $listing)
    {
        if ($listing->status !== 'active') {
            abort(404);
        }

        $user = $request->user();

        if ($listing->user_id === $user->id) {
            return back()->with('error', 'Esta es tu publicación: no podés proponerte un intercambio a vos mismo.');
        }

        if (!$listing->accepts_trade) {
            return redirect()->route('listings.show', $listing)
                ->with('error', 'Esta publicación no acepta intercambios.');
        }


            $request->validate([
                'cash_amount' => 'nullable|numeric|min:0',
                'message' => 'nullable|max:1000',
            ], [
                'cash_amount.numeric' => 'La diferencia de dinero debe ser un valor numérico',
                'cash_amount.min' => 'La diferencia de dinero no puede ser negativa',
                'message.max' => 'El mensaje puede tener hasta 1000 caracteres',
            ]);


        // Datos del formulario.
        $offeredId = $request->input('offered_listing_id');
        $cash = $request->input('cash_amount');
        $direction = $request->input('cash_direction');
        $message = $request->input('message');

        if ($cash === null) {
            $cash = 0;
        }

        $cash = (int) $cash;

    //La publicación que se ofrece tiene que ser del ese usuario, estar activa y ser de venta directa.
        if ($offeredId !== null) {
            $offered = $user->listings()->active()->where('type', 'sale')->find($offeredId);

            if ($offered === null) {
                return back()->withInput()
                    ->with('error', 'La publicación que ofrecés no es válida.');
            }
        }

        //La propuesta tiene que ofrecer algo: o una publicación, o dinero o las dos cosas.
        if ($offeredId === null && $cash === 0) {
            return back()->withInput()
                ->with('error', 'Ofrecé una publicación, dinero o las dos cosas.');
        }

        // Si hay plata en el intercambio hay que decir quién lo paga. Si no hay, no se guarda dirección.
        if ($cash > 0 && $direction !== 'offerer_pays' && $direction !== 'owner_pays') {
            return back()->withInput()
                ->with('error', 'Indicá quién paga la diferencia de dinero.');
        }

        if ($cash === 0) {
            $direction = null;
        }

    //una sola propuesta pendiente por persona y publicación
        $pending = TradeOffer::where('listing_id', $listing->id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pending !== null) {
            return redirect()->route('listings.show', $listing)
                ->with('error', 'Ya tenés una propuesta pendiente para esta publicación.');
        }

    // La Propuesta y el chat se crean juntos si falla algo, no queda nada guardado.
        $conversation = DB::transaction(function () use ($listing, $user, $message, $offeredId, $cash, $direction) {
            TradeOffer::create([
                'listing_id' => $listing->id,
                'user_id' => $user->id,
                'offered_listing_id' => $offeredId,
                'message' => $message,
                'cash_amount' => $cash,
                'cash_direction' => $direction,
            ]);

            // Puede existir ya una conversación entre los dos por esta publicación.
            $conversation = Conversation::where('listing_id', $listing->id)
                ->where('buyer_id', $user->id)
                ->first();

            if ($conversation === null) {
                $conversation = Conversation::create([
                    'listing_id' => $listing->id,
                    'buyer_id' => $user->id,
                    'seller_id' => $listing->user_id,
                ]);
            }

            // Si escribió un mensaje en la propuesta, es el primero del chat.
            if ($message !== null) {
                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => $user->id,
                    'message' => $message,
                ]);
            }

            return $conversation;
        });

        return redirect()->route('chats.show', $conversation)
            ->with('success', 'Enviaste tu propuesta de intercambio.');
    }


    /**
    * El dueño de la publicación rechaza una propuesta pendiente.
    */
    public function reject(Request $request, TradeOffer $tradeOffer)
    {
        if ($tradeOffer->listing->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $tradeOffer->isPending()) {
            return redirect()->route('chats.show', $this->conversationOf($tradeOffer))
                ->with('error', 'Esta propuesta ya fue respondida.');
        }

        $tradeOffer->status = TradeOffer::STATUS_REJECTED;
        $tradeOffer->responded_at = now();
        $tradeOffer->save();

        return redirect()->route('chats.show', $this->conversationOf($tradeOffer))
            ->with('success', 'Rechazaste la propuesta de intercambio.');
    }

    /**
    * Quien envió la propuesta la cancela mientras sigue pendiente.
    */
    public function cancel(Request $request, TradeOffer $tradeOffer)
    {
        if ($tradeOffer->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $tradeOffer->isPending()) {
            return redirect()->route('chats.show', $this->conversationOf($tradeOffer))
                ->with('error', 'Esta propuesta ya fue respondida.');
        }

        $tradeOffer->status = TradeOffer::STATUS_CANCELLED;
        $tradeOffer->save();

        return redirect()->route('chats.show', $this->conversationOf($tradeOffer))
            ->with('success', 'Cancelaste tu propuesta de intercambio.');
    }

        /**
     * Muestra la página de confirmación antes de aceptar una propuesta.
     */
    public function confirmAccept(Request $request, TradeOffer $tradeOffer)
    {
        if ($tradeOffer->listing->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $tradeOffer->isPending()) {
            return redirect()->route('chats.show', $this->conversationOf($tradeOffer))
                ->with('error', 'Esta propuesta ya fue respondida.');
        }

        // Ids de las publicaciones que se van a cerrar.
        $listingIds = [$tradeOffer->listing_id];

        if ($tradeOffer->offered_listing_id !== null) {
            $listingIds[] = $tradeOffer->offered_listing_id;
        }

        // Cuántas otras propuestas pendientes se resuelven solas al aceptar esta.
        $othersCount = 0;

        foreach ($listingIds as $id) {
            $othersCount += TradeOffer::where('status', TradeOffer::STATUS_PENDING)
                ->where('id', '!=', $tradeOffer->id)
                ->where('listing_id', $id)
                ->count();

            $othersCount += TradeOffer::where('status', TradeOffer::STATUS_PENDING)
                ->where('id', '!=', $tradeOffer->id)
                ->where('offered_listing_id', $id)
                ->count();
        }

        return view('trade-offers.accept', [
            'offer' => $tradeOffer,
            'conversation' => $this->conversationOf($tradeOffer),
            'othersCount' => $othersCount,
        ]);
    }

    /**
     * El dueño acepta la propuesta: en la misma transacción cierra las publicaciones,
     * termina las otras propuestas pendientes y avisa en el chat.
     */
    public function accept(Request $request, TradeOffer $tradeOffer)
    {
        $user = $request->user();

        if ($tradeOffer->listing->user_id !== $user->id) {
            abort(403);
        }

        $conversation = $this->conversationOf($tradeOffer);

        if (! $tradeOffer->isPending()) {
            return redirect()->route('chats.show', $conversation)
                ->with('error', 'Esta propuesta ya fue respondida.');
        }

        $listings = [$tradeOffer->listing]; //las publicaciones que quedan cerradas. 

        if ($tradeOffer->offeredListing !== null) {
            $listings[] = $tradeOffer->offeredListing;
        }

        foreach ($listings as $listing) {
            if ($listing->status !== 'active') {
                return redirect()->route('chats.show', $conversation)
                    ->with('error', 'Una de las publicaciones ya no está activa: no se puede aceptar la propuesta.');
            }
        }

        try {
            DB::transaction(function () use ($tradeOffer, $listings, $conversation, $user) {
                $tradeOffer->status = TradeOffer::STATUS_ACCEPTED;
                $tradeOffer->responded_at = now();
                $tradeOffer->save();

                foreach ($listings as $listing) {
                //Todas las propuestas pendientes que pedían a esta publicación se rechazan
                    $received = TradeOffer::where('listing_id', $listing->id)
                        ->where('status', TradeOffer::STATUS_PENDING)
                        ->get();

                    foreach ($received as $other) {
                        $other->status = TradeOffer::STATUS_REJECTED;
                        $other->responded_at = now();
                        $other->save();
                    }

                    //propuestas pendientes que la ofrecían se cancelan.
                    $offering = TradeOffer::where('offered_listing_id', $listing->id)
                        ->where('status', TradeOffer::STATUS_PENDING)
                        ->get();

                    foreach ($offering as $other) {
                        $other->status = TradeOffer::STATUS_CANCELLED;
                        $other->save();
                    }

                    $listing->status = 'closed';
                    $listing->save();
                }

                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => $user->id,
                    'message' => 'Acepté tu propuesta de intercambio. ¡Coordinemos el cambio por acá!',
                ]);
            });
        } catch (Throwable $th) {
            return redirect()->route('chats.show', $conversation)
                ->with('error', 'Error. No se pudo aceptar la propuesta.');
        }

        return redirect()->route('chats.show', $conversation)
            ->with('success', 'Aceptaste la propuesta de intercambio.');
    }

    /**
    * Se encarga de buscar la conversación que se abrió junto con la propuesta
    */
    private function conversationOf(TradeOffer $tradeOffer)
    {
        return Conversation::where('listing_id', $tradeOffer->listing_id)
            ->where('buyer_id', $tradeOffer->user_id)
            ->first();
    }
}