<x-app-layout>
    <x-slot name="header">Interventions assignées</x-slot>

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                    <div class="text-muted small">Total assignées</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-primary">{{ $stats['en_attente'] }}</div>
                    <div class="text-muted small">En attente</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-warning">{{ $stats['en_cours'] }}</div>
                    <div class="text-muted small">En cours</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold text-success">{{ $stats['terminees'] }}</div>
                    <div class="text-muted small">Terminées</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <form method="GET" action="{{ route('interventions.dashboard') }}" class="d-flex flex-wrap gap-2">
            <select name="statut" class="form-select form-select-sm" style="max-width:150px" aria-label="Filtrer par statut">
                <option value="">Tous les statuts</option>
                @foreach ($statuts as $statut)
                    <option value="{{ $statut }}" @selected(request('statut') === $statut)>{{ $statut }}</option>
                @endforeach
            </select>
            <select name="priorite" class="form-select form-select-sm" style="max-width:150px" aria-label="Filtrer par priorité">
                <option value="">Toutes priorités</option>
                @foreach ($priorites as $priorite)
                    <option value="{{ $priorite }}" @selected(request('priorite') === $priorite)>{{ $priorite }}</option>
                @endforeach
            </select>
            <input type="hidden" name="sort" value="{{ $sort }}">
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
            @if (request()->hasAny(['statut', 'priorite']))
                <a href="{{ route('interventions.dashboard') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
            @endif
        </form>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('interventions.dashboard', array_merge(request()->query(), ['sort' => 'date_desc'])) }}"
               class="small {{ $sort === 'date_desc' ? 'fw-bold' : '' }}">Plus récentes</a>
            <span class="text-muted">|</span>
            <a href="{{ route('interventions.dashboard', array_merge(request()->query(), ['sort' => 'date_asc'])) }}"
               class="small {{ $sort === 'date_asc' ? 'fw-bold' : '' }}">Plus anciennes</a>
            <span class="text-muted">|</span>
            <a href="{{ route('interventions.dashboard', array_merge(request()->query(), ['sort' => 'priorite'])) }}"
               class="small {{ $sort === 'priorite' ? 'fw-bold' : '' }}">Par priorité</a>
        </div>
    </div>

    @include('interventions.partials.table', [
        'interventions' => $interventions,
        'showTechnicien' => true,
        'showStatutInline' => true,
    ])

    <div class="mt-2">
        {{ $interventions->links() }}
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.statut-inline-select').forEach(function (select) {
                select.addEventListener('change', function () {
                    select.closest('form').submit();
                });
            });
        </script>
    @endpush
</x-app-layout>
