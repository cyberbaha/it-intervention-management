<x-app-layout>
    <x-slot name="header">Mes demandes d'intervention</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <form method="GET" action="{{ route('interventions.index') }}" class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width:260px"
                   placeholder="Rechercher une intervention...">
            <select name="statut" class="form-select form-select-sm" style="max-width:150px">
                <option value="">Tous les statuts</option>
                @foreach ($statuts as $statut)
                    <option value="{{ $statut }}" @selected(request('statut') === $statut)>{{ $statut }}</option>
                @endforeach
            </select>
            <select name="priorite" class="form-select form-select-sm" style="max-width:150px">
                <option value="">Toutes priorités</option>
                @foreach ($priorites as $priorite)
                    <option value="{{ $priorite }}" @selected(request('priorite') === $priorite)>{{ $priorite }}</option>
                @endforeach
            </select>
            <input type="hidden" name="sort" value="{{ $sort }}">
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
            @if(request()->hasAny(['q', 'statut', 'priorite']))
                <a href="{{ route('interventions.index') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
            @endif
        </form>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('interventions.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
               class="small {{ $sort === 'desc' ? 'fw-bold' : '' }}">Plus récentes</a>
            <span class="text-muted">|</span>
            <a href="{{ route('interventions.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
               class="small {{ $sort === 'asc' ? 'fw-bold' : '' }}">Plus anciennes</a>
            <a href="{{ route('interventions.create') }}" class="btn btn-sm btn-primary">Nouvelle demande</a>
        </div>
    </div>

    @include('interventions.partials.table', [
        'interventions' => $interventions,
        'showTechnicien' => true,
    ])

    <div class="mt-2">
        {{ $interventions->links() }}
    </div>
</x-app-layout>
