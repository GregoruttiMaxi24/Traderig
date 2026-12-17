@extends('layouts.admin')

@section('title', 'Usuarios')

@section('admin_content')
    <h1 class="h3 mb-1">Usuarios</h1>
    <p class="text-body-secondary mb-4">Todas las cuentas registradas en TRADERIG.</p>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Publicaciones</th>
                    <th>Estado</th>
                    <th>Alta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td class="tr-meta">{{ $user->email }}</td>
                        <td>{{ $user->isAdmin() ? 'Administrador' : 'Usuario' }}</td>
                        <td>{{ $user->listings->count() }}</td>
                        <td>
                            <span @class([
                                'badge',
                                'text-bg-danger' => $user->is_blocked,
                                'text-bg-success' => ! $user->is_blocked,
                            ])>
                                {{ $user->is_blocked ? 'Bloqueado' : 'Activo' }}
                            </span>
                        </td>
                        <td class="tr-meta">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($user->isAdmin())
                                <span class="tr-meta">—</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.block', $user) }}">
                                    @csrf
                                    <button type="submit" @class([
                                        'btn',
                                        'btn-sm',
                                        'btn-outline-danger' => ! $user->is_blocked,
                                        'btn-outline-success' => $user->is_blocked,
                                    ])>
                                        {{ $user->is_blocked ? 'Habilitar' : 'Bloquear' }}
                                    </button>
                                </form>

                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary">No hay usuarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection