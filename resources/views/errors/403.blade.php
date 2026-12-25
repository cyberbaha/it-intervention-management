@php
    $utilisateur = auth()->user();
    $libelles = [
        'Administrateur' => 'Administration (parc informatique, supervision, analytique)',
        'Technicien'     => 'Interventions assignées, base de connaissances, parc informatique',
        'Employé'        => 'Mes demandes d\'intervention et base de connaissances',
    ];
    $acces = $libelles[$utilisateur->role ?? ''] ?? $utilisateur->role;
@endphp

<x-app-layout>
    <x-slot name="header">Accès non autorisé</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Accès non autorisé</h2>

                    <p class="text-muted">
                        Votre compte <strong>{{ $utilisateur->full_name ?? 'invité' }}</strong>
                        @if ($utilisateur)
                            (<x-role-badge :role="$utilisateur->role" />)
                        @endif
                        n'a pas accès à cette page.
                    </p>

                    @if ($utilisateur)
                        <p class="mb-1">Cet espace est réservé aux rôles qui en ont la charge.</p>
                        <p class="mb-3"><strong>Vos accès :</strong> {{ $acces }}</p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Aller à mon tableau de bord</a>
                            <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary">Mes interventions</a>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            Si vous pensez disposer d'un accès plus large, déconnectez-vous puis connectez-vous
                            avec le compte administrateur.
                        </p>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
