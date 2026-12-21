@props(['user', 'size' => 'md'])

@if ($user->avatar_path)
    <img
        src="{{ asset('storage/' . $user->avatar_path) }}"
        alt="Foto de perfil de {{ $user->name }}"
        {{ $attributes->class(['tr-avatar', 'tr-avatar--'.$size]) }}
    >
@else
    <span
        {{ $attributes->class(['tr-avatar', 'tr-avatar--'.$size, 'tr-avatar--c'.($user->id % 3)]) }}
        aria-label="Inicial de {{ $user->name }}"
    >
        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
    </span>
@endif