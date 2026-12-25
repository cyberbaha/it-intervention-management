<x-app-layout>
    <x-slot name="header">Supervision des interventions</x-slot>

    <div class="row g-2 mb-2">
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-primary">{{ $counts['En attente'] ?? 0 }}</div>
                    <div class="text-muted small">En attente</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-warning">{{ $counts['En cours'] ?? 0 }}</div>
                    <div class="text-muted small">En cours</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-success">{{ $counts['Terminée'] ?? 0 }}</div>
                    <div class="text-muted small">Terminées</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ array_sum($counts->all()) }}</div>
                    <div class="text-muted small">Total</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-2">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('interventions.supervision') }}" class="d-flex flex-wrap gap-2 align-items-end">
                <div>
                    <label class="form-label small mb-1 text-muted">Recherche</label>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                           placeholder="Titre ou description...">
                </div>
                <div>
                    <label class="form-label small mb-1 text-muted">Statut</label>
                    <select name="statut" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach ($statuts as $statut)
                            <option value="{{ $statut }}" @selected(request('statut') === $statut)>{{ $statut }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small mb-1 text-muted">Priorité</label>
                    <select name="priorite" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        @foreach ($priorites as $priorite)
                            <option value="{{ $priorite }}" @selected(request('priorite') === $priorite)>{{ $priorite }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small mb-1 text-muted">Technicien</label>
                    <select name="technicien" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="none" @selected(request('technicien') === 'none')>— Non affecté —</option>
                        @foreach ($techniciens as $technicien)
                            <option value="{{ $technicien->id }}" @selected(request('technicien') == $technicien->id)>
                                {{ $technicien->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small mb-1 text-muted">Département</label>
                    <select name="departement" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach ($departements as $departement)
                            <option value="{{ $departement }}" @selected(request('departement') === $departement)>{{ $departement }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary">Filtrer</button>
                    @if (request()->hasAny(['q', 'statut', 'priorite', 'technicien', 'departement']))
                        <a href="{{ route('interventions.supervision') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @include('interventions.partials.table', [
        'interventions' => $interventions,
        'showTechnicien' => true,
        'technicienCol' => 'Assigné à',
        'showAssign' => true,
        'techniciens' => $techniciens,
    ])

    <div class="mt-2">
        {{ $interventions->links() }}
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.technicien-inline-select').forEach(function (select) {
                select.addEventListener('change', function () {
                    select.closest('form').submit();
                });
            });
        </script>
    @endpush
</x-app-layout>
