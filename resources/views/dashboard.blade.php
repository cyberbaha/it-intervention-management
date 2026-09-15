<x-app-layout>
    <x-slot name="header">
        Tableau de bord
    </x-slot>

    <div class="card">
        <div class="card-body">
            <h2 class="h5">
                Bienvenue, {{ auth()->user()->prenom }} !
            </h2>

            <p class="text-muted mb-0">
                Vous êtes connecté en tant que <strong>{{ auth()->user()->role }}</strong>
                ({{ auth()->user()->departement ?? 'aucun département renseigné' }}).
            </p>
        </div>
    </div>
</x-app-layout>