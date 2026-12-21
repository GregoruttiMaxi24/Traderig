 @extends('layouts.app')

@section('title', 'Catálogo de componentes')

@section('content')
    <div class="container py-5 tr-catalog">

        {{-- Encabezado --}}
        <header class="tr-catalog__header mb-4">
            <span class="tr-catalog__eyebrow">
                <i class="bi bi-cpu" aria-hidden="true"></i>
                HARDWARE MARKETPLACE
            </span>

            <h1 class="tr-title">Explorá el catálogo</h1>

            <p>
                Encontrá componentes, compará precios y descubrí nuevas oportunidades
                dentro de la comunidad Traderig.
            </p>
        </header>

        {{-- Buscador y filtros --}}
        <section class="tr-catalog__filters mb-5" aria-label="Buscar y filtrar publicaciones">
            <form action="{{ route('listings.index') }}" method="GET">

                <div class="tr-catalog__search">
                    <label for="q" class="form-label">¿Qué componente estás buscando?</label>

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

                        <button type="submit" class="btn btn-primary">
                            Buscar
                        </button>
                    </div>
                </div>

                <div class="tr-catalog__filter-heading">
                    <h2>
                        <i class="bi bi-sliders" aria-hidden="true"></i>
                        Filtrar publicaciones
                    </h2>
                    <span>Personalizá tu búsqueda</span>
                </div>

                <div class="row g-3">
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
                </div>

                <div class="tr-catalog__actions">
                    <a href="{{ route('listings.index') }}" class="btn btn-outline-tr">
                        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                        Limpiar filtros
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                        Aplicar filtros
                    </button>
                </div>
            </form>
        </section>

        {{-- Resultados --}}
        <section aria-labelledby="results-title">
            <div class="tr-section">
                <div>
                    <h2 id="results-title" class="tr-section__title">
                        Publicaciones disponibles
                    </h2>
                    <p class="text-body-secondary small mb-0 mt-2">
                        Explorá los componentes publicados por la comunidad.
                    </p>
                </div>

                <span class="tr-catalog__count">
                    <i class="bi bi-grid me-1" aria-hidden="true"></i>
                    {{ $listings->total() }} resultados
                </span>
            </div>

            <div class="row g-4">
                @forelse ($listings as $listing)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <x-listing-card :listing="$listing" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="tr-catalog__empty">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <h3>No encontramos publicaciones</h3>
                            <p>
                                Probá modificando la búsqueda o quitando algunos filtros.
                            </p>
                            <a href="{{ route('listings.index') }}" class="btn btn-outline-tr">
                                Ver todas las publicaciones
                            </a>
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