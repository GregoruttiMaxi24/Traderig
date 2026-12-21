@extends('layouts.app')

@section('title', 'Catálogo de componentes')

@section('content')
    <div class="container py-4">
        <header class="mb-4">
            <h1 class="h2 fw-bold">Catálogo de componentes</h1>
            <p class="text-body-secondary">
                Encontrá componentes, compará precios y descubrí nuevas oportunidades.
            </p>
        </header>

        <section class="card mb-4">
            <div class="card-body">
                <form action="{{ route('listings.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="q" class="form-label">Buscar componentes</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                </span>
                                <input
                                    type="search"
                                    name="q"
                                    id="q"
                                    class="form-control"
                                    placeholder="Ej. placa de video, Ryzen, Kingston..."
                                    value="{{ request('q') }}"
                                >
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="category_id" class="form-label">Categoría</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Todas las categorías</option>
                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(request('category_id') == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="type" class="form-label">Tipo de publicación</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">Todos</option>
                                @foreach (\App\Models\Listing::TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(request('type') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="condition" class="form-label">Estado</label>
                            <select name="condition" id="condition" class="form-select">
                                <option value="">Todos</option>
                                @foreach (\App\Models\Listing::CONDITIONS as $value => $label)
                                    <option value="{{ $value }}" @selected(request('condition') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="sort" class="form-label">Ordenar por</label>
                            <select name="sort" id="sort" class="form-select">
                                <option value="recent" @selected(request('sort', 'recent') === 'recent')>
                                    Más recientes
                                </option>
                                <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                    Menor precio
                                </option>
                                <option value="price_desc" @selected(request('sort') === 'price_desc')>
                                    Mayor precio
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="min_price" class="form-label">Precio mínimo</label>
                            <input
                                type="number"
                                name="min_price"
                                id="min_price"
                                class="form-control"
                                min="0"
                                placeholder="Desde"
                                value="{{ request('min_price') }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="max_price" class="form-label">Precio máximo</label>
                            <input
                                type="number"
                                name="max_price"
                                id="max_price"
                                class="form-control"
                                min="0"
                                placeholder="Hasta"
                                value="{{ request('max_price') }}"
                            >
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                                Aplicar filtros
                            </button>

                            <a href="{{ route('listings.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i>
                                Limpiar filtros
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section aria-labelledby="results-title">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 id="results-title" class="h5 mb-0">Publicaciones disponibles</h2>
                <span class="text-body-secondary small">
                    {{ $listings->total() }} resultados
                </span>
            </div>

            <div class="row g-3">
                @forelse ($listings as $listing)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <x-listing-card :listing="$listing" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-search fs-1 text-body-secondary" aria-hidden="true"></i>
                                <h3 class="h5 mt-3">No encontramos publicaciones</h3>
                                <p class="text-body-secondary mb-3">
                                    Probá modificando la búsqueda o quitando algunos filtros.
                                </p>
                                <a href="{{ route('listings.index') }}" class="btn btn-outline-primary">
                                    Ver todas las publicaciones
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $listings->links() }}
            </div>
        </section>
    </div>
@endsection
