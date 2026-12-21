<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\TradeOffer;
use App\Support\Money;


class ChatController extends Controller
{

    /**
     * Muestra la pantalla de chats. La lista de conversaciones la carga Vue
     * desde la ruta chats.list, sin ninguna conversación seleccionada.
     */
    public function index(Request $request): View
    {
        $initialId = null;

        return view('chats.index', compact('initialId'));
    }

    /**
     * Devuelve en JSON las conversaciones del usuario, la más reciente primero.
     * Sirve para que el panel de Vue arme la lista de la izquierda.
     */
    public function list(Request $request): JsonResponse
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            })
            ->with(['listing', 'buyer', 'seller'])
            ->latest('updated_at')
            ->get();

        $items = [];

        foreach ($conversations as $conversation) {
            $other = $conversation->otherParticipant($user);

            $items[] = [
                'id' => $conversation->id,
                'other_name' => $other->name,
                'listing_title' => $conversation->listing->title,
                'updated_at' => $conversation->updated_at->toIso8601String(),
                'messages_url' => route('chats.messages', $conversation),
                'send_url' => route('chats.send', $conversation),
                'offer_url' => route('chats.offer', $conversation),
            ];
        }

        return response()->json(['conversations' => $items]);
    }


    /**
     * Muestra la pantalla de chats con una conversación abierta.
     * Solo puede verla el comprador o el vendedor.
     */
    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorizeParticipant($request, $conversation);

        $initialId = $conversation->id;

        return view('chats.index', compact('initialId'));
    }


    /**
     * 
     * Devuelve en JSON los mensajes de la conversación
     * sirve para que el panel de Vue los pida.
     * 
     */
    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeParticipant($request, $conversation);

        $conversation->load('messages.sender');

        $messages = [];

        foreach ($conversation->messages as $message) {   //transforma cada mensaje al formato que espera el front, aplicando el método formatMessage uno por uno.
            $messages[] = $this->formatMessage($message);
        }

        return response()->json(['messages' => $messages]);
    }

    /**
     * Devuelve en JSON la propuesta de intercambio más reciente de la conversación
     * (o null si no hay) con lo que el usuario puede hacer sobre esa proupuesta. 
     */
    public function offer(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeParticipant($request, $conversation);

        $user = $request->user();

        $offer = TradeOffer::with('offeredListing')
            ->where('listing_id', $conversation->listing_id)
            ->where('user_id', $conversation->buyer_id)
            ->latest()
            ->first();

        if ($offer === null) {
            return response()->json(['offer' => null]);
        }

        $conversation->load(['buyer', 'seller']);

        $offeredTitle = null;
        $offeredUrl = null;

        if ($offer->offeredListing !== null) {
            $offeredTitle = $offer->offeredListing->title;
            $offeredUrl = route('listings.show', $offer->offeredListing);
        }

        $cashLabel = null;
        $cashPayer = null;

        if ($offer->cash_amount > 0) {
            $cashLabel = Money::format($offer->cash_amount);

            if ($offer->cash_direction === 'offerer_pays') {
                $cashPayer = $conversation->buyer->name;
            } else {
                $cashPayer = $conversation->seller->name;
            }
        }

        $isSeller = $conversation->seller_id === $user->id;
        $isOfferer = $offer->user_id === $user->id;
        $isPending = $offer->isPending();
    //Solo puede pagar quien debe la diferencia de dinero, y recién cuando la propuesta fue aceptada.
        $canPay = false;

        if ($offer->status === TradeOffer::STATUS_ACCEPTED && $offer->cash_amount > 0) {
            if ($offer->cash_direction === 'offerer_pays') {
                $payerId = $offer->user_id;
            } else {
                $payerId = $conversation->seller_id;
            }

            $canPay = $payerId === $user->id;
        }

        return response()->json([
            'offer' => [
                'id' => $offer->id,
                'status' => $offer->status,
                'status_label' => TradeOffer::STATUSES[$offer->status],
                'offered_title' => $offeredTitle,
                'offered_url' => $offeredUrl,
                'cash_label' => $cashLabel,
                'cash_payer' => $cashPayer,
                'message' => $offer->message,
                'created_at_label' => $offer->created_at->format('d/m/Y'),
                'can_accept' => $isPending && $isSeller,
                'can_reject' => $isPending && $isSeller,
                'can_cancel' => $isPending && $isOfferer,
                'can_pay' => $canPay,
                'accept_url' => route('trade-offers.confirm', $offer),
                'reject_url' => route('trade-offers.reject', $offer),
                'cancel_url' => route('trade-offers.cancel', $offer),
            ],
        ]);
    }

    /**
     * Sirve para guardar un mensaje nuevo escrito por el usuario y lo devuelve en JSON
     */
    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeParticipant($request, $conversation);

        //verificaciones:
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Escribí un mensaje antes de enviarlo.',
            'message.max' => 'El mensaje puede tener hasta 1000 caracteres.',
        ]);



        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => trim($data['message']),
        ]);

        //Se actualiza la fecha de la conversación para que suba en la lista de chats. 
        $conversation->updated_at = now();
        $conversation->save(); //para evitar ponerlo en el fillable. 


        $message->load('sender');

        return response()->json(['message' => $this->formatMessage($message)], 201);
    }


    /**
     * Corta con error 403 si el usuario no es el comprador ni el vendedor de la conversación.
     */
    private function authorizeParticipant(Request $request, Conversation $conversation): void
    {

        abort_unless($conversation->hasParticipant($request->user()), 403);
    }


    /**
     * 
     * Prepara los datos del mensaje para mostrarlos en pantalla
     * 
     */
    private function formatMessage(Message $message): array
    {

        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender->name,
            'message' => $message->message,
            'created_at' => $message->created_at->toIso8601String(), // Formatear la fecha
        ];
    }
}
