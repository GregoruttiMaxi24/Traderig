@extends('layouts.app')

@section('title', $user->name)

@section('content')
    @php
        $pills = [
            null => 'Todas',
            'venta' => 'En venta',
            'subasta' => 'Subastas',
            'trueque' => 'Aceptan intercambio',
        ];
    @endphp

    <div class="container py-4">
        <div
            class="tr-cover"
            @if ($user->cover_path)
                style="background-image: linear-gradient(90deg, rgba(13, 8, 40, .25), rgba(13, 8, 40, .1)), url('{{ asset('storage/' . $user->cover_path) }}')"
            @endif
            role="img"
            aria-label="Portada del perfil de {{ $user->name }}"
        ></div>

        <section class="tr-profile-card">
            <div class="tr-profile-head">
                <x-avatar :user="$user" size="xl" class="tr-profile-avatar" />

                <div class="tr-profile-info">
                    <span class="tr-profile-label">
                        <i class="bi bi-person-check"></i>
                        Perfil de vendedor
                    </span>

                    <h1 class="tr-title h2 mb-2">{{ $user->name }}</h1>

                    <p class="tr-meta text-body-secondary mb-2">
                        <i class="bi bi-geo-alt"></i>
                        {{ $user->city ?: 'Ubicación sin indicar' }}
                        <span class="mx-1">·</span>
                        <i class="bi bi-calendar3"></i>
                        Miembro desde {{ $user->created_at->format('m/Y') }}
                    </p>

                    @if ($user->bio)
                        <p class="tr-profile-bio">{{ $user->bio }}</p>
                    @else
                        <p class="tr-profile-bio text-body-secondary">
                            Este vendedor todavía no agregó una presentación.
                        </p>
                    @endif
                </div>
            </div>

            <div class="tr-stats">
                <div class="tr-stat">
                    <span class="tr-stat__icon">
                        <i class="bi bi-grid"></i>
                    </span>
                    <div>
                        <strong>{{ $activeCount }}</strong>
                        <span>Publicaciones</span>
                    </div>
                </div>

                <div class="tr-stat">
                    <span class="tr-stat__icon">
                        <i class="bi bi-trophy"></i>
                    </span>
                    <div>
                        <strong>{{ $wonCount }}</strong>
                        <span>Subastas ganadas</span>
                    </div>
                </div>
            </div>
        </section>

        <hr class="tr-divider my-4">

        <div class="tr-profile-listings">
            <div class="tr-section">
                <div>
                    <h2 class="tr-section__title">Publicaciones</h2>
                    <p class="text-body-secondary small mb-0">
                        Explorá los productos de este vendedor.
                    </p>
                </div>
            </div>

            <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Filtrar publicaciones">
                @foreach ($pills as $key => $label)
                    <a
                        class="tr-pill {{ ($filter ?? '') === $key ? 'active' : '' }}"
                        href="{{ route('users.show', ['user' => $user] + ($key ? ['filtro' => $key] : [])) }}"
                        @if (($filter ?? '') === $key) aria-current="page" @endif
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="row g-4">
                @forelse ($listings as $listing)
                    <div class="col-md-6 col-lg-4">
                        <x-listing-card :listing="$listing" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="tr-profile-empty">
                            <i class="bi bi-box-seam"></i>
                @if ($filter)
                        <h3>No hay resultados</h3>
                            <p>Este vendedor no tiene publicaciones disponibles con el filtro seleccionado.</p>
                @else
                        <h3>Este vendedor todavía no publicó productos</h3>
                            <p>Cuando tenga publicaciones activas, vas a poder encontrarlas en esta sección.</p>
                @endif
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $listings->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
