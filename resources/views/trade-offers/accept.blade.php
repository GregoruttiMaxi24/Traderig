@extends('layouts.app')

@section('title', 'Aceptar propuesta')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">

                <a href="{{ route('chats.show', $conversation) }}" class="tr-listing-form__back">← Volver al chat</a>

                <header class="tr-listing-form__header">
                    <h1>¿Aceptás esta propuesta de intercambio?</h1>
                    <p>Revisá lo que va a pasar antes de confirmar.</p>
                </header>

                <article class="card mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3">La propuesta de {{ $conversation->buyer->name }}</h2>

                        <ul class="list-unstyled mb-0">
                            <li>
                                <strong>Tu publicación:</strong>
                                {{ $offer->listing->title }}
                            </li>
                            <li>
                                <strong>Te ofrece:</strong>
                                @if ($offer->offeredListing !== null)
                                    {{ $offer->offeredListing->title }}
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
                                        (la pagás vos)
                                    @endif
                                </li>
                            @endif

                            @if ($offer->message !== null)
                                <li><strong>Mensaje:</strong> {{ $offer->message }}</li>
                            @endif
                        </ul>
                    </div>
                </article>

                <div class="tr-delete-warning mb-4">
                    <p>Esta acción no se puede deshacer. Al aceptar:</p>
                    <ul>
                        <li>La propuesta queda como aceptada.</li>
                        <li>Tu publicación «{{ $offer->listing->title }}» pasa a cerrada y deja de mostrarse en el sitio.</li>
                        @if ($offer->offeredListing !== null)
                            <li>La publicación «{{ $offer->offeredListing->title }}» también se cierra.</li>
                        @endif
                        <li>{{ $othersCount }} {{ $othersCount === 1 ? 'otra propuesta pendiente se resuelve' : 'otras propuestas pendientes se resuelven' }} automáticamente.</li>
                        <li>Se envía un aviso en el chat.</li>
                    </ul>
                </div>

                <form action="{{ route('trade-offers.accept', $offer) }}" method="POST" class="d-flex justify-content-center gap-2">
                    @csrf

                    <a href="{{ route('chats.show', $conversation) }}" class="btn btn-outline-tr">Cancelar</a>
                    <button type="submit" class="btn btn-accent">Aceptar propuesta</button>
                </form>

            </div>
        </div>
    </div>
@endsection