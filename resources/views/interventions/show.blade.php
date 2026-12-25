<x-app-layout>
    <x-slot name="header">Intervention #{{ $intervention->id }} — {{ $intervention->titre }}</x-slot>

    @php
        $user = auth()->user();
        $canManage = $user->can('update', $intervention);
        $nextStatuts = \App\Models\Intervention::TRANSITIONS[$intervention->statut] ?? [];
    @endphp

    <div class="card mb-2">
        <div class="card-body">
            <p class="mb-1">
                <x-priorite-badge :priorite="$intervention->priorite" />
                <x-statut-badge :statut="$intervention->statut" />
            </p>
            <p class="mb-2" style="white-space:pre-line">{{ $intervention->description }}</p>
            <div class="row g-2 small">
                <div class="col-md-4"><strong>Demandeur :</strong> {{ $intervention->demandeur ? $intervention->demandeur->full_name : '—' }}</div>
                <div class="col-md-4"><strong>Technicien :</strong> {{ $intervention->technicien ? $intervention->technicien->full_name : '— Non affecté —' }}</div>
                <div class="col-md-4"><strong>Équipement :</strong>
                    @if ($intervention->equipement)
                        {{ $intervention->equipement->nom }}
                        ({{ $intervention->equipement->code_inventaire }})
                        (<a href="{{ $user->isAdministrateur() ? route('equipements.show', $intervention->equipement) : route('equipements.lecture.fiche', $intervention->equipement) }}">Voir la fiche</a>)
                    @else
                        —
                    @endif
                </div>
                <div class="col-md-4"><strong>Créée le :</strong> {{ $intervention->date_creation ? $intervention->date_creation->format('d/m/Y H:i') : '—' }}</div>
                @if ($intervention->date_resolution)
                    <div class="col-md-4"><strong>Terminée le :</strong> {{ $intervention->date_resolution->format('d/m/Y H:i') }}</div>
                @endif
            </div>
            @if ($canManage)
                <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                    @if (! empty($nextStatuts))
                        @foreach ($nextStatuts as $nextStatut)
                            <form method="POST" action="{{ route('interventions.statut', $intervention) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="statut" value="{{ $nextStatut }}">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Passer à « {{ $nextStatut }} »
                                </button>
                            </form>
                        @endforeach
                    @else
                        <span class="text-muted small">L'intervention est terminée ({{ $intervention->statut }}), aucune transition supplémentaire.</span>
                    @endif
                    <a href="{{ route('interventions.edit', $intervention) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    @if ($user->isAdministrateur())
                        <form method="POST" action="{{ route('interventions.affecter', $intervention) }}" class="d-flex gap-1 align-items-center">
                            @csrf
                            @method('PATCH')
                            <select name="id_technicien" class="form-select form-select-sm" style="min-width:180px">
                                <option value="">— Non affecté —</option>
                                @foreach ($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}" @selected($intervention->id_technicien === $technicien->id)>
                                        {{ $technicien->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Affecter</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="row g-2">
        <div class="col-md-6">
            @if ($canManage)
                <div class="card h-100">
                    <div class="card-header bg-white py-2">Ajouter une action technique</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('interventions.actions.store', $intervention) }}">
                            @csrf
                            <div class="mb-2">
                                <label for="description_action" class="form-label">Description de l'action menée</label>
                                <textarea id="description_action" name="description_action" rows="3"
                                          class="form-control @error('description_action') is-invalid @enderror"
                                          required>{{ old('description_action') }}</textarea>
                                @error('description_action')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-2">Historique des actions</div>
                <div class="card-body">
                    @forelse ($actions as $action)
                        <div class="mb-2">
                            <div class="text-muted small">
                                {{ $action->date_intervention ? $action->date_intervention->format('d/m/Y H:i') : '—' }}
                                — {{ $action->utilisateur ? $action->utilisateur->full_name : '—' }}
                            </div>
                            <div class="small" style="white-space:pre-line">{{ $action->description_action }}</div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucune action technique enregistrée pour l'instant.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-2 d-flex justify-content-between align-items-center">
        <a href="{{ route('interventions.index') }}" class="btn btn-sm btn-outline-secondary">Retour</a>
        @if ($user->can('delete', $intervention))
            <form method="POST" action="{{ route('interventions.destroy', $intervention) }}"
                  onsubmit="return confirm('Supprimer cette intervention et ses actions ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
        @endif
    </div>
</x-app-layout>
