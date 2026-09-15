<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Helpdesk &amp; Parc Informatique
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        Tableau de bord
                    </a>
                </li>

                @if (auth()->user()->isTechnicien() || auth()->user()->isAdministrateur())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Mes tickets</a>
                    </li>
                @endif

                @if (auth()->user()->isAdministrateur())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Parc informatique</a>
                    </li>
                @endif
            </ul>

            <ul class="navbar-nav align-items-lg-center">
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