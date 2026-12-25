@props(['statut' => ''])

@php
    $classes = 'bg-secondary';

    if ($statut === 'En service') {
        $classes = 'bg-success';
    } elseif ($statut === 'En panne') {
        $classes = 'bg-danger';
    } elseif ($statut === 'En maintenance') {
        $classes = 'bg-warning text-dark';
    }
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $classes]) }}>{{ $statut }}</span>