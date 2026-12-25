<x-guest-layout>
    <div class="card">
        <div class="card-header bg-white py-2">
            <h2 class="h5 mb-0">Inscription désactivée</h2>
        </div>
        <div class="card-body">
            <p class="mb-3">
                La création publique de compte est désactivée. Contactez un administrateur pour obtenir un accès.
            </p>
            <div class="d-flex justify-content-end">
                <a class="btn btn-primary" href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </div>
</x-guest-layout>
