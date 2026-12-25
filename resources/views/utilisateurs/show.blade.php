<x-app-layout>
    <x-slot name="header">Fiche utilisateur</x-slot>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">{{ $utilisateur->full_name }}</h2>
        <div class="btn-group">
            <a href="{{ route('utilisateurs.edit', $utilisateur) }}" class="btn btn-outline-primary btn-sm">Modifier</a>
            @if ($utilisateur->id !== auth()->id())
                <form method="POST" action="{{ route('utilisateurs.destroy', $utilisateur) }}" class="d-inline"
                      onsubmit="return confirm('Supprimer définitivement {{ $utilisateur->full_name }} ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                </form>
            @endif
            <a href="{{ route('utilisateurs.index') }}" class="btn btn-outline-secondary btn-sm">Retour</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nom</dt>
                        <dd class="col-sm-7">{{ $utilisateur->nom }}</dd>

                        <dt class="col-sm-5">Prénom</dt>
                        <dd class="col-sm-7">{{ $utilisateur->prenom }}</dd>

                        <dt class="col-sm-5">E-mail</dt>
                        <dd class="col-sm-7">{{ $utilisateur->email }}</dd>

                        <dt class="col-sm-5">Département</dt>
                        <dd class="col-sm-7">{{ $utilisateur->departement ?: '—' }}</dd>

                        <dt class="col-sm-5">Rôle</dt>
                        <dd class="col-sm-7">
                            <x-role-badge :role="$utilisateur->role" />
                        </dd>

                        <dt class="col-sm-5">Inscrit le</dt>
                        <dd class="col-sm-7">{{ $utilisateur->created_at ? $utilisateur->created_at->format('d/m/Y') : '—' }}</dd>

                        <dt class="col-sm-5">Actions techniques</dt>
                        <dd class="col-sm-7">{{ $utilisateur->actions->count() }}</dd>

                        <dt class="col-sm-5">Articles rédigés</dt>
                        <dd class="col-sm-7">{{ $utilisateur->baseDeConnaissances->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="h6 mb-0">Équipements assignés ({{ $utilisateur->equipements->count() }})</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Marque / Modèle</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($utilisateur->equipements as $equipement)
                                <tr>
                                    <td>
                                        <a href="{{ route('equipements.show', $equipement) }}" class="text-decoration-none">
                                            {{ $equipement->nom }}
                                        </a>
                                    </td>
                                    <td>{{ $equipement->categorie }}</td>
                                    <td>{{ $equipement->marque }} {{ $equipement->modele }}</td>
                                    <td><x-equipement-statut-badge :statut="$equipement->statut" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center py-3">Aucun équipement assigné.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="h6 mb-0">Demandes d'intervention déposées ({{ $utilisateur->interventionsCreated->count() }})</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Titre</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($utilisateur->interventionsCreated as $intervention)
                                <tr>
                                    <td>#{{ $intervention->id }}</td>
                                    <td>
                                        <a href="{{ route('interventions.show', $intervention) }}" class="text-decoration-none">
                                            {{ $intervention->titre }}
                                        </a>
                                    </td>
                                    <td><x-priorite-badge :priorite="$intervention->priorite" /></td>
                                    <td><x-statut-badge :statut="$intervention->statut" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center py-3">Aucune demande d'intervention.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="h6 mb-0">Interventions assignées (technicien) — {{ $utilisateur->interventionsAssigned->count() }}</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Titre</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($utilisateur->interventionsAssigned as $intervention)
                                <tr>
                                    <td>#{{ $intervention->id }}</td>
                                    <td>
                                        <a href="{{ route('interventions.show', $intervention) }}" class="text-decoration-none">
                                            {{ $intervention->titre }}
                                        </a>
                                    </td>
                                    <td><x-priorite-badge :priorite="$intervention->priorite" /></td>
                                    <td><x-statut-badge :statut="$intervention->statut" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center py-3">Aucune intervention assignée.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
