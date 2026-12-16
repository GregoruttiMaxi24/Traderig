@extends('layouts.admin')

@section('title', 'Administración')

@section('admin_content')
    <h1 class="h3 mb-1">Resumen</h1>
    <p class="text-body-secondary mb-4">El estado de TRADERIG de un vistazo.</p>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $usersCount }}</div>
                <div class="text-body-secondary">Usuarios</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $blockedUsersCount }}</div>
                <div class="text-body-secondary">Usuarios bloqueados</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $listingsCount }}</div>
                <div class="text-body-secondary">Publicaciones</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $activeListingsCount }}</div>
                <div class="text-body-secondary">Publicaciones activas</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $openAuctionsCount }}</div>
                <div class="text-body-secondary">Subastas abiertas</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body">
                <div class="tr-price fs-2">{{ $pendingOffersCount }}</div>
                <div class="text-body-secondary">Intercambio pendientes</div>
            </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Últimos usuarios</h2>
        <a href="{{ route('admin.users.index') }}">Ver todos</a>
    </div>
    <div class="table-responsive mb-4">
        <table class="table align-middle">
            <thead>
                <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Alta</th></tr>
            </thead>
            <tbody>
                @foreach ($latestUsers as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td class="tr-meta">{{ $u->email }}</td>
                        <td>{{ $u->isAdmin() ? 'Administrador' : 'Usuario' }}</td>
                        <td class="tr-meta">{{ $u->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Últimas publicaciones</h2>
        <a href="{{ route('admin.listings.index') }}">Ver todas</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Título</th><th>Vendedor</th><th>Estado</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse ($latestListings as $listing)
                    <tr>
                        <td>{{ $listing->title }}</td>
                        <td class="tr-meta">{{ $listing->user->name }}</td>
                        <td>{{ \App\Models\Listing::STATUSES[$listing->status] }}</td>
                        <td class="tr-meta">{{ $listing->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-body-secondary">Todavía no hay publicaciones.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection