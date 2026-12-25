@props(['role' => ''])

@php
    $classes = 'bg-secondary';

    if ($role === \App\Enums\Role::ADMIN) {
        $classes = 'bg-danger';
    } elseif ($role === \App\Enums\Role::TECHNICIEN) {
        $classes = 'bg-primary';
    }
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $classes]) }}>{{ $role }}</span>