@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="admin-layout">
            <div class="admin-sidebar" aria-label="Menú de administración">
                <p class="admin-sidebar-title">Consola administrativa</p>

                <nav class="admin-menu">
                    <a href="{{ route('admin.index') }}"
                       @class(['admin-link', 'active' => request()->routeIs('admin.index')])>
                        Resumen
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       @class(['admin-link', 'active' => request()->routeIs('admin.users.*')])>
                        Usuarios
                    </a>
                    <a href="{{ route('admin.listings.index') }}"
                       @class(['admin-link', 'active' => request()->routeIs('admin.listings.*')])>
                        Publicaciones
                    </a>
                </nav>
            </div>

            <section class="admin-content">
                @yield('admin_content')
            </section>
        </div>
    </div>
@endsection