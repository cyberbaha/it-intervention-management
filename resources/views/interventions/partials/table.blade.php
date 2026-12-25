@php
    $showStatutInline = $showStatutInline ?? false;
    $showAssign = $showAssign ?? false;
    $techniciens = $techniciens ?? collect();
    $transitions = \App\Models\Intervention::TRANSITIONS;
@endphp

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Demandeur / Technicien</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Créée le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($interventions as $intervention)
                    <tr>
                        <td style="min-width:280px">
                            <a href="{{ route('interventions.show', $intervention) }}" class="text-decoration-none fw-semibold">
                                #{{ $intervention->id }} — {{ $intervention->titre }}
                            </a>
                            <div class="text-muted small">
                                @if ($intervention->equipement)
                                    Équipement : {{ $intervention->equipement->nom }}
                                    @if ($intervention->equipement->code_inventaire)
                                        ({{ $intervention->equipement->code_inventaire }})
                                    @endif
                                @else
                                    Sans équipement
                                @endif
                            </div>
                        </td>
                        <td style="min-width:200px">
                            <div>
                                Demandeur : {{ $intervention->demandeur ? $intervention->demandeur->full_name : '—' }}
                            </div>
                            @if ($showAssign)
                                <form method="POST" action="{{ route('interventions.affecter', $intervention) }}" class="mt-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="id_technicien" class="form-select form-select-sm technicien-inline-select"
                                            aria-label="Affecter l'intervention #{{ $intervention->id }}">
                                        <option value="">— Non assigné —</option>
                                        @foreach ($techniciens as $technicien)
                                            <option value="{{ $technicien->id }}"
                                                    @selected($intervention->id_technicien === $technicien->id)>
                                                {{ $technicien->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <div class="text-muted small">
                                    Technicien : {{ $intervention->technicien ? $intervention->technicien->full_name : 'Non assigné' }}
                                </div>
                            @endif
                        </td>
                        <td><x-priorite-badge :priorite="$intervention->priorite" /></td>
                        <td>
                            @if ($showStatutInline && ! empty($transitions[$intervention->statut] ?? []))
                                <form method="POST" action="{{ route('interventions.statut', $intervention) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="statut" class="form-select form-select-sm statut-inline-select"
                                            aria-label="Changer le statut de l'intervention #{{ $intervention->id }}">
                                        <option value="{{ $intervention->statut }}" selected>{{ $intervention->statut }}</option>
                                        @foreach ($transitions[$intervention->statut] ?? [] as $next)
                                            <option value="{{ $next }}">{{ $next }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <x-statut-badge :statut="$intervention->statut" />
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $intervention->date_creation ? $intervention->date_creation->format('d/m/Y') : '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('interventions.show', $intervention) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucune intervention trouvée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
