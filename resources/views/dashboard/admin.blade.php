<x-app-layout>
    <x-slot name="header">Tableau de bord analytique</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <p class="text-muted small mb-0">
            Vue analytique des interventions — {{ $totalInterventions }} interventions au total.
        </p>
        <a href="{{ route('interventions.supervision') }}" class="btn btn-primary btn-sm">Superviser les interventions</a>
    </div>

    <div class="row g-2 mb-2">
        @foreach ($statutsInterventions as $statut)
            <div class="col-6 col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="fs-4 fw-bold text-primary" data-statut="{{ $statut['statut'] }}">{{ $statut['total'] }}</div>
                        <div class="text-muted small">{{ $statut['libelle'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $totalInterventions }}</div>
                    <div class="text-muted small">Total interventions</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $totalEmployes }}</div>
                    <div class="text-muted small">Employés</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $totalTechniciens }}</div>
                    <div class="text-muted small">Techniciens</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $totalEquipements }}</div>
                    <div class="text-muted small">Équipements</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="fs-4 fw-bold">{{ $resolutionAvgHours !== null ? $resolutionAvgHours . ' h' : '—' }}</div>
                    <div class="text-muted small">Temps moyen de traitement</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-2">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white py-2">
                    <h3 class="h6 mb-0">Interventions par département</h3>
                </div>
                <div class="card-body">
                    <div style="height:210px"><canvas id="chartDepartements"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white py-2">
                    <h3 class="h6 mb-0">Interventions par statut</h3>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="height:210px"><canvas id="chartStatuts"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white py-2">
                    <h3 class="h6 mb-0">Charge des techniciens (interventions non terminées)</h3>
                </div>
                <div class="card-body">
                    <div style="height:210px"><canvas id="chartTechniciens"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white py-2">
                    <h3 class="h6 mb-0">Évolution mensuelle des interventions</h3>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="height:210px"><canvas id="chartEvolution"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
        <script>
            const deptLabels = @json($interventionsParDepartement->pluck('departement'));
            const deptValues = @json($interventionsParDepartement->pluck('total'));

            const statutLabels = @json($statutsInterventions->pluck('statut'));
            const statutValues = @json($statutsInterventions->pluck('total'));

            const techLabels = @json($interventionsParTechnicien->pluck('technicien'));
            const techValues = @json($interventionsParTechnicien->pluck('total'));

            const evolution = @json($evolutionInterventions);

            if (document.getElementById('chartDepartements')) {
                new Chart(document.getElementById('chartDepartements'), {
                    type: 'bar',
                    data: {
                        labels: deptLabels,
                        datasets: [{ label: 'Interventions', data: deptValues, backgroundColor: '#0d6efd' }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                });
            }

            if (document.getElementById('chartStatuts')) {
                new Chart(document.getElementById('chartStatuts'), {
                    type: 'pie',
                    data: {
                        labels: statutLabels,
                        datasets: [{
                            data: statutValues,
                            backgroundColor: ['#0d6efd', '#ffc107', '#198754'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { font: { size: 12 } } } }
                    }
                });
            }

            if (document.getElementById('chartTechniciens')) {
                new Chart(document.getElementById('chartTechniciens'), {
                    type: 'bar',
                    data: {
                        labels: techLabels,
                        datasets: [{ label: 'En cours', data: techValues, backgroundColor: '#6f42c1' }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                });
            }

            if (document.getElementById('chartEvolution')) {
                new Chart(document.getElementById('chartEvolution'), {
                    type: 'line',
                    data: {
                        labels: evolution ? evolution.labels : [],
                        datasets: evolution ? [{
                            label: 'Interventions',
                            data: evolution.values,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.12)',
                            fill: true,
                            tension: 0.3
                        }] : []
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                });
            }
        </script>
    @endpush
</x-app-layout>
