@props(['priorite' => ''])

@php
    $classes = 'bg-secondary text-white';
    if ($priorite === 'Critique') {
        $classes = 'bg-danger text-white';
    } elseif ($priorite === 'Haute') {
        $classes = 'bg-warning text-dark';
    } elseif ($priorite === 'Moyenne') {
        $classes = 'bg-primary text-white';
    }
@endphp

<span class="badge {{ $classes }}">{{ $priorite }}</span>