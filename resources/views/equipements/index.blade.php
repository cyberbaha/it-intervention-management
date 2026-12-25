@php
    $categories = $categories ?? $types;
@endphp

<x-app-layout>
    <x-slot name="header">Parc informatique — Équipements</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <form method="GET" action="{{ $canGerer ? route('equipements.index') : route('equipements.lecture.index') }}"
              class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width:240px"
                   placeholder="Rechercher un équipement...">
            <select name="categorie" class="form-select form-select-sm" style="max-width:210px" aria-label="Filtrer par catégorie">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie }}" @selected(request('categorie', request('type')) === $categorie)>{{ $categorie }}</option>
                @endforeach
            </select>
            <select name="statut" class="form-select form-select-sm" style="max-width:170px" aria-label="Filtrer par statut">
                <option value="">Tous les statuts</option>
                @foreach ($statuts as $statut)
                    <option value="{{ $statut }}" @selected(request('statut') === $statut)>{{ $statut }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
            @if (request()->hasAny(['q', 'categorie', 'type', 'statut']))
                <a href="{{ $canGerer ? route('equipements.index') : route('equipements.lecture.index') }}"
                   class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
            @endif
        </form>

        @if ($canGerer)
            <a href="{{ route('equipements.create') }}" class="btn btn-sm btn-primary">
                Nouvel équipement
            </a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Code inventaire</th>
                        <th>Marque / Modèle</th>
                        <th>Statut</th>
                        <th>Affecté à</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipements as $equipement)
                        <tr>
                            <td><strong>{{ $equipement->nom }}</strong></td>
                            <td>{{ $equipement->categorie }}</td>
                            <td>{{ $equipement->code_inventaire }}</td>
                            <td>{{ $equipement->marque }} {{ $equipement->modele }}</td>
                            <td><x-equipement-statut-badge :statut="$equipement->statut" /></td>
                            <td>
                                @if ($equipement->utilisateur)
                                    {{ $equipement->utilisateur->full_name }}
                                @else
                                    <span class="text-muted">Non affecté</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end align-items-center gap-1 flex-wrap">
                                    <a href="{{ $canGerer ? route('equipements.show', $equipement) : route('equipements.lecture.fiche', $equipement) }}"
                                       class="btn btn-sm btn-outline-secondary">Voir</a>

                                    @if ($canGerer)
                                        <a href="{{ route('equipements.edit', $equipement) }}" class="btn btn-sm btn-outline-primary">Modifier</a>

                                        @if ($equipement->aDesRessourcesLiees())
                                            <button type="button" class="btn btn-sm btn-outline-danger" disabled
                                                    title="Suppression impossible : des interventions référencent cet équipement.">
                                                Supprimer
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteEquipement{{ $equipement->id }}">
                                                Supprimer
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun équipement trouvé dans le parc.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-2">
        {{ $equipements->links() }}
    </div>

    @if ($canGerer)
        @foreach ($equipements as $equipement)
            @if (! $equipement->aDesRessourcesLiees())
                <div class="modal fade" id="deleteEquipement{{ $equipement->id }}" tabindex="-1"
                     aria-labelledby="deleteEquipementLabel{{ $equipement->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteEquipementLabel{{ $equipement->id }}">Confirmer la suppression</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                Retirer définitivement du parc
                                <strong>{{ $equipement->nom }}</strong>
                                ({{ $equipement->code_inventaire }}) ?
                                <div class="alert alert-warning mt-3 mb-0">
                                    Cette action est irréversible.
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                <form method="POST" action="{{ route('equipements.destroy', $equipement) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
</x-app-layout>
