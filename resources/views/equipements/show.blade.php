<x-app-layout>
    <x-slot name="header">{{ $equipement->nom }}</x-slot>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-light">Fiche technique</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nom</dt>
                        <dd class="col-sm-7">{{ $equipement->nom }}</dd>

                        <dt class="col-sm-5">Catégorie</dt>
                        <dd class="col-sm-7">{{ $equipement->categorie }}</dd>

                        <dt class="col-sm-5">Code inventaire</dt>
                        <dd class="col-sm-7">{{ $equipement->code_inventaire }}</dd>

                        <dt class="col-sm-5">Marque</dt>
                        <dd class="col-sm-7">{{ $equipement->marque }}</dd>

                        <dt class="col-sm-5">Modèle</dt>
                        <dd class="col-sm-7">{{ $equipement->modele }}</dd>

                        <dt class="col-sm-5">N° de série</dt>
                        <dd class="col-sm-7">{{ $equipement->numero_serie ?? '—' }}</dd>

                        <dt class="col-sm-5">Description</dt>
                        <dd class="col-sm-7" style="white-space:pre-line">{{ $equipement->description ?: '—' }}</dd>

                        <dt class="col-sm-5">Date d'acquisition</dt>
                        <dd class="col-sm-7">{{ $equipement->date_acquisition ? $equipement->date_acquisition->format('d/m/Y') : '—' }}</dd>

                        <dt class="col-sm-5">Affecté à</dt>
                        <dd class="col-sm-7">
                            @if ($equipement->utilisateur)
                                {{ $equipement->utilisateur->full_name }}
                                <span class="text-muted">({{ $equipement->utilisateur->email }})</span>
                            @else
                                <span class="text-muted">Non affecté</span>
                            @endif
                        </dd>

                        <dt class="col-sm-5">Statut</dt>
                        <dd class="col-sm-7">
                            <x-equipement-statut-badge :statut="$equipement->statut" />
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-light">Historique des interventions</div>
                <div class="card-body p-0">
                    @if ($equipement->interventions->isEmpty())
                        <p class="text-muted small p-3 mb-0">Aucune intervention liée à cet équipement.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($equipement->interventions->sortByDesc('date_creation') as $intervention)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <a href="{{ route('interventions.show', $intervention) }}" class="text-decoration-none fw-semibold">
                                            #{{ $intervention->id }} — {{ $intervention->titre }}
                                        </a>
                                        <x-statut-badge :statut="$intervention->statut" />
                                    </div>
                                    <div class="small text-muted mt-1">
                                        Créée le {{ $intervention->date_creation ? $intervention->date_creation->format('d/m/Y') : '—' }}
                                        @if ($intervention->technicien)
                                            · Technicien : {{ $intervention->technicien->full_name }}
                                        @else
                                            · Non assigné
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
        <a href="{{ $canGerer ? route('equipements.index') : route('equipements.lecture.index') }}"
           class="btn btn-sm btn-outline-secondary">
            Retour
        </a>

        @if ($canGerer)
            <div class="d-flex gap-2">
                <a href="{{ route('equipements.edit', $equipement) }}" class="btn btn-sm btn-outline-primary">Modifier</a>

                @if ($equipement->aDesRessourcesLiees())
                    <button type="button" class="btn btn-sm btn-outline-danger" disabled title="Des interventions référencent cet équipement.">
                        Supprimer
                    </button>
                    <span class="align-self-center small text-danger">
                        Suppression bloquée : {{ $equipement->resumerDependances() }} lié(s).
                    </span>
                @else
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#deleteEquipement{{ $equipement->id }}">
                        Supprimer
                    </button>
                @endif
            </div>
        @endif
    </div>

    @if ($canGerer && ! $equipement->aDesRessourcesLiees())
        <div class="modal fade" id="deleteEquipement{{ $equipement->id }}" tabindex="-1"
             aria-labelledby="deleteEquipementLabel{{ $equipement->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteEquipementLabel{{ $equipement->id }}">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        Retirer définitivement du parc <strong>{{ $equipement->nom }}</strong> ({{ $equipement->code_inventaire }}) ?
                        <div class="alert alert-warning mt-3 mb-0">Cette action est irréversible.</div>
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
</x-app-layout>
