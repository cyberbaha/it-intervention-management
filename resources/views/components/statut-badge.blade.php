@props(['statut' => ''])

@php
    $classes = 'bg-light text-dark border';
    if ($statut === 'En attente') {
        $classes = 'bg-primary text-white';
    } elseif ($statut === 'En cours') {
        $classes = 'bg-warning text-dark';
    } elseif ($statut === 'Terminée') {
        $classes = 'bg-success text-white';
    }
@endphp

<span class="badge {{ $classes }}">{{ $statut }}</span>
