<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            @if (file_exists(public_path('images/cofat-logo.png')))
                <img src="{{ asset('images/cofat-logo.png') }}" alt="COFAT" class="cofat-logo-nav">
            @endif
            <span>{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    @if (auth()->user()->isAdministrateur())
                        <a class="nav-link {{ request()->routeIs('dashboard.admin', 'dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard.admin') }}">
                            Tableau de bord
                        </a>
                    @elseif (auth()->user()->isTechnicien())
                        <a class="nav-link {{ request()->routeIs('interventions.dashboard') ? 'active' : '' }}"
                           href="{{ route('interventions.dashboard') }}">
                            Tableau de bord
                        </a>
                    @else
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            Tableau de bord
                        </a>
                    @endif
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('interventions.index', 'interventions.create', 'interventions.show', 'interventions.edit') ? 'active' : '' }}"
                       href="{{ route('interventions.index') }}">
                        Mes demandes
                    </a>
                </li>

                @if (auth()->user()->isAdministrateur())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('interventions.supervision') ? 'active' : '' }}"
                           href="{{ route('interventions.supervision') }}">
                            Supervision des interventions
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('base-connaissance.*') ? 'active' : '' }}"
                       href="{{ route('base-connaissance.index') }}">
                        Base de connaissances
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('equipements.*', 'equipements.lecture.*') ? 'active' : '' }}"
                       href="{{ auth()->user()->isAdministrateur() ? route('equipements.index') : route('equipements.lecture.index') }}">
                        Parc informatique
                    </a>
                </li>

                @if (auth()->user()->isAdministrateur())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}"
                           href="{{ route('utilisateurs.index') }}">
                            Gestion des utilisateurs
                        </a>
                    </li>
                @endif
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                <li class="nav-item me-lg-2 mb-2 mb-lg-0">
                    <a class="btn btn-light btn-sm text-primary fw-semibold" href="{{ route('interventions.create') }}">
                        Nouvelle demande
                    </a>
                </li>

                <li class="nav-item">
                    <span class="navbar-text me-3">
                        {{ auth()->user()->full_name }}
                        <span class="badge bg-light text-primary ms-1">{{ auth()->user()->role }}</span>
                    </span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
