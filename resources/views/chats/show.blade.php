@extends('layouts.app')

@section('title', 'Chat')

@section('content')

    {{-- encabezado --}}
    <section class="py-4">
        <div class="container">
            <a href="{{ route('chats.index') }}" class="tr-meta"> Volver a mis chats</a>

            <h1 class="h3 mt-2 mb-1">Chat con {{ $conversation->otherParticipant(auth()->user())->name }}</h1>

            <p class="mb-0">
                Sobre:
                <a href="{{ route('listings.show', $conversation->listing) }}">{{ $conversation->listing->title }}</a>
            </p>
        </div>

    </section>

        {{-- la propuesta de intercambio de esta conversación --}}
    @if ($offer !== null)
        <section class="pb-3">
            <div class="container">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <h2 class="h5">Propuesta de intercambio</h2>

                            <span @class([
                                'badge',
                                'text-bg-warning' => $offer->status === 'pending',
                                'text-bg-success' => $offer->status === 'accepted',
                                'text-bg-danger' => $offer->status === 'rejected',
                                'text-bg-secondary' => $offer->status === 'cancelled',
                            ])>
                                {{ \App\Models\TradeOffer::STATUSES[$offer->status] }}
                            </span>
                        </div>

                        <ul class="list-unstyled mb-0">
                            <li>
                                <strong>Ofrece:</strong>
                                @if ($offer->offeredListing !== null)
                                    <a href="{{ route('listings.show', $offer->offeredListing) }}">{{ $offer->offeredListing->title }}</a>
                                @else
                                    Solo dinero
                                @endif
                            </li>

                            @if ($offer->cash_amount > 0)
                                <li>
                                    <strong>Diferencia de dinero:</strong>
                                    {{ \App\Support\Money::format($offer->cash_amount) }}
                                    @if ($offer->cash_direction === 'offerer_pays')
                                        (la paga {{ $conversation->buyer->name }})
                                    @else
                                        (la paga {{ $conversation->seller->name }})
                                    @endif
                                </li>
                            @endif

                            @if ($offer->message !== null)
                                <li><strong>Mensaje:</strong> {{ $offer->message }}</li>
                            @endif

                            <li class="tr-meta mt-2">Enviada el {{ $offer->created_at->format('d/m/Y') }}</li>
                        </ul>

                        @if ($offer->isPending())
                            <div class="d-flex gap-2 mt-3">
                                @if (auth()->id() === $conversation->seller_id)
                                    <a href="{{ route('trade-offers.confirm', $offer) }}" class="btn btn-accent btn-sm">Aceptar</a>
                                    
                                    <form method="POST" action="{{ route('trade-offers.reject', $offer) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Rechazar</button>
                                    </form>
                                @endif

                                @if (auth()->id() === $offer->user_id)
                                    <form method="POST" action="{{ route('trade-offers.cancel', $offer) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-tr btn-sm">Cancelar propuesta</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- panel del chat -- chicos, ACÁ SE MONTA VUE --}}
    <section class="pb-5">
        <div class="container">
            <div class="card">
                <div class="card-body p-4">
                    <div
                        id="chat-box"
                        data-messages-url="{{ route('chats.messages', $conversation) }}"
                        data-send-url="{{ route('chats.send', $conversation) }}"
                    >
                        <p class="text-body-secondary mb-0">El chat se está cargando...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/app.js')
@endpush