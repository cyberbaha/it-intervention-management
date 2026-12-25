<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h2 class="h5 mb-1">Bienvenue, {{ auth()->user()->prenom }} !</h2>
        <p class="text-muted mb-0 small">
            Vous êtes connecté en tant que <strong>{{ auth()->user()->role }}</strong>
            ({{ auth()->user()->departement ?: 'aucun département renseigné' }}).
        </p>
    </div>
    <a href="{{ route('interventions.create') }}" class="btn btn-primary">Nouvelle demande d'intervention</a>
</div>

<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                <div class="text-muted small">Mes demandes</div>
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
    <h3 class="h5 mb-0">Mes demandes d'intervention</h3>
    <a href="{{ route('interventions.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
</div>

@include('interventions.partials.table', ['interventions' => $interventions])

<div class="mt-2">
    {{ $interventions->links() }}
</div>
