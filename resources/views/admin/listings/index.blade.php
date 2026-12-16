@extends('layouts.admin')

@section('title', 'Publicaciones')

@section('admin_content')
    <h1 class="h3 mb-1">Publicaciones</h1>
    <p class="text-body-secondary mb-4">Todas las publicaciones de TRADERIG.</p>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Vendedor</th>
                    <th>Categoría</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listings as $listing)
                    <tr>
                        <td>{{ $listing->title }}</td>
                        <td class="tr-meta">{{ $listing->user->name }}</td>
                        <td>{{ $listing->category->name }}</td>
                        <td>{{ $listing->type_label }}</td>
                        <td>{{ \App\Models\Listing::STATUSES[$listing->status] }}</td>
                        <td>{{ \App\Support\Money::format($listing->price) }}</td>
                        <td class="tr-meta">{{ $listing->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline-tr btn-sm">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-body-secondary">No hay publicaciones.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection